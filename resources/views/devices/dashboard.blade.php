@extends('adminlte::page')

@section('title', 'Dashboard Monitoring Jaringan')

@section('content_header')
    <h1>Dashboard Monitoring Jaringan</h1>
@stop

@section('content')
    <div class="row">
        {{-- Card Anomali Kritis --}}
        <div class="col-md-3">
            <div class="info-box bg-danger"> {{-- DANGER --}}
                <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span> {{-- Perbaiki tag penutup --}}
                <div class="info-box-content">
                    <span class="info-box-text">Anomali Kritis</span>
                    <span class="info-box-number">{{ $anomaliKritis }}</span> {{-- Menggunakan $anomaliKritis --}}
                    <div class="progress">
                        <div class="progress-bar" style="width: {{ $anomaliKritis > 0 ? '100%' : '0%' }}"></div>
                    </div>
                    <span class="progress-description">
                        Yang membutuhkan perhatian segera
                    </span>
                </div>
            </div> 
        </div>

        {{-- Card AP Aktif --}}
        <div class="col-md-3">
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-wifi"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">AP Aktif</span>
                    <span class="info-box-number">{{ $apAktif }} / {{ $apTotal }}</span> {{-- Disarankan tampilkan Total juga --}}
                    <div class="progress">
                        <div class="progress-bar" style="width: {{ $apTotal > 0 ? ($apAktif / $apTotal) * 100 : 0 }}%"></div>
                    </div>
                    <span class="progress-description">
                        Beroperasi dengan baik
                    </span>
                </div>
            </div>
        </div>

        {{-- Card Klien Terhubung --}}
        <div class="col-md-3">
            <div class="info-box bg-info"> {{-- Ubah ke info agar berbeda --}}
                <span class="info-box-icon"><i class="fas fa-users"></i></span> {{-- Ganti icon ke users (umum) --}}
                <div class="info-box-content">
                    <span class="info-box-text">Klien Terhubung</span>
                    <span class="info-box-number">{{ $klienTerhubung }}</span>
                    <div class="progress">
                        <div class="progress-bar" style="width: 70%"></div> {{-- placeholder --}}
                    </div>
                    <span class="progress-description">
                       Klien aktif saat ini
                    </span>
                </div>
            </div>
        </div>

        {{-- Card Total Traffic --}}
        <div class="col-md-3">
            <div class="info-box bg-warning"> {{-- Ubah ke warning agar berbeda --}}
                <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Traffic</span>
                    <span class="info-box-number">{{ $totalTraffic }} MB</span>
                    <div class="progress">
                        <div class="progress-bar" style="width: 80%"></div> {{-- placeholder --}}
                    </div>
                    <span class="progress-description">
                        Traffic jaringan saat ini
                    </span>
                </div>
            </div>
        </div>
    </div> {{-- Penutup ROW untuk 4 cards di atas --}}

    {{-- Daftar Access Point (AP) dan Status --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Access Point (AP) dan Status</h3>
        </div>
        <div class="card-body">
            <div class="row">
                @forelse($daftarAP as $ap)
                    <div class="col-md-3"> {{-- Menggunakan col-md-3 agar 4 per baris --}}
                        <div class="info-box {{ $ap->status == 'Up' ? 'bg-success' : 'bg-danger' }}"> {{-- Gunakan ->status dan -> untuk Collection --}}
                            <span class="info-box-icon"><i class="fas fa-wifi"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">{{ $ap->name }}</span>
                                <span class="info-box-number">{{ $ap->status }}</span>
                                <span class="progress-description">
                                    IP: {{ $ap->ip_address }}
                                    Info: {{ Str::limit(strip_tags($ap->last_info), 50) }} {{-- Koreksi strip_tags dan ->last_info --}}
                                </span>
                                <a href="{{ route('devices.monitor', $ap->id) }}" class="small-box-footer text-light">Detail <i class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p>Belum ada Access Point (AP) yang terdaftar.</p>
                    </div>
                @endforelse {{-- Ganti @endforeach menjadi @endforelse --}}
            </div>
        </div>
    </div>
@stop

@section('css')
    {{-- Add here extra stylesheet to be loaded in the tagm--}}
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    {{-- Add here extra javascript to be loaded in the tagm--}}
    <script> console.log('Hi!'); </script>
@stop