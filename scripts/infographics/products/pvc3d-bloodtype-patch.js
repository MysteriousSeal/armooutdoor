// Grey 3D PVC blood type patch (product 151 on prod), one variant per group:
// PVC3D-BLOODTYPE-PATCH-AP, -AN, -BP, -BN, -ABP, -ABN, -OP, -ON. Same sheet
// as pvc3d-bloodtype-patch-bw. Facts from the product page (soft moulded
// PVC, black ground, grey frame and characters, red sign, hook back that
// needs a loop surface, 10 g, 5 x 2,5 cm as its siblings 381 and 382, a
// size the user confirmed and added to its page). Photos: each variant's gallery
// shot (1000 px), the near-white background made white. box: the patch on
// that photo, left, top, right, bottom. About 1,8 times as wide as high on
// the photos, not 2, so labelled arrows and no coin.
const GROUPS = [
  { key: 'ap', label: 'A+', box: [95, 243, 909, 689] },
  { key: 'an', label: 'A-', box: [100, 261, 897, 717] },
  { key: 'bp', label: 'B+', box: [96, 265, 900, 712] },
  { key: 'bn', label: 'B-', box: [119, 285, 879, 711] },
  { key: 'abp', label: 'AB+', box: [99, 281, 895, 716] },
  { key: 'abn', label: 'AB-', box: [99, 274, 902, 714] },
  { key: 'op', label: 'O+', box: [107, 261, 891, 698] },
  { key: 'on', label: 'O-', box: [104, 275, 895, 714] },
];

window.PRODUCT = {
  eyebrow: 'Patch groupe sanguin PVC 3D gris',

  variants: Object.fromEntries(GROUPS.map(G => [G.key, {
    photo: `photos/pvc3d-bloodtype-patch-${G.key}.jpg`,
    group: G,
  }])),

  // The patch large, with the supplier's two measures along its edges.
  dimensions: {
    title: 'Dimensions',
    footer: {
      tag: 'Fixation',
      html: 'Dos <strong>à crochet</strong> : il se pose sur une surface qui porte déjà du <strong>velours</strong>, panneau de gilet ou poche de sac.',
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
      [[V.group.label, 'groupe de ce patch'], ['PVC souple', 'moulé en relief'], ['Crochet', 'au dos, sur du velours'], ['10 g', 'poids']].forEach(([head, sub], i) => {
        const fy = 560 + i * 110;
        text(1080, fy, head, big);
        text(1080, fy + 34, sub, { 'font-size': 25, 'font-weight': 500, fill: 'var(--mute)', 'letter-spacing': '.02em' });
      });
    },
  },
};
