@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap">
    @vite('resources/css/dashboard.css')
@endpush

@section('content')
<div class="learning-home">
    <header class="learning-heading">
        <h1>Halo, {{ $user->nama_lengkap }}.</h1>
        <time datetime="{{ today()->toDateString() }}">{{ today()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</time>
    </header>

    <div class="learning-overview">
        <section class="learning-feature" aria-labelledby="learning-feature-title">
            <img class="learning-feature__photo" src="{{ asset('img/dashboard-study.webp') }}" alt="" fetchpriority="high">
            <div class="learning-feature__body">
                <p class="learning-feature__label"><i class="ni ni-book-bookmark" aria-hidden="true"></i>
                    {{ $featured ? 'Kelas aktif Anda' : 'Katalog kelas' }}
                </p>
                <h2 id="learning-feature-title">{{ $featured?->nama_kelas ?? 'Temukan kelas untuk pertumbuhan rohani Anda.' }}</h2>
                @if($featured?->kategori)
                    <p class="learning-feature__category">{{ $featured->kategori }}</p>
                @endif
                <a class="learning-primary" href="{{ $featured ? route('kelas.belajar', $featured->id) : route('kelas.index') }}">
                    {{ $featured ? 'Lanjutkan belajar' : 'Jelajahi kelas' }}
                    <i class="ni ni-bold-right" aria-hidden="true"></i>
                </a>
            </div>
        </section>

        <section class="learning-summary" aria-labelledby="learning-summary-title">
            <h2 id="learning-summary-title">Ringkasan belajar</h2>
            <dl>
                @foreach([['Total kelas', $classes->count(), 'books', 'total'], ['Kelas aktif', $counts->get('in_progress', 0), 'button-play', 'active'], ['Kelas selesai', $counts->get('completed', 0), 'check-bold', 'done']] as [$label, $count, $icon, $tone])
                    <div class="learning-metric">
                        <dt><span class="learning-metric__icon learning-metric__icon--{{ $tone }}"><i class="ni ni-{{ $icon }}" aria-hidden="true"></i></span>{{ $label }}</dt>
                        <dd>{{ $count }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    </div>

    @if($user->role === 'Admin')
        <x-online-accounts />
    @endif

    @if($user->role !== 'Admin' && ($counts->has('requested') || $counts->has('rejected')))
        <aside class="learning-updates" aria-label="Status pengajuan kelas">
            @foreach(['requested' => 'menunggu persetujuan admin', 'rejected' => 'ditolak'] as $state => $description)
                @if($counts->has($state))
                    <a href="{{ route('dashboard', ['status' => $state]) }}#kelas-saya">
                        <i class="ni {{ $state === 'requested' ? 'ni-time-alarm' : 'ni-bell-55' }}" aria-hidden="true"></i>
                        {{ $counts[$state] }} pengajuan kelas {{ $description }} <i class="ni ni-bold-right" aria-hidden="true"></i>
                    </a>
                @endif
            @endforeach
        </aside>
    @endif

    <section id="kelas-saya" class="learning-library" aria-labelledby="learning-library-title">
        <div class="learning-library__header">
            <h2 id="learning-library-title">Kelas saya</h2>
            @if($classes->isNotEmpty())
                <a href="{{ route('kelas.index') }}">Lihat katalog <i class="ni ni-bold-right" aria-hidden="true"></i></a>
            @endif
        </div>
        @if($classes->isEmpty())
            <div class="learning-empty">
                <i class="ni ni-book-bookmark" aria-hidden="true"></i>
                <h3>Belum ada kelas</h3>
                <p>Pilih kelas dari katalog. Progres dan status pendaftaran Anda akan muncul di sini.</p>
            </div>
        @else
            <nav class="learning-filters" aria-label="Filter status kelas">
                <a href="{{ route('dashboard') }}#kelas-saya" @if(!$filter) aria-current="page" @endif>Semua <span>{{ $classes->count() }}</span></a>
                @foreach($labels as $state => $label)
                    @if($counts->has($state))
                        <a href="{{ route('dashboard', ['status' => $state]) }}#kelas-saya" @if($filter === $state) aria-current="page" @endif>
                            {{ $label }} <span>{{ $counts[$state] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>
            <div class="learning-courses">
                @foreach($visibleClasses as $course)
                    <x-dashboard-course :course="$course" :status-label="$labels[$course->pivot->status] ?? 'Menunggu'"
                        :completed-lessons="$completedLessons->get($course->id, 0)" />
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
