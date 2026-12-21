@php $belumDinilai = ! $mustahik->terdata && ! $mustahik->skor_tempat_tinggal && ! $mustahik->skor_kesehatan; @endphp
<fieldset class="field likert">
    <legend>Status rumah</legend>
    <div class="pilih tiga">
        @foreach(\App\Models\Mustahik::STATUS_RUMAH as $v => $l)
            <label><input type="radio" name="status_rumah" value="{{ $v }}" @checked(old('status_rumah', $mustahik->status_rumah) === $v)><span><b>{{ $l }}</b></span></label>
        @endforeach
    </div>
</fieldset>
@foreach(['skor_tempat_tinggal' => 'Kondisi rumah', 'skor_kesehatan' => 'Kesehatan'] as $kolom => $judul)
    @php $pilih = old($kolom, $belumDinilai || $mustahik->$kolom === null ? null : (\App\Models\Mustahik::level($mustahik->$kolom) - 1) * 25); @endphp
    <fieldset class="field likert">
        <legend>{{ $judul }}</legend>
        <div class="pilih lima">
            @foreach(\App\Models\Mustahik::SKALA[$kolom] as $n => [$kata, $ket])
                <label><input type="radio" name="{{ $kolom }}" value="{{ ($n - 1) * 25 }}" required @checked($pilih !== null && (int) $pilih === ($n - 1) * 25)><span><b>{{ $n }}. {{ $kata }}</b><small>{{ $ket }}</small></span></label>
            @endforeach
        </div>
    </fieldset>
@endforeach
