<div class="form-grid">
    <div class="field">
        <label for="nama_bank">Nama bank</label>
        <input type="text" id="nama_bank" name="nama_bank" value="{{ old('nama_bank', $mustahik?->nama_bank) }}" maxlength="50" placeholder="Contoh: BSI">
    </div>
    <div class="field">
        <label for="no_rekening">Nomor rekening</label>
        <input type="text" inputmode="numeric" id="no_rekening" name="no_rekening" value="{{ old('no_rekening', $mustahik?->no_rekening) }}" maxlength="30">
    </div>
    <div class="field">
        <label for="atas_nama">Atas nama</label>
        <input type="text" id="atas_nama" name="atas_nama" value="{{ old('atas_nama', $mustahik?->atas_nama) }}" maxlength="150">
    </div>
</div>
