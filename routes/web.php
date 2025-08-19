<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::prefix("/") ->name("") ->group(function() {
    Route::get("/", [UserController::class, "index"]) -> name("index");
    Route::get("/register", [UserController::class, "showRegisterForm"]) -> name("register_form");
    Route::get("/login", [UserController::class, "showLoginForm"]) -> name("login_form");
    Route::get("/verification", [UserController::class, "showVerificationForm"]) -> name("verification_form");
    Route::post("/register", [UserController::class, "RegisterProcess"]) -> name("register");
    Route::post("/login", [UserController::class, "LoginProcess"]) -> name("login");
    Route::post("/verification", [UserController::class, "verification_process"]) -> name("verification");
    Route::get("/dashboard", [UserController::class, "dashboard"]) -> name("dashboard");
    Route::get("/update", [UserController::class, "showUpdateForm"])->name("update_form");
    Route::post("/update", [UserController::class, "updateprocess"])->name("update");
    Route::get('/logout', [UserController::class, 'showLogoutButton'])->middleware("auth")->name("logout_btn");
    Route::post("/logout", [UserController::class, "logout"])->name("logout");
    Route::get("/history", [UserController::class, "history"]) -> name("history");
    Route::get("/sendcode", [UserController::class, "sendCode"]) -> name("sendcode");
    Route::get("/how", [UserController::class, "work"]) -> name("work");
    Route::get("/student_register", [UserController::class, "student_register"]) -> name("student_register");
});


