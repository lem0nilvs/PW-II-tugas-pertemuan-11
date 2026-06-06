@extends('layouts.app')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">
        Dashboard Perpustakaan
    </h2>

    {{-- Statistik --}}
    <div class="row g-3">

        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0">

                <h5>Total Buku</h5>

                <h2>
                    {{ $totalBuku }}
                </h2>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0">

                <h5>Buku Tersedia</h5>

                <h2>
                    {{ $bukuTersedia }}
                </h2>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0">

                <h5>Buku Habis</h5>

                <h2>
                    {{ $bukuHabis }}
                </h2>

            </div>
        </div>

    </div>

    <div class="row g-3 mt-1">

        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0">

                <h5>Total Anggota</h5>

                <h2>
                    {{ $totalAnggota }}
                </h2>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0">

                <h5>Anggota Aktif</h5>

                <h2>
                    {{ $anggotaAktif }}
                </h2>

            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm border-0">

                <h5>Anggota Nonaktif</h5>

                <h2>
                    {{ $anggotaNonaktif }}
                </h2>

            </div>
        </div>

    </div>

    {{-- Buku & Anggota Terbaru --}}
    <div class="row mt-4 g-3">

        {{-- Buku Terbaru --}}
        <div class="col-md-6">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">
                        5 Buku Terbaru
                    </h5>

                </div>

                <div class="card-body">

                    <ul class="list-group list-group-flush">

                        @foreach($bukuTerbaru as $buku)

                            <li class="list-group-item d-flex justify-content-between align-items-center">

                                <span>
                                    {{ $buku->judul }}
                                </span>

                                @if($buku->stok > 0)

                                    <span class="badge bg-success">
                                        Tersedia
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Habis
                                    </span>

                                @endif

                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

        {{-- Anggota Terbaru --}}
        <div class="col-md-6">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-header bg-success text-white">

                    <h5 class="mb-0">
                        5 Anggota Terbaru
                    </h5>

                </div>

                <div class="card-body">

                    <ul class="list-group list-group-flush">

                        @foreach($anggotaTerbaru as $anggota)

                            <li class="list-group-item d-flex justify-content-between align-items-center">

                                <span>
                                    {{ $anggota->nama }}
                                </span>

                                @if($anggota->status == 'Aktif')

                                    <span class="badge bg-success">
                                        Aktif
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        Nonaktif
                                    </span>

                                @endif

                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    </div>

    
        {{-- Quick Links --}}
        <div class="mt-5">

            <h4 class="mb-3">
                Quick Links
            </h4>

            <div class="row g-3">

                {{-- Buku --}}
                <div class="col-md-3">

                    <a href="/buku"
                    class="text-decoration-none">

                        <div class="card text-center shadow-sm border-0 h-100">

                            <div class="card-body">

                                <i class="bi bi-book fs-1 text-primary"></i>

                                <h5 class="text-dark mt-3">
                                    Data Buku
                                </h5>

                            </div>

                        </div>

                    </a>

                </div>

        {{-- Anggota --}}
        <div class="col-md-3">

            <a href="/anggota"
               class="text-decoration-none">

                <div class="card text-center shadow-sm border-0 h-100">

                    <div class="card-body">

                        <i class="bi bi-people fs-1 text-success"></i>

                        <h5 class="text-dark mt-3">
                            Data Anggota
                        </h5>

                    </div>

                </div>

            </a>

        </div>

        {{-- Transaksi --}}
        <div class="col-md-3">

            <a href="/transaksi"
               class="text-decoration-none">

                <div class="card text-center shadow-sm border-0 h-100">

                    <div class="card-body">

                        <i class="bi bi-arrow-left-right fs-1 text-warning"></i>

                        <h5 class="text-dark mt-3">
                            Transaksi
                        </h5>

                    </div>

                </div>

            </a>

        </div>

        {{-- Dashboard --}}
        <div class="col-md-3">

            <a href="/dashboard"
               class="text-decoration-none">

                <div class="card text-center shadow-sm border-0 h-100">

                    <div class="card-body">

                        <i class="bi bi-speedometer2 fs-1 text-danger"></i>

                        <h5 class="text-dark mt-3">
                            Dashboard
                        </h5>

                    </div>

                </div>

            </a>

        </div>

    </div>

</div>
@endsection