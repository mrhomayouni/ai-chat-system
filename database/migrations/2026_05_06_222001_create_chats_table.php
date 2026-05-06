<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title')->nullable();
            $table->enum('subscription_type', ['economy', 'pro']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['user_id', 'subscription_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
