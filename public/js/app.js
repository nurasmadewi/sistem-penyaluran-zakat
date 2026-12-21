(function () {
  // konfirmasi sebelum tindakan berisiko: <form data-confirm="Pertanyaan?">
  document.addEventListener('submit', function (e) {
    var pesan = e.target.getAttribute && e.target.getAttribute('data-confirm');
    if (pesan && !window.confirm(pesan)) { e.preventDefault(); }
  });

  // pilihan yang langsung diterapkan: <select data-kirim>
  document.addEventListener('change', function (e) {
    if (e.target.hasAttribute && e.target.hasAttribute('data-kirim')) { e.target.form.submit(); }
  });

  // centang semua baris pada tabel: <input type="checkbox" data-semua>
  document.addEventListener('change', function (e) {
    if (!e.target.hasAttribute || !e.target.hasAttribute('data-semua')) { return; }
    e.target.closest('table').querySelectorAll('tbody input[type=checkbox]').forEach(function (c) { c.checked = e.target.checked; });
  });

  // tombol tetapkan hidup hanya bila ada baris yang dicentang (dijalankan setelah "centang semua")
  document.addEventListener('change', function () {
    var tombol = document.getElementById('tetapkan-massal');
    if (tombol) { tombol.disabled = !document.querySelector('input[form="massal"]:checked'); }
  });

  // satuan mengikuti bentuk zakat: <select data-bentuk> dan <span data-satuan> dalam satu form
  function satuan(sel) {
    var teks = { beras: 'kg', uang: 'Rp' }[sel.value] || 'kg / Rp';
    sel.form.querySelectorAll('[data-satuan]').forEach(function (el) { el.textContent = teks; });
  }
  document.querySelectorAll('select[data-bentuk]').forEach(satuan);
  document.addEventListener('change', function (e) {
    if (e.target.hasAttribute && e.target.hasAttribute('data-bentuk')) { satuan(e.target); }
  });

  // tampilkan / sembunyikan kata sandi (checkbox & tombol ikon mata)
  document.querySelectorAll('[data-show-password]').forEach(function (cb) {
    cb.addEventListener('change', function () {
      document.querySelectorAll('input[data-password]').forEach(function (i) {
        i.type = cb.checked ? 'text' : 'password';
      });
    });
  });

  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = btn.parentElement && btn.parentElement.querySelector('input');
      if (!input) { return; }
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
  });

  // validasi real-time & smart button state di halaman login
  var loginForm = document.querySelector('[data-login-form]');
  if (loginForm) {
    var emailInput = loginForm.querySelector('#email');
    var pwInput = loginForm.querySelector('#password');
    var submitBtn = loginForm.querySelector('[data-login-submit]');

    function setErr(field, msg) {
      var wrap = field.closest('.auth-field');
      var errEl = wrap && wrap.querySelector('[data-error-for="' + field.name + '"]');
      if (wrap) { wrap.classList.toggle('has-error', Boolean(msg)); }
      if (errEl) { errEl.textContent = msg || ''; errEl.hidden = !msg; }
    }

    function updateState() {
      var emailOk = !emailInput || (emailInput.tagName === 'SELECT' ? emailInput.value !== '' : /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim()));
      var pwOk = pwInput && pwInput.value.length > 0;
      if (submitBtn) { submitBtn.disabled = !(emailOk && pwOk); }
    }

    if (emailInput && emailInput.tagName === 'INPUT') {
      emailInput.addEventListener('input', function () {
        var val = emailInput.value.trim();
        setErr(emailInput, val && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val) ? 'Format email tidak valid.' : '');
        updateState();
      });
    }
    if (pwInput) {
      pwInput.addEventListener('input', function () {
        setErr(pwInput, '');
        updateState();
      });
    }
    loginForm.addEventListener('submit', function (e) {
      var valid = true;
      if (emailInput && emailInput.tagName === 'INPUT' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailInput.value.trim())) {
        setErr(emailInput, 'Masukkan alamat email yang valid.');
        valid = false;
      }
      if (pwInput && pwInput.value.length === 0) {
        setErr(pwInput, 'Kata sandi wajib diisi.');
        valid = false;
      }
      if (!valid) { e.preventDefault(); }
    });
    updateState();
  }

})();
