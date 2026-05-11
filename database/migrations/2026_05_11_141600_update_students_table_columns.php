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
        if (Schema::hasColumn('students', 'last name') && ! Schema::hasColumn('students', 'last_name')) {
            Schema::table('students', function (Blueprint $table) {
                $table->renameColumn('last name', 'last_name');
            });
        }

        if (! Schema::hasColumn('students', 'phone')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('phone')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('students', 'last_name') && ! Schema::hasColumn('students', 'last name')) {
            Schema::table('students', function (Blueprint $table) {
                $table->renameColumn('last_name', 'last name');
            });
        }
    }
};
