<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saccos', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // daily, weekly or monthly: how often owners settle their fees
            $table->string('settlement_interval')->default('weekly');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saccos');
    }
};
