<?php

namespace App\Infrastructure\Persistence;

use App\Domain\Task\Task;
use App\Domain\Task\TaskRepository;
use App\Models\Task as TaskModel;

class EloquentTaskRepository implements TaskRepository
{
    public function save(Task $task): void
    {
        TaskModel::create([
            'title' => $task->title,
            'description' => $task->description,
            'status' => $task->status->value,
            'user_id' => $task->userId,
        ]);
    }

    public function updateStatus(int $taskId, string $status): void
    {
        TaskModel::where('id', $taskId)->update([
            'status' => $status
        ]);
    }

    public function allByUser(int $userId): array
    {
        return TaskModel::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get()
            ->all();
    }
}
