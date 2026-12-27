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
        if (!Schema::hasTable('penilaian')) {
            Schema::create('penilaian', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('id_tim');
                $table->integer('babak');
                $table->integer('nilai');
                $table->timestamps();
                $table->dateTime('deleted_at')->nullable();

                $table->index('id_tim');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
