<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ops_pulses', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->unsignedInteger('open_orders')->default(0);
            $table->unsignedInteger('late')->default(0);
            $table->string('blocker');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ops_pulses');
    }
};
