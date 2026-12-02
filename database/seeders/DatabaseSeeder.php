<?php

namespace Database\Seeders;

use App\Enums\AttendeeSource;
use App\Enums\EventStatus;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\Game;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->createUser(
            name: 'Administrator',
            email: 'admin.local@example.com',
            role: UserRole::Admin,
        );

        $petugas = $this->createUser(
            name: 'Petugas Default',
            email: 'petugas.local@example.com',
            role: UserRole::Petugas,
        );

        $games = $this->createGames();
        $event = $this->createEvent($games['Valorant'], $admin);
        $this->createAttendeesAndTickets($event, $petugas);
    }

    private function createUser(string $name, string $email, UserRole $role): User
    {
        return User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make('password123'),
                'role' => $role,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }

    /**
     * @return array<string, Game>
     */
    private function createGames(): array
    {
        $gameData = [
            [
                'name' => 'Valorant',
                'description' => 'VALORANT adalah tactical shooter 5v5 dari Riot Games yang menggabungkan kemampuan agen, pengelolaan ekonomi, dan strategi presisi dalam tournament kompetitif.',
            ],
            [
                'name' => 'Mobile Legends',
                'description' => 'Mobile Legends: Bang Bang adalah MOBA 5v5 untuk perangkat mobile dengan tiga lane, objektif global, dan format bracket kompetitif.',
            ],
            [
                'name' => 'PUBG',
                'description' => 'PUBG Mobile adalah battle royale dengan format squad battle royale yang menguji survival, positioning, pengelolaan loot, dan kerja tim.',
            ],
            [
                'name' => 'CS:GO',
                'description' => 'Counter-Strike: Global Offensive adalah tactical shooter 5v5 yang menguji aim, manajemen ekonomi, penggunaan utilitas, dan komunikasi tim.',
            ],
        ];

        $games = [];

        foreach ($gameData as $data) {
            $games[$data['name']] = Game::query()->updateOrCreate(
                ['name' => $data['name']],
                [
                    'slug' => Str::slug($data['name']),
                    'description' => $data['description'],
                    'is_active' => true,
                ],
            );
        }

        return $games;
    }

    private function createEvent(Game $game, User $creator): Event
    {
        $now = now();
        $startsAt = $now->copy()->addDays(7)->setTime(10, 0);
        $endsAt = $now->copy()->addDays(8)->setTime(18, 0);
        $registrationDeadline = $now->copy()->addDays(5)->setTime(23, 59);

        return Event::query()->updateOrCreate(
            [
                'game_id' => $game->id,
                'name' => 'Valorant Night Cup 2026',
            ],
            [
                'description' => 'Turnamen Valorant contoh untuk pengujian alur pendaftaran, tiket, dan check-in.',
                'venue' => 'Game Expo Arena, Jakarta',
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'registration_deadline' => $registrationDeadline,
                'capacity' => 100,
                'status' => EventStatus::Published,
                'created_by' => $creator->id,
            ],
        );
    }

    private function createAttendeesAndTickets(Event $event, User $creator): void
    {
        $attendeeData = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone' => '+6281234567890',
                'gamer_tag' => 'BudiFPS',
                'source' => AttendeeSource::Manual,
            ],
            [
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@example.com',
                'phone' => '+6282234567891',
                'gamer_tag' => 'SitiOne',
                'source' => AttendeeSource::Import,
            ],
            [
                'name' => 'Rizky Pratama',
                'email' => 'rizky.pratama@example.com',
                'phone' => '+6283234567892',
                'gamer_tag' => 'RZKY',
                'source' => AttendeeSource::Manual,
            ],
            [
                'name' => 'Putri Amelia',
                'email' => 'putri.amelia@example.com',
                'phone' => '+6284234567893',
                'gamer_tag' => 'PutriA',
                'source' => AttendeeSource::Import,
            ],
            [
                'name' => 'Dimas Pratama',
                'email' => 'dimas.pratama@example.com',
                'phone' => '+6285234567894',
                'gamer_tag' => 'D1MAS',
                'source' => AttendeeSource::Manual,
            ],
        ];

        foreach ($attendeeData as $data) {
            $attendee = Attendee::query()->updateOrCreate(
                [
                    'event_id' => $event->id,
                    'email' => $data['email'],
                ],
                [
                    'event_id' => $event->id,
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'gamer_tag' => $data['gamer_tag'],
                    'source' => $data['source'],
                    'created_by' => $creator->id,
                ],
            );

            $token = hash('sha256', 'valorant-night-cup-2026|'.$data['email']);

            Ticket::query()->updateOrCreate(
                ['attendee_id' => $attendee->id],
                [
                    'event_id' => $event->id,
                    'token' => $token,
                    'status' => TicketStatus::Active,
                    'issued_at' => now(),
                    'checked_in_at' => null,
                    'revoked_at' => null,
                    'revoked_by' => null,
                ],
            );
        }
    }
}
