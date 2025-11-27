<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class PacketStat extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $primaryKey = 'flow_id';

    protected $fillable = [
        'flow_id',
        'min_packet_length',
        'max_packet_length',
        'packet_length_mean',
        'packet_length_std',
        'packet_length_variance',
        'down_up_ratio',
        'average_packet_size',
    ];

    public function flow(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Flow::class, 'flow_id');
    }
}
