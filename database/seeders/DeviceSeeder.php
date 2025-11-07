<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Device;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Device::create([
            'name' => 'AP-MikroTik-01',
            'ip_address' => '192.168.1.1',
            'community' => 'public',
            'type' => 'Access Point',
            'status' => 'Up',
            'last_info' => 'null',
        ]);

        Device::create([
            'name' => 'Router-Cisco-01',
            'ip_address' => '192.168.1.2',
            'community' => 'public',
            'type' => 'Access Point',
            'status' => 'unknown',
            'last_info' => 'null',
        ]);

        Device::create([
            'name' => 'Switch-HP-01',
            'ip_address' => '192.168.1.3',
            'community' => 'public',
            'type' => 'Access Point',
            'status' => 'Down',
            'last_info' => 'null',
        ]);

        Device::create([
            'name' => 'AP-Ubiquiti-01',
            'ip_address' => '192.168.1.4',
            'community' => 'public',
            'type' => 'Access Point',
            'status' => 'Up',
            'last_info' => 'null',
        ]);

        //contoh router
        Device::create([
            'name' => 'Router utama',
            'ip_address' => '192.168.88.1',
            'community' => 'public',
            'type' => 'Router',
            'status' => 'Unknown',
            'last_info' => 'null',
        ]);
    }
}
