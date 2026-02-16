<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Shipment;
use Carbon\Carbon;

class ShipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $stat_uses = ['Pending', 'In Transit', 'Delivered'];
        $cities = ['Delhi', 'Jaipur', 'Mumbai', 'Ahmedabad', 'Pune'];

        for ($i = 1; $i <= 20; $i++) {

            $random_status = $stat_uses[array_rand($stat_uses)];

            $shipment = Shipment::create([
                'tracking_number' => 'TRK' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'sender_name' => 'Sender ' . $i,
                'sender_address' => $cities[array_rand($cities)],
                'receiver_name' => 'Receiver ' . $i,
                'receiver_address' => $cities[array_rand($cities)],
                'status' => 'Pending',
                'created_at' => Carbon::now()->subDays(rand(1, 10))
            ]);

            $shipment->statusLogs()->create([
                'status' => 'Pending',
                'location' => $shipment->sender_address,
                'created_at' => now()->subDays(3)
            ]);

            if ($random_status !== 'Pending') {
                $shipment->statusLogs()->create([
                    'status' => 'In Transit',
                    'location' => 'Transit Hub',
                    'created_at' => now()->subDays(2)
                ]);
            }

            if ($random_status === 'Delivered') {
                $shipment->statusLogs()->create([
                    'status' => 'Delivered',
                    'location' => $shipment->receiver_address,
                    'created_at' => now()->subDay()
                ]);
            }

            $shipment->updateStatusFromLogs();
        }
    }
}
