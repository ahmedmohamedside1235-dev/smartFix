//
import 'bootstrap';
import $ from 'jquery';


(function () {
    const root = document.documentElement, $ = (s, c = document) => c.querySelector(s), $$ = (s, c = document) => [...c.querySelectorAll(s)];
    const reduce = matchMedia('(prefers-reduced-motion:reduce)').matches;
    /* Theme (also synced across tabs) */
    const apply = t => { root.dataset.theme = t; root.dataset.bsTheme = t; document.dispatchEvent(new Event('fx:theme')) };
    $$('[data-theme-toggle]').forEach(b => b.addEventListener('click', () => { const t = root.dataset.theme === 'dark' ? 'light' : 'dark'; try { localStorage.setItem('fx-theme', t) } catch (e) { } apply(t) }));
    addEventListener('storage', e => { if (e.key === 'fx-theme' && e.newValue) apply(e.newValue) });
    /* Mobile drawer */
    const sb = $('.sidebar'), bd = $('.backdrop'), tg = $('[data-drawer]');
    const drawer = o => { if (!sb || !bd) return; sb.classList.toggle('open', o); bd.classList.toggle('show', o); document.body.classList.toggle('drawer-open', o); $$('[data-drawer]').forEach(b => b.setAttribute('aria-expanded', o)); if (o) $('.nav-i', sb)?.focus(); else if (document.activeElement && sb.contains(document.activeElement)) tg?.focus() };
    $$('[data-drawer]').forEach(b => b.addEventListener('click', () => drawer(!sb.classList.contains('open'))));
    bd && bd.addEventListener('click', () => drawer(false));
    sb && $$('.nav-i', sb).forEach(a => a.addEventListener('click', () => drawer(false)));
    matchMedia('(min-width:992px)').addEventListener('change', e => e.matches && drawer(false));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') drawer(false); if (e.key === '/' && !/input|textarea|select/i.test(e.target.tagName)) { e.preventDefault(); $('.search input')?.focus() } });
    /* Sidebar pin (desktop) */
    const pinB = $('[data-pin-toggle]'); if (pinB) {
        const lab = $('.nav-label', pinB), sync = () => { const on = root.dataset.pin === '1'; pinB.setAttribute('aria-pressed', on); pinB.title = on ? 'Unpin sidebar' : 'Pin sidebar open'; lab.textContent = on ? 'Unpin sidebar' : 'Pin sidebar' }; sync();
        pinB.addEventListener('click', e => { if (e.detail > 0) pinB.blur(); const on = root.dataset.pin !== '1'; on ? root.dataset.pin = '1' : delete root.dataset.pin; try { localStorage.setItem('fx-pin', on ? '1' : '0') } catch (e) { } sync(); setTimeout(() => dispatchEvent(new Event('resize')), 320) })
    }
    $$('[data-back]').forEach(b => b.addEventListener('click', () => history.length > 1 ? history.back() : location.assign('/')));
    /* Toast */
    window.fxToast = m => { const w = $('.toast-wrap') || document.body.appendChild(Object.assign(document.createElement('div'), { className: 'toast-wrap' })); const t = Object.assign(document.createElement('div'), { className: 'fx-toast', role: 'status', textContent: m }); w.appendChild(t); setTimeout(() => t.remove(), 4500) };
    /* Count-up + bars */
    $$('[data-count]').forEach(el => { const to = +el.dataset.count, d = el.dataset.dec | 0, pre = el.dataset.prefix || '', fmt = v => pre + v.toLocaleString('en-US', { minimumFractionDigits: d, maximumFractionDigits: d }); if (reduce) { el.textContent = fmt(to); return } const t0 = performance.now(); (function f(n) { const p = Math.min((n - t0) / 900, 1); el.textContent = fmt(to * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(f) })(t0) });
    requestAnimationFrame(() => $$('[data-w]').forEach(e => e.style.width = e.dataset.w + '%'));
    /* DEMO ONLY: removes the row from the page. Nothing is sent to the server. */
    $$('[data-approve]').forEach(b => b.addEventListener('click', () => { const i = b.closest('.tray-i'); i.classList.add('out'); setTimeout(() => i.remove(), 300); fxToast('DEMO ONLY: ' + b.dataset.approve + ' was NOT approved. Nothing was saved.') }));
    $$('[data-toast]').forEach(b => b.addEventListener('click', e => { e.preventDefault(); fxToast(b.dataset.toast) }));
    /* Charts: data comes from <script id="fx-charts"> rendered by Blade. Colors are read from CSS tokens at creation; charts are rebuilt on theme change. */
    const boxes = $$('.chart-box'), dataEl = $('#fx-charts');
    if (boxes.length && dataEl) {
        if (!window.Chart) { boxes.forEach(b => { b.classList.remove('skel'); b.innerHTML = '<div class="chart-err">Chart unavailable.<br>Check that vendor/chartjs/chart.umd.min.js is loaded.</div>' }) }
        else {
            const D = JSON.parse(dataEl.textContent), css = v => getComputedStyle(root).getPropertyValue(v).trim(), charts = [];
            const build = anim => {
                charts.splice(0).forEach(c => c.destroy()); const txt = css('--text-2'), bor = css('--border');
                Chart.defaults.font.family = "'JetBrains Mono',monospace"; Chart.defaults.font.size = 11;
                const opt = st => ({ maintainAspectRatio: false, responsive: true, animation: anim ? {} : false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, color: txt } } }, scales: { x: { stacked: st, grid: { display: false }, ticks: { color: txt } }, y: { stacked: st, beginAtZero: true, grid: { color: bor }, ticks: { color: txt } } } });
                const mk = (id, cfg) => { const c = $('#' + id); if (c) { charts.push(new Chart(c, cfg)); c.closest('.chart-box').classList.remove('skel') } };
                mk('ordersChart', { type: 'bar', data: { labels: D.labels, datasets: [['Finished', 'finished', '--success'], ['Active', 'active', '--accent'], ['Refused', 'refused', '--danger']].map(([l, k, c]) => ({ label: l, data: D.orders[k], backgroundColor: css(c) })) }, options: opt(true) });
                mk('revenueChart', { type: 'line', data: { labels: D.labels, datasets: [{ label: 'Platform 30% (k EGP)', data: D.revenue.platform, fill: true, tension: .35, pointRadius: 3, borderColor: css('--accent'), backgroundColor: css('--accent') + '22', pointBackgroundColor: css('--accent') }, { label: 'Fixers 70% (k EGP)', data: D.revenue.fixers, tension: .35, borderDash: [5, 4], pointRadius: 3, borderColor: css('--primary'), backgroundColor: css('--primary'), pointBackgroundColor: css('--primary') }] }, options: opt(false) })
            };
            build(true); document.addEventListener('fx:theme', () => build(false));
        }
    }
    $$('[data-toggle-pw]').forEach(b => b.addEventListener('click', () => { const i = $('input', b.parentElement); i.type = i.type === 'password' ? 'text' : 'password'; b.querySelector('i').className = 'fa-solid ' + (i.type === 'password' ? 'fa-eye' : 'fa-eye-slash') }));
})();


(function () {
    const $ = (s, c = document) => c.querySelector(s), $$ = (s, c = document) => [...c.querySelectorAll(s)];
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    if (!window.bootstrap) return;
    const off = $('#fxDetail'), cm = $('#fxConfirm'), fm = $('#fxForm'), O = off && new bootstrap.Offcanvas(off), CM = cm && new bootstrap.Modal(cm), FM = fm && new bootstrap.Modal(fm); let pend = null;
    /* DEMO ONLY: confirmations toast; nothing is sent to the server. */
    function ask(a) { if (a.form) return openForm(a.form, a.l); pend = a; $('#fxConfirmText').textContent = a.c || 'Are you sure?'; $('#fxConfirmOk').className = a.d ? 'btn-fx danger' : 'btn-fx'; CM.show() }
    $('#fxConfirmOk')?.addEventListener('click', () => { CM.hide(); O?.hide(); fxToast('DEMO: ' + (pend?.m || 'Action') + '. Nothing was saved.'); pend = null });
    function openForm(v, title) {
        if (!FM) return; const f = $('form', fm); f.reset(); $$('.fb', f).forEach(x => x.remove()); $$('.is-invalid', f).forEach(x => x.classList.remove('is-invalid')); Object.entries(v || {}).forEach(([k, x]) => { const i = $('[name="' + k + '"]', f); if (i) i.value = x });
        const pw = $('[name="password"]', f); if (pw) { pw.required = !v; $('#fxFormPwHint').hidden = !v } $('#fxFormTitle').textContent = v ? (title || 'Edit') : 'Create admin'; O?.hide(); FM.show()
    }
    $$('[data-open-form]').forEach(b => b.addEventListener('click', () => openForm(null)));
    function show(d) {
        $('#fxDetailTitle').textContent = d.t; $('#fxDetailSub').textContent = d.s || ''; let h = '';
        (d.sec || []).forEach(s => { h += '<h3 class="kv-h">' + esc(s.h) + '</h3><dl class="kv">' + s.kv.map(([k, v]) => '<div><dt>' + esc(k) + '</dt><dd>' + esc(v) + '</dd></div>').join('') + '</dl>' });
        if (d.tl) h += '<h3 class="kv-h">Timeline</h3><ol class="tl">' + d.tl.map(([l, t, c]) => '<li class="' + esc(c || '') + '"><b>' + esc(l) + '</b><span class="mono text-2">' + esc(t) + '</span></li>').join('') + '</ol>';
        $('#fxDetailBody').innerHTML = h; const f = $('#fxDetailFoot'); f.innerHTML = '';
        (d.acts || []).forEach(a => { const b = document.createElement('button'); b.className = a.d ? 'btn-ghost danger' : 'btn-fx'; b.textContent = a.l; if (a.x) { b.disabled = true; b.className = 'btn-ghost'; f.append(b); f.insertAdjacentHTML('beforeend', '<small class="lock-note"><i class="fa-solid fa-lock me-1"></i>' + esc(a.x) + '</small>') } else { b.addEventListener('click', () => ask(a)); f.append(b) } });
        O.show()
    }
    /* Table module: search, filters, chips, dates, sort, pagination */
    $$('[data-fx-table]').forEach(T => {
        const body = $('tbody', T), all = [...body.rows], per = +T.dataset.per || 8, lab = T.dataset.label || 'rows';
        const S = { q: '', f: {}, chip: '', from: '', to: '', page: 1, sk: null, dir: 1 }, cnt = $('[data-tcount]', T), pg = $('[data-pager]', T), em = $('.empty', T);
        const val = (tr, i, t) => { const td = tr.cells[i], v = td.dataset.v ?? td.textContent.trim(); return t === 'num' ? parseFloat(v) || 0 : v.toLowerCase() };
        const render = () => {
            let r = all.filter(tr => {
                if (S.q && !tr.textContent.toLowerCase().includes(S.q)) return false; for (const k in S.f) if (S.f[k] && (tr.dataset[k] || '').toLowerCase() !== S.f[k]) return false;
                if (S.chip && (tr.dataset[T.chipKey] || '').toLowerCase() !== S.chip) return false; const d = tr.dataset.date; if (S.from && d < S.from) return false; if (S.to && d > S.to) return false; return true
            });
            if (S.sk != null) { const th = $$('th', T)[S.sk], t = th.dataset.sort; r.sort((a, b) => { const x = val(a, S.sk, t), y = val(b, S.sk, t); return (x > y ? 1 : x < y ? -1 : 0) * S.dir }) }
            const pages = Math.max(1, Math.ceil(r.length / per)); S.page = Math.min(S.page, pages); all.forEach(tr => tr.hidden = true);
            r.slice((S.page - 1) * per, S.page * per).forEach(tr => { tr.hidden = false; body.append(tr) });
            em.hidden = r.length > 0; cnt.textContent = r.length ? `${(S.page - 1) * per + 1}–${Math.min(S.page * per, r.length)} of ${r.length} ${lab}` : `0 ${lab}`;
            let h = '<button data-p="' + (S.page - 1) + '" aria-label="Previous"' + (S.page < 2 ? ' disabled' : '') + '><i class="fa-solid fa-chevron-left"></i></button>';
            for (let p = 1; p <= pages; p++)if (pages <= 7 || Math.abs(p - S.page) < 2 || p === 1 || p === pages) h += '<button data-p="' + p + '" class="' + (p === S.page ? 'on' : '') + '">' + p + '</button>'; else if (Math.abs(p - S.page) === 2) h += '<button disabled>…</button>';
            pg.innerHTML = h + '<button data-p="' + (S.page + 1) + '" aria-label="Next"' + (S.page >= pages ? ' disabled' : '') + '><i class="fa-solid fa-chevron-right"></i></button>'
        };
        const go = () => { T.classList.add('loading'); setTimeout(() => { render(); T.classList.remove('loading') }, 120) };
        $('[data-search]', T)?.addEventListener('input', e => { S.q = e.target.value.trim().toLowerCase(); S.page = 1; go() });
        $$('[data-filter]', T).forEach(s => s.addEventListener('change', () => { S.f[s.dataset.filter] = s.value.toLowerCase(); S.page = 1; go() }));
        const ch = $('[data-chips]', T); if (ch) { T.chipKey = ch.dataset.chips; ch.addEventListener('click', e => { const b = e.target.closest('.chip'); if (!b) return; $$('.chip', ch).forEach(x => x.classList.toggle('active', x === b)); S.chip = b.dataset.v.toLowerCase(); S.page = 1; go() }) }
        $('[data-from]', T)?.addEventListener('change', e => { S.from = e.target.value; S.page = 1; go() }); $('[data-to]', T)?.addEventListener('change', e => { S.to = e.target.value; S.page = 1; go() });
        $$('th[data-sort]', T).forEach(th => th.addEventListener('click', () => { const i = th.cellIndex; S.dir = S.sk === i ? -S.dir : 1; S.sk = i; $$('th', T).forEach(x => x.classList.remove('asc', 'desc')); th.classList.add(S.dir > 0 ? 'asc' : 'desc'); go() }));
        pg.addEventListener('click', e => { const b = e.target.closest('[data-p]'); if (b && !b.disabled) { S.page = +b.dataset.p; render() } });
        $('[data-reset]', T)?.addEventListener('click', () => { Object.assign(S, { q: '', f: {}, chip: '', from: '', to: '', page: 1 }); $$('input,select', T).forEach(i => i.value = ''); $$('.chip', T).forEach((c, i) => c.classList.toggle('active', !i)); render() });
        body.addEventListener('click', e => { const tr = e.target.closest('tr[data-detail]'); if (tr && !e.target.closest('a,button')) show(JSON.parse(tr.dataset.detail)) });
        body.addEventListener('keydown', e => { if (e.key === 'Enter' && e.target.matches('tr[data-detail]')) show(JSON.parse(e.target.dataset.detail)) });
        render()
    });
    /* Demo form validation (client-side only) */
    // $$('form[data-demo-form]').forEach(f => f.addEventListener('submit', e => {
    //     e.preventDefault(); let ok = true; $$('.fb', f).forEach(x => x.remove()); $$('.is-invalid', f).forEach(x => x.classList.remove('is-invalid'));
    //     const bad = (i, m) => { ok = false; i.classList.add('is-invalid'); i.insertAdjacentHTML('afterend', '<div class="fb" role="alert">' + m + '</div>') };
    //     $$('input,select,textarea', f).forEach(i => { const v = i.value.trim(); if (i.required && !v) return bad(i, 'This field is required.'); if (v && i.type === 'email' && !/^\S+@\S+\.\S+$/.test(v)) return bad(i, 'Enter a valid email address.'); if (v && i.dataset.min && v.length < +i.dataset.min) return bad(i, 'Minimum ' + i.dataset.min + ' characters.'); if (i.dataset.match && v !== $('[name="' + i.dataset.match + '"]', f).value) bad(i, 'Values do not match.') });
    //     if (ok) { fxToast('DEMO: ' + (f.dataset.demoForm || 'Saved') + '. Nothing was saved.'); const m = f.closest('.modal'); m && bootstrap.Modal.getInstance(m)?.hide(); f.reset() }
    // }));
})();
