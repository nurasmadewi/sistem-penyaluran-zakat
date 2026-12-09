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

})();
