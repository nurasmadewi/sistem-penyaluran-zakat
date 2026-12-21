        <nav class="halaman" aria-label="Halaman tabel">
            <span>{{ $daftar->firstItem() }}-{{ $daftar->lastItem() }} dari {{ $daftar->total() }} data</span>
            @if($daftar->hasPages())
                <ul>
                    <li>@if($daftar->onFirstPage())<span class="mati">Sebelumnya</span>@else<a href="{{ $daftar->previousPageUrl() }}">Sebelumnya</a>@endif</li>
                    @foreach($daftar->getUrlRange(1, $daftar->lastPage()) as $n => $url)
                        <li><a href="{{ $url }}" @if($n === $daftar->currentPage()) aria-current="page" @endif>{{ $n }}</a></li>
                    @endforeach
                    <li>@if($daftar->hasMorePages())<a href="{{ $daftar->nextPageUrl() }}">Berikutnya</a>@else<span class="mati">Berikutnya</span>@endif</li>
                </ul>
            @endif
        </nav>
