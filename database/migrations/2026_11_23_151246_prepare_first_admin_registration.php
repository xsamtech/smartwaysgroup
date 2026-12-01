<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('password_resets')) {
            Schema::create('password_resets', function (Blueprint $table): void {
                $table->id();
                $table->string('email')->nullable()->index();
                $table->string('phone', 45)->nullable();
                $table->string('token', 45)->nullable();
                $table->text('former_password')->nullable();
                $table->timestamp('created_at')->useCurrent();
                $table->timestamp('updated_at')->useCurrent();
            });
        }

    }

    public function down(): void
    {
        throw new LogicException('This migration can adopt the existing password_resets table.');
    }
};
