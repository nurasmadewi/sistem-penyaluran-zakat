@extends('layouts.app')
@section('title', 'Periode')
@section('content')
    @php $bendahara = auth()->user()->hasRole('bendahara'); @endphp
    <h1>{{ $bendahara ? 'Zakat masuk' : 'Periode penyaluran' }}</h1>
    <p class="muted">{{ $bendahara ? 'Isi jumlah zakat yang terkumpul dan bagian per orang pada tiap periode.' : 'Zakat fitrah (beras) dan zakat maal (uang) dibuat sebagai periode terpisah.' }}</p>
    @if(auth()->user()->hasRole('sekretaris'))
    <form method="POST" action="{{ url('/periode') }}" class="filter">
        @csrf
        <div>
            <label for="jenis">Jenis zakat</label>
            <select id="jenis" name="jenis" required>
                <option value="">Pilih jenis</option>
                @foreach(\App\Models\Periode::JENIS as $k => $l)
                    <option value="{{ $k }}" @selected(old('jenis') === $k)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="nama">Nama periode</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required maxlength="100" placeholder="Contoh: Ramadan 1447 H">
        </div>
        <button class="btn" type="submit">Buat periode</button>
    </form>
    @endif

    @if($daftar->isEmpty())
        <div class="alert warn">Belum ada periode.</div>
    @else
        <div class="table-wrap" tabindex="0">
            <table>
                <thead><tr>
                    <th class="num">No</th><th>Periode</th><th>Jenis zakat</th><th class="num">Penerima / kuota</th>
                    <th class="num">Zakat tersedia</th><th class="num">Disalurkan</th>@if($bendahara)<th class="num">Sisa</th>@endif<th>Status</th><th class="aksi-col">Tindakan</th>
                </tr></thead>
                <tbody>
                @foreach($daftar as $p)
                    <tr>
                        <td class="num">{{ $loop->iteration }}</td>
                        <td><strong>{{ $p->nama }}</strong><small>Dibuat {{ $p->created_at->format('d/m/Y') }}</small></td>
                        <td><span class="badge {{ $p->jenis === 'maal' ? 'sedang' : ($p->jenis ? 'rendah' : '') }}">{{ $p->jenisLabel() }}</span></td>
                        <td class="num">{{ $p->penerima_count }} / {{ $p->kuotaPenerima() ?? '-' }}</td>
                        <td class="num">{{ $p->format($p->dana_tersedia) }}</td>
                        <td class="num">{{ $p->format($p->disalurkan ?? 0) }}</td>
                        @if($bendahara)<td class="num">{{ $p->dana_tersedia === null ? '-' : $p->format($p->dana_tersedia - ($p->disalurkan ?? 0)) }}</td>@endif
                        <td><span class="badge {{ $p->terkunci() ? '' : 'rendah' }}">{{ $p->terkunci() ? 'Dikunci' : 'Terbuka' }}</span></td>
                        <td class="aksi-col"><a class="btn secondary" href="{{ url('/periode/'.$p->id) }}">{{ $bendahara && ! $p->terkunci() ? ($p->dana_tersedia === null ? 'Isi zakat' : 'Ubah zakat') : 'Buka' }}</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
