<?php

namespace App\Application\Task;

use App\Domain\Task\TaskRepository;

class ListUserTasksService
{
    public function __construct(
        private TaskRepository $repository
    ) {}

    public function execute(int $userId): array
    {
        return $this->repository->allByUser($userId);
    }
}
