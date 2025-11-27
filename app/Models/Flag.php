<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Flag extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $primaryKey = 'flow_id';

    protected $fillable = [
        'flow_id',
        'fin_flag_count',
        'syn_flag_count',
        'rst_flag_count',
        'psh_flag_count',
        'ack_flag_count',
        'urg_flag_count',
        'cwe_flag_count',
        'ece_flag_count',
    ];

    public function flow(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Flow::class, 'flow_id');
    }
}
