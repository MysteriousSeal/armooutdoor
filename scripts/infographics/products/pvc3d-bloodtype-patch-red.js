// Red 3D PVC blood type patch (product 381 on prod), one variant per group:
// PVC3D-BLOODTYPE-PATCH-RED-AP, -AN, -BP, -BN, -ABP, -ABN, -OP, -ON. Same
// cut, facts and sheet as pvc3d-bloodtype-patch-bw (bright red ground, ivory
// raised characters, 5 x 2,5 cm, hook back with no loop side, 10 g).
// Photos: each variant's front-on gallery shot, resized to 1000 px, the
// near-white background made white. box: the patch on that photo, left,
// top, right, bottom. The patch shows about 1,8 times as wide as high, not
// 2, so the sheet carries labelled arrows and no coin.
const GROUPS = [
  { key: 'ap', label: 'A+', box: [91, 244, 908, 699] },
  { key: 'an', label: 'A-', box: [88, 243, 912, 703] },
  { key: 'bp', label: 'B+', box: [90, 243, 910, 701] },
  { key: 'bn', label: 'B-', box: [89, 243, 909, 701] },
  { key: 'abp', label: 'AB+', box: [88, 241, 910, 701] },
  { key: 'abn', label: 'AB-', box: [91, 245, 909, 698] },
  { key: 'op', label: 'O+', box: [88, 245, 907, 698] },
  { key: 'on', label: 'O-', box: [89, 243, 910, 701] },
];

window.PRODUCT = {
  eyebrow: 'Patch groupe sanguin PVC 3D rouge',

  variants: Object.fromEntries(GROUPS.map(G => [G.key, {
    photo: `photos/pvc3d-bloodtype-patch-red-${G.key}.jpg`,
    group: G,
  }])),

  // The patch large, with the supplier's two measures along its edges.
  dimensions: {
    title: 'Dimensions',
    footer: {
      tag: 'Fixation',
      html: 'Dos <strong>à crochet</strong> : il se pose sur une surface qui porte déjà du <strong>velours</strong>, partie douce non fournie.',
    },
    draw({ el, text, dim, ext, arrow }, P, V) {
      const [l, t, r, b] = V.group.box, s = 700 / (r - l);
      const X = x => 640 - (l + r) / 2 * s + x * s, Y = y => 760 - (t + b) / 2 * s + y * s;
      el('image', { href: V.photo, x: X(0), y: Y(0), width: 1000 * s, height: 1000 * s, style: 'mix-blend-mode: multiply' });
      const big = { 'font-size': 52, 'font-weight': 700, fill: 'var(--ink)' };
      // Width, below.
      const hy = Y(b) + 60;
      ext(X(l), Y(b) + 10, X(l), hy + 14); ext(X(r), Y(b) + 10, X(r), hy + 14);
      dim(X(l), hy, X(r), hy, '5 cm', 52);
      // Height, above the patch on its left, written beside it.
      const vx = X(l) - 50;
      ext(X(l) - 10, Y(t), vx - 14, Y(t)); ext(X(l) - 10, Y(b), vx - 14, Y(b));
      arrow(vx, Y(t), vx, Y(b));
      text(vx - 18, (Y(t) + Y(b)) / 2 + 18, '2,5 cm', { 'text-anchor': 'end', ...big });
      [[V.group.label, 'groupe de ce patch'], ['PVC souple', 'moulé en relief'], ['Crochet', 'au dos, velours non fourni'], ['10 g', 'poids']].forEach(([head, sub], i) => {
        const fy = 560 + i * 110;
        text(1080, fy, head, big);
        text(1080, fy + 34, sub, { 'font-size': 25, 'font-weight': 500, fill: 'var(--mute)', 'letter-spacing': '.02em' });
      });
    },
  },
};
