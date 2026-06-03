<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('correction_request_breaks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stamp_correction_request_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->time('break_start');
            $table->time('break_end')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('correction_request_breaks');
    }
};
