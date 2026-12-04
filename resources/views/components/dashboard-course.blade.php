@props(['course', 'statusLabel', 'completedLessons'])

@php
    $status = $course->pivot->status;
    $progress = $course->materi_count ? min(100, round(100 * $completedLessons / $course->materi_count)) : 0;
    $url = $status === 'in_progress' ? route('kelas.belajar', $course->id) : route('kelas.show', $course->id);
@endphp

<article class="learning-course">
    <div class="learning-course__cover">
        @if($course->gambar)
            <img src="{{ asset($course->gambar) }}" alt="" loading="lazy">
        @else
            <i class="ni ni-book-bookmark learning-course__symbol" aria-hidden="true"></i>
        @endif
        <span class="learning-status learning-status--{{ $status }}">{{ $statusLabel }}</span>
    </div>
    <div class="learning-course__body">
        @if($course->kategori)<p class="learning-course__category">{{ $course->kategori }}</p>@endif
        <h3><a href="{{ $url }}">{{ $course->nama_kelas }}</a></h3>
        @if(in_array($status, ['in_progress', 'completed'], true))
            <div class="learning-course__progress">
                <div><span>Progres materi</span><strong>{{ $progress }}%</strong></div>
                <progress max="100" value="{{ $progress }}" aria-label="Progres materi {{ $course->nama_kelas }}"></progress>
            </div>
        @elseif($status === 'rejected')
            <p class="learning-course__note">{{ $course->pivot->rejection_reason ?: 'Pengajuan kelas Anda ditolak.' }}</p>
        @else
            <p class="learning-course__note">Pendaftaran menunggu persetujuan admin.</p>
        @endif
        <a class="learning-course__action" href="{{ $url }}" aria-label="{{ $status === 'in_progress' ? 'Lanjutkan belajar' : 'Lihat detail' }} — {{ $course->nama_kelas }}">
            {{ $status === 'in_progress' ? 'Lanjutkan belajar' : 'Lihat detail kelas' }} <i class="ni ni-bold-right" aria-hidden="true"></i>
        </a>
    </div>
</article>
