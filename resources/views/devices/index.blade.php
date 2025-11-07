<!DOCTYPE html>
<html lang="en">
<head>
    <title>Network Monitor Demo</title>
    <style>
        /* Gaya sederhana */
        body { font-family: sans-serif; padding: 20px; }
        .up { color: green; font-weight: bold; }
        .down { color: red; font-weight: bold; }
        table { border-collapse: collapse; width: 80%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    </style>
</head>
<body>

    <h1>Network Monitoring Demo</h1>

    @if(session('success'))
        <p style="background-color: #d4edda; color: #155724; padding: 10px;">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p style="background-color: #f8d7da; color: #721c24; padding: 10px;">{{ session('error') }}</p>
    @endif

    <p>Ini adalah demo sederhana untuk memantau perangkat menggunakan SNMP.</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Perangkat</th>
                <th>IP Address</th>
                <th>Community</th>
                <th>Status</th>
                <th>Info Terakhir</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($devices as $device)
                <tr>
                    <td>{{ $device->id }}</td>
                    <td>{{ $device->name }}</td>
                    <td>{{ $device->ip_address }}</td>
                    <td>{{ $device->community }}</td>
                    <td class="{{ strtolower($device->status) }}">
                        {{ $device->status }}
                    </td>
                    <td>{{ $device->last_info }}</td>
                    <td>
                        <a href="{{ route('devices.monitor', $device->id) }}">
                            Monitor Sekarang
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada perangkat. Silakan tambahkan satu!</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>