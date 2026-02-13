<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployerController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\myJobApplicationController;
use App\Http\Controllers\MyJobController;
use Illuminate\Support\Facades\Route;

Route::get("", fn() => to_route("jobs.index"));

route::resource("jobs",JobController::class)
->only(["index","show"]);


Route::get("login", fn() => to_route("auth.create"))
->name("login");
route::resource("auth",AuthController::class)
->only(["create","store"]);

Route::delete("logout", fn() => to_route("auth.destroy"))
->name('logout');
Route::delete("auth", [AuthController::class,'destroy'])
->name('auth.destroy');


Route::middleware('auth')->group(function () {

    Route::get('/job-applications/{application}/download-cv', [JobApplicationController::class, 'downloadCV'])
    ->name('job-applications.download-cv');

    route::resource('jobs.application',JobApplicationController::class)
    ->only(['create','store']);

    Route::resource('my-job-applications',myJobApplicationController::class)
    ->only(['index','destroy']);

    Route::resource('employer',EmployerController::class)
    ->only(['create','store']);

    Route::middleware('employer')->resource('my-jobs',MyJobController::class);
});
