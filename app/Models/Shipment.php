<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\StatusLog;

class Shipment extends Model
{
    protected $fillable = [
        'tracking_number',
        'sender_name',
        'sender_address',
        'receiver_name',
        'receiver_address',
        'status'
    ];

    public function statusLogs()
    {
        return $this->hasMany(StatusLog::class);
    }

    public function updateStatusFromLogs()
    {
        $latest_log = $this->statusLogs()->latest()->first();

        if ($latest_log) {
            $this->update([
                'status' => $latest_log->status
            ]);
        }
    }

}
