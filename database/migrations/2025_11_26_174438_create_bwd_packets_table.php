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
        Schema::create('bwd_packets', function (Blueprint $table) {
            $table->foreignId('flow_id')->primary()->constrained('flows')->onDelete('cascade');
            $table->float('bwd_packet_length_max')->nullable();
            $table->float('bwd_packet_length_min')->nullable();
            $table->float('bwd_packet_length_mean')->nullable();
            $table->float('bwd_packet_length_std')->nullable();
            $table->float('bwd_iat_total')->nullable();
            $table->float('bwd_iat_mean')->nullable();
            $table->float('bwd_iat_std')->nullable();
            $table->float('bwd_iat_max')->nullable();
            $table->float('bwd_iat_min')->nullable();
            $table->integer('bwd_psh_flags')->nullable();
            $table->integer('bwd_urg_flags')->nullable();
            $table->float('bwd_header_length')->nullable();
            $table->float('bwd_packets_per_s')->nullable();
            $table->float('avg_bwd_segment_size')->nullable();
            $table->float('bwd_avg_bytes_bulk')->nullable();
            $table->float('bwd_avg_packets_bulk')->nullable();
            $table->float('bwd_avg_bulk_rate')->nullable();
            $table->integer('subflow_bwd_packets')->nullable();
            $table->float('subflow_bwd_bytes')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bwd_packets');
    }
};