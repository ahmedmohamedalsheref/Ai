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
        Schema::create('flows', function (Blueprint $table) {
            $table->id();
            $table->integer('destination_port')->nullable();
            $table->float('flow_duration')->nullable();
            $table->integer('total_fwd_packets')->nullable();
            $table->integer('total_bwd_packets')->nullable();
            $table->float('flow_bytes_per_s')->nullable();
            $table->float('flow_packets_per_s')->nullable();
            $table->float('flow_iat_mean')->nullable();
            $table->float('flow_iat_std')->nullable();
            $table->float('flow_iat_max')->nullable();
            $table->float('flow_iat_min')->nullable();
            $table->enum('label', ['Normal', 'Attack'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flows');
    }
};