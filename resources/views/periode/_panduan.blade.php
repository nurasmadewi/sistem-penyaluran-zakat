{{-- $judul, $butir = [[judul, keterangan, tanda ('' | 'selesai' | 'kini')]] --}}
<section class="pandu" aria-label="{{ $judul }}">
    <h2>{{ $judul }}</h2>
    <ol>
        @foreach($butir as $i => $b)
            <li class="{{ $b[2] ?? '' }}">
                <span class="no" aria-hidden="true">{{ ($b[2] ?? '') === 'selesai' ? '✓' : $i + 1 }}</span>
                <div><strong>{{ $b[0] }}@if(($b[2] ?? '') === 'kini') <em>Giliran Anda</em>@endif</strong><p>{{ $b[1] }}</p></div>
            </li>
        @endforeach
    </ol>
</section>
