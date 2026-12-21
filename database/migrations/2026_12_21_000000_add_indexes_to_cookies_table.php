<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cookies', function (Blueprint $table) {
            $table->index('production_date');
        });
    }

    public function down(): void
    {
        Schema::table('cookies', function (Blueprint $table) {
            $table->dropIndex(['production_date']);
        });
    }
};
