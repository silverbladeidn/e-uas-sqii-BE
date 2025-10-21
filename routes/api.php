<?php

use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\QuestionController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TeacherController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;


Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth:sanctum'])->group(function () {
    // Resources
    Route::apiResource('/questions', QuestionController::class);
    Route::apiResource('/exams', ExamController::class);
    Route::apiResource('/subjects', SubjectController::class);
    Route::apiResource('/users', UserController::class);

    // Teacher specific routes
    Route::get('/teacher/subject', [TeacherController::class, 'getTeacherSubject']); // Ubah ke singular
    Route::get('/teacher/exams', [TeacherController::class, 'getTeacherExams']);
    Route::get('/teacher/profile', [TeacherController::class, 'getProfile']);
    Route::get('/teacher/statistics', [TeacherController::class, 'getStatistics']);

    Route::get('/exams/{examId}/questions', [QuestionController::class, 'getByExam']);

    // Additional routes
    Route::get('subjects/teacher/{teacherId}', [SubjectController::class, 'getByTeacher']);
    Route::get('subjects/{id}/statistics', [SubjectController::class, 'getStatistics']);
    Route::get('users/role/teachers', [UserController::class, 'getTeachers']);
    Route::get('users/role/students', [UserController::class, 'getStudents']);
    Route::get('users/{id}/statistics', [UserController::class, 'getStatistics']);
    Route::put('users/{id}/profile', [UserController::class, 'updateProfile']);
});
