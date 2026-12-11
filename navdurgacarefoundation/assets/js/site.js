/* Nav Durga Care Foundation - site behaviour. No dependencies. Loaded with `defer`. */
(function () {
  'use strict';

  // ---- Navigation ----
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.querySelector('use').setAttribute('href', open ? '#i-close' : '#i-menu');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        nav.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.querySelector('use').setAttribute('href', '#i-menu');
        document.querySelectorAll('.has-sub.open').forEach(function (li) {
          li.classList.remove('open');
          li.querySelector('.sub-toggle').setAttribute('aria-expanded', 'false');
        });
      }
    });
  }
  document.querySelectorAll('.sub-toggle').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var li = btn.closest('.has-sub');
      var open = li.classList.toggle('open');
      btn.setAttribute('aria-expanded', String(open));
    });
  });

  // ---- Enquiry forms ----
  function setError(field, msg) {
    var wrap = field.closest('.field');
    if (!wrap) return;
    wrap.classList.add('err');
    field.setAttribute('aria-invalid', 'true');
    var el = wrap.querySelector('.field-error');
    if (!el) {
      el = document.createElement('p');
      el.className = 'field-error';
      el.id = field.id + '-err';
      wrap.appendChild(el);
    }
    el.textContent = msg;
    field.setAttribute('aria-describedby', (field.getAttribute('aria-describedby') || '').replace(el.id, '').trim() + ' ' + el.id);
  }
  function clearError(field) {
    var wrap = field.closest('.field');
    if (!wrap) return;
    wrap.classList.remove('err');
    field.removeAttribute('aria-invalid');
    var el = wrap.querySelector('.field-error');
    if (el) el.remove();
  }
  document.querySelectorAll('.enquiry-form').forEach(function (form) {
    var status = form.querySelector('.form-status');
    form.addEventListener('input', function (e) { clearError(e.target); });
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var name = form.elements.name, phone = form.elements.phone, ok = true, first = null;
      [name, phone].forEach(clearError);
      if (!name.value.trim() || name.value.trim().length < 2) { setError(name, 'Please enter your name.'); ok = false; first = first || name; }
      var digits = phone.value.replace(/\D/g, '');
      if (digits.length < 8 || digits.length > 15) { setError(phone, 'Please enter a valid phone number.'); ok = false; first = first || phone; }
      if (!ok) { status.className = 'form-status bad'; status.textContent = 'Please fix the highlighted fields.'; first.focus(); return; }
      var btn = form.querySelector('button[type=submit]');
      btn.disabled = true; status.className = 'form-status'; status.textContent = 'Sending...';
      var body = new URLSearchParams(new FormData(form));
      body.set('ajax', '1');
      fetch(form.action, { method: 'POST', body: body, headers: { 'Accept': 'application/json' } })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
        .then(function (res) {
          if (res.ok && res.j && res.j.ok) {
            status.className = 'form-status ok';
            status.textContent = 'Thank you. Your enquiry has been received and our team will call you back.';
            form.reset();
          } else {
            throw new Error((res.j && res.j.error) || 'error');
          }
        })
        .catch(function () {
          status.className = 'form-status bad';
          status.textContent = 'We could not send your enquiry. Please call or WhatsApp us instead.';
        })
        .finally(function () { btn.disabled = false; });
    });
  });
})();
