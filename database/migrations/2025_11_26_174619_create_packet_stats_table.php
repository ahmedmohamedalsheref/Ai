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
        Schema::create('packet_stats', function (Blueprint $table) {
            $table->foreignId('flow_id')->primary()->constrained('flows')->onDelete('cascade');
            $table->float('min_packet_length')->nullable();
            $table->float('max_packet_length')->nullable();
            $table->float('packet_length_mean')->nullable();
            $table->float('packet_length_std')->nullable();
            $table->float('packet_length_variance')->nullable();
            $table->float('down_up_ratio')->nullable();
            $table->float('average_packet_size')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packet_stats');
    }
};