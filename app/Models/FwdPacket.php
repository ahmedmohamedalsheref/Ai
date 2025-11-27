<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// ============================================
// FwdPacket Model
// ============================================
class FwdPacket extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $primaryKey = 'flow_id';

    protected $fillable = [
        'flow_id',
        'fwd_packet_length_max',
        'fwd_packet_length_min',
        'fwd_packet_length_mean',
        'fwd_packet_length_std',
        'fwd_iat_total',
        'fwd_iat_mean',
        'fwd_iat_std',
        'fwd_iat_max',
        'fwd_iat_min',
        'fwd_psh_flags',
        'fwd_urg_flags',
        'fwd_header_length',
        'fwd_packets_per_s',
        'avg_fwd_segment_size',
        'fwd_avg_bytes_bulk',
        'fwd_avg_packets_bulk',
        'fwd_avg_bulk_rate',
        'subflow_fwd_packets',
        'subflow_fwd_bytes',
        'act_data_pkt_fwd',
        'min_seg_size_forward',
    ];

    public function flow(): BelongsTo
    {
        return $this->belongsTo(Flow::class, 'flow_id');
    }
}


