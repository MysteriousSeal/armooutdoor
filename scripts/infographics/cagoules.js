// Drawings shared by the breathable balaclavas (products/cag-*-breath.js):
// a white display mannequin wearing the balaclava, front view, the knit in
// the product's plain colour (V.colour) with light and shade. Loaded after kit.js by
// effect.html; exposes Infographic.cagoules. Every shape is drawn in a frame
// where the crown is at y 0 and the bust ends at y 420, centred on x 0.
(() => {
  const EDGE = 'rgba(30, 20, 10, .55)';
  let n = 0, defsDone = false;

  // Gradients and blurs shared by every figure on the page.
  function defs(el) {
    if (defsDone) return;
    defsDone = true;
    const d = el('defs', {});
    [4, 9, 16].forEach(s => {
      const f = el('filter', { id: 'cgBlur' + s, x: '-50%', y: '-50%', width: '200%', height: '200%' }, d);
      el('feGaussianBlur', { stdDeviation: s }, f);
    });
    const stops = (g, list) => list.forEach(([o, c, a = 1]) => el('stop', { offset: o, 'stop-color': c, 'stop-opacity': a }, g));
    const radial = (id, cx, cy, r, list) => stops(el('radialGradient', { id, cx, cy, r, fx: cx, fy: cy }, d), list);
    const linear = (id, x2, y2, list) => stops(el('linearGradient', { id, x1: 0, y1: 0, x2, y2 }, d), list);
    radial('cgSkin', .42, .34, .78, [[0, '#ffffff'], [.55, '#f4f4f2'], [.85, '#e1e0dc'], [1, '#cbcac6']]);
    radial('cgEar', .4, .4, .9, [[0, '#f6f6f4'], [1, '#cfcec9']]);
    linear('cgNeck', 1, 0, [[0, '#cfcec9'], [.35, '#efeeeb'], [.6, '#f8f8f6'], [1, '#cac9c4']]);
    radial('cgBust', .5, 0, 1, [[0, '#f2f2f0'], [.6, '#fafaf9'], [1, '#dddcd8']]);
    radial('cgLight', .4, .26, .85, [[0, '#fff', .1], [.45, '#fff', 0], [.8, '#000', .16], [1, '#000', .36]]);
    radial('cgShell', .36, .22, .9, [[0, '#8a906f'], [.45, '#5f654b'], [1, '#30332a']]);
    linear('cgLens', 0, 1, [[0, '#141a20', .95], [.55, '#26323b', .9], [1, '#4d606d', .85]]);
    radial('cgCup', .35, .3, .9, [[0, '#5a605d'], [.6, '#2e3231'], [1, '#161818']]);
    linear('cgBand', 0, 1, [[0, '#4a4f4d'], [.5, '#262a29'], [1, '#111312']]);
  }

  // The head, front view: an oval with high cheekbones and a jaw that
  // tapers to a soft rounded chin. HOOD follows it a few px out.
  const HEAD = 'M0 0 C52 0 92 36 94 100 C96 128 95 148 91 166 C87 194 78 220 62 240 C46 258 26 268 0 268 C-26 268 -46 258 -62 240 C-78 220 -87 194 -91 166 C-95 148 -96 128 -94 100 C-92 36 -52 0 0 0 Z';
  const HOOD = 'M0 -7 C60 -7 103 40 103 118 C103 160 98 190 88 212 C78 234 66 248 60 260 L58 300 Q64 330 96 352 Q0 374 -96 352 Q-64 330 -58 300 L-60 260 C-66 248 -78 234 -88 212 C-98 190 -103 160 -103 118 C-103 40 -60 -7 0 -7 Z';
  const EYES = 'M-74 118 Q-74 94 -50 94 L50 94 Q74 94 74 118 L74 128 Q74 154 50 154 L-50 154 Q-74 154 -74 128 Z';

  // A plain white display mannequin: bust, neck and a smooth head whose
  // features are only sculpted, in soft light and shade.
  function mannequin(el, g) {
    const line = { stroke: '#d3d2ce', 'stroke-width': 2 };
    el('ellipse', { cx: 0, cy: 414, rx: 176, ry: 12, fill: '#000', opacity: .1, filter: 'url(#cgBlur9)' }, g);
    el('path', { d: 'M-42 330 Q0 350 42 330 Q64 350 148 366 Q184 376 188 420 L-188 420 Q-184 376 -148 366 Q-64 350 -42 330 Z', fill: 'url(#cgBust)', ...line }, g);
    el('path', { d: 'M-46 344 C-38 318 -35 280 -36 222 L36 222 C35 280 38 318 46 344 Q0 356 -46 344 Z', fill: 'url(#cgNeck)', ...line }, g);
    el('ellipse', { cx: 0, cy: 260, rx: 40, ry: 16, fill: '#8f8d88', opacity: .35, filter: 'url(#cgBlur9)' }, g);
    [-1, 1].forEach(k => {
      el('path', { d: `M${k * 88} 122 C${k * 104} 112 ${k * 110} 142 ${k * 102} 162 C${k * 96} 174 ${k * 90} 172 ${k * 86} 164 Z`, fill: 'url(#cgEar)', ...line }, g);
      el('path', { d: `M${k * 93} 130 C${k * 102} 128 ${k * 102} 148 ${k * 95} 158`, fill: 'none', stroke: '#b9b8b3', 'stroke-width': 2.5, opacity: .6, filter: 'url(#cgBlur4)' }, g);
    });
    el('path', { d: HEAD, fill: 'url(#cgSkin)', ...line }, g);
    const shade = (d, w, o) => el('path', { d, fill: 'none', stroke: '#8f8d88', 'stroke-width': w, opacity: o, 'stroke-linecap': 'round', filter: 'url(#cgBlur4)' }, g);
    const light = (d, w, o) => el('path', { d, fill: 'none', stroke: '#fff', 'stroke-width': w, opacity: o, 'stroke-linecap': 'round', filter: 'url(#cgBlur4)' }, g);
    [-1, 1].forEach(k => {
      el('ellipse', { cx: k * 34, cy: 128, rx: 22, ry: 11, fill: '#8f8d88', opacity: .28, filter: 'url(#cgBlur4)' }, g);
      shade(`M${k * 18} 130 Q${k * 34} 136 ${k * 50} 128`, 2.5, .5);
      light(`M${k * 14} 108 Q${k * 34} 98 ${k * 58} 106`, 6, .9);
      light(`M${k * 50} 152 Q${k * 60} 156 ${k * 68} 166`, 8, .8);
      shade(`M${k * 84} 172 Q${k * 70} 200 ${k * 48} 222`, 10, .22);
    });
    light('M1 116 L2 170', 6, .9);
    shade('M-9 140 C-10 156 -13 168 -15 178', 4, .35);
    shade('M-13 182 Q-6 190 0 188 Q6 190 13 182', 3, .5);
    light('M-4 176 L4 176', 6, .8);
    shade('M-20 213 Q0 218 20 213', 3, .45);
    light('M-12 222 Q0 226 12 222', 5, .8);
    shade('M-14 236 Q0 240 14 236', 4, .3);
    light('M-10 252 Q0 255 10 252', 6, .8);
  }

  // The knit inside path d: V.colour, lit from the upper left,
  // darker towards its edges. Returns the clipped group, for shadows on it.
  // band keeps only [y0, y1] of it.
  function cloth(el, g, V, d, band) {
    const id = 'cg' + (++n), local = el('defs', {}, g);
    el('path', { d, 'clip-rule': 'evenodd' }, el('clipPath', { id: id + 'c' }, local));
    let host = g;
    if (band) {
      // The band's top edge dips a little in the middle, round the face.
      el('path', { d: `M-300 ${band[1]} L-300 ${band[0] - 10} Q0 ${band[0] + 22} 300 ${band[0] - 10} L300 ${band[1]} Z` }, el('clipPath', { id: id + 'b' }, local));
      host = el('g', { 'clip-path': `url(#${id}b)` }, g);
    }
    el('path', { d, fill: '#000', opacity: .3, transform: 'translate(0 6)', filter: 'url(#cgBlur9)', 'fill-rule': 'evenodd' }, host);
    const body = el('g', { 'clip-path': `url(#${id}c)` }, host);
    el('rect', { x: -170, y: -40, width: 440, height: 480, fill: V.colour }, body);
    el('rect', { x: -130, y: -20, width: 260, height: 400, fill: 'url(#cgLight)' }, body);
    el('path', { d, fill: 'none', stroke: '#000', 'stroke-width': 26, opacity: .38, filter: 'url(#cgBlur9)', 'fill-rule': 'evenodd' }, body);
    el('path', { d, fill: 'none', stroke: EDGE, 'stroke-width': 2, 'fill-rule': 'evenodd', 'stroke-linejoin': 'round' }, host);
    return body;
  }

  // Soft folds across the knit: a shaded trough under a lit crest.
  function folds(el, body, ds) {
    ds.forEach(d => {
      el('path', { d, fill: 'none', stroke: '#000', 'stroke-width': 12, opacity: .2, filter: 'url(#cgBlur4)', transform: 'translate(0 4)' }, body);
      el('path', { d, fill: 'none', stroke: '#fff', 'stroke-width': 6, opacity: .12, filter: 'url(#cgBlur4)', transform: 'translate(0 -6)' }, body);
    });
  }

  function seam(el, g, d) {
    el('path', { d, fill: 'none', stroke: 'rgba(25, 15, 5, .6)', 'stroke-width': 2, 'stroke-dasharray': '6 5' }, g);
  }

  // A rolled hem along d: a thick lit edge with a shadow under it.
  function roll(el, body, d) {
    el('path', { d, fill: 'none', stroke: '#000', 'stroke-width': 12, opacity: .22, filter: 'url(#cgBlur4)', transform: 'translate(0 8)' }, body);
    el('path', { d, fill: 'none', stroke: '#fff', 'stroke-width': 5, opacity: .14, filter: 'url(#cgBlur4)', transform: 'translate(0 2)' }, body);
  }

  // The face panel: from under the eyes over the nose, mouth and neck, its
  // top edge a rolled hem. Returns its knit.
  function panel(el, g, V) {
    const body = cloth(el, g, V, HOOD, [148, 420]);
    roll(el, body, 'M-112 152 Q0 172 112 152');
    folds(el, body, ['M-58 278 Q-10 290 40 282', 'M-30 312 Q20 324 64 310']);
    seam(el, g, 'M-90 342 Q0 362 90 342');
    return body;
  }

  // The mannequin at (cx, top), scale s, wearing it one of four ways:
  // full, mask, neck or beanie. Returns { g, body } (body: the hood's knit).
  function worn(el, V, cx, top, s, mode) {
    defs(el);
    const g = el('g', { transform: `translate(${cx} ${top}) scale(${s})` });
    mannequin(el, g);
    let body;
    if (mode === 'full') {
      // The hood, then the face panel sewn across under the eyes, over it.
      body = cloth(el, g, V, HOOD + ' ' + EYES);
      el('path', { d: EYES, fill: 'none', stroke: '#000', 'stroke-width': 10, opacity: .35, filter: 'url(#cgBlur4)' }, body);
      seam(el, g, 'M-50 93 C-62 50 -40 8 0 -4');
      seam(el, g, 'M50 93 C62 50 40 8 0 -4');
      panel(el, g, V);
    } else if (mode === 'mask') {
      body = panel(el, g, V);
    } else if (mode === 'neck') {
      body = cloth(el, g, V, 'M-70 240 Q0 258 70 240 C74 270 66 296 70 312 Q82 336 100 352 Q0 376 -100 352 Q-82 336 -70 312 C-66 296 -74 270 -70 240 Z');
      roll(el, body, 'M-70 246 Q0 264 70 246');
      folds(el, body, ['M-66 272 Q-6 286 50 274', 'M-40 296 Q16 308 68 294', 'M-74 320 Q-10 334 60 324']);
      el('ellipse', { cx: 0, cy: 250, rx: 46, ry: 10, fill: '#000', opacity: .3, filter: 'url(#cgBlur4)' }, body);
    } else {
      // Rolled up from the neck: a soft crown over the head and a cuff that
      // arches over the forehead and comes down over the tops of the ears.
      body = cloth(el, g, V, 'M-102 104 C-106 24 -58 -16 0 -16 C58 -16 106 24 102 104 Z');
      folds(el, body, ['M-64 34 Q-14 14 34 20', 'M-14 2 Q30 -2 70 30']);
      const cuff = cloth(el, g, V, 'M-106 84 Q0 32 106 84 C110 96 108 110 104 118 Q0 52 -104 118 C-108 110 -110 96 -106 84 Z');
      roll(el, cuff, 'M-106 86 Q0 34 106 86');
      folds(el, cuff, ['M-104 104 Q0 46 104 104']);
    }
    return { g, body };
  }

  // The full hood with gear over it: helmet, glasses or muffs.
  function gear(el, V, cx, top, s, kind) {
    const { g, body } = worn(el, V, cx, top, s, 'full');
    if (kind === 'helmet') {
      // Its shadow on the knit, then the chin strap, then the shell.
      el('path', { d: 'M-116 160 Q-104 104 -80 92 Q0 74 80 92 Q104 104 116 160', fill: 'none', stroke: '#000', 'stroke-width': 22, opacity: .5, filter: 'url(#cgBlur9)', transform: 'translate(0 10)' }, body);
      el('path', { d: 'M-116 158 C-110 214 -70 262 0 272 C70 262 110 214 116 158', fill: 'none', stroke: '#000', 'stroke-width': 10, opacity: .35, filter: 'url(#cgBlur4)', transform: 'translate(0 6)' }, body);
      el('path', { d: 'M-116 158 C-110 214 -70 262 0 272 C70 262 110 214 116 158', fill: 'none', stroke: '#24251f', 'stroke-width': 9 }, g);
      el('rect', { x: -66, y: 246, width: 26, height: 16, rx: 4, fill: '#121310', transform: 'rotate(-28 -53 254)' }, g);
      const shell = 'M-134 162 C-142 28 -74 -42 0 -42 C74 -42 142 28 134 162 L116 162 Q108 106 84 88 Q0 66 -84 88 Q-108 106 -116 162 Z';
      el('path', { d: shell, fill: 'url(#cgShell)' }, g);
      el('path', { d: 'M-125 162 Q-112 102 -84 84 Q0 60 84 84 Q112 102 125 162', fill: 'none', stroke: '#1d1e19', 'stroke-width': 10, 'stroke-linecap': 'round' }, g);
      [-1, 1].forEach(k => el('path', { d: `M${k * 126} 128 Q${k * 128} 84 ${k * 110} 46`, fill: 'none', stroke: '#2a2c24', 'stroke-width': 12, 'stroke-linecap': 'round' }, g));
      el('rect', { x: -24, y: -14, width: 48, height: 30, rx: 8, fill: '#25271f' }, g);
      el('path', { d: 'M-96 18 C-66 -22 -16 -32 28 -28', fill: 'none', stroke: '#fff', 'stroke-width': 12, 'stroke-linecap': 'round', opacity: .22, filter: 'url(#cgBlur4)' }, g);
    } else if (kind === 'glasses') {
      const lens = 'M-98 106 Q-98 96 -86 96 L86 96 Q98 96 98 106 L94 140 Q88 160 58 160 Q22 160 12 142 Q0 128 -12 142 Q-22 160 -58 160 Q-88 160 -94 140 Z';
      el('path', { d: lens, fill: '#000', opacity: .45, filter: 'url(#cgBlur4)', transform: 'translate(0 8)' }, body);
      [-1, 1].forEach(k => {
        el('path', { d: `M${k * 94} 112 L${k * 112} 126`, stroke: '#000', 'stroke-width': 8, opacity: .35, filter: 'url(#cgBlur4)', transform: 'translate(0 4)' }, body);
        el('path', { d: `M${k * 92} 110 L${k * 113} 124`, stroke: '#1a1d20', 'stroke-width': 7, 'stroke-linecap': 'round' }, g);
      });
      el('path', { d: lens, fill: 'url(#cgLens)', stroke: '#15181b', 'stroke-width': 4, 'stroke-linejoin': 'round' }, g);
      el('path', { d: 'M-94 100 L94 100', stroke: '#0d0f11', 'stroke-width': 7, 'stroke-linecap': 'round' }, g);
      el('path', { d: 'M-78 146 L-46 110 M-58 150 L-36 126 M42 146 L70 112', stroke: '#fff', 'stroke-width': 6, 'stroke-linecap': 'round', opacity: .28, filter: 'url(#cgBlur4)' }, g);
    } else {
      [-1, 1].forEach(k => el('ellipse', { cx: k * 116, cy: 148, rx: 22, ry: 54, fill: '#000', opacity: .5, filter: 'url(#cgBlur9)' }, body));
      el('path', { d: 'M-120 104 C-126 4 -68 -34 0 -34 C68 -34 126 4 120 104', fill: 'none', stroke: 'url(#cgBand)', 'stroke-width': 20, 'stroke-linecap': 'round' }, g);
      el('path', { d: 'M-108 40 C-96 -10 -50 -28 0 -28', fill: 'none', stroke: '#fff', 'stroke-width': 4, opacity: .25, filter: 'url(#cgBlur4)' }, g);
      [-1, 1].forEach(k => {
        el('rect', { x: k * 124 - 5, y: 84, width: 10, height: 26, rx: 3, fill: '#a3a8aa' }, g);
        el('rect', { x: k > 0 ? 98 : -116, y: 98, width: 18, height: 96, rx: 9, fill: '#101211' }, g);
        el('rect', { x: k > 0 ? 108 : -150, y: 92, width: 42, height: 108, rx: 20, fill: 'url(#cgCup)' }, g);
        el('ellipse', { cx: k * 132, cy: 120, rx: 8, ry: 18, fill: '#fff', opacity: .16, filter: 'url(#cgBlur4)' }, g);
      });
    }
  }

  // A caption under a figure: a small heading, a title and one line.
  function caption(text, cx, y, head, title, line) {
    text(cx, y, head, { 'text-anchor': 'middle', 'font-size': 22, 'font-weight': 700, 'letter-spacing': '.2em', fill: 'var(--coyote)' });
    text(cx, y + 50, title, { 'text-anchor': 'middle', 'font-size': 40, 'font-weight': 700, fill: 'var(--ink)' });
    text(cx, y + 88, line, { 'text-anchor': 'middle', 'font-size': 26, 'font-weight': 500, fill: 'var(--mute)' });
  }

  Infographic.cagoules = { worn, gear, caption };
})();
