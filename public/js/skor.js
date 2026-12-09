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
      hasil.textContent = 'Skor tempat tinggal terisi: ' + skor + ' dari 100.';
    }
    pilihan.forEach(function (s) { s.addEventListener('change', perbarui); });
  });
})(typeof window !== 'undefined' ? window : globalThis);
