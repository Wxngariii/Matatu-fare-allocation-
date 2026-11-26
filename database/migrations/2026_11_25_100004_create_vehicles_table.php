<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sacco_id')->constrained('saccos');
            $table->foreignId('owner_id')->constrained('owners');
            $table->string('plate_number')->unique();
            // the Pochi la Biashara number that receives this vehicle's fares
            $table->string('pochi_number')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
