(function () {
  // Validasi sisi klien (Bootstrap)
  document.querySelectorAll('.needs-validation').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!f.checkValidity()) { e.preventDefault(); e.stopPropagation(); }
      f.classList.add('was-validated');
    });
  });

  // Konfirmasi aksi berbahaya
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-confirm]');
    if (b && !window.confirm(b.getAttribute('data-confirm'))) e.preventDefault();
  });

  // Form tiket: tampilkan isian pelanggan baru
  var sel = document.getElementById('pelanggan_id'), box = document.getElementById('pelangganBaru');
  if (sel && box) {
    var toggle = function () {
      var on = sel.value === '0';
      box.hidden = !on;
      box.querySelectorAll('[data-req]').forEach(function (i) { i.required = on; });
    };
    sel.addEventListener('change', toggle);
    toggle();
  }

  // Ubah status lewat REST API (session + token CSRF). Jika gagal jaringan, form dikirim biasa.
  var fs = document.getElementById('fStatus');
  if (fs && window.fetch) {
    fs.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!fs.checkValidity()) { fs.classList.add('was-validated'); return; }
      var fd = new FormData(fs), btn = fs.querySelector('button[type=submit]');
      btn.disabled = true;
      fetch(fs.getAttribute('data-api'), {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-Token': fd.get('_csrf') },
        body: JSON.stringify({ status: fd.get('status'), catatan: fd.get('catatan') })
      }).then(function (r) { return r.json(); }).then(function (j) {
        if (j.ok) { window.location.reload(); } else { window.alert(j.message || 'Gagal mengubah status.'); btn.disabled = false; }
      }).catch(function () { fs.submit(); });
    });
  }
})();
