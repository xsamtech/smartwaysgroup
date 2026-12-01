<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::table('categories')->whereNotIn('for_type', ['product', 'service'])->exists()) {
            throw new LogicException('Assign old categories to product or service before migrating.');
        }

        Schema::table('categories', function (Blueprint $table): void {
            $table->enum('for_type', ['product', 'service'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table): void {
            $table->enum('for_type', ['film_series', 'comedy', 'music', 'education', 'business', 'crafts_diy', 'sports', 'documentary', 'product', 'service'])->change();
        });
    }
};
