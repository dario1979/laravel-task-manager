<?php

use App\Application\Task\UpdateTaskStatusService;
use App\Domain\Task\TaskStatus;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
});


Route::get('/dashboard', [TaskController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/tasks', [TaskController::class, 'store'])
    ->middleware('auth');

Route::post('/tasks/{task}/status', function (
    int $task,
    Request $request,
    UpdateTaskStatusService $service
) {
    $service->execute($task, TaskStatus::from($request->status));
    return redirect()->back();
})->middleware('auth');



require __DIR__.'/auth.php';
