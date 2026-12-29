// Mobile menu + booking form return-trip toggle. No external libraries.
(function () {
  // Stacked cards on phones for list tables (client portal): copy each column title onto its cells.
  document.querySelectorAll('.table-wrap table').forEach(function (t) {
    var heads = Array.prototype.map.call(t.querySelectorAll('thead th'), function (h) { return h.textContent.trim(); });
    t.querySelectorAll('tbody tr').forEach(function (tr) {
      Array.prototype.forEach.call(tr.children, function (td, i) {
        if (td.colSpan > 1) { td.classList.add('cell-wide'); } else if (heads[i]) { td.setAttribute('data-label', heads[i]); }
        if (t.classList.contains('cards2') && td.colSpan === 1 && td.textContent.trim().length > 16) { td.classList.add('cell-full'); }
      });
    });
  });
  var btn = document.querySelector('.menu-toggle');
  var nav = document.getElementById('site-nav');
  if (btn && nav) {
    btn.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  var form = document.querySelector('form.booking');
  if (form) {
    var box = form.querySelector('.return-fields');
    var sync = function () {
      var r = form.querySelector('input[name="trip_type"]:checked');
      var on = r && r.value === 'return';
      box.hidden = !on;
      box.querySelectorAll('input').forEach(function (i) { i.required = on; });
    };
    form.querySelectorAll('input[name="trip_type"]').forEach(function (i) { i.addEventListener('change', sync); });
    sync();
  }
})();
