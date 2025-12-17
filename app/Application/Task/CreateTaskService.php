<?php

namespace App\Application\Task;

use App\Domain\Task\Task;
use App\Domain\Task\TaskRepository;
use App\Domain\Task\TaskStatus;

class CreateTaskService
{
    public function __construct(
        private TaskRepository $repository
    ) {}

    public function execute(string $title, ?string $description, int $userId): void
    {
        $task = new Task(
            $title,
            $description,
            TaskStatus::PENDING,
            $userId
        );

        $this->repository->save($task);
    }
}
