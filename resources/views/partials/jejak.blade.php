<div class="jejak" role="img" aria-label="Tahap {{ $aktif }} dari 4: {{ config('jejakdana.tahap')[$aktif] }}">
    @foreach (config('jejakdana.tahap') as $n => $nama)
        <span class="pip {{ $n < $aktif ? 'done' : ($n === $aktif ? 'now' : '') }}" title="{{ $nama }}"></span>
    @endforeach
</div>
