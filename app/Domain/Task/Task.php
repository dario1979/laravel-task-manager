<?php

namespace App\Domain\Task;

class Task
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $description,
        public readonly TaskStatus $status,
        public readonly int $userId
    ) {}
}
