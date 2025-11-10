<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Ndum\Laravel\Snmp;

class NetworkController extends Controller
{
    public function index() // Ini akan menjadi halaman utama daftar perangkat
    {
        $devices = Device::all();
        return view('devices.index', compact('devices'));
    }

    public function dashboard() // Metode baru untuk dashboard
    {
        $devices = Device::all();
        
        $anomaliKritis = 0;
        $apAktif = 0;
        $apTotal = 0;
        $klienTerhubung = 0;
        $totalTraffic = 0; // Ini akan lebih kompleks, mungkin perlu OID traffic counter

        foreach ($devices as $device) {
            // Logika untuk menghitung metrik dari setiap perangkat
            // Untuk demo, kita bisa membuat simulasi atau mengambil data dasar
            if ($device->status == 'Down') {
                $anomaliKritis++;
            }
            if ($device->type == 'Access Point') {
                $apTotal++;
                if ($device->status == 'Up') {
                    $apAktif++;
                    // Jika Anda bisa mengambil OID untuk jumlah klien (misal: dari AP Mikrotik/Ubiquiti)
                    // $klienTerhubung += $this->getSnmpValue($device, 'OID_FOR_CLIENT_COUNT');
                    // $totalTraffic += $this->getSnmpValue($device, 'OID_FOR_TRAFFIC_BYTES');
                }
            }
            // Untuk demo, kita bisa menggunakan data dummy atau OID sederhana
            // OID sysUpTime: .1.3.6.1.2.1.1.3.0
            // OID ifInOctets (contoh interface pertama): .1.3.6.1.2.1.2.2.1.10.1
            // OID ifOutOctets (contoh interface pertama): .1.3.6.1.2.1.2.2.1.16.1
        }

        // Contoh data dummy untuk dashboard
        $dataDashboard = [
            'anomaliKritis' => $anomaliKritis,
            'apAktif' => $apAktif,
            'apTotal' => $apTotal,
            'klienTerhubung' => 458, // Placeholder
            'totalTraffic' => '45.7 Mbps', // Placeholder
            'daftarAP' => $devices->where('type', 'Access Point'), // Filter hanya AP
        ];
        
        return view('devices.dashboard', $dataDashboard); // Mengirim data ke views/devices/dashboard.blade.php
    }

    public function monitor(Device $device)
    {
        $snmp = new Snmp();
        
        try {
            $client = $snmp->newClient($device->ip_address, 2, $device->community, 2000000, 3);
            
            $hostname = $client->getValue('1.3.6.1.2.1.1.5.0');
            $uptime = $client->getValue('1.3.6.1.2.1.1.3.0');

            // Ambil traffic (contoh OID untuk interface pertama)
            // Ini akan sangat bervariasi tergantung perangkat Anda
            // Perlu OID spesifik untuk IN/OUT traffic
            // $ifInOctets = $client->getValue('1.3.6.1.2.1.2.2.1.10.1'); // In Bytes
            // $ifOutOctets = $client->getValue('1.3.6.1.2.1.2.2.1.16.1'); // Out Bytes
            // $trafficInfo = "In: " . round($ifInOctets / 1024 / 1024, 2) . " MB, Out: " . round($ifOutOctets / 1024 / 1024, 2) . " MB";
            $trafficInfo = "Traffic data placeholder"; // Untuk demo sementara

            $device->status = 'Up';
            $device->last_info = "Hostname: {$hostname}, Uptime: {$this->formatUptime($uptime)}<br>{$trafficInfo}"; // Tampilkan traffic
            $device->save();
            
            return redirect()->route('devices.index')->with('success', "Perangkat **{$device->name}** berhasil dimonitor. Status: Up");

        } catch (\Exception $e) {
            $device->status = 'Down';
            $device->last_info = "Gagal koneksi SNMP: " . $e->getMessage();
            $device->save();
            
            return redirect()->route('devices.index')->with('error', "Perangkat **{$device->name}** gagal dimonitor. Status: Down");
        }
    }

    // Fungsi helper untuk format uptime
    private function formatUptime($ticks)
    {
        $seconds = floor($ticks / 100);
        $minutes = floor($seconds / 60);
        $hours = floor($minutes / 60);
        $days = floor($hours / 24);

        $hours = $hours % 24;
        $minutes = $minutes % 60;
        $seconds = $seconds % 60;

        return sprintf('%d hari, %02d jam, %02d menit, %02d detik', $days, $hours, $minutes, $seconds);
    }
}