@php
    $pilihan = \App\Models\Mustahik::TUJUAN_UANG;
    $terpilih = old('nama_bank', $mustahik?->nama_bank);
    // nama bank lama yang diketik bebas tetap bisa dipilih
    if ($terpilih && ! in_array($terpilih, array_merge(...array_values($pilihan)))) {
        $pilihan['Lainnya'] = [$terpilih];
    }
@endphp
<div class="form-grid terima">
    <div class="field wide">
        <label for="nama_bank">Cara menerima uang</label>
        <select id="nama_bank" name="nama_bank">
            <option value="">Tunai, diserahkan langsung</option>
            @foreach($pilihan as $jenis => $daftar)
                <optgroup label="{{ $jenis }}">
                    @foreach($daftar as $nama)
                        <option value="{{ $nama }}" @selected($terpilih === $nama)>{{ $nama }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>
    <div class="field nomor">
        <label for="no_rekening">Nomor rekening atau nomor HP e-wallet</label>
        <input type="text" inputmode="numeric" id="no_rekening" name="no_rekening" value="{{ old('no_rekening', $mustahik?->no_rekening) }}" maxlength="30">
    </div>
    <div class="field nomor">
        <label for="atas_nama">Atas nama</label>
        <input type="text" id="atas_nama" name="atas_nama" value="{{ old('atas_nama', $mustahik?->atas_nama) }}" maxlength="150">
    </div>
</div>
