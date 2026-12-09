(function () {
  // konfirmasi sebelum tindakan berisiko: <form data-confirm="Pertanyaan?">
  document.addEventListener('submit', function (e) {
    var pesan = e.target.getAttribute && e.target.getAttribute('data-confirm');
    if (pesan && !window.confirm(pesan)) { e.preventDefault(); }
  });

  // tampilkan / sembunyikan kata sandi
  document.querySelectorAll('[data-show-password]').forEach(function (cb) {
    cb.addEventListener('change', function () {
      document.querySelectorAll('input[data-password]').forEach(function (i) {
        i.type = cb.checked ? 'text' : 'password';
      });
    });
  });

  // ukuran huruf: normal / besar / terbesar (diingat di browser ini)
  var KUNCI = 'zakat-ukuran-huruf';
  var root = document.documentElement;
  function terapkan(v) {
    if (v === 'normal') { delete root.dataset.size; } else { root.dataset.size = v; }
    document.querySelectorAll('[data-size-btn]').forEach(function (b) {
      b.setAttribute('aria-pressed', String(b.getAttribute('data-size-btn') === v));
    });
  }
  var awal = 'normal';
  try { awal = localStorage.getItem(KUNCI) || 'normal'; } catch (e) {}
  terapkan(awal);
  document.querySelectorAll('[data-size-btn]').forEach(function (b) {
    b.addEventListener('click', function () {
      var v = b.getAttribute('data-size-btn');
      terapkan(v);
      try { localStorage.setItem(KUNCI, v); } catch (e) {}
    });
  });
})();
