<?php

namespace App\Domain\Task;

interface TaskRepository
{
    public function save(Task $task): void;
    public function updateStatus(int $taskId, string $status): void;
    public function allByUser(int $userId): array;


}
