// Kalkulator bantu skor tempat tinggal: jumlah (nilai pilihan x bobot / 100), dibulatkan.
(function (root) {
  function hitungSkor(pasangan) {
    var total = 0;
    pasangan.forEach(function (p) { total += p.nilai * p.bobot / 100; });
    return Math.round(total);
  }
  root.hitungSkor = hitungSkor;
  if (typeof module !== 'undefined') { module.exports = { hitungSkor: hitungSkor }; }
  if (typeof document === 'undefined') { return; }

  // arti skor langsung di bawah isian: [[batas atas, kata, warna], ...]
  document.querySelectorAll('input[data-arti]').forEach(function (i) {
    var keluaran = document.getElementById(i.getAttribute('data-arti'));
    var batas = JSON.parse(i.getAttribute('data-batas'));
    function tulis() {
      var n = Number(i.value);
      var r = i.value === '' || n < 0 ? null : batas.find(function (b) { return n <= b[0]; });
      keluaran.textContent = r ? r[1] : '';
      keluaran.className = 'arti ' + (r ? r[2] : '');
    }
    i.addEventListener('input', tulis);
    tulis();
  });

  // tampilkan nominal dengan titik ribuan agar salah ketik nol mudah terlihat
  document.querySelectorAll('input[data-rupiah]').forEach(function (i) {
    var keluaran = document.getElementById(i.getAttribute('data-rupiah'));
    function tulis() {
      keluaran.textContent = /^\d+$/.test(i.value) ? 'Terbaca: Rp' + Number(i.value).toLocaleString('id-ID') : '';
    }
    i.addEventListener('input', tulis);
    tulis();
  });

  document.querySelectorAll('[data-skor-otomatis]').forEach(function (kotak) {
    var target = document.getElementById(kotak.getAttribute('data-target'));
    var hasil = kotak.querySelector('[data-hasil]');
    var pilihan = kotak.querySelectorAll('select[data-bobot]');
    if (!target) { return; }
    function perbarui() {
      var pasangan = [];
      for (var i = 0; i < pilihan.length; i++) {
        if (pilihan[i].value === '') {
          hasil.textContent = '';
          return;
        }
        pasangan.push({ nilai: Number(pilihan[i].value), bobot: Number(pilihan[i].getAttribute('data-bobot')) });
      }
      var skor = hitungSkor(pasangan);
      target.value = skor;
      target.dispatchEvent(new Event('input'));
      hasil.textContent = 'Skor tempat tinggal terisi: ' + skor + ' dari 100.';
    }
    pilihan.forEach(function (s) { s.addEventListener('change', perbarui); });
  });
})(typeof window !== 'undefined' ? window : globalThis);
