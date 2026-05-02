<?php

namespace App\Models;

class Message
{
    public function __construct(
        public ?int $id,
        public int $sender_id,
        public ?int $receiver_id,
        public string $content,
        public bool $is_read = false,
        public ?string $created_at = null,
        public ?string $sender_name = null
    ) {}
}
