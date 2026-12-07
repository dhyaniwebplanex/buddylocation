<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Buddy Location Clean URLs
|--------------------------------------------------------------------------
| This app is mounted at https://buddylocation.com/admin (the public website
| is static files at the domain root). Routes below are written WITHOUT the
| "/admin" prefix: the web server's base path is added by Laravel automatically
| (url(), redirect(), route() all include it). So "/" here == /admin/ in the
| browser and "/members" == /admin/members.
*/

// /admin/ serves the admin panel (SPA handles auth check & redirects)
Route::view('/', 'admin.index');

// (The old /amenities, /gallery, /contact, /privacy-policy and /terms redirects were removed: the public
// website is now a single static page at the domain root and no longer has those /pages/*.html files.)

// Client Portal
Route::view('/login', 'client.login')->name('login');   // Client Login / Register
Route::view('/set-password', 'client.set-password');    // Password Setup (from email link)
Route::view('/dashboard', 'client.dashboard');          // Client Dashboard overview
Route::view('/dashboard/bookings', 'client.dashboard'); // Client Bookings list
Route::view('/dashboard/bookings/new', 'client.dashboard'); // Client New Booking (full page)
Route::view('/dashboard/transactions', 'client.dashboard'); // Client Transactions list
Route::view('/dashboard/profile', 'client.dashboard');  // Client Profile edit

/*
 * REMOVE LATER — Form Size Lab (design sample only)
 * Delete this whole block + admin/resources/views/admin/form-size-lab.blade.php
 * Disabled routes: /form-size-lab, /admin/form-size-lab + html redirects
 *
 * Route::view('/form-size-lab', 'admin.form-size-lab');
 * Route::view('/admin/form-size-lab', 'admin.form-size-lab');
 * Route::redirect('/form_size_lab.html', '/form-size-lab');
 * Route::redirect('/form-size-lab.html', '/form-size-lab');
 * Route::redirect('/form_size_lab', '/form-size-lab');
 */

// Admin shell + dashboard static sample (design review; not linked from prod nav)
Route::view('/admin-shell-sample', 'admin.shell-dashboard-sample');

// Admin Panel Routes (no /admin prefix — this app IS the admin)
Route::view('/enquiries', 'admin.index');               // Admin Enquiries Tab
Route::view('/enquiries/new', 'admin.index');            // Admin New Enquiry (full page)
Route::view('/enquiries/{id}/edit', 'admin.index')->where('id', '[0-9]+'); // Admin Edit Enquiry
Route::view('/enquiries/{id}/create-user', 'admin.index')->where('id', '[0-9]+'); // Create User from Enquiry
Route::view('/members', 'admin.index');                 // Admin Members Tab
Route::view('/members/new', 'admin.index');              // Admin New Member (full page)
Route::view('/members/{companyId}/team-members/new', 'admin.index')->where('companyId', '[0-9]+'); // Add Team Member
Route::view('/members/{companyId}/team-members/{memberId}/edit', 'admin.index')
    ->where(['companyId' => '[0-9]+', 'memberId' => '[0-9]+']); // Edit Team Member
Route::view('/members/{id}/edit', 'admin.index')->where('id', '[0-9]+'); // Admin Edit Member
Route::view('/testimonials', 'admin.index');            // Admin Testimonials Tab
Route::view('/bookings', 'admin.index');                // Admin Bookings Tab
Route::view('/bookings/new', 'admin.index');             // Admin New Booking (full page)
Route::view('/bookings/{id}/edit', 'admin.index')->where('id', '[0-9]+'); // Admin Edit Booking
Route::view('/transactions', 'admin.index');            // Admin Transactions Tab
Route::view('/transactions/new', 'admin.index');         // Admin New Transaction (full page)
Route::view('/transactions/{id}/edit', 'admin.index')->where('id', '[0-9]+'); // Admin Edit Transaction
Route::view('/agreements', 'admin.index');               // Admin Agreements Tab
Route::view('/agreements/template/{id}/edit', 'admin.index')->where('id', '[0-9]+'); // Edit Agreement Template (id in URL)

// Legacy deposits URLs (renamed → transactions; keep 301 for GSC / old bookmarks)
Route::redirect('/deposits', '/transactions', 301);
Route::redirect('/deposits/new', '/transactions/new', 301);
Route::get('/deposits/{id}/edit', fn ($id) => redirect('/transactions/' . $id . '/edit', 301))
    ->where('id', '[0-9]+');
Route::redirect('/dashboard/deposits', '/dashboard/transactions', 301);

// Legacy fallback: old links like admin.buddylocation.com/admin/enquiries (-> /admin/admin/enquiries after the
// subdomain redirect) land here and are forwarded to /admin/enquiries.
Route::get('/admin/{tab?}', function ($tab = null) {
    $validTabs = ['dashboard', 'enquiries', 'members', 'testimonials', 'bookings', 'transactions', 'agreements'];
    if ($tab === 'deposits') {
        return redirect('/transactions', 301);
    }
    if ($tab === 'dashboard') {
        return redirect('/');
    }
    if ($tab && in_array($tab, $validTabs)) {
        return redirect('/' . $tab);
    }
    return redirect('/');
})->where('tab', '.*');

// Storage File Download / View Route  (/admin/storage/...)
// Only files inside storage/app are served; ".." tricks cannot escape that folder.
Route::get('/storage/{path}', function ($path) {
    $root = realpath(storage_path('app'));
    $path = ltrim($path, '/');

    $fullPath = realpath(storage_path('app/public/' . $path));
    if ($fullPath === false || ! is_file($fullPath)) {
        $fullPath = realpath(storage_path('app/' . $path));
    }
    if ($root === false || $fullPath === false || ! is_file($fullPath)
        || ! str_starts_with($fullPath, $root . DIRECTORY_SEPARATOR)) {
        abort(404, 'File not found on server');
    }
    return response()->file($fullPath);
})->where('path', '.*');
