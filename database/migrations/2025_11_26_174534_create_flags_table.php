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
        Schema::create('flags', function (Blueprint $table) {
            $table->foreignId('flow_id')->primary()->constrained('flows')->onDelete('cascade');
            $table->integer('fin_flag_count')->nullable();
            $table->integer('syn_flag_count')->nullable();
            $table->integer('rst_flag_count')->nullable();
            $table->integer('psh_flag_count')->nullable();
            $table->integer('ack_flag_count')->nullable();
            $table->integer('urg_flag_count')->nullable();
            $table->integer('cwe_flag_count')->nullable();
            $table->integer('ece_flag_count')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flags');
    }
};