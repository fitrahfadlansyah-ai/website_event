<?php

namespace App\Services;

use App\Enums\AttendeeSource;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\ImportBatch;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CsvImporter
{
    private const REQUIRED_HEADERS = ['name', 'email', 'phone', 'gamer_tag'];

    public function import(
        Event $event,
        string $path,
        string $originalFilename,
        User $user,
        AttendeeRegistrationService $registrar,
    ): array {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw ValidationException::withMessages(['file' => 'File CSV tidak dapat dibaca.']);
        }

        $header = fgetcsv($handle, 0, ',', '"', '');

        if ($header === false) {
            fclose($handle);

            throw ValidationException::withMessages(['file' => 'File CSV kosong atau tidak valid.']);
        }

        $header = array_map(
            fn (string $column): string => strtolower(trim(trim($column, "\xEF\xBB\xBF"))),
            $header,
        );

        $missing = array_diff(self::REQUIRED_HEADERS, $header);

        if ($missing !== []) {
            fclose($handle);

            throw ValidationException::withMessages([
                'file' => 'Header wajib belum lengkap: '.implode(', ', $missing).'.',
            ]);
        }

        $batch = ImportBatch::query()->create([
            'event_id' => $event->id,
            'created_by' => $user->id,
            'original_filename' => $originalFilename,
            'status' => 'processing',
            'errors' => [],
        ]);

        $errors = [];
        $createdAttendeeIds = [];
        $seenEmails = [];
        $totalRows = 0;
        $successfulRows = 0;
        $failedRows = 0;
        $rowNumber = 1;

        while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            $rowNumber++;

            if ($row === [null] || $row === []) {
                continue;
            }

            $totalRows++;
            $data = [];

            foreach ($header as $index => $column) {
                $data[$column] = isset($row[$index]) ? trim((string) $row[$index]) : '';
            }

            $rowErrors = [];

            $validator = Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:190'],
                'phone' => ['nullable', 'string', 'max:50'],
                'gamer_tag' => ['nullable', 'string', 'max:100'],
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->toArray() as $column => $messages) {
                    foreach ($messages as $message) {
                        $rowErrors[] = [
                            'row' => $rowNumber,
                            'column' => $column,
                            'value' => $data[$column] ?? '',
                            'message' => $message,
                        ];
                    }
                }
            }

            $email = strtolower((string) ($data['email'] ?? ''));

            if ($email !== '' && isset($seenEmails[$email])) {
                $rowErrors[] = [
                    'row' => $rowNumber,
                    'column' => 'email',
                    'value' => $email,
                    'message' => 'Email duplikat di dalam file CSV (baris '.$seenEmails[$email].').',
                ];
            }

            if ($email !== '' && $rowErrors === [] && Attendee::query()
                ->where('event_id', $event->id)
                ->whereRaw('LOWER(email) = ?', [$email])
                ->exists()) {
                $rowErrors[] = [
                    'row' => $rowNumber,
                    'column' => 'email',
                    'value' => $email,
                    'message' => 'Email sudah terdaftar pada event ini.',
                ];
            }

            if ($rowErrors !== []) {
                $errors = array_merge($errors, $rowErrors);
                $failedRows++;
                $seenEmails[$email] ??= $rowNumber;

                continue;
            }

            try {
                $attendee = $registrar->create(
                    $event,
                    [
                        'name' => $data['name'],
                        'email' => $email,
                        'phone' => $data['phone'] ?: null,
                        'gamer_tag' => $data['gamer_tag'] ?: null,
                    ],
                    $user,
                    AttendeeSource::Import,
                );

                $createdAttendeeIds[] = $attendee->id;
                $successfulRows++;
                $seenEmails[$email] = $rowNumber;
            } catch (ValidationException $exception) {
                $errors[] = [
                    'row' => $rowNumber,
                    'column' => 'event',
                    'value' => $data['email'] ?? '',
                    'message' => $exception->validator->errors()->first() ?: 'Data tidak dapat ditambahkan.',
                ];
                $failedRows++;
            } catch (UniqueConstraintViolationException $exception) {
                $errors[] = [
                    'row' => $rowNumber,
                    'column' => 'email',
                    'value' => $data['email'] ?? '',
                    'message' => 'Email sudah terdaftar pada event ini.',
                ];
                $failedRows++;
            } catch (\Throwable $exception) {
                report($exception);

                $errors[] = [
                    'row' => $rowNumber,
                    'column' => 'general',
                    'value' => $data['email'] ?? '',
                    'message' => 'Data gagal disimpan karena kesalahan internal. Silakan coba lagi.',
                ];
                $failedRows++;
            }
        }

        fclose($handle);

        $batch->update([
            'total_rows' => $totalRows,
            'successful_rows' => $successfulRows,
            'failed_rows' => $failedRows,
            'status' => $failedRows > 0 ? 'completed_with_errors' : 'completed',
            'errors' => $errors,
        ]);

        return [
            'batch' => $batch->fresh(),
            'attendee_ids' => $createdAttendeeIds,
        ];
    }
}
