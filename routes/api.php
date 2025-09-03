<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\CadreController;
use App\Http\Controllers\Api\RankController;
use App\Http\Controllers\Api\StaffDocumentController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\ExcelImportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Staff Management Routes
Route::apiResource('staff', StaffController::class);
Route::get('staff/{staff}/profile-pdf', [StaffController::class, 'generateProfilePDF']);
Route::get('staff-statistics', [StaffController::class, 'statistics']);

// Department Management Routes
Route::apiResource('departments', DepartmentController::class);

// Cadre Management Routes
Route::apiResource('cadres', CadreController::class);

// Rank Management Routes
Route::apiResource('ranks', RankController::class);

// Staff Documents Routes
Route::prefix('staff/{staff}/documents')->group(function () {
    Route::get('/', [StaffDocumentController::class, 'index']);
    Route::post('/', [StaffDocumentController::class, 'store']);
    Route::get('/{document}', [StaffDocumentController::class, 'show']);
    Route::put('/{document}', [StaffDocumentController::class, 'update']);
    Route::delete('/{document}', [StaffDocumentController::class, 'destroy']);
    Route::post('/{document}/verify', [StaffDocumentController::class, 'verify']);
    Route::get('/{document}/download', [StaffDocumentController::class, 'download']);
});

// Task Management Routes
Route::apiResource('tasks', TaskController::class);
Route::post('tasks/{task}/assign', [TaskController::class, 'assignUsers']);
Route::post('tasks/{task}/status', [TaskController::class, 'updateStatus']);
Route::get('tasks/statistics', [TaskController::class, 'statistics']);

// Excel Import Routes
Route::post('import/staff', [ExcelImportController::class, 'importStaff']);
Route::post('import/departments', [ExcelImportController::class, 'importDepartments']);
Route::post('import/cadres', [ExcelImportController::class, 'importCadres']);
Route::post('import/ranks', [ExcelImportController::class, 'importRanks']);

// File Upload Routes
Route::post('upload/document', [StaffDocumentController::class, 'uploadFile']);
Route::post('upload/avatar', [StaffController::class, 'uploadAvatar']);
