<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Models\ContentItem;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;

Route::get('/', function () {
    if (! Schema::hasTable('content_items')) {
        return view('pages.home', ['sections' => collect(['profile', 'skills', 'education', 'experience', 'projects', 'services', 'training', 'communication', 'volunteer', 'hobbies', 'personal', 'address', 'declaration'])->mapWithKeys(fn ($section) => [$section => collect()]), 'settings' => collect()]);
    }
    $sections = collect(['profile', 'skills', 'education', 'experience', 'projects', 'services', 'training', 'communication', 'volunteer', 'hobbies', 'personal', 'address', 'declaration'])
        ->mapWithKeys(fn ($section) => [$section => ContentItem::visible()->forSection($section)->get()]);
    $settings = SiteSetting::pluck('value', 'key');
    return view('pages.home', compact('sections', 'settings'));
});


Route::get('/admin/login', [AdminController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/login', [AdminController::class, 'authenticate'])
    ->name('admin.authenticate');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');

Route::post('/admin/content', [AdminController::class, 'storeContent'])->name('admin.content.store');
Route::put('/admin/content/{content}', [AdminController::class, 'updateContent'])->name('admin.content.update');
Route::delete('/admin/content/{content}', [AdminController::class, 'deleteContent'])->name('admin.content.delete');
Route::post('/admin/settings', [AdminController::class, 'saveSettings'])->name('admin.settings.save');

Route::get('/admin/messages/{id}', [AdminController::class, 'showMessage'])
    ->name('admin.messages.show');

Route::delete('/admin/messages/{id}', [AdminController::class, 'deleteMessage'])
    ->name('admin.messages.delete');

Route::post('/admin/logout', [AdminController::class, 'logout'])
    ->name('admin.logout');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
