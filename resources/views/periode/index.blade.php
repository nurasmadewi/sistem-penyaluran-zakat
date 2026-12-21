@extends('layouts.app')
@section('title', 'Periode')
@section('content')
    @php $bendahara = auth()->user()->hasRole('bendahara'); @endphp
    <h1>{{ $bendahara ? 'Kelola periode' : 'Periode penyaluran' }}</h1>
    <p class="muted">{{ $bendahara ? 'Buat periode, isi zakat, lalu buka periode untuk menyalurkan. Pilih jenis (fitrah atau maal) dan bentuknya (beras atau uang). Jumlah boleh diisi belakangan.' : 'Periode dikelola Bendahara. Di sini hanya untuk melihat.' }}</p>
    @if($bendahara)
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
                <label for="bentuk">Bentuk zakat</label>
                <select id="bentuk" name="bentuk" data-bentuk required>
                    <option value="">Pilih bentuk</option>
                    @foreach(\App\Models\Periode::BENTUK as $k => $l)
                        <option value="{{ $k }}" @selected(old('bentuk') === $k)>{{ $l }}</option>
                    @endforeach
                </select>
        </div>
        <div>
            <label for="nama">Nama periode</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required maxlength="100" placeholder="Contoh: Ramadan 1447 H">
        </div>
        <div>
            <label for="dana_tersedia">Total zakat (<span data-satuan>kg / Rp</span>)</label>
            <input type="number" step="any" min="0" id="dana_tersedia" name="dana_tersedia" value="{{ old('dana_tersedia') }}">
        </div>
        <div>
            <label for="besaran_bantuan">Per orang (<span data-satuan>kg / Rp</span>)</label>
            <input type="number" step="any" min="0.1" id="besaran_bantuan" name="besaran_bantuan" value="{{ old('besaran_bantuan') }}">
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
                        <td><span class="badge {{ $p->jenis === 'maal' ? 'sedang' : ($p->jenis ? 'rendah' : '') }}">{{ $p->jenisLabel() }}</span><small>{{ $p->bentukLabel() }}</small></td>
                        <td class="num">{{ $p->penerima_count }} / {{ $p->kuotaPenerima() ?? '-' }}</td>
                        <td class="num">{{ $p->format($p->dana_tersedia) }}</td>
                        <td class="num">{{ $p->format($p->disalurkan ?? 0) }}</td>
                        @if($bendahara)<td class="num">{{ $p->dana_tersedia === null ? '-' : $p->format($p->dana_tersedia - ($p->disalurkan ?? 0)) }}</td>@endif
                        <td><span class="badge {{ $p->terkunci() ? '' : 'rendah' }}">{{ $p->terkunci() ? 'Dikunci' : 'Terbuka' }}</span></td>
                        <td class="aksi-col"><a class="btn secondary" href="{{ url('/periode/'.$p->id) }}">{{ $bendahara && ! $p->terkunci() ? ($p->dana_tersedia === null ? 'Isi zakat' : 'Kelola') : 'Lihat' }}</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
