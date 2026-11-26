<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('held_messages', function (Blueprint $table) {
            $table->id();
            $table->text('message_text');
            // why the message was held, e.g. unreadable or unregistered Pochi number
            $table->string('reason');
            // pending, assigned or dismissed
            $table->string('review_status')->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('held_messages');
    }
};
