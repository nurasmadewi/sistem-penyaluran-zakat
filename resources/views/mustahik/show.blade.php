@extends('layouts.app')
@section('title', $mustahik->nama)
@section('content')
    <h1>{{ $mustahik->nama }}</h1>
    <div class="isian">
        <section class="bagian">
            <dl class="data">
                @foreach([
                    'Tanggal lahir' => $mustahik->tanggal_lahir ? $mustahik->tanggal_lahir->format('d/m/Y').' ('.$mustahik->tanggal_lahir->age.' tahun)' : '-',
                    'Alamat' => $mustahik->alamat ?: '-',
                    'Nomor HP' => $mustahik->hp ?: '-',
                    'Penerimaan uang' => $mustahik->rekening(),
                    'Penghasilan per bulan' => 'Rp'.number_format($mustahik->penghasilan, 0, ',', '.'),
                    'Jumlah tanggungan' => $mustahik->tanggungan.' orang',
                    'Kondisi rumah' => \App\Models\Mustahik::level($mustahik->skor_tempat_tinggal).'. '.\App\Models\Mustahik::SKALA['skor_tempat_tinggal'][\App\Models\Mustahik::level($mustahik->skor_tempat_tinggal)][0],
                    'Kesehatan' => \App\Models\Mustahik::level($mustahik->skor_kesehatan).'. '.\App\Models\Mustahik::SKALA['skor_kesehatan'][\App\Models\Mustahik::level($mustahik->skor_kesehatan)][0],
                    'Golongan' => ucfirst($mustahik->golongan),
                    'Status rumah' => \App\Models\Mustahik::STATUS_RUMAH[$mustahik->status_rumah] ?? '-',
                    'Syarat' => $mustahik->kurang() ? 'Kurang: '.implode(', ', $mustahik->kurang()) : 'Lengkap',
                    'Catatan' => $mustahik->catatan ?: '-',
                ] as $label => $isi)
                    <div><dt>{{ $label }}</dt><dd>{{ $isi }}</dd></div>
                @endforeach
            </dl>
            @if($unggahan = $mustahik->berkasAda())
                <p class="actions unggahan">
                    @foreach($unggahan as $jenis)
                        <a class="btn secondary" href="{{ url('/mustahik/'.$mustahik->id.'/berkas/'.$jenis) }}" target="_blank" rel="noopener">Lihat {{ \App\Models\Mustahik::BERKAS[$jenis] }}</a>
                    @endforeach
                </p>
            @endif
        </section>
        <p class="actions">
            <a class="btn secondary" href="{{ url('/mustahik') }}">Kembali</a>
            <a href="{{ url('/mustahik/'.$mustahik->id.'/edit') }}">Ada data yang salah? Perbaiki data</a>
        </p>
    </div>
@endsection
