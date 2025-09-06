<?php

use App\Models\Testing;
use App\Models\Testing2;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        Auth::login(User::first());
    }
    Testing2::query()
        ->with('testing')
        ->first();
    dump(User::first()->tag);
});

Route::get('/2', function () {
    if (! Auth::check()) {
        Auth::login(User::first());
    }
    Testing::first();
    dump(User::first()->tag);
});
