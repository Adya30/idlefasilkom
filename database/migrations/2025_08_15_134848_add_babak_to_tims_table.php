<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('tims', function (Blueprint $table) {
            $table->integer('babak')->default(1)->after('submissionid');
        });
    }

    public function down(): void
    {
        Schema::table('tims', function (Blueprint $table) {
            $table->dropColumn('babak');
        });
    }
};
