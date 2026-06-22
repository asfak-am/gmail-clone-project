<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mails', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('receiver_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->enum('status', ['sent', 'draft', 'trash'])->default('sent');
            $table->boolean('is_read')->default(false);

            // performance optimization: index on receiver_id and status
            $table->index(['receiver_id', 'sender_id', 'status']);
            $table->index(['receiver_id', 'status']);
            $table->index(['sender_id', 'status']);
            $table->index('is_read');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mails');
    }
};
