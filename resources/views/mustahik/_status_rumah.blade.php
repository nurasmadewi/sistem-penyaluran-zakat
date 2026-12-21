<fieldset class="field likert">
    <legend>Status rumah</legend>
    <div class="pilih tiga">
        @foreach(\App\Models\Mustahik::STATUS_RUMAH as $v => $l)
            <label><input type="radio" name="status_rumah" value="{{ $v }}" @checked(old('status_rumah', $mustahik->status_rumah) === $v)><span><b>{{ $l }}</b></span></label>
        @endforeach
    </div>
</fieldset>
