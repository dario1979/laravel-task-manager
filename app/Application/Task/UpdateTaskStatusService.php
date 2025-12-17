<?php

namespace App\Application\Task;

use App\Domain\Task\TaskRepository;
use App\Domain\Task\TaskStatus;

class UpdateTaskStatusService
{
    public function __construct(
        private TaskRepository $repository
    ) {}

    public function execute(int $taskId, TaskStatus $status): void
    {
        $this->repository->updateStatus(
            $taskId,
            $status->value
        );
    }
}
