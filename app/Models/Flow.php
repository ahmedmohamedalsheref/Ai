<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Flow extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'destination_port',
        'flow_duration',
        'total_fwd_packets',
        'total_bwd_packets',
        'flow_bytes_per_s',
        'flow_packets_per_s',
        'flow_iat_mean',
        'flow_iat_std',
        'flow_iat_max',
        'flow_iat_min',
        'label',
    ];

    /**
     * Get the forward packets for this flow.
     */
    public function fwdPacket(): HasOne
    {
        return $this->hasOne(FwdPacket::class, 'flow_id');
    }

    /**
     * Get the backward packets for this flow.
     */
    public function bwdPacket(): HasOne
    {
        return $this->hasOne(BwdPacket::class, 'flow_id');
    }

    /**
     * Get the flags for this flow.
     */
    public function flags(): HasOne
    {
        return $this->hasOne(Flag::class, 'flow_id');
    }

    /**
     * Get the packet statistics for this flow.
     */
    public function packetStats(): HasOne
    {
        return $this->hasOne(PacketStat::class, 'flow_id');
    }

    /**
     * Get the active/idle times for this flow.
     */
    public function activeIdleTime(): HasOne
    {
        return $this->hasOne(ActiveIdleTime::class, 'flow_id');
    }

    /**
     * Check if this flow is an attack.
     */
    public function isAttack(): bool
    {
        return $this->label === 'Attack';
    }

    /**
     * Check if this flow is normal.
     */
    public function isNormal(): bool
    {
        return $this->label === 'Normal';
    }
}