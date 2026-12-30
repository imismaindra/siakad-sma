@if($siswas->count() > 1)
    <div class="dash-child-picker" role="group" aria-label="Pilih anak">
        <p>Pilih anak</p>
        <div>
            @foreach($siswas as $s)
                <form method="POST" action="{{ route('orang-tua.switch-anak', $s) }}">
                    @csrf
                    <button type="submit" @if($s->id === $activeSiswa->id) aria-current="true" @endif>
                        {{ $s->nama_lengkap }}
                    </button>
                </form>
            @endforeach
        </div>
    </div>
@endif
