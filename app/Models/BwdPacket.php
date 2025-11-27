<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class BwdPacket extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $primaryKey = 'flow_id';

    protected $fillable = [
        'flow_id',
        'bwd_packet_length_max',
        'bwd_packet_length_min',
        'bwd_packet_length_mean',
        'bwd_packet_length_std',
        'bwd_iat_total',
        'bwd_iat_mean',
        'bwd_iat_std',
        'bwd_iat_max',
        'bwd_iat_min',
        'bwd_psh_flags',
        'bwd_urg_flags',
        'bwd_header_length',
        'bwd_packets_per_s',
        'avg_bwd_segment_size',
        'bwd_avg_bytes_bulk',
        'bwd_avg_packets_bulk',
        'bwd_avg_bulk_rate',
        'subflow_bwd_packets',
        'subflow_bwd_bytes',
    ];

    public function flow(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Flow::class, 'flow_id');
    }
}
