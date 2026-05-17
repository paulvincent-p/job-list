<?php

use App\Models\Job;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/jobs', function () {
    $jobs = Job::all();
    return view('jobs', ['jobs' => $jobs]);
})->name('jobs');

Route::get('/job/{id}', function ($id) {
    $job = Job::find((int) $id);

    if (!$job) {
        abort(404);
    }

    return view('show', ['job' => $job]);
})->name('show');