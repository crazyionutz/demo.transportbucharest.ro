// Admin helpers: confirm dialogs, tiny HTML editor toolbar, character counters. No external libraries.
(function () {
  // Mobile admin navigation: collapsible menu (the menu stays visible when JavaScript is off).
  var mb = document.querySelector('.a-menu-btn'), nv = document.getElementById('a-nav');
  if (mb && nv) {
    document.body.classList.add('a-js');
    mb.addEventListener('click', function () {
      var o = nv.classList.toggle('open'); mb.setAttribute('aria-expanded', o ? 'true' : 'false');
    });
  }
  // Stacked cards on phones: copy each column title onto its cells (used by the CSS), mark checkbox cells.
  document.querySelectorAll('table.list').forEach(function (t) {
    var heads = Array.prototype.map.call(t.querySelectorAll('thead th'), function (h) { return h.textContent.trim(); });
    t.querySelectorAll('tbody tr').forEach(function (tr) {
      Array.prototype.forEach.call(tr.children, function (td, i) {
        if (td.colSpan > 1) { td.classList.add('cell-wide'); return; }
        if (heads[i]) { td.setAttribute('data-label', heads[i]); }
        else if (!td.textContent.trim() && !td.querySelector('input,select,textarea')) { td.classList.add('cell-actions'); }
        else { td.classList.add('cell-actions'); }
        if (t.classList.contains('cards2') && (td.textContent.trim().length > 16 || td.querySelector('input,select,textarea,form'))) { td.classList.add('cell-full'); }
        if (td.querySelector('input[type=checkbox]')) { td.classList.add('cell-check'); }
      });
    });
  });
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (ev) { if (!window.confirm(f.getAttribute('data-confirm'))) { ev.preventDefault(); } });
  });
  document.querySelectorAll('button[data-confirm]').forEach(function (b) {
    var f = b.closest('form');
    if (!f) { return; }
    f.addEventListener('submit', function (ev) {
      if (ev.submitter === b && !window.confirm(b.getAttribute('data-confirm'))) { ev.preventDefault(); }
    });
  });
  var ta = document.getElementById('body');
  if (ta) {
    var wrapSel = function (before, after) {
      var s = ta.selectionStart, e = ta.selectionEnd, v = ta.value, sel = v.slice(s, e) || 'text';
      ta.value = v.slice(0, s) + before + sel + after + v.slice(e);
      ta.focus(); ta.selectionStart = s + before.length; ta.selectionEnd = s + before.length + sel.length;
    };
    document.querySelectorAll('.toolbar button').forEach(function (b) {
      b.addEventListener('click', function () {
        if (b.dataset.wrap) { wrapSel('<' + b.dataset.wrap + '>', '</' + b.dataset.wrap + '>'); }
        else if (b.dataset.list) {
          var s = ta.selectionStart, e = ta.selectionEnd, lines = (ta.value.slice(s, e) || 'item').split(/\n/);
          var html = '<' + b.dataset.list + '>\n' + lines.map(function (l) { return '  <li>' + l + '</li>'; }).join('\n') + '\n</' + b.dataset.list + '>';
          ta.value = ta.value.slice(0, s) + html + ta.value.slice(e); ta.focus();
        } else if (b.dataset.link) {
          var url = window.prompt('Link address (https://… or /page):', 'https://');
          if (url) { wrapSel('<a href="' + url.replace(/"/g, '&quot;') + '">', '</a>'); }
        } else if (b.dataset.preview) {
          var p = document.getElementById('preview');
          p.hidden = !p.hidden;
          if (!p.hidden) {
            // Preview only: parse into an inert document and drop scripts/handlers; the server sanitizes again on save.
            var doc = new DOMParser().parseFromString(ta.value, 'text/html');
            doc.querySelectorAll('script,style,iframe,object,embed,form').forEach(function (n) { n.remove(); });
            doc.querySelectorAll('*').forEach(function (n) { Array.prototype.slice.call(n.attributes).forEach(function (a) { if (/^on/i.test(a.name) || /javascript:/i.test(a.value)) { n.removeAttribute(a.name); } }); });
            p.replaceChildren.apply(p, Array.prototype.slice.call(doc.body.childNodes));
          }
          b.textContent = p.hidden ? 'Preview' : 'Hide preview';
        }
      });
    });
  }
  document.querySelectorAll('[data-count]').forEach(function (inp) {
    var max = parseInt(inp.dataset.count, 10), out = inp.parentNode.querySelector('.counter');
    var upd = function () { out.textContent = inp.value.length + ' characters (recommended up to ' + max + ')'; out.style.color = inp.value.length > max ? '#b45309' : ''; };
    inp.addEventListener('input', upd); upd();
  });
})();
