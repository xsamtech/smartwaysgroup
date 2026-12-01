<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'firstname')) {
            $hasLegacyName = Schema::hasColumn('users', 'name');
            Schema::table('users', function (Blueprint $table) use ($hasLegacyName): void {
                if ($hasLegacyName) {
                    $table->string('name')->nullable()->change();
                }

                $table->string('email')->nullable()->change();
                $table->text('password')->nullable()->change();
                $table->string('firstname', 255)->nullable();
                $table->string('lastname', 255)->nullable();
                $table->string('surname', 255)->nullable();
                $table->string('partner_name', 255)->nullable();
                $table->text('about_me')->nullable();
                $table->string('gender', 45)->nullable();
                $table->date('birthdate')->nullable();
                $table->string('country', 255)->nullable();
                $table->string('city', 255)->nullable();
                $table->text('address_1')->nullable();
                $table->text('address_2')->nullable();
                $table->string('p_o_box', 45)->nullable();
                $table->string('currency', 45)->default('USD');
                $table->string('phone', 45)->nullable()->unique();
                $table->dateTime('phone_verified_at')->nullable();
                $table->string('username', 255)->nullable()->unique();
                $table->text('api_token')->nullable();
                $table->text('api_key')->nullable();
                $table->text('avatar_url')->nullable();
                $table->text('cover_url')->nullable();
                $table->string('promo_code', 45)->nullable()->unique();
                $table->dateTime('promo_code_at')->nullable();
                $table->unsignedBigInteger('belongs_to')->nullable();
                $table->string('referral_code_used', 45)->nullable();
                $table->text('two_factor_secret')->nullable();
                $table->text('two_factor_recovery_codes')->nullable();
                $table->timestamp('two_factor_email_confirmed_at')->nullable();
                $table->timestamp('two_factor_phone_confirmed_at')->nullable();
                $table->boolean('tips_at_every_login')->default(1);
                $table->boolean('is_online')->default(1);
                $table->enum('status', ['created',  'activated',  'disabled',  'blocked',  'deleted'])->default('created');
                $table->timestamp('deleted_at')->nullable();
            });
        }

        if (! Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table): void {
                $table->id();
                $table->json('role_name');
                $table->json('role_description')->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->timestamps();

            });
        }

        if (! Schema::hasTable('role_user')) {
            Schema::create('role_user', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('role_id');
                $table->foreignId('user_id');
                $table->boolean('is_selected')->default(0);
                $table->timestamps();
                $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('carts')) {
            Schema::create('carts', function (Blueprint $table): void {
                $table->id();
                $table->text('payment_code')->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->foreignId('user_id');
                $table->timestamps();
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table): void {
                $table->id();
                $table->string('reference', 45)->nullable();
                $table->string('provider_reference', 45)->nullable();
                $table->text('order_number')->nullable();
                $table->decimal('amount', 12, 2)->nullable();
                $table->decimal('amount_customer', 12, 2)->nullable();
                $table->string('phone', 45)->nullable();
                $table->string('currency', 45)->nullable();
                $table->string('channel', 45)->nullable();
                $table->integer('type');
                $table->integer('status')->nullable();
                $table->foreignId('cart_id')->nullable();
                $table->foreignId('user_id')->nullable();
                $table->timestamps();
                $table->foreign('cart_id')->references('id')->on('carts')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table): void {
                $table->id();
                $table->json('category_name');
                $table->json('category_description')->nullable();
                $table->string('icon', 45)->nullable();
                $table->string('color', 45)->nullable();
                $table->enum('for_type', ['film_series',  'comedy',  'music',  'education',  'business',  'crafts_diy',  'sports',  'documentary',  'product',  'service']);
                $table->timestamp('deleted_at')->nullable();
                $table->timestamps();

            });
        }

        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table): void {
                $table->id();
                $table->json('product_name');
                $table->json('product_description')->nullable();
                $table->enum('type', ['product',  'service'])->default('product');
                $table->integer('quantity')->nullable();
                $table->decimal('price', 12, 2)->nullable();
                $table->string('currency', 45)->nullable();
                $table->boolean('is_shared')->default(0);
                $table->dateTime('price_reduction_start')->nullable();
                $table->dateTime('price_reduction_end')->nullable();
                $table->decimal('reduction_rate', 3, 2)->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->foreignId('category_id')->nullable();
                $table->foreignId('user_id')->nullable();
                $table->timestamps();
                $table->foreign('category_id')->references('id')->on('categories')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table): void {
                $table->id();
                $table->text('post_title')->nullable();
                $table->longText('post_content')->nullable();
                $table->foreignId('answered_for')->nullable();
                $table->enum('type', ['app_info',  'news',  'comment'])->default('app_info');
                $table->boolean('allow_comment')->default(0);
                $table->boolean('allow_share')->default(0);
                $table->enum('visibility', ['public',  'customers',  'team'])->default('public');
                $table->dateTime('publish_at')->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->foreignId('product_id')->nullable();
                $table->foreignId('user_id')->nullable();
                $table->timestamps();
                $table->foreign('product_id')->references('id')->on('products')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('files')) {
            Schema::create('files', function (Blueprint $table): void {
                $table->id();
                $table->string('file_name', 255)->nullable();
                $table->text('file_url');
                $table->longText('file_description')->nullable();
                $table->enum('file_type', ['video',  'photo',  'audio',  'document',  'id_card',  'ad',  'qr_code'])->default('photo');
                $table->string('mime_type', 100)->nullable();
                $table->foreignId('file_size')->nullable();
                $table->integer('width')->nullable();
                $table->integer('height')->nullable();
                $table->integer('duration')->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->foreignId('user_id')->nullable();
                $table->foreignId('post_id')->nullable();
                $table->foreignId('product_id')->nullable();
                $table->timestamps();
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('post_id')->references('id')->on('posts')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('product_id')->references('id')->on('products')->nullOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table): void {
                $table->id();
                $table->enum('type', ['post_sent',  'reaction_sent',  'product_added',  'product_accepted',  'product_rejected',  'product_ordered',  'stock_empty',  'payment_pending',  'payment_successful',  'payment_failed'])->nullable();
                $table->boolean('is_read')->default(0);
                $table->timestamp('deleted_at')->nullable();
                $table->foreignId('from_user_id')->nullable();
                $table->foreignId('to_user_id')->nullable();
                $table->foreignId('product_id')->nullable();
                $table->foreignId('post_id')->nullable();
                $table->foreignId('payment_id')->nullable();
                $table->timestamps();
                $table->foreign('from_user_id')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('to_user_id')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('product_id')->references('id')->on('products')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('post_id')->references('id')->on('posts')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('payment_id')->references('id')->on('payments')->nullOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('pricings')) {
            Schema::create('pricings', function (Blueprint $table): void {
                $table->id();
                $table->json('pricing_name');
                $table->decimal('pricing_cost', 12, 2)->nullable();
                $table->string('currency', 45)->nullable();
                $table->text('image_url')->nullable();
                $table->string('icon', 45)->nullable();
                $table->string('color', 45)->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->timestamps();

            });
        }

        if (! Schema::hasTable('pricing_descriptions')) {
            Schema::create('pricing_descriptions', function (Blueprint $table): void {
                $table->id();
                $table->json('description_title');
                $table->json('description_content')->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->foreignId('pricing_id');
                $table->timestamps();
                $table->foreign('pricing_id')->references('id')->on('pricings')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('hashtags')) {
            Schema::create('hashtags', function (Blueprint $table): void {
                $table->id();
                $table->string('keyword', 255);
                $table->timestamps();

            });
        }

        if (! Schema::hasTable('reactions')) {
            Schema::create('reactions', function (Blueprint $table): void {
                $table->id();
                $table->enum('type', ['like',  'star']);
                $table->smallInteger('number_of_stars')->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->foreignId('product_id')->nullable();
                $table->foreignId('post_id')->nullable();
                $table->foreignId('user_id')->nullable();
                $table->timestamps();
                $table->foreign('product_id')->references('id')->on('products')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('post_id')->references('id')->on('posts')->nullOnDelete()->cascadeOnUpdate();
                $table->foreign('user_id')->references('id')->on('users')->nullOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('customer_orders')) {
            Schema::create('customer_orders', function (Blueprint $table): void {
                $table->id();
                $table->text('reason')->nullable();
                $table->decimal('price_at_that_time', 12, 2)->nullable();
                $table->string('currency', 45)->nullable();
                $table->integer('quantity')->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->foreignId('product_id');
                $table->foreignId('cart_id');
                $table->timestamps();
                $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreign('cart_id')->references('id')->on('carts')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('specifications')) {
            Schema::create('specifications', function (Blueprint $table): void {
                $table->id();
                $table->json('spec_content');
                $table->timestamp('deleted_at')->nullable();
                $table->foreignId('product_id');
                $table->timestamps();
                $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('hashtag_post')) {
            Schema::create('hashtag_post', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('hashtag_id');
                $table->foreignId('post_id');
                $table->timestamps();
                $table->foreign('hashtag_id')->references('id')->on('hashtags')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreign('post_id')->references('id')->on('posts')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('ai_conversations')) {
            Schema::create('ai_conversations', function (Blueprint $table): void {
                $table->id();
                $table->string('title', 255);
                $table->string('assistant', 50);
                $table->longText('system_prompt')->nullable();
                $table->timestamp('last_message_at')->nullable();
                $table->timestamp('deleted_at')->nullable();
                $table->timestamp('archived_at')->nullable();
                $table->foreignId('user_id');
                $table->timestamps();
                $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('ai_messages')) {
            Schema::create('ai_messages', function (Blueprint $table): void {
                $table->id();
                $table->enum('role', ['system',  'user',  'assistant',  'tool']);
                $table->longText('content');
                $table->string('model', 100)->nullable();
                $table->integer('prompt_tokens')->unsigned()->nullable();
                $table->integer('completion_tokens')->unsigned()->nullable();
                $table->integer('total_tokens')->unsigned()->nullable();
                $table->integer('response_time_ms')->unsigned()->nullable();
                $table->text('error_message')->nullable();
                $table->foreignId('conversation_id');
                $table->timestamps();
                $table->foreign('conversation_id')->references('id')->on('ai_conversations')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('ai_message_files')) {
            Schema::create('ai_message_files', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('ai_message_id');
                $table->foreignId('file_id');
                $table->timestamps();
                $table->foreign('ai_message_id')->references('id')->on('ai_messages')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreign('file_id')->references('id')->on('files')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('ai_tool_calls')) {
            Schema::create('ai_tool_calls', function (Blueprint $table): void {
                $table->id();
                $table->string('tool_name', 100);
                $table->json('arguments')->nullable();
                $table->json('response')->nullable();
                $table->enum('status', ['pending',  'success',  'failed']);
                $table->foreignId('ai_message_id');
                $table->timestamps();
                $table->foreign('ai_message_id')->references('id')->on('ai_messages')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }

        if (! Schema::hasTable('ai_settings')) {
            Schema::create('ai_settings', function (Blueprint $table): void {
                $table->id();
                $table->string('provider', 50);
                $table->string('model', 100);
                $table->decimal('temperature', 3, 2);
                $table->integer('max_tokens')->unsigned();
                $table->boolean('stream');
                $table->boolean('enabled');
                $table->timestamps();

            });
        }
    }

    public function down(): void
    {
        throw new LogicException('This migration can adopt existing domain tables. Restore a database backup to roll it back.');
    }
};
