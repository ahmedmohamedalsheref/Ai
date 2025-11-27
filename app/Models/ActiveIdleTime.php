<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ActiveIdleTime extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $primaryKey = 'flow_id';

    protected $fillable = [
        'flow_id',
        'active_mean',
        'active_std',
        'active_max',
        'active_min',
        'idle_mean',
        'idle_std',
        'idle_max',
        'idle_min',
    ];

    public function flow(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Flow::class, 'flow_id');
    }
}
