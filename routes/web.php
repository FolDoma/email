<?php

use App\Livewire\Main;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Mail\InfoEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get("/", Main::class)->name("main");

Route::get('/info', function () {
    $name = 'Jankovics Pista';
    $qr_code = 'Test123';
    $file_path = Storage::disk('public')->path('GólyaTábor_infók.docx');
    return new InfoEmail($name, $qr_code, $file_path);
});
