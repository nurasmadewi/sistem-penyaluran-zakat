@php $terpilih = old('penilaian_pengurus', $mustahik->penilaian_pengurus); $terpilih = ['rendah' => 2, 'sedang' => 3, 'tinggi' => 4][$terpilih] ?? $terpilih; @endphp
<fieldset class="field likert">
    <legend>Tingkat prioritas menurut pengurus (boleh kosong)</legend>
    <div class="pilih lima">
        @foreach(\App\Models\Mustahik::PRIORITAS as $n => $kata)
            <label><input type="radio" name="penilaian_pengurus" value="{{ $n }}" @checked((string) $terpilih === (string) $n)><span><b>{{ $n }}. {{ $kata }}</b></span></label>
        @endforeach
    </div>
</fieldset>
