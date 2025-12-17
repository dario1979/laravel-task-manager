<?php

namespace App\Http\Controllers;

use App\Application\Task\CreateTaskService;
use App\Application\Task\ListUserTasksService;
use App\Http\Requests\StoreTaskRequest;

use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{

    public function index(ListUserTasksService $service)
    {
        $tasks = collect(
            $service->execute(Auth::id())
        );

        return view('dashboard', compact('tasks'));
    }


    public function store(StoreTaskRequest $request, CreateTaskService $service)
    {
        $service->execute(
            $request->title,
            $request->description,
            Auth::id()
        );

        return redirect()->back()->with('success', 'Tarea creada');
    }
}
