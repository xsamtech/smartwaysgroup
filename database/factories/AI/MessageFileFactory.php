<?php

namespace Database\Factories\AI;

use App\Models\AI\Message;
use App\Models\AI\MessageFile;
use App\Models\File;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MessageFile> */
class MessageFileFactory extends Factory
{
    protected $model = MessageFile::class;

    public function definition(): array
    {
        return [
            'ai_message_id' => Message::factory(),
            'file_id' => File::factory(),
        ];
    }
}
