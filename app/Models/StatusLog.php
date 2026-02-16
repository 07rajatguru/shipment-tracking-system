<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Shipment;

class StatusLog extends Model
{
    protected $fillable = [
        'shipment_id',
        'status',
        'location'
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    protected static function booted()
    {
        static::created(function ($log) {
            $log->shipment->updateStatusFromLogs();
        });
    }

}
