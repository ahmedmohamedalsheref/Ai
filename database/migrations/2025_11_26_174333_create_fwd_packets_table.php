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
        Schema::create('fwd_packets', function (Blueprint $table) {
            $table->foreignId('flow_id')->primary()->constrained('flows')->onDelete('cascade');
            $table->float('fwd_packet_length_max')->nullable();
            $table->float('fwd_packet_length_min')->nullable();
            $table->float('fwd_packet_length_mean')->nullable();
            $table->float('fwd_packet_length_std')->nullable();
            $table->float('fwd_iat_total')->nullable();
            $table->float('fwd_iat_mean')->nullable();
            $table->float('fwd_iat_std')->nullable();
            $table->float('fwd_iat_max')->nullable();
            $table->float('fwd_iat_min')->nullable();
            $table->integer('fwd_psh_flags')->nullable();
            $table->integer('fwd_urg_flags')->nullable();
            $table->float('fwd_header_length')->nullable();
            $table->float('fwd_packets_per_s')->nullable();
            $table->float('avg_fwd_segment_size')->nullable();
            $table->float('fwd_avg_bytes_bulk')->nullable();
            $table->float('fwd_avg_packets_bulk')->nullable();
            $table->float('fwd_avg_bulk_rate')->nullable();
            $table->integer('subflow_fwd_packets')->nullable();
            $table->float('subflow_fwd_bytes')->nullable();
            $table->integer('act_data_pkt_fwd')->nullable();
            $table->integer('min_seg_size_forward')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fwd_packets');
    }
};