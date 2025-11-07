@extends('adminlte::page') {{--Menggunakan layout Adminlte}}

@section('title', 'Dashboard Monitoring Jaringan')

@section('content_header')
    <h1>Dashboard Monitoring Jaringan\</h1>
    @stop

@section('content')
    <div class="row">
        {{--Card anomaliKritis--}}
        <div class="col-md-3">
            <div class="info-box bg-denger">
                <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i><i/span>
                <div class="info-box-content">
                    <span class="info-box-text">anomaliKritis</span>
                    <span class="info-box-number">{{ $anomaliKritisCount }}</span>
                    <div class="progress">
                        <div class="progress-bar" style="width: {{ $anomaliKritisCount > 0 ? '100%' : '0%' }}"></div>
                    </div>
                    <span class="progress-description">
                        Yang membutuhkan perhatian segera
                    </span>
                </div>
            </div> 
        </div>
        {{--Card AP Aktif--}}
        <div class="col-md-3">
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-wifi"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">AP Aktif</span>
                    <span class="info-box-number">{{ $activeApCount }}</span>
                    <div class="progress">
                            <div class="progress-bar" style="width: {{ $activeApCount > 0 ? '100%' : '0%' }}"></div>
                        </div>
                    <span class="progress-description">
                        Beroperasi dengan baik
                    </span>
                </div>
            </div>
        </div>
        {{--Card Klien Terhubung--}}
        <div class="col-md-3">
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-exchange-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">klien Terhubung</span>
                    <span class="info-box-number">{{ $klienTerhubung }}</span>
                    <div class="progress">
                        <div class="progress-bar" style="width: 70%"></div> {{--placeholder--}}
                    </div>
                    <span class="progress-description">
                       Klien aktif saat ini
                    </span>
                </div>
            </div>

            {{--Card Total Taffic--}}
            <div class="col-md-3">
                <div class="info-box bg-info">
                    <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Traffic</span>
                        <span class="info-box-number">{{ $totalTraffic }} MB</span>
                        <div class="progress">
                            <div class="progress-bar" style="width: 80%"></div> {{--placeholder--}}
                        </div>
                        <span class="progress-description">
                            Traffic jaringan saat ini
                        </span>
                    </div>
                </div>
                {{--Daftar Access Point (AP) dan Status--}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Access Point (AP) dan Status</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($daftarAP as $ap)
                            <div class="col-md-4">
                                <div class="info-box {{ $ap['status'] == 'Aktif' ? 'bg-success' : 'bg-danger' }}">
                                    <span class="info-box-icon"><i class="fas fa-wifi"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">{{ $ap['name'] }}</span>
                                        <span class="info-box-number">{{ $ap['status'] }}</span>
                                        <span class="progress-description">
                                            IP: {{ $ap['ip_address'] }}
                                            Info: {{ Str::limit(Strip_tags($ap-last_info), 50) }}
                                        </span>
                                        <a href="{{ route('device.monitor', $ap-id) }}" class="small-box-footer text-light">Detail <i class="fas fa-arrow-circle-right"></i>"></a>
                                    </div>
                                </div>
                            </div>
                        @empty
                        <div class="col-12">
                            <p>Belum ada Access Point (AP) yang terdaftar.</p>
                        </div>
                        @endforeach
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
    </div>