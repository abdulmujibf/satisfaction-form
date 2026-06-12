<?php

use App\Livewire\Pages\Dashboard;
use App\Livewire\Pages\EmailLogs;
use App\Livewire\Pages\Employees;
use App\Livewire\Pages\SatisfactionPendingUsers;
use App\Livewire\Pages\Settings;
use App\Livewire\Pages\Ticket;
use App\Livewire\Pages\Users;
use App\Livewire\Pages\TicketFeedback;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
  return redirect()->route('dashboard');
});

Route::get('/feedback/{token}', TicketFeedback::class)->name('feedback');

Route::group(['middleware' => 'auth'], function () {
  Route::get('/', Dashboard::class)->name('dashboard');
  Route::get('/tickets', Ticket::class)->name('tickets');
  Route::get('/employees', Employees::class)->name('employees');
  Route::get('/users', Users::class)->name('users');
  Route::get('/satisfaction/pending-users', SatisfactionPendingUsers::class)->name('satisfaction.pending-users');
  Route::get('/settings', Settings::class)->name('settings');
  Route::get('/email-logs', EmailLogs::class)->name('email-logs');

  Route::get('logout', function () {
    Auth::logout();

    session()->invalidate();
    session()->regenerateToken();

    return redirect()->route('login');
  })->name('logout');
});

require __DIR__ . '/auth.php';
