@extends('layouts.admin.master')

@section('content')
    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-3">Dashboard Admin</h3>
                <h6 class="op-7 mb-2">Sistem Informasi Profil {{ $villageProfile->kelurahan ?? 'Kelurahan' }}</h6>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Total Penduduk</p>
                                    <h4 class="card-title">{{ number_format($demographic->jumlah_penduduk ?? 0) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-info bubble-shadow-small">
                                    <i class="fas fa-home"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Jumlah KK</p>
                                    <h4 class="card-title">{{ number_format($demographic->jumlah_kk ?? 0) }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-hospital"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Fasilitas Kesehatan</p>
                                    <h4 class="card-title">{{ $totalHealthFacilities }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-secondary bubble-shadow-small">
                                    <i class="fas fa-school"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Fasilitas Pendidikan</p>
                                    <h4 class="card-title">{{ $totalEducationFacilities }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title">Prestasi Terbaru</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="card-list py-4">
                            @forelse ($recentAchievements as $achievement)
                                <div class="item-list">
                                    <div class="avatar">
                                        <span class="avatar-title rounded-circle border border-white bg-warning">
                                            <i class="fas fa-trophy"></i>
                                        </span>
                                    </div>
                                    <div class="info-user ms-3">
                                        <div class="username">{{ $achievement->nama_lomba }}</div>
                                        <div class="status">{{ $achievement->prestasi }} - Tingkat
                                            {{ ucfirst($achievement->tingkat) }} ({{ $achievement->tahun }})</div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center">Belum ada data prestasi.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-head-row card-tools-still-right">
                            <div class="card-title">Ringkasan Keuangan</div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        @if ($latestFinance)
                            <div class="table-responsive">
                                <table class="table align-items-center mb-0">
                                    <tbody>
                                        <tr>
                                            <td>Tahun Anggaran</td>
                                            <td class="text-end fw-bold">{{ $latestFinance->tahun }}</td>
                                        </tr>
                                        <tr>
                                            <td>Penerimaan Rutin</td>
                                            <td class="text-end">Rp
                                                {{ number_format($latestFinance->penerimaan_rutin, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td>Pengeluaran Rutin</td>
                                            <td class="text-end">Rp
                                                {{ number_format($latestFinance->pengeluaran_rutin, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td>Bantuan Pemerintah</td>
                                            <td class="text-end">Rp
                                                {{ number_format($latestFinance->bantuan_pusat + $latestFinance->bantuan_provinsi + $latestFinance->bantuan_kabupaten, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="p-4 text-center">
                                <p>Belum ada data keuangan.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
