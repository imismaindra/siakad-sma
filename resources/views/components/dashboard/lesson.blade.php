@props(['lesson', 'context'])

<li class="dash-lesson">
    <div class="dash-lesson-time">
        <strong>{{ \Carbon\Carbon::parse($lesson->jam_mulai)->format('H:i') }}–{{ \Carbon\Carbon::parse($lesson->jam_selesai)->format('H:i') }}</strong>
        <small>Jam ke-{{ $lesson->urutan_jam }}</small>
    </div>
    <div class="dash-lesson-subject">
        <h3>{{ $lesson->mataPelajaran->nama }}</h3>
        <p>{{ $context }} · {{ $lesson->ruangan ?? 'Ruang kelas' }}</p>
    </div>
    @if(!$slot->isEmpty())
        <div class="dash-lesson-actions">{{ $slot }}</div>
    @endif
</li>
