<?php

namespace App\Models;

class Notification
{
    public function __construct(
        public ?int $id,
        public ?int $user_id,
        public string $title,
        public string $message,
        public string $type = 'info',
        public bool $is_read = false,
        public ?string $created_at = null
    ) {}
}
