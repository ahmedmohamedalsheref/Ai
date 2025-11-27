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
        Schema::create('active_idle_times', function (Blueprint $table) {
            $table->foreignId('flow_id')->primary()->constrained('flows')->onDelete('cascade');
            $table->float('active_mean')->nullable();
            $table->float('active_std')->nullable();
            $table->float('active_max')->nullable();
            $table->float('active_min')->nullable();
            $table->float('idle_mean')->nullable();
            $table->float('idle_std')->nullable();
            $table->float('idle_max')->nullable();
            $table->float('idle_min')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('active_idle_times');
    }
};