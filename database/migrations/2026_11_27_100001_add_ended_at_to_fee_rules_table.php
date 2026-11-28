<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fee_rules', function (Blueprint $table) {
            // set when the administrator ends a rule; an ended rule is never used again
            $table->timestamp('ended_at')->nullable()->after('effective_to');
        });
    }

    public function down(): void
    {
        Schema::table('fee_rules', function (Blueprint $table) {
            $table->dropColumn('ended_at');
        });
    }
};
