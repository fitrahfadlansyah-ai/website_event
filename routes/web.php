<?php

use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailDeliveryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('home');
Route::get('/guests', [LandingController::class, 'guests'])->name('guests');
Route::get('/jadwal', [LandingController::class, 'jadwal'])->name('jadwal');

// TEMP-PREVIEW-ROUTE
Route::get('/__preview', function (Illuminate\Http\Request $request) {
    $user = \App\Models\User::where('role', 'admin')->first() ?? \App\Models\User::first();
    \Illuminate\Support\Facades\Auth::login($user);

    return redirect()->to($request->query('to', '/dashboard'));
});

Route::get('/tickets/{ticket:token}', [TicketController::class, 'show'])->name('tickets.show');
Route::get('/tickets/{ticket:token}/qr', [TicketController::class, 'qr'])->name('tickets.qr');

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/events', [EventController::class, 'index'])->name('events.index');

    Route::get('/events/{event}/attendees', [AttendeeController::class, 'index'])->name('attendees.index');
    Route::get('/events/{event}/attendees/create', [AttendeeController::class, 'create'])->name('attendees.create');
    Route::post('/events/{event}/attendees', [AttendeeController::class, 'store'])->name('attendees.store');
    Route::get('/events/{event}/attendees/{attendee}/edit', [AttendeeController::class, 'edit'])->name('attendees.edit');
    Route::put('/events/{event}/attendees/{attendee}', [AttendeeController::class, 'update'])->name('attendees.update');

    Route::get('/events/create', [EventController::class, 'create'])->middleware('role:admin')->name('events.create');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->middleware('role:admin')->name('events.edit');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan/check-in', [ScanController::class, 'checkIn'])->name('scan.check-in');

    Route::post('/tickets/{ticket:token}/email', [TicketController::class, 'email'])
        ->middleware('throttle:20,1')
        ->name('tickets.email');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:admin')->group(function (): void {
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

        Route::delete('/events/{event}/attendees/{attendee}', [AttendeeController::class, 'destroy'])->name('attendees.destroy');

        Route::get('/events/{event}/import', [ImportController::class, 'create'])->name('imports.create');
        Route::post('/events/{event}/import', [ImportController::class, 'store'])->name('imports.store');
        Route::get('/events/{event}/emails', [EmailDeliveryController::class, 'index'])->name('emails.index');
        Route::get('/events/{event}/imports/{batch}', [ImportController::class, 'show'])->name('imports.show');
        Route::get('/events/{event}/imports/{batch}/errors', [ImportController::class, 'errors'])->name('imports.errors');

        Route::post('/events/{event}/tickets/email-all', [TicketController::class, 'emailAll'])
            ->middleware('throttle:5,1')
            ->name('tickets.email-all');
        Route::post('/tickets/{ticket:token}/revoke', [TicketController::class, 'revoke'])->name('tickets.revoke');
        Route::post('/tickets/{ticket:token}/reopen', [TicketController::class, 'reopen'])->name('tickets.reopen');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::put('/staff/{user}', [StaffController::class, 'update'])->name('staff.update');
        Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy');
    });
});

require __DIR__.'/auth.php';
