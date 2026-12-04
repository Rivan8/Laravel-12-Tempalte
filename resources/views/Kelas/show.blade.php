@extends('layouts.app')

@section('title', 'Detail Kelas: ' . $kelas->nama_kelas)

@section('content')
    <div class="container-fluid py-4 kelas-detail-page">
        <div class="row kelas-detail-layout">
            <!-- Main Content -->
            <div class="col-lg-8 mb-4 kelas-detail-main-column">
                <div class="card shadow-lg kelas-detail-main-card">
                    <div class="card-header p-0 mx-3 mt-3 position-relative z-index-1 kelas-detail-cover">
                        <a href="javascript:;" class="d-block">
                            @if($kelas->gambar)
                                <img src="{{ asset($kelas->gambar) }}" class="img-fluid border-radius-lg shadow">
                            @else
                                <div class="w-100 bg-gradient-dark border-radius-lg d-flex align-items-center justify-content-center"
                                    style="height: 350px;">
                                    <i class="fas fa-chalkboard-teacher text-white opacity-4" style="font-size: 5rem;"></i>
                                </div>
                            @endif
                        </a>
                    </div>
                    <div class="card-body pt-4 kelas-detail-content">
                        <span
                            class="text-gradient text-primary text-uppercase text-xs font-weight-bold my-2">{{ $kelas->kategori }}</span>
                        <h3 class="font-weight-bolder mb-3">{{ $kelas->nama_kelas }}</h3>
                        <p class="text-secondary mb-4">
                            {{ $kelas->deskripsi }}
                        </p>

                        <h5 class="mt-5 mb-3">Apa yang akan Anda pelajari?</h5>
                        <ul class="list-group mb-4">
                            <li class="list-group-item border-0 ps-0 text-sm"><i class="fas fa-check text-success me-2"></i>
                                Pengenalan dasar yang komprehensif.</li>
                            <li class="list-group-item border-0 ps-0 text-sm"><i class="fas fa-check text-success me-2"></i>
                                Fondasi kerohanian yang mengakar.</li>
                            <li class="list-group-item border-0 ps-0 text-sm"><i class="fas fa-check text-success me-2"></i>
                                Langkah-langkah praktikal kehidupan rohani.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Sidebar Detail -->
            <div class="col-lg-4 kelas-detail-action-column">
                <div class="card shadow-sm sticky-top kelas-detail-action-card" style="top: 20px;">
                    <div class="card-body p-4 text-center">
                        <h5 class="mb-3">Mulai Perjalanan Anda Sekarang Juga</h5>
                        <p class="text-sm text-secondary mb-4">Daftarkan diri Anda pada kelas ini untuk mengakses seluruh
                            materi video dan bahan ajarnya.</p>

                        @if(session('success'))
                            <div class="alert alert-success text-white text-sm" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger text-white text-sm" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if(isset($belumBuka) && $belumBuka)
                            <div class="alert alert-warning text-white text-sm font-weight-bold" role="alert">
                                <i class="fas fa-calendar-alt me-2"></i> Kelas belum dibuka. Akan tersedia pada <strong>{{ $tanggalBuka }}</strong>.
                            </div>
                        @endif

                        @if(!$status)
                            <form action="{{ route('kelas.request', $kelas->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn bg-gradient-primary btn-lg w-100 mb-0 shadow-lg {{ isset($belumBuka) && $belumBuka ? 'disabled' : '' }}" {{ isset($belumBuka) && $belumBuka ? 'disabled' : '' }}>
                                    <i class="fas fa-paper-plane me-2"></i> {{ isset($belumBuka) && $belumBuka ? 'Pendaftaran Belum Buka' : 'Request Kelas Ini' }}
                                </button>
                            </form>
                        @elseif($status === 'requested')
                            <div class="alert alert-info text-white font-weight-bold" role="alert">
                                <i class="fas fa-clock me-2"></i> Menunggu Persetujuan Admin
                            </div>
                            <button class="btn btn-outline-secondary w-100 disabled mb-0">Request Terkirim</button>
                        @elseif($status === 'rejected')
                            <div class="alert text-sm mb-3" role="alert" style="background: linear-gradient(310deg, #ea0606 0%, #ff667c 100%); border: none;">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-times-circle text-white me-2" style="font-size: 1.2rem;"></i>
                                    <strong class="text-white">Pengajuan Ditolak</strong>
                                </div>
                                <p class="text-white mb-0 opacity-8" style="font-size: 0.8rem;">Pengajuan Anda untuk kelas ini telah ditolak oleh Admin.</p>
                            </div>
                            @if(isset($rejectionReason) && $rejectionReason)
                            <div class="card border mb-3" style="border-color: #ea0606 !important; border-left: 4px solid #ea0606 !important;">
                                <div class="card-body py-3 px-3">
                                    <p class="text-xs text-uppercase font-weight-bold text-danger mb-1">
                                        <i class="fas fa-comment-alt me-1"></i> Alasan Penolakan
                                    </p>
                                    <p class="text-sm text-dark mb-0">{{ $rejectionReason }}</p>
                                </div>
                            </div>
                            @endif
                            <form action="{{ route('kelas.request', $kelas->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn bg-gradient-primary btn-lg w-100 mb-0 shadow-lg">
                                    <i class="fas fa-redo me-2"></i> Ajukan Ulang
                                </button>
                            </form>
                        @elseif($status === 'in_progress' || $status === 'completed')
                            <div class="alert alert-success text-white font-weight-bold" role="alert">
                                <i class="fas fa-check-circle me-2"></i> Anda Sudah Terdaftar
                            </div>

                            @if(isset($belumBuka) && $belumBuka)
                                <button class="btn bg-gradient-secondary btn-lg w-100 mb-0 shadow disabled">
                                    <i class="fas fa-lock me-2"></i> Belum Bisa Diakses
                                </button>
                            @else
                                <a href="{{ route('kelas.belajar', $kelas->id) }}"
                                    class="btn bg-gradient-info btn-lg w-100 mb-0 shadow">
                                    <i class="fas fa-play me-2"></i> Lanjutkan Belajar
                                </a>
                            @endif
                        @endif



                        {{-- ── MATERI PENDUKUNG (PINDAH KE DALAM KARTU) ── --}}
                        @php
                            $materiFields = ['handbook', 'tools', 'slide'];
                            for($i=4; $i<=12; $i++) { $materiFields[] = 'file_'.$i; }

                            $materiToDisplay = [];
                            foreach($materiFields as $index => $mField) {
                                if($kelas->$mField) {
                                    $defaultName = 'Download File ' . ($index + 1);

                                    $materiToDisplay[] = [
                                        'url' => asset($kelas->$mField),
                                        'name' => $kelas->{$mField.'_name'} ?: $defaultName,
                                    ];
                                }
                            }
                        @endphp

                        @if(count($materiToDisplay) > 0)
                            <div class="mt-4 pt-3 border-top text-start">
                                <h6 class="text-sm font-weight-bold mb-3">
                                    <i class="fas fa-file-download text-primary me-2"></i>Materi Pendukung
                                </h6>

                                @foreach($materiToDisplay as $md)
                                    <a href="{{ $md['url'] }}" class="btn btn-outline-primary btn-sm w-100 mb-2"
                                        download>
                                        <i class="fas fa-download me-2"></i> {{ $md['name'] }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="card-footer bg-transparent border-top text-center pt-3 pb-3">
                        <a href="{{ route('kelas.index') }}" class="text-sm text-primary font-weight-bold">
                            <i class="fas fa-arrow-left me-1"></i> Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
