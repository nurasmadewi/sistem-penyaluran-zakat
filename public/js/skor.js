// tampilkan nominal dengan titik ribuan agar salah ketik nol mudah terlihat
document.querySelectorAll('input[data-rupiah]').forEach(function (i) {
  var keluaran = document.getElementById(i.getAttribute('data-rupiah'));
  function tulis() {
    keluaran.textContent = /^\d+$/.test(i.value) ? 'Terbaca: Rp' + Number(i.value).toLocaleString('id-ID') : '';
  }
  i.addEventListener('input', tulis);
  tulis();
});
