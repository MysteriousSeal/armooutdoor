// Plain coyote breathable balaclava (SKU CAG-BRWNSND-BREATH, product 190 on
// prod). Same cut and supplier as cag-blk-breath (sources/cagoule-supplier-*):
// 35 x 25 cm, head 55 to 60 cm, the four ways to wear it. Like the black one,
// its page describes an open-hole knit and a face panel sewn just under the
// eye opening; it adds hearing-protection compatibility. Photo: the
// three-quarter gallery packshot, resized to 1000 px; extents x 251 to 770,
// y 59 to 937. The two effect sheets draw the balaclava on a mannequin
// (cagoules.js) in #86552a, the packshot's coyote.
window.PRODUCT = {
  eyebrow: 'Cagoule coyote unie respirante',

  variants: {
    coyote: {
      photo: 'photos/cag-brwnsnd-breath.jpg',
      colour: '#86552a',
      points: [[[330, 300]], [[300, 400]], [[430, 880]], [[560, 140]], [[650, 330]], [[715, 710]]],
    },
  },

  anatomy: {
    title: 'Anatomie de la cagoule',
    photoFilter: 'brightness(1.03)',
    // Drawn lower and larger, so the hem sits close to the footer.
    photoBox: { x: 280, y: 310, size: 950 },
    callouts: [
      { side: 'l', y: 540, title: 'Ouverture des yeux', text: 'Le seul passage laissé au visage' },
      { side: 'l', y: 790, title: 'Pan de visage', text: 'Cousu sous les yeux, il se rentre dans le col' },
      { side: 'l', y: 1090, title: 'Tête, visage et cou', text: 'Couverture intégrale, d’une pièce' },
      { side: 'r', y: 450, title: 'Coyote uni', text: 'S’accorde aux gilets, sacs et holsters' },
      { side: 'r', y: 700, title: 'Tricot ajouré', text: 'L’air circule par le visage et le crâne' },
      { side: 'r', y: 970, title: 'Taille unique', text: 'Le tricot extensible ajuste la coupe' },
    ],
    footer: {
      tag: 'Sous équipement',
      html: 'Fine et près de la tête, elle ne gêne <strong>ni un casque, ni des lunettes, ni un casque anti-bruit</strong>.',
    },
  },

  // The same photo with the supplier's three measures: height on the right,
  // width below, head circumference as a ring round the crown.
  dimensions: {
    title: 'Dimensions',
    footer: {
      tag: 'Au repos',
      html: 'Mesures du fabricant, <strong>au repos</strong> : le tricot s’étire. Se porte aussi en <strong>tour de cou, masque ou bonnet</strong>.',
    },
    draw({ el, text, dim, ext, arrow }, P, V) {
      // The balaclava's extents (x 251 to 770) centred on the page.
      const X = x => 750 + (x - (251 + 770) / 2) * 0.95, Y = y => 300 + y * 0.95;
      el('image', { href: V.photo, x: X(0), y: Y(0), width: 950, height: 950, style: 'mix-blend-mode: multiply; filter: brightness(1.03)' });

      // Height: crown to the bottom of the neck, on the right.
      const top = Y(59), bot = Y(937), vx = X(800);
      ext(X(530), top, vx + 14, top); ext(X(640), bot, vx + 14, bot);
      arrow(vx, top, vx, bot);
      text(vx + 24, (top + bot) / 2 + 18, '35 cm', { 'font-size': 52, 'font-weight': 700, fill: 'var(--ink)' });

      // Width: the face panel's front edge to the back of the neck, below.
      const l = X(251), r = X(770), hy = bot + 46;
      ext(l, Y(420), l, hy + 14); ext(r, Y(760), r, hy + 14);
      dim(l, hy, r, hy, '25 cm', 52);

      // Head circumference: a ring round the crown, its back half dashed.
      const cx = X(500), cy = Y(215), rx = 272, ry = 44;
      el('path', { d: `M${cx - rx} ${cy} A${rx} ${ry} 0 0 1 ${cx + rx} ${cy}`, fill: 'none', stroke: 'var(--ink)', 'stroke-width': 2.5, 'stroke-dasharray': '8 7' });
      el('path', { d: `M${cx - rx} ${cy} A${rx} ${ry} 0 0 0 ${cx + rx} ${cy}`, fill: 'none', stroke: '#fff', 'stroke-width': 7 });
      el('path', { d: `M${cx - rx} ${cy} A${rx} ${ry} 0 0 0 ${cx + rx} ${cy}`, fill: 'none', stroke: 'var(--ink)', 'stroke-width': 2.5 });
      text(cx - rx - 24, cy - 8, 'Tour de tête', { 'text-anchor': 'end', 'font-size': 34, 'font-weight': 700, fill: 'var(--ink)' });
      text(cx - rx - 24, cy + 40, '55 à 60 cm', { 'text-anchor': 'end', 'font-size': 52, 'font-weight': 700, fill: 'var(--ink)' });
    },
  },

  effect: [
    {
      // The supplier's four ways to wear it, two by two.
      id: 'portes',
      title: 'Quatre façons de la porter',
      footer: {
        tag: 'Une pièce',
        html: 'Quatre portés <strong>donnés par le fabricant</strong>, d’une seule pièce : le tricot extensible <strong>se roule ou se descend</strong> selon le besoin.',
      },
      draw({ el, text }, V) {
        [
          ['full', 'INTÉGRALE', 'Tête, visage et cou', 'seuls les yeux restent à l’air'],
          ['mask', 'MASQUE', 'Le bas du visage', 'nez, bouche et cou couverts'],
          ['neck', 'TOUR DE COU', 'Le cou seul', 'descendue, elle se porte en col'],
          ['beanie', 'BONNET', 'Le crâne seul', 'roulée sur le front, visage dégagé'],
        ].forEach(([mode, head, title, line], i) => {
          const cx = i % 2 ? 1090 : 410, top = i < 2 ? 300 : 795;
          Infographic.cagoules.worn(el, V, cx, top, .72, mode);
          Infographic.cagoules.caption(text, cx, top + 340, head, title, line);
        });
      },
    },
    {
      // The page's three: under a helmet, with glasses, with earmuffs.
      id: 'equipement',
      title: 'Sous l’équipement',
      footer: {
        tag: 'Ajustement',
        html: 'Fine et près de la tête, elle se porte sous l’équipement. <strong>Vérifier l’ajustement du casque</strong> avec la cagoule en place.',
      },
      draw({ el, text }, V) {
        [
          ['helmet', 'CASQUE', 'Sous la coque', 'le tricot reste fin sur le crâne'],
          ['glasses', 'LUNETTES', 'Branches dessus', 'l’ouverture dégage les yeux'],
          ['muffs', 'ANTI-BRUIT', 'Coquilles dessus', 'posées sur le tricot'],
        ].forEach(([kind, head, title, line], i) => {
          const cx = 310 + i * 440;
          Infographic.cagoules.gear(el, V, cx, 470, 1.05, kind);
          Infographic.cagoules.caption(text, cx, 980, head, title, line);
        });
      },
    },
  ],
};
