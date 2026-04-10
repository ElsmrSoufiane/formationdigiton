<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Ajouter;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', function () {
    return view('login');
});

Route::post('/logout', function () {
    Auth::guard('admin')->logout();
    return redirect('/');
})->name('logout');

Route::get('/ajouter', function () {
    return view('ajouter');
})->middleware('admin');

Route::get('/modifier/{eleveId}', function ($eleveId) {
    return view('modifier', ['eleveId' => $eleveId]);
})->middleware('admin');

Route::get('/supprimer/{eleveId}', function ($eleveId) {
    return view('supprimer', ['eleveId' => $eleveId]);
})->middleware('admin');

Route::get('/absences/{eleveId}', function ($eleveId) {
    return view('absences', ['eleveId' => $eleveId]);
});

Route::get('/absences/{eleveId}/ajouter', function ($eleveId) {
    return view('ajouter-absence', ['eleveId' => $eleveId]);
})->middleware('admin');

Route::get('/notifier/{eleveId}', function ($eleveId) {
    return view('notifier', ['eleveId' => $eleveId]);
})->middleware('admin');

Route::get('/actions', function () {
    return view('actions');
})->middleware('admin');