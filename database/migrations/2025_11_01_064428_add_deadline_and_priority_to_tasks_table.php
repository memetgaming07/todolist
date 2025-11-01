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
            Schema::table('tasks', function (Blueprint $table) {
                $table->date('deadline')->nullable()->after('description');
                $table->enum('priority', ['low', 'medium', 'high'])->default('medium')->after('deadline');
            });
        }

        public function down(): void
        {
            Schema::table('tasks', function (Blueprint $table) {
                $table->dropColumn(['deadline', 'priority']);
            });
        }

};
