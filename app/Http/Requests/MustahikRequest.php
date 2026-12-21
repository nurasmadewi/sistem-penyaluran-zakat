<?php

namespace App\Http\Requests;

use App\Models\Mustahik;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;

class MustahikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $penghasilan = $this->input('penghasilan');
        // izinkan penulisan "1.000.000"
        if (is_string($penghasilan) && preg_match('/^\d{1,3}(\.\d{3})+$/', trim($penghasilan))) {
            $this->merge(['penghasilan' => str_replace('.', '', trim($penghasilan))]);
        }
        if ($this->input('penilaian_pengurus') === '') {
            $this->merge(['penilaian_pengurus' => null]);
        }
    }

    public function validated($key = null, $default = null)
    {
        // kotak centang yang tidak dicentang tidak terkirim: simpan sebagai false
        $data = parent::validated();
        foreach (array_keys(Mustahik::SYARAT) as $kolom) {
            $data[$kolom] = $this->boolean($kolom);
        }

        $data['ada_sktm'] = $this->boolean('ada_sktm');

        return data_get($data, $key, $default);
    }

    /** Saat verifikasi hanya penilaian pengurus yang disimpan; isian warga tidak bisa diubah. */
    public function rules(): array
    {
        $aturan = $this->semuaAturan();
        $mustahik = $this->route('mustahik');
        if ($mustahik && ! $mustahik->terdata) {
            $aturan = Arr::only($aturan, ['golongan', 'status_rumah', 'skor_tempat_tinggal', 'skor_kesehatan', 'penilaian_pengurus', 'catatan']);
            $aturan['status_rumah'][0] = 'required';
        }

        return $aturan;
    }

    private function semuaAturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'tanggal_lahir' => ['nullable', 'date_format:Y-m-d', 'before:today', 'after:1900-01-01'],
            'golongan' => ['required', 'in:fakir,miskin'],
            'status_rumah' => ['nullable', 'in:'.implode(',', array_keys(Mustahik::STATUS_RUMAH))],
            'penghasilan' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'tanggungan' => ['required', 'integer', 'min:0', 'max:50'],
            'skor_tempat_tinggal' => ['required', 'integer', 'min:0', 'max:100'],
            'skor_kesehatan' => ['required', 'integer', 'min:0', 'max:100'],
            'penilaian_pengurus' => ['nullable', 'in:'.implode(',', array_keys(Mustahik::PRIORITAS))],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ] + self::kontak();
    }

    /** Dipakai juga oleh formulir pendaftaran publik. */
    public static function kontak(): array
    {
        return [
            'hp' => ['nullable', 'string', 'max:20'],
            'nama_bank' => ['nullable', 'string', 'max:50'],
            'no_rekening' => ['nullable', 'required_with:nama_bank', 'regex:/^[0-9 .-]{5,30}$/'],
            'atas_nama' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'Nama',
            'alamat' => 'Alamat',
            'tanggal_lahir' => 'Tanggal lahir',
            'golongan' => 'Golongan',
            'status_rumah' => 'Status rumah',
            'penghasilan' => 'Penghasilan',
            'tanggungan' => 'Jumlah tanggungan',
            'skor_tempat_tinggal' => 'Skor tempat tinggal',
            'skor_kesehatan' => 'Skor kondisi kesehatan',
            'penilaian_pengurus' => 'Penilaian pengurus',
            'catatan' => 'Catatan',
            'hp' => 'Nomor HP',
            'nama_bank' => 'Cara menerima uang',
            'no_rekening' => 'Nomor rekening atau e-wallet',
            'atas_nama' => 'Atas nama',
        ];
    }
}
