(function () {
  const STATES = window.MS_US_STATES || [];
  const CITY_COORDS = window.MS_CITY_COORDS || [];
  const M = Array.isArray(window.MS_FIND_MOVERS) ? window.MS_FIND_MOVERS.slice() : [];
  const SN = Object.fromEntries(STATES.map((s) => [s.a, s.n]));
  const $ = (id) => document.getElementById(id);

  if (!$('gs') || !$('grid')) return;

  const star =
    '<svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.3 1.3-6.6L2.5 9.4l6.6-.8z"/></svg>';
  const ck =
    '<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7"/></svg>';

  const cityCoordMap = {};
  CITY_COORDS.forEach(([c, s, x, y]) => {
    cityCoordMap[(c + '|' + s).toLowerCase()] = [x, y];
  });

  // Attach map coords to each mover
  M.forEach((m, i) => {
    const key = ((m.c || '') + '|' + (m.s || '')).toLowerCase();
    const hit = cityCoordMap[key];
    if (hit) {
      m.x = hit[0];
      m.y = hit[1];
    } else {
      const st = STATES.find((s) => s.a === m.s);
      m.x = st ? st.c[0] + ((i % 5) - 2) * 4 : 480;
      m.y = st ? st.c[1] + ((i % 3) - 1) * 4 : 300;
    }
    m.l = i; // stable order proxy for "recent"
  });

  const f = { q: '', ver: false, min: 0, sv: new Set(), sort: 'top', city: '', state: '', lim: 9 };
  const QC = [
    ['ver', 'Verified only'],
    ['min', '4★ & up'],
    ['Local', 'Local'],
    ['Long distance', 'Long distance'],
    ['Packing', 'Packing'],
    ['Storage', 'Storage'],
  ];

  $('gs').innerHTML = STATES.map(
    (s) => `<path class="sp" data-a="${s.a}" d="${s.d}"></path>`
  ).join('');

  const tip = $('tip');
  document.querySelectorAll('.sp').forEach((p) => {
    p.onmousemove = (e) => {
      const r = p.closest('.mapc').getBoundingClientRect();
      const n = base().filter((m) => m.s === p.dataset.a).length;
      tip.style.display = 'block';
      tip.style.left = e.clientX - r.left + 'px';
      tip.style.top = e.clientY - r.top + 'px';
      tip.textContent = (SN[p.dataset.a] || p.dataset.a) + ' · ' + n + ' movers';
    };
    p.onmouseleave = () => {
      tip.style.display = 'none';
    };
    p.onclick = () => pickState(p.dataset.a);
  });

  function pickState(a) {
    f.state = f.state === a ? '' : a;
    f.city = '';
    f.lim = 9;
    render();
    if (f.state) $('results').scrollIntoView({ behavior: 'smooth' });
  }

  function base() {
    return M.filter(
      (m) =>
        (!f.q ||
          (m.n + ' ' + m.c + ' ' + m.s + ' ' + (m.sn || SN[m.s] || ''))
            .toLowerCase()
            .includes(f.q)) &&
        (!f.ver || m.ver) &&
        (!f.min || m.r >= 4) &&
        [...f.sv].every((s) => (m.t || []).includes(s))
    );
  }

  function initials(name) {
    return (name || '')
      .split(/\s+/)
      .filter(Boolean)
      .slice(0, 2)
      .map((w) => w[0])
      .join('')
      .toUpperCase();
  }

  function render() {
    const B = base();
    const L = B.filter(
      (m) => (!f.state || m.s === f.state) && (!f.city || m.c + '|' + m.s === f.city)
    );

    L.sort(
      f.sort === 'az'
        ? (a, b) => a.n.localeCompare(b.n)
        : f.sort === 'rev'
          ? (a, b) => b.v - a.v
          : f.sort === 'late'
            ? (a, b) => b.l - a.l
            : (a, b) => b.r - a.r || b.v - a.v
    );

    // map heat + bubbles
    const cs = {};
    B.forEach((m) => {
      if (!m.s) return;
      cs[m.s] = (cs[m.s] || 0) + 1;
    });
    const mx = Math.max(1, ...Object.values(cs), 1);
    document.querySelectorAll('.sp').forEach((p) => {
      const n = cs[p.dataset.a] || 0;
      // All states stay dark navy; denser states get slightly lighter navy
      const t = n ? 0.55 + (0.45 * n) / mx : 0;
      p.style.fill = n
        ? `rgb(${Math.round(15 + 11 * t)}, ${Math.round(43 + 22 * t)}, ${Math.round(76 + 41 * t)})`
        : '#0F2B4C';
      p.classList.toggle('on', p.dataset.a === f.state);
    });

    const g = {};
    B.forEach((m) => {
      const k = m.c + '|' + m.s;
      if (!g[k]) g[k] = { c: m.c, s: m.s, x: m.x, y: m.y, n: 0 };
      g[k].n++;
    });

    $('gb').innerHTML = Object.entries(g)
      .map(
        ([k, b]) =>
          `<g class="bub" data-k="${k}" tabindex="0" role="button" aria-label="${b.c}: ${b.n} movers"><circle cx="${b.x}" cy="${b.y}" r="${8 + Math.sqrt(b.n) * 3}"/><text x="${b.x}" y="${b.y + 4}">${b.n}</text></g>`
      )
      .join('');

    document.querySelectorAll('.bub').forEach((b) => {
      const go = () => {
        f.city = f.city === b.dataset.k ? '' : b.dataset.k;
        f.state = '';
        f.lim = 9;
        render();
        $('results').scrollIntoView({ behavior: 'smooth' });
      };
      b.onclick = go;
      b.onkeydown = (e) => {
        if (e.key === 'Enter') go();
      };
    });

    // side stats
    const verifiedPct = Math.round(
      (100 * B.filter((m) => m.ver).length) / Math.max(1, B.length)
    );
    $('stats').innerHTML = [
      [B.length, 'movers'],
      [verifiedPct + '%', 'verified'],
      [Object.keys(g).length, 'cities'],
    ]
      .map(
        ([a, b]) =>
          `<div class="stat"><b>${a}</b><span>${b}</span></div>`
      )
      .join('');

    const top = Object.entries(cs).sort((a, b) => b[1] - a[1]).slice(0, 8);
    $('top').innerHTML =
      top
        .map(
          ([a, n]) =>
            `<button type="button" class="tr ${f.state === a ? 'on' : ''}" data-a="${a}" title="${SN[a] || a}"><span class="ab">${a}</span><span class="n">${n}</span></button>`
        )
        .join('') || `<span class="rc">No movers</span>`;

    document.querySelectorAll('.tr').forEach((t) => {
      t.onclick = () => pickState(t.dataset.a);
    });

    // chips
    if ($('chips')) {
      $('chips').innerHTML =
        QC.map(([k, l]) => {
          const on = k === 'ver' ? f.ver : k === 'min' ? !!f.min : f.sv.has(k);
          return `<button type="button" class="ch" data-k="${k}" aria-pressed="${on}">${l}</button>`;
        }).join('') +
        (f.state
          ? `<button type="button" class="ch geo" data-g="state">${SN[f.state] || f.state} ×</button>`
          : '') +
        (f.city
          ? `<button type="button" class="ch geo" data-g="city">${f.city.replace('|', ', ')} ×</button>`
          : '') +
        `<span class="cnt"><b>${L.length}</b> movers</span>`;

      document.querySelectorAll('.ch[data-k]').forEach((c) => {
        c.onclick = () => {
          const k = c.dataset.k;
          if (k === 'ver') f.ver = !f.ver;
          else if (k === 'min') f.min = f.min ? 0 : 4;
          else if (f.sv.has(k)) f.sv.delete(k);
          else f.sv.add(k);
          f.lim = 9;
          render();
        };
      });
      document.querySelectorAll('.ch[data-g]').forEach((c) => {
        c.onclick = () => {
          f[c.dataset.g] = '';
          render();
        };
      });
    }

    // grid
    $('grid').innerHTML = L.length
      ? L.slice(0, f.lim)
          .map((m) => {
            const logo = m.logo
              ? `<div class="logo has-logo"><img src="${m.logo}" alt=""></div>`
              : `<div class="logo">${initials(m.n)}</div>`;
            const loc = m.sn ? `${m.c}, ${m.sn}` : m.c + (m.s ? ', ' + m.s : '');
            const stars = [0, 1, 2, 3, 4]
              .map((k) => `<span class="${m.r >= k + 0.5 ? '' : 'e'}">${star}</span>`)
              .join('');
            const tags = (m.t || []).map((t) => `<span class="tag">${t}</span>`).join('');
            const usdot = m.u ? `USDOT ${m.u}` : 'Licensed mover';
            return `<article class="mv" data-k="${m.c}|${m.s}">
  <div class="t">${logo}<div><h3 class="nm"><a href="${m.profile}">${m.n}</a></h3><div class="lc">${loc}</div>${m.ver ? `<span class="vf">${ck} Verified</span>` : ''}</div></div>
  <div class="rt"><span class="big">${(m.r || 0).toFixed(1)}</span><div><div class="stars" role="img" aria-label="${m.r} out of 5">${stars}</div><div class="rc">${(m.v || 0).toLocaleString()} reviews</div></div></div>
  <div class="tags">${tags}</div>
  <div class="ft"><span class="us">${usdot}</span><div class="bt"><button type="button" class="btn q" data-bs-toggle="modal" data-bs-target="#quoteModal">Get quote</button><a class="btn p" href="${m.profile}">View profile</a></div></div>
</article>`;
          })
          .join('')
      : `<div class="empty">No movers match these filters.</div>`;

    const left = L.length - f.lim;
    $('lm').hidden = left <= 0;
    $('lm').textContent = 'Load more (' + Math.max(0, left) + ')';
  }

  $('q').oninput = (e) => {
    f.q = e.target.value.trim().toLowerCase();
    f.lim = 9;
    render();
  };
  $('sort').onchange = (e) => {
    f.sort = e.target.value;
    render();
  };
  $('lm').onclick = () => {
    f.lim += 9;
    render();
  };

  render();
})();
