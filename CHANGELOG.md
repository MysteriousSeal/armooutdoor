# Changelog

All notable changes to this project since the initial commit are documented here, newest first.

## 2026-12-18 · v1.81.9 · build POTNVC

### Admin

- **A photo refused for its weight says so in French.** Laravel picks that message from what it is measuring, and the line for a file was missing: the key itself went to the screen, « validation.max.file », wherever a photo was too heavy. The fallback language is French as well and there is no English catalogue, so nothing caught it. The four forms of `max` and `min` are written out now, along with what the same form can reach: a file that is not an image, a refused type, wrong dimensions, and an upload cut short by PHP before the rules ever run.

- **Product photos may weigh up to 10 MB,** against 4 before. Photos now arrive at 2500 px from the retouching pass and a file that size passes four megabytes easily, while an article's cover was already allowed eight: the product photo, the largest thing uploaded here, had the tightest ceiling of all. The cover, the gallery and a variant's photo slots read one named limit instead of three numbers that drift apart. Nothing changes in what the shop serves: the stored copy is brought down to 1600 px whatever arrives.

**No migration.** A photo above the server's own `upload_max_filesize` is still refused by PHP before it reaches these rules.

## 2026-12-18 · v1.81.8 · build YWSKQF

### Admin

- **The product list header also counts the photos at 1500 px or more,** beside the 1024 px figure, for example « 445 of 1,305 images at 1500 px · 34.100% ». 1024 px is this shop's own bar; 1500 px is the size Google Merchant Center recommends, above which a listing is shown in every format, and their coming requirement of 500 px is far below both. The same photos are counted the same way, the shorter side of the stored file deciding, so the two figures read against each other. Both come from one pass over the files: the figure already opens every photo of the active catalogue on each load of the list, and asking a second question about the same pixels must not open them again.

**No migration.**

## 2026-11-20 · v1.81.7 · build FWIVWJ

### Admin

- **The NaturaBuy page has an Img Qty mismatch tab,** next to Name mismatch. It lists the open listings whose photo count on NaturaBuy, as read from their page once a week, differs from our shop's (main photo plus gallery), whether NaturaBuy has fewer or more. A listing whose page has not been read yet, or with no product here, stays out. The comparison rides along with the price tabs' pass, so the page runs no extra query.

**No migration.**

## 2026-11-18 · v1.81.6 · build JYJOWI

### Admin

- **The product list header shows how many photos are at 1024 px or more,** for example « 812 of 1,240 images at 1024 px · 65.484% », next to the full photos figure. Every photo of the active products counts, one by one: the cover, the gallery and the photo slots of active variants. A photo counts when its shorter side reaches 1024 px in the stored file, so 1600 × 900 does not; a missing file counts among the photos but not as 1024 px. The percentage is over images, not products, and one query gathers them all.

**No migration.**

## 2026-11-18 · v1.81.5 · build J6R1IR

### Admin

- **Each saved photo on the product edit page shows its size,** for example « 1000 × 1000 px », between the picture and its JPG link: the cover, every gallery photo and each variant's photo slots. It is read from the stored file, so it is the size the shop serves; a missing file shows no size.

### Under the hood

- **More product infographics:** the navy (378), sand (379) and olive (380) neck gaiters get the same anatomy and dimensions sheets as 366 and 367, on the fabric close-up recoloured to each page's shade.

**No migration.**

## 2026-11-06 · v1.81.4 · build ENAG4O

### Shop

- **The homepage catalogue figure rounds up to the next fifty.** « Plus de … références » now shows 350 for 346 references, where it showed 300 before. An exact multiple of fifty stays as it is, and the band still stays off below fifty references. The count itself is unchanged: products without variants plus active variants.

### Under the hood

- **More product infographics:** the suppressor cover (284) gets a whole-range set for its main gallery, and the olive one (285) gets the same sheets as the black one for each length and for its main gallery, on photos of the green cover.

**No migration.**

## 2026-11-06 · v1.81.3 · build TSCHKD

### Admin

- **Variant ticks count toward « N with full photos · x% ».** A product sold in variants now counts as having its full photos once every active variant is ticked, or when its own mark is set as before. Inactive variants are not waited for. Ticking or unticking a variant updates the figure in place. The goal is still the active products.
- **A « Variants » filter** on the product list keeps the products with variants or without them (All, With variants, Without variants). Any variant counts, inactive ones included, as in the Variants column. It shows as a removable chip, stays on when changing tab or sort, and the CSV export follows it.

**No migration.**

## 2026-11-06 · v1.81.2 · build B623U2

### Shop

- **A variant's photos are followed by the product's own on the product page.** When a size or colour has photos of its own, the gallery shows them first, then the product's main photo and gallery under a « Photos générales du produit » heading. It redraws the same way when another variant is picked. A variant without photos still shows the product's alone. A product without a main photo no longer gets a broken thumbnail.

### Admin

- **The product list's variant panel** drops the Supplier and Supplier ref. columns for three new ones:
  - an **At supplier** Yes/No switch per variant, flipped in place and logged, which also redraws the product's availability chip
  - the variant's **photo count**, coloured like the product Photos column
  - a **Full photos** tick per variant, switched in place and logged, separate from the product's own mark and left out of the header count

**Migration:** one, run with `php artisan migrate`, adding the `full_photos` column to `product_variants`. No data changes.

## 2026-11-06 · v1.81.1 · build 57X0SP

### Google Shopping

- **Products sold in variants reach Google again.** The feed (`feed/google.xml`) lists each active variant as its own line instead of one line for the product. Each line has the variant's SKU as its id, a group id tying it to its siblings, a title like « Cagoule - M », and the variant's own GTIN, price, stock, size and colour. It shows the variant's photos first, then the product's. Before, the 18 products with variants went out under the product's SKU, which none of them has, so Google refused them for a missing id. Inactive variants are left out.
- **Each variant line links to the product page opened on that variant** (`?variant=`). The page shows that variant's price, stock and photos, and its structured data describes that variant alone (SKU, GTIN, price, availability, shipping cost), so Merchant Center reads on the page what the feed line says. Opened without `?variant=`, the page is unchanged.

**No migration.**

## 2026-11-05 · v1.81.0 · build I0TH03

### Admin

- **A variant takes up to eight photos instead of three.** The product edit page shows eight slots per variant, the main photo first, each with Add, Replace, Remove and the JPEG download. Saving still packs the photos to the front, and a ninth is refused. The product page shows all of them when the variant is selected, and the Admin API returns them in `images`.

### Under the hood

- **More product infographics:** the suppressor cover (284) gets anatomy, dimensions and size guide sheets for each of its five lengths; the empty chamber flags (114) get anatomy, in-place and detail sheets, with no dimensions sheet as the listing gives no measure; the thigh holster (234) and the bungee slings (73, 268, 267) get their sheets; the grips (369, 370) show their weight, and the 368 weight label is simplified.

**Migration:** one, run with `php artisan migrate`, adding the `image_4` to `image_8` columns to `product_variants`. No data changes.

## 2026-11-05 · v1.80.0 · build TD0L83

### Shop

- **The homepage reminds visitors of the two offers** in two panels under « Achetez par catégorie »: « Livraison offerte dès 49€ d'achat, France métropolitaine » on forest teal, and « -10% sur votre première commande, avec le code BIENVENUE10 » on sunset orange. Each figure comes from the shipping settings or the discount code, so the panels follow any change. A customer who has used the code stops seeing it, and on a phone each panel keeps to three short lines.
- **A closure is announced on the storefront:** from 14 days ahead until its last day, a strip above the homepage, category and product pages reads « Commandes ouvertes, envois suspendus du 24 décembre au 3 janvier », with the day shipping resumes. Orders are not blocked during a closure.
- **Ship dates step over closures,** and over the weekend right after one, including on backordered items.

### Admin

- **Settings > Holidays** adds, edits and removes shop closures, each with a first and a last day, both included.

### Under the hood

- **More product infographics:** anatomy and dimensions sheets for seventeen more breathable balaclavas (354, 355, 356, 359, 360, 365, 352, 347, 200, 199, 198, 197, 195, 194, 191, 189, 188) and the 3D leaf ghillie (80), whose measures come from its own supplier sheet. The 16-round MOLLE shell pouches (374 to 377) get anatomy, dimensions and Mode d'emploi sheets. Multicam-pattern balaclavas say « Multi-terrain » on their sheets.
- **The admin authorization test** now covers the holiday routes.

**Migration:** one, run with `php artisan migrate`, creating the `holidays` table. Run it straight after pulling the code: the storefront reads this table. No data changes.

## 2026-11-04 · v1.79.0 · build 88XBUQ

### Admin API

- **Products return `full_photos`,** the mark ticked on the admin product list. It is read-only: a PATCH carrying it is ignored. Documented in `docs/admin/api/products.md`.

**No migration.**

## 2026-11-04 · v1.78.0 · build 0SH76R

### Admin

- **The product list has a « Full photos » column,** a mark you tick by hand once a product has its model photos and infographics, which the photo count alone cannot tell. Every product starts unmarked. A click switches it in place without reloading the page, a second click undoes it, and each click goes in the activity log.
- **A « Full photos » filter** beside AI and SEO keeps the marked or unmarked products (All, Yes, No). It shows as a removable chip, stays on when changing tab or sort, and the CSV export follows it.
- **The header shows how many active products have their full photos,** for example « 2 with full photos · 0.749% », the share of active products to three decimals. It updates as you tick.

**Migration:** `php artisan migrate` adds the `full_photos` column to `products`.

## 2026-11-04 · v1.77.0 · build UI1T23

### Admin

- **The product list shows the category under the product name,** in semi-bold olive so it stands apart from the grey SKU beneath it. The Category column is gone, which gives the table back some width, and a long category now cuts off at 30 characters instead of 20, in full on hover.
- **The slug no longer shows in the product list.** The name cell now reads name, category, SKU.

### Under the hood

- **Holster 368 gets its infographics:** anatomy, dimensions and three effect sheets, covering carry inside or outside the trousers, the side stitching to cut, and the kit.

**No migration.**

## 2026-11-04 · v1.76.0 · build ZO6ADU

### Admin

- **A Lettre suivie order has a « Download full address label » button** next to « Download address label »: a 15 x 10 cm landscape label for a label printer roll, with « Réf. commande : » and the order number in the top left corner above the sender (« Expéditeur », the company name and address), and the recipient in the bottom right corner in the same size. No phone, no price. The small 70 x 50 mm label is unchanged.

### Under the hood

- **More product infographics:** seven more round targets (94, 96, 97, 138, 146, 154, 155) get a text-free impact image and a 55 cm C50 board; the square targets and boards get impact images, C50 boards and piles; products 350 and 351 get their full set on their sharper photo, and 153 is redone on its new one.
- **Stickers and pastilles:** the target helpers gain peel-off stickers (sheet dimensions, usage sheets, loose stickers on the C50 board), `pastilles.js` draws the nine 13 mm colours, and an effect slot takes a list of sheets. Product 228 gets its cycle and safety sheets, and 229, 230 and 349 move to their sharper photos.
- **New specs** for the 100, 50 and 40 round ammo boxes, the .22 LR mini cases, the label rolls, the 8-colour dots, the MOLLE phone pouches (57, 362, 364), the 12-gauge shell pouches (85, 372, 373) and the neck gaiters (366, 367). The coin helper can skip its caption so a sheet sets its own.

**No migration.**

## 2026-11-02 · v1.75.0 · build MHRPF3

### Admin

- **The labels page has a second download per article, « Batch 2026-10-12 » for example,** which prints the same label with the last day the article came in from a purchase order as its batch instead of the day it is printed. Partial receipts count, and a variant takes only its own receipts. An article never received keeps the button greyed, as « Batch received », with a tooltip saying why. The usual « Download label » is unchanged.
- **Saving a label's wording on the labels page switches both buttons on in place** and updates the Ready / Incomplete status beside them; before, the save replaced the cell with a single button and dropped the status.

### Under the hood

- **A « Grandeur nature » sheet** (`mounted.html`) shows a product's targets at true size on a plain 1 m x 60 cm plywood panel on a range stand. The panel is a plain rectangle on purpose: the FFTir does not allow shooting at human-shaped targets, so no image may show one. It takes any panel size, rectangular cards and several boards per product, and its wood and steel are seeded so renders are repeatable.
- **A text-free impact image** replays a target's effect sheet without any wording, from a splatter helper now shared by both.
- **New infographic specs:** the 76 mm and 10 cm reactive and scoring targets (round and square, with their 250-packs), the 15 cm, 15,24 cm and 20 cm shooting boards, the two 22,86 x 17,78 cm cardboard targets and their packs, the metal 5-plate target, eight balaclavas, the orange and fluo green beanies, and the sand and black grip sleeves. Targets that are not reactive, whatever their SKU or file names say, get a scored series of plain holes or a sight correction instead of a splatter.

**No migration.**

## 2026-10-29 · v1.74.0 · build 1LFGTS

### Admin

- **The product list header shows the photos per active product and the progress toward five each,** for example « 1.434 photos per product · 28.240% of the 5-photo goal », both to three decimals. The photos are counted as in the Photos column, main photo plus gallery, and a product counts for five at most toward the goal, so one with many photos does not make up for one with a single photo. Disabled products are left out.

### Under the hood

- **Product infographics are rendered from a template, one spec per product,** in `scripts/infographics`: square 1500x1500 anatomy and dimensions sheets for the product gallery, turned into PNGs with headless Chrome by `render.sh`, and explained in `docs/admin/product-infographics.md`. A spec can draw the product to scale next to a 1 euro coin, enlarge a photo that only fills its middle, and add an optional effect sheet showing a target before and after a series.
- **Specs so far:** the MOLLE belt set, the quick-release belt, the webbing belt with eyelets, and seven targets (the 76 mm fluo target in 200 and 100 packs, the 10-zone lettered one, the pink sighting-in target, the 3-colour zoned one, and the 10 cm orange and red-and-black reactive ones). The pink target's third sheet shows a sight correction, since it is not reactive, and the zoned target's splatter takes the colour of the zone it lands in.

**No migration.**

## 2026-10-28 · v1.73.0 · build VU91RL

### Admin

- **The product list has a Photos column:** the main photo plus the gallery, against the five every product should have. None or one shows in red, two to four in amber, five or more in green. The NaturaBuy page's photo count follows the same colors.
- **A « Less than 5 images » tab** beside « One image only » lists the active products with two to four photos.
- **The product table's cells are narrower and its storefront eye is a small square,** so the extra column fits without pushing the last one off a laptop screen.

**No migration.**

## 2026-10-27 · v1.72.2 · build HFSBVX

### Admin

- **The « Nouveau message de … » email quotes the customer's latest message.** When a customer wrote again on a thread already read, the email quoted their first message instead of the new one: the lookup kept the thread's oldest-first order and only used the message number to break ties within the same second.

### Under the hood

- The guest reply test no longer fails at random on slow runs, for the same reason, and a new test checks the email quotes a message sent a day after the first.

**No migration.**

## 2026-10-27 · v1.72.1 · build V463L1

### Storefront

- **Sessions last 14 days instead of 2 hours by default,** so a visitor who is not signed in finds their cart again when they come back the next day or the next week. It also keeps customers, and the admin, signed in for 14 days without activity. A `SESSION_LIFETIME` set in the server's `.env` still takes precedence: remove it, or set it to 20160, for the 14 days to apply.

### Admin

- **The Carts page states guest carts' lifetime in days** (« 14 days after the visitor's last page ») and reads the sessions one at a time, stopping at 50 carts, now that far more sessions are kept.

**No migration.**

## 2026-10-27 · v1.72.0 · build HNM2P6

### Admin

- **The Carts page also lists the carts of visitors who are not signed in,** for information, under the customers' carts: device and browser, system and IP, products with quantity and variant, item count, total and time of the last page, most recent first. They are read from the live sessions, so a guest cart shows for as long as its session lives (2 hours after the visitor's last page) and moves to the customer's own cart if they sign in. Bots are left out, and the header chips count customer and guest carts apart.

**No migration.**

## 2026-10-26 · v1.71.1 · build AJND6G

### Admin

- **A signed-in visit is never counted as a bot by request rate.** The rule that marks an IP as a bot after 12 page loads within 60 seconds now only marks visits where nobody was signed in, so a customer (or the owner) sharing a connection with something faster stays a person in the totals, charts, visit log, « Hide bots », journeys and top added-to-cart products. A signed-in visit with a bot's own signature is still a bot.
- **The « active » chips count people only.** The header badge, its tooltip, and the analytics page's chip and « Active now » figure show signed-in customers plus guests; the analytics chip's breakdown still lists the bots.

**No migration.**

## 2026-10-26 · v1.71.0 · build IDDLZX

### Storefront

- **Address suggestions while typing « Adresse »,** in the checkout and in « Mes adresses ». From three characters, real French addresses from the Base Adresse Nationale (IGN Géoplateforme, free, no key) appear under the field, street on one line and postal code and town under it; tapping one or choosing it with the arrow keys and Entrée fills the street, postal code, city and country, then moves on to the complement line. The browser's own autocomplete is off on that field while the suggestions run; typing without picking still works, as does a slow or failing service.
- **The checkout opens on the cheapest delivery,** relay or not, instead of the cheapest home delivery, which had put most of the catalogue on Colissimo.
- **« Valider la commande » is never greyed out for a missing step.** Pressed without a saved address, it scrolls to the address form, outlines it with the reason and puts the cursor in the first empty field; pressed with a relay carrier but no point, it does the same for the relay picker. The card payment is no longer greyed while a relay point is missing, and the server still refuses an incomplete order.
- **Saving an address keeps the delivery already chosen,** and the relay picker no longer says « Aucun point relais trouvé pour cette adresse » before any address exists.
- **The checkout's new address form fills in the account's last name,** as it already did the first name.

### Under the hood

- Suggestions are served by the shop's own `/address-search` endpoint, for signed-in customers only and limited to 60 searches a minute, so the visitor's IP never reaches the service and the CSP stays as it is. Answers are cached for a day; failures are not.

**No migration.**

## 2026-10-26 · v1.70.0 · build 339SPG

### Storefront

- **The login page reached from « Commander » reads as the last step before paying.** Titled « Dernière étape avant le paiement », it shows the basket in one compact row (item count, subtotal, three photos then « +N », a « Modifier le panier » link), then « Continuer avec Google » and « Créer un compte » as a full button, then the returning customers' form under a clear « Déjà client ? Connectez-vous » heading. Its « Se connecter » button is outlined with a strong border so « Créer un compte » keeps the lead, and the e-mail field no longer takes the cursor on arrival.
- **« Créer un compte » from the checkout shows the same basket row.** Both checkout versions drop the side panel for one centred card.
- **The side panel of the normal login and sign-up pages is slimmer:** about a third of the width, only as tall as its content, and three concrete facts with icons (free delivery threshold, secure card payment via Stripe, returns within 14 days) instead of the shop pitch and checkbox-style ticks. The threshold comes from the same setting as the footer.

**No migration.**

## 2026-10-26 · v1.69.1 · build 61RS5J

### Storefront

- **Signing up or logging in from the checkout goes back to the checkout.** A customer sent to log in by « Commander » who creates an account instead used to land on the homepage and had to find the cart again; sign-up now returns to the page the visitor came from, as login already did. Opening « Créer un compte » from the cart returns to the cart.
- **The checkout opens on the cheapest home delivery,** no longer on Mondial Relay. « Valider la commande » can be used straight away instead of waiting for a relay point to be picked; for a light parcel that is Lettre suivie, also cheaper than Mondial Relay. A cart no home carrier takes still opens on the cheapest relay, and a relay can always be chosen.

### Under the hood

- The products guide states that every retail price ends in ,90, and the product tab groups test follows the « Missing » label and the « Price mismatch » group.

**No migration.**

## 2026-10-26 · v1.69.0 · build XVK9GD

### Admin

- **A « Suggested » column on the product list:** the lowest site price ending in ,90 that leaves 200% profit on the product's average purchase cost, once URSSAF (13.3%), the Stripe card fee (1.5% + 0,25 €) and 0,30 € of packaging are paid. No marketplace commission, so it sits below the NaturaBuy suggestion. The chip is red when the product sells below it (discount included), blue above it, green on it; products never received on a purchase order show « - ».
- **Click a suggested price to sell at it:** a dialog confirms the change and saves it without reloading the page. The row's price and chip update in place, and the change is written to the activity log.
- **A « Price mismatch » tab** lists the active products whose catalogue price is not their suggested price. The tab bar is tighter, with one « Missing » label over the SKU, GTIN, Weight and SEO tabs, so it fits on one line again.

**No migration.**

## 2026-10-22 · v1.68.4 · build Q5ALDB

### Storefront

- **« Carte bancaire » is ticked by default at checkout,** the only way to pay until PayPal opens. While the payment section waits for a relay point it stays greyed, but the card stays ticked, so once a point is picked the order is ready without another click. A choice already made (after a form error) is kept.

**No migration.**

## 2026-10-22 · v1.68.3 · build TY4XS6

### Storefront

- **A second « Valider la commande » under the checkout's payment section,** for customers who missed the one in the summary. Large and right-aligned like the cart's « Commander », it submits the same form and is enabled and disabled together with the summary's button. Desktop only: on smaller screens the summary already sits right under the payment section.

**No migration.**

## 2026-10-22 · v1.68.2 · build XJMITC

### Storefront

- **Mondial Relay is ticked by default at checkout** whenever the cart can go with it. When it can't (too heavy, a product it can't carry, or the carrier turned off), the cheapest carrier left is ticked instead, judged on what this cart would pay, free shipping included. A tie keeps the carriers' order, and a carrier already chosen (after a form error, or named in the link) is kept.

**No migration.**

## 2026-10-22 · v1.68.1 · build IOWH7B

### Storefront

- **A second « Commander » under the cart items.** Large, right-aligned and as wide as the summary column, with an arrow, so a customer at the end of a long list need not scroll back up. Desktop only: on smaller screens the summary, with its own button, already sits right under the list.
- **The checkout's welcome code offer stands out.** It now wears the welcome banner's rust and price tag: a tinted coupon with a dashed edge, the amount stamped, the code on its own line and a larger rust « Utiliser ce code » button. Full width on mobile.

**No migration.**

## 2026-10-22 · v1.68.0 · build IMYWLN

### Storefront

- **A welcome-code banner under the free-shipping strip.** It reads « -10% sur votre première commande, avec le code BIENVENUE10 », with the amount and the code taken from the discount code itself: change the code in the back office and the banner follows. It hides when no code is ticked for it, when the code has expired or run out, and for a signed-in customer who has already used it.
- **Both strips now show beyond the homepage:** on the category list and category pages, product pages, « Nouveautés », « Promotions », « Meilleures ventes » and the cart. Their styles moved to their own stylesheet, loaded only where they appear.
- **The checkout offers the welcome code in one click.** Under the « Code de réduction » field, a customer who can use the code sees it with a « Utiliser ce code » button. It only appears when applying it would succeed, and comes back if an applied code is removed.

### Admin

- **« Show in the homepage banner »** on the discount code form picks the code the banner advertises. Only one code at a time: ticking it on one unticks the others. A code reserved for one customer, or a free relay delivery code, can't be ticked.

**Migration:** adds `in_welcome_banner` to `discount_codes`. After deploy, create BIENVENUE10 in the back office (percentage, 10, max 1 use per customer, no deadline) and tick « Show in the homepage banner ».

## 2026-10-22 · v1.67.1 · build EGRMQM

### Admin

- **The suggested NaturaBuy price now pays URSSAF too.** It is the lowest price ending in ,90 that still leaves 200% profit on the product cost once NaturaBuy's commission (12% plus VAT), URSSAF's 13.3% of the full sale price and 0,30 € of packaging are paid. A 12,00 € product goes from 42,90 € to 50,90 €. The profit in brackets and the chip's tooltip count URSSAF as well; the « Profit » column is unchanged. Listings priced at the old suggestion move from « Price match » to « Price mismatch ».

**No migration.**

## 2026-10-21 · v1.67.0 · build 0RJXD4

### Admin

- **A suggested NaturaBuy price for every listing with a known cost.** The NaturaBuy listings table has two new columns after « Profit »:
  - **Suggested price:** the lowest price ending in ,90 that leaves at least 200% profit on the product cost once NaturaBuy's commission (12% plus VAT) and 0,30 € of packaging are paid. The chip shows the profit at that price in brackets; it is green when the listing already sells at or above it, amber when it sells for less.
  - **At suggested:** a check when the price is exactly the suggested price, a cross otherwise.
- **Two new tabs, « Price mismatch » and « Price match »,** split the catalogue listings by whether their price is exactly the suggested one. A listing whose product has nothing received on a purchase order yet has no cost, so no suggestion, and sits in neither. Both tabs show only the money columns.
- **The « Qty mismatch » and « Name mismatch » tabs drop the money columns**, to keep them about stock and wording.

**No migration.**

## 2026-10-21 · v1.66.0 · build FGI9HR

### Admin

- **What a NaturaBuy listing really brings in.** The NaturaBuy listings table has three new columns after « Price », styled like the money columns of the Orders page:
  - **You get:** the price minus NaturaBuy's commission, 12% plus 20% VAT (14.4% of the price), rounded the way their statements round it.
  - **Product cost:** the product's average purchase cost, VAT included, the same figure the Orders page uses. « no cost » when nothing has been received on a purchase order yet.
  - **Profit:** « You get » minus the product cost, with the profit as a share of the cost in brackets, as on the Orders page. A listing that sells below cost shows in red.
- **The internal code moves under the listing title**, instead of filling a column of its own.
- **The « In catalogue » tab drops the Catalogue column**, since every row there is in the catalogue.

**No migration.**

## 2026-10-19 · v1.65.1 · build 2QUX05

### Admin

- **The SwiftShelf buttons get a row of their own.** On the order page, « Download SwiftShelf invoice » and « Download SwiftShelf refund note » now sit on a second line under the other document buttons, instead of crowding the same row.

**No migration.**

## 2026-10-19 · v1.65.0 · build QBLNBQ

### Admin

- **Invoices and refund notes under the SwiftShelf name.** The order page has a new « Download SwiftShelf invoice » button next to « Download invoice », and refunded orders also get « Download SwiftShelf refund note ». The document is the same (same number, same lines, same totals), but the header shows the SwiftShelf wordmark instead of the ArmoOutdoor logo and tagline, the contact email is hello@swiftshelf.fr, and the shop footer from the invoice settings is left out. The file name ends in `-swiftshelf.pdf`.

**Fixed:** the « Shipping details are incomplete » warning on the order page now downloads the document whose button opened it, instead of always the ArmoOutdoor invoice.

**No migration.**

## 2026-10-18 · v1.64.0 · build WZG51Y

### Admin

- **One delivery slip for everything still to prepare.** The Orders page has a new « Delivery slip (to prepare) » button next to « Export CSV ». It downloads a single PDF that adds up every product across the orders in status placed or preparing, with one line per product and variant (picture, name, variant, SKU, quantity), the number of orders and the total number of items. Drafts, test orders and archived orders are left out, and the filters currently applied to the list are ignored, so the slip always covers the whole batch to pick.

**No migration.**

## 2026-10-13 · v1.63.0 · build BPFJTR

### Storefront

- **The Google feed states each product's category.** Every product in the Merchant Center feed now carries its category, parent first, as in « Vêtements > Cagoules ». A Google Ads campaign can then advertise a whole category instead of a list of products kept by hand, and a product added to that category later is picked up at Google's next reading of the feed.

**No migration.**

## 2026-10-11 · v1.62.2 · build TH65KP

### Admin

- **A draft order can record the shipping paid.** Since v1.62.1, saving « Shipping paid (EUR) » on a marketplace draft returned a 404, although the field was shown and had worked before. Saving now works on any order, draft or not, and a draft without a marketplace shows the field too, at the bottom of its Shipping section.

**No migration.**

## 2026-10-11 · v1.62.1 · build RUR4AN

### Admin

- **Every order can record the shipping actually paid.** The « Shipping paid (EUR) » field was offered on marketplace orders only. A website order, or one typed in by hand without a marketplace, now has it too, in the Shipping section of its page under « Save tracking »; marketplace orders keep it in their Marketplace section. The amount is deducted as it already was for marketplace orders: « −X ship. » in the orders list, a lower perceived total and a lower dashboard profit. An empty field deducts nothing, so past orders are unchanged until filled in. Drafts do not take the field.

**No migration.**

## 2026-10-11 · v1.62.0 · build GG56KH

### Storefront

- **The customer gets an email when their order ships.** The preparation email promised a word at shipping time and none followed. Marking an order as shipped now sends « Votre commande est expédiée », with the carrier, the tracking number and a « Suivre mon colis » link to the carrier's page when the order has a tracking number at that moment, and the « Suivre ma commande » button. Marketplace orders and external accounts receive nothing, as with the other order emails, and marking a shipped order as shipped again does not write twice.

**No migration.**

## 2026-10-10 · v1.61.2 · build CUKQTP

### Admin

- **The carts page lists every product of a cart.** A row used to show its first three products and « +2 more » for the rest; it now shows them all, each with its quantity.

**No migration.**

## 2026-10-10 · v1.61.1 · build JII33B

### Admin

- **A Vinted item can carry the link to its listing.** The item page has an optional « Vinted link » field, filled in once the listing is posted. Only an https address on one of Vinted's own sites is accepted. The link shows as « View on Vinted » on the item page and on its row in the list, and opens in a new tab.

**Migration:** one, run with `php artisan migrate`, adding a `vinted_url` column to `vinted_items`. No data changes.

## 2026-10-10 · v1.61.0 · build YAWCFW

### Storefront

- **Google may show the large product photos.** Every page that search engines can index now tells Google it may use the full-size images in search and Shopping, which Merchant Center asks for.

### Admin

- **Vinted has a page of its own, for what is sold there and nowhere else.** The Vinted card on the Marketplaces page opens a list kept by hand: a photo, a title, what the lot cost and how many pieces are left. These items are not products, so none of them can appear on the shop. An item whose last piece is sold moves to a « Sold out » tab.
- **Each Vinted item keeps its purchases.** « Add stock » on the item page records more pieces bought, with what that lot cost; the cost per piece is the average over every lot. A lot entered by mistake can be removed, except the first one, and only while the stock left still covers it.
- **Each sale on Vinted is recorded with its price.** « Sold » on the item page asks what the piece went for and takes it off the stock. The item page lists every sale with its margin against the average cost, and the list shows what each item brought in and its profit, a loss in red. Removing a sale puts its piece back.
- **Product photos are kept up to 1600 px.** A photo uploaded larger than 1000 px is now saved at its own size, up to 1600 px, so Google counts it as high resolution. Smaller photos are still brought up to 1000 px, and the photos already on file are left as they are.

**Migration:** three, run with `php artisan migrate`, creating the `vinted_items`, `vinted_item_lots` and `vinted_item_sales` tables. No data changes.

## 2026-10-06 · v1.60.0 · build DANSZT

### Storefront

- **Customers can sign in with Google.** The login and register pages open with « Continuer avec Google », above the e-mail form. A first visit opens the account, name and address taken from Google, with the same welcome e-mail and new-customer notice as the form; a returning customer is recognised by their Google account, so a changed address on the Google side changes nothing. The terms are stated under the button, since this path skips the register form's checkbox.
- **An existing account is joined only when Google answers for its address.** A Gmail address, or one on a Google Workspace domain, signs into the account already holding it. Any other address is sent back to its password, since Google only checked it once. Admin and banned accounts are refused, each with its own message under the button.

### Admin

- **The customer list shows how each customer signs in.** A « Sign-in » column reads Google once the customer has used it, Email otherwise, and the CSV export carries the same column.

**Migration:** one, run with `php artisan migrate`, adding a `google_id` column to `users`. No data changes. `composer install` is needed on deploy: Laravel Socialite joins the dependencies. The button stays hidden until `GOOGLE_CLIENT_ID` and `GOOGLE_CLIENT_SECRET` are set, from an OAuth client whose redirect URI is `https://armooutdoor.fr/auth/google/callback`.

## 2026-10-05 · v1.59.1 · build MPXHLG

### Admin

- **The sales journal shows the time of each sale and sorts by it.** Each order and refund line now shows its time under the date, and the lines of a day follow that time instead of the invoice number, hand-written entries closing their day. The time is on screen only: the PDF journal keeps the date alone, and months already filed are not flagged as out of date by the new order.

**No migration.**

## 2026-10-04 · v1.59.0 · build FNTHY7

### Admin

- **A refund now gets its own line in the sales journal.** For an order marked refunded from 1 October 2026 on, the sale stays a normal line in the month it was placed, and a refund line numbered `RFD-<order>` goes in the month it was refunded, mirroring the sale with its total, fees and bonus negated. The month's totals deduct it, the footer counts it apart (« 1 sale · 1 refund »), the month list counts it as an entry, and the PDF journal prints it too. Refunds marked before that date stay struck through and left out, so months already filed do not change.
- **Refunded orders have a refund note to download.** The order page offers « Download refund note » beside the invoice: a « Remboursement » PDF numbered `RFD-<order>`, dated the day of the refund, referring back to the original invoice and ending on the amount given back. The admin invoice now shows the sale as it was billed, without netting the refund; the invoice customers download is unchanged.

**No migration.**

## 2026-10-04 · v1.58.1 · build OEZ5J3

### Admin

- **An order line with no known cost now counts at 0,01 € per unit.** An order holding a product with no purchase history, a custom line entered without a cost, or a deleted product used to lose its « P. costs » and « Profit » figures entirely, even when its other lines had costs. Those lines now count at one cent a unit, so the order list, the orders page Profit card and the dashboard all show a figure. Only an order with no lines at all still shows a dash.
- **The orders page Profit card leaves refunded orders out.** A refunded sale made no profit, so the card now skips it, as the dashboard already did. Its « on X of Y orders » note still counts every sale, so it says how many it left out.

**No migration.**

## 2026-10-03 · v1.58.0 · build 7KPLWX

### Admin

- **Every add-to-cart is now logged on the server.** Each successful add is recorded with its quantity, price, and the session or signed-in customer, independent of the browser's own analytics events, so the record stands even for a visitor who blocks analytics scripts, and even when the browser event fires on an add that the server itself ends up rejecting.
- **The analytics page shows which products get added to cart.** A new « Top added to cart » table, alongside Top products and Top categories, ranks products by number of adds within the selected range, with units and potential revenue.

**Migration:** one, run with `php artisan migrate`, creating the `cart_add_events` table. No data changes.

## 2026-09-30 · v1.57.4 · build IDDYCH

### Admin

- **Vinted Go orders get a tracking link.** The admin order page now links a Vinted Go tracking number straight to its vintedgo.com tracking page, the same as every other carrier, instead of leaving the number as plain text.

**No migration.**

## 2026-09-29 · v1.57.3 · build Q8XN3P

### Admin

- **Austria joins the admin order country list.** Orders from marketplaces can now carry an Austrian address, on the shipping and billing side alike; the manual order form and the admin API both accept it. The shop's own checkout still ships to France only.

**No migration.**

## 2026-09-28 · v1.57.2 · build BTMOSB

### Admin

- **Every Vinted Go relay point is named « Locker Vinted Go ».** Vinted picks the locker, so the name is fixed: whatever the manual order form or the admin API sends, the order is saved with « Locker Vinted Go ». In the form, the pickup point name shows it and is locked while Vinted Go is selected. Placing a Vinted Go order no longer asks for a relay name, only its address (address, postal code, city). Other relay carriers keep the name that is typed. Existing Vinted Go orders are renamed the same way, their address kept, so a relay point that repeated the customer's name no longer prints it twice.
- **The « Edit relay point » modal from v1.57.1 is removed.** With the name fixed, it has no use.

**Migration:** one, run with `php artisan migrate`, renaming the relay point of existing Vinted Go orders to « Locker Vinted Go ». No schema change.

## 2026-09-28 · v1.57.1 · build 2JXBM1

### Admin

- **A Vinted Go order's relay point can be edited by hand.** Vinted picks the locker, and it is often only known from the label. On a Vinted Go order, an « Edit relay point » link under the relay block in the Shipping card opens a modal with the locker's name, address, postal code and city, all required and pre-filled with the current relay point. It reads « Add relay point » when there is none yet. It is offered at any status past draft, shipped included, and only changes the order's relay point: the customer's own address is untouched. Other relay carriers do not offer it, since their relay point is the customer's own choice. The change is written to the activity log.

**No migration.**

## 2026-09-28 · v1.57.0 · build 1GVZWT

### Admin

- **A new carrier, Vinted Go, for manual orders only.** It is a relay (locker) carrier at 0 € by default, for parcels sold on Vinted and shipped with its label. The manual order form and the admin API can pick it, with the locker as the relay point; customers never see it. It has no tracking link and no logo yet.
- **A carrier can be kept off the checkout.** A new « manual only » flag keeps a carrier out of every customer-facing list: checkout, cart, shipping estimate, discount codes, the home page's free shipping line and the product page's structured data, where a 0 € carrier would have read as free shipping. Placing an order with one is refused. In shipping settings the carrier keeps its price card, tagged « Manual orders only », and cannot be picked for free shipping. The product form no longer lists it, since that list only restricts checkout.
- **The admin API lists the carriers.** `GET /api/admin/carriers` returns every carrier with its id, slug, method, price, and whether it is active and manual only, so a draft order can take the right `carrier_id`: ids differ between databases. Documented in `docs/admin/api/carriers.md`.

**Migration:** one, run with `php artisan migrate`, adding a `manual_only` column to `carriers` and creating the Vinted Go carrier, since a deploy never runs the seeder.

## 2026-09-26 · v1.56.0 · build 6NC64H

### Admin

- **The customer list shows each customer's last visit.** A « Last visit » column after Joined: the last page the customer saw while signed in, taken from the shop's visit log. It reads « Today » or « 3 days ago », with the exact date and time on hover. A customer with no signed-in visit shows a dash, whose hover explains that visits have only been recorded since 29 August 2026. Browsing while signed out cannot be tied to anyone, so it does not count. The column costs the list no query per row.

**Migration:** one, run with `php artisan migrate`, adding an index on `site_visits` (user, date) so each customer's latest visit is a quick lookup. No data changes.

## 2026-09-25 · v1.55.1 · build 1IPL33

### Admin

- **Marking an order as shipped warns about a missing label or package photo.** When either is missing, the « Mark as shipped? » modal lists it in an amber box, each with an « Upload it » link that closes the modal and jumps to its upload block, and the button reads « Mark as shipped anyway ». It follows the same rules as the Missing tabs: « I have no picture available » counts as having the photo, and a label is only asked for on orders placed since 1 September 2026. It is a reminder, not a lock: shipping anyway still works, and the activity log says what was missing. With nothing missing, the modal is unchanged.

**No migration.**

## 2026-09-24 · v1.55.0 · build 184WH2

### Admin

- **The NaturaBuy page shows how many photos each listing has on NaturaBuy.** Their API returns no photos, so the count is read from each listing's public page. A « NB photos » column sits next to our Photos column: an amber chip when the listing has fewer photos than our shop, so the ones worth adding photos to stand out, a dash until the listing has been read, and the date of the last read on hover.
- **One page a minute, each listing once a week.** A new command, `naturabuy:count-photos`, runs every minute from the scheduler and reads a single open listing: never-read listings first, then the one read longest ago. A listing is not read again for 7 days, and one whose page cannot be read keeps its last count and is tried again the next day. `php artisan naturabuy:count-photos --listing=<id>` reads a given listing at once. A resync from the API leaves the count alone.

**Migration:** one, run with `php artisan migrate`, adding a nullable `photo_count` and `photos_checked_at` to `naturabuy_listings`. The counts then fill in by themselves through the minute scheduler.

## 2026-09-24 · v1.54.0 · build 84GFM9

### Admin

- **The NaturaBuy page says how many photos each product has on our shop.** A « Photos » column in both tables: on the listings, after Catalogue, for the product the listing is matched to, and a dash when it matches nothing here; on the tab of products missing from NaturaBuy, after Stock. It counts the main photo plus the gallery, what a product page shows. None reads as a red chip and one as an amber chip, so the listings short of photos stand out; two or more is a plain number. It costs the page no extra query.

**No migration.**

## 2026-09-24 · v1.53.1 · build ZF0634

### Admin

- **A Vinted order shipped with Mondial Relay links to Vinted's own tracking page.** Vinted books its Mondial Relay labels under its brand code V2, so the tracking number on the order page now opens `mondialrelay.fr/suivi-de-colis?codeMarque=V2&numeroExpedition=…`, found by number alone. Mondial Relay orders from the shop or another marketplace keep the link with the number and postcode. A Vinted order is recognised by the marketplace name saved on it.
- **The Mondial Relay postcode comes from the billing address first.** The link that carries a postcode now takes the billing address's, then the shipping address's, then the relay point's, whichever is filled in first. With none of them, the number stays plain text, as before.

**No migration.**

## 2026-09-23 · v1.53.0 · build GA7H7E

### Admin

- **An order keeps a photo of the packed parcel.** Under the shipping label, the Shipping card has a « Package photo » block: drop a JPG, PNG or WebP on it, or click, and it is saved as soon as it is chosen. It then shows in the same card as the label, with the photo in place of the file icon and an Open button for the full size. It can be replaced or removed. The file is private, like the label: no address of its own, admins only.
- **The package photo is stored as WebP.** Converted on upload like the shop's other images, its long side capped at 2000 px, so a phone photo drops from several megabytes to a few hundred kilobytes. It is turned the way the phone was held, so a portrait shot is not saved lying down. Photos uploaded before this release stay as they were.
- **« I have no picture available ».** On an order with no photo, this button under the upload takes it off the Missing package picture tab, and the block then says who marked it and when, with an Undo link. Uploading a photo later clears the mark.
- **Two new tabs on the order list, after Refunded.** « Missing package picture » lists the orders with no photo and no « none available » mark, whatever their status. « Missing shipping label » lists the orders with no label placed since 1 September 2026; labels from before that date were not kept, so older orders are left out. Lettre suivie orders count in both. Drafts, archived and test orders stay out, as in the Orders tab.
- **Admins can leave notes on an order.** A « Notes » section under the status history: any admin, owner or staff, can add a note, signed and dated, newest first. Notes are never shown to the customer, on any page, email or document. A note is not rewritten; its author, or the owner for any note, can delete it after a confirmation modal. Adding and deleting are written to the activity log.
- **The order list counts its tabs in one query.** The status tabs, the Orders total and the two Missing tabs now come from the same grouped count.

**Migration:** three, run with `php artisan migrate`: a nullable `package_photo_path`, then a nullable `package_photo_unavailable_at` and `package_photo_unavailable_by_user_id` on `orders`, and a new `order_notes` table. Orders already saved are untouched.

## 2026-09-23 · v1.52.0 · build VFF1B8

### Admin

- **A draft order can hold lines that are not in the catalogue, through the admin API.** In `POST` or `PATCH /api/admin/orders`, an item with a `name` and no `product_id` is such a line: it needs a `price` and a `quantity`, and can carry a `sku`, a `variant_label` and a `weight_grams`, which counts toward the automatic shipping price. Catalogue and off-catalogue lines mix freely on one order. The web order form is unchanged and still takes catalogue products only.
- **Validating the draft takes stock for the catalogue lines only.** An off-catalogue line has no stock to take. It shows on the order page, the invoice and the delivery slip with its name, SKU and variant label.
- **Such a draft is edited through the API, not the web form.** The web form cannot show an off-catalogue line and would drop it on save, so its « Edit draft » button is hidden for these drafts, the edit page sends you back with a message, and a submitted form is refused.
- **An off-catalogue line can carry its cost.** An optional `cost` per unit, incl. VAT, fills the order's product cost, so P. costs and Profit can be worked out. Without one they stay unknown rather than counting the item as free.
- **The dashboard's top products leave off-catalogue lines out**, since there is no product to rank.

### Documents

- **A line with no image shows a placeholder picture on the invoice and the delivery slip**, instead of an empty cell. That covers off-catalogue lines, and any older line whose image is empty.

**Migration:** two, run with `php artisan migrate`, adding `is_custom` (false by default) and a nullable `unit_cost_incl_vat_cents` to `order_items`. Lines already saved are untouched.

## 2026-09-22 · v1.51.2 · build 873C0E

### Admin

- **A purchase order line received at 0 offers no label buttons.** Once an order was allowed to be completed short, a line nothing ever arrived for could still show « Edit label » and « Download label »: there is nothing to put a label on, so that cell now stays empty, while a line actually received still offers both.
- **Remaining reads as a dash, not a number, once an order is done.** On a received or cancelled order, a line's Remaining column used to keep counting what never arrived as if it were still expected, and a line received in full showed 0 for the same reason. Neither is really "remaining" on a finished order, so every line now shows a dash there instead — the number stays real for a line still open, where more genuinely could still arrive.

**No migration.**

## 2026-09-22 · v1.51.1 · build 2XAYL6

### Admin

- **A partially received purchase order can be marked complete.** A « Complete » button sits next to Cancel once the order is partially received, owner-only. It joins the received ones as it stands, without the rest ever being received: no stock is added for units that never arrived, only what was actually scanned in counts. Offered only once something has landed — a sent order with nothing received yet is still cancelled, not completed — and a completed order takes no more stock and cannot be completed or cancelled again.

**No migration.**

## 2026-09-22 · v1.51.0 · build NJT08J

### Admin

- **An order keeps its shipping label as a PDF.** The Shipping card of an order has a « Shipping label » block under the tracking form: drop a PDF on it, or click, and it is saved as soon as it is chosen. The label is then a small file card with an Open button, which shows the PDF in a new tab so it can be printed again without going back to the carrier. Once a label is there, replacing or removing it is a quiet « Replace · Remove » line under the card, and removing asks first. One label per order, 10 MB at most, checked on its contents and not on its name. Drafts have none.
- **The file is private.** It is kept off the public folder, with no address of its own, and only signed-in admins can open it, since a label carries the customer's name and address. Uploading again deletes the old file, and uploads and removals are written to the activity log.

**Migration:** one, run with `php artisan migrate`, adding a nullable `shipping_label_path` column to `orders`. Orders already saved are untouched.

## 2026-09-21 · v1.50.2 · build C4Y96O

### Admin

- **The Vinted title Claude writes is 60 characters at most.** Vinted cuts the display around 60 characters on a phone, so a longer title was never read whole. Claude now aims for 40 to 60 characters: the product's name first, then only what the room allows, the other name buyers search for and one or two details from the sheet. If the name alone comes close to 60, it is enough. The field itself still takes 100, and a title Claude sends longer than 60 is kept as it comes, not cut.

**No migration.**

## 2026-09-21 · v1.50.1 · build 9ES3KW

### Admin

- **The Vinted title Claude writes starts from the product's own name.** It used to be rewritten from scratch and no longer looked like the product it sold. Claude now keeps the name's words and order, cleaning it up where needed (stray capitals, a word tacked on at the end) and putting it in correct French, then adds the other name buyers search for and the concrete details the sheet gives: material, pattern, size, colour. The length (75 to 100 characters) and the words Vinted's moderation refuses are unchanged.

**No migration.**

## 2026-09-21 · v1.50.0 · build KUBZT2

### Admin

- **A product can be sent to Cdiscount with a title and a description of its own, written by Claude.** Octopia files a product by reading its title and description, and the shop's, which list every use of the article, moved products to another category than the one chosen. The Cdiscount page of a product now has a « Title and description for Cdiscount » panel, and one « Write with Claude » button fills both from the product sheet, for the category chosen. Nothing is written until you ask, and nothing is saved until you press Save. A title and a description saved there are sent instead of the product's name, the meta description and the long description, and the shop's rich HTML description is not sent with them, or it would bring back what they leave out. Left empty, the product's name and the meta description, or the long one, are sent as before.
- **What Claude is asked to write.** The article as the chosen category names it, then what the sheet states: material, pattern, size, weight. A title of 50 to 110 characters, never more than Octopia's 132, that reads as a catalogue label, and a description of three to five plain sentences. Every claim has to trace to a line of the sheet, so no care advice, no promise of durability, no situation of use and no accessory that the sheet does not give, and the sheet's « Style » and « Utilisation » lines, which are lists of uses, are not carried over. It describes an article as the kind of article its category says and never as another, so it is not a way of moving a product into a category it is not in. It is written on Sonnet, which answers in about three seconds. Read what it writes before saving: it is published as it stands.
- **A variant's own wording follows the title.** Each variant is a sheet of its own on Cdiscount, so a long title is cut before that wording, never through it.
- **The Cdiscount page of a product is laid out with room.** It had a full-screen width that put a label and its cost a screen apart, sections that touched, and 27 attributes in one wall. It now has a readable width and a card for each section. The attributes are grouped as Required (what Octopia refuses the product without), Recommended, and a closed « Other attributes » group that opens when something in it is answered, or when Claude fills a field in it, each group saying how many are answered. The delivery ways are a list with their costs beside them, and Save is a bar that stays in reach.

**Migration:** two, run with `php artisan migrate`, adding a nullable `description` and a nullable `title` column to `cdiscount_listings`. Listings already saved are untouched.

## 2026-09-21 · v1.49.2 · build W7C8LQ

### Admin

- **A product sent to Cdiscount carries its variant group reference in a variant category, even without variants.** Octopia refused a plain cap with « la référence de regroupement des variants est obligatoire pour cette catégorie variante »: some categories are variant categories, in which every product needs that reference, whether or not it has variants, and only products with variants were sending it. Such a product now sends its own reference, the same one its variants would share. A category that is not a variant one is unchanged.
- **The kind of a category is kept when it is read.** A category read before this change is asked about once, the first time a product of it is sent, and kept, so nothing has to be refreshed by hand. If Octopia cannot answer, the send stops with its message and sends nothing.

**Migration:** one, run with `php artisan migrate`, adding a nullable `is_variant` column to `octopia_templates`. Categories already read keep everything else they had.

## 2026-09-21 · v1.49.1 · build HG2Q5Q

### Admin

- **The Cdiscount page has room to breathe.** It kept the full width of the screen, which spread every table's columns a hand's breadth apart, and had grown a step at a time. It now has a readable width and three labelled sections: the category, the lines, and what was sent to Octopia. The category line is a row of facts (its code, how many attributes it asks and how many are required, when it was read), the search is a compact card with a clean list of matches, and the lines table has columns of set widths so the EAN, the reference, the sheet state and the offer line up in every row.
- **The two steps of selling are cards of their own.** « Send the products » and « Put them on sale » sit side by side, numbered because the order is the point, each with a sentence saying what it does and its button at the foot, level with the other.
- **Each batch sent to Octopia is a card that says where it stands.** Its header gives the kind (Products or Offers), when it was sent and checked, the package, and a summary such as « 2 rejected » or « 2 integrated », with « Check the result » beside it. All the results tables share one column layout, and Octopia's messages, which it words in French and English at once, show their French half, the whole one on hover. The error already shown in the banner at the top is no longer repeated under the table and under the buttons.
- **On a phone the tables scroll sideways in their own box** instead of squeezing a name to one letter per line, and the two steps stack.

**No migration.**

## 2026-09-21 · v1.49.0 · build FCX6M1

### Admin

- **A « Fill with Claude » button on a product's Cdiscount page fills the category's attributes from the product sheet.** It appears once a category is chosen, where the Anthropic key is configured. Claude reads the name, brand, weight, characteristics, meta description, the long description and, for attributes answered per variant, the variants' labels and references. It fills only the attributes still empty, never replaces an answer already given, and leaves blank what the sheet does not state. Nothing is saved until you press Save. The fields it filled are highlighted, and a line under the strip names the required attributes still to answer.
- **Everything Claude answers is checked against the category before it reaches the form.** For an attribute with a closed list, only one of Octopia's own options is kept, in its own spelling: a colour that is not on the list is dropped. A numeric attribute keeps a plain number, several values are checked one by one and joined by semicolons, and a code the category does not have is dropped.
- **Six attributes may be assumed when the sheet is silent, and are marked as such.** Genre, Type de public, Famille de sport, Taille, Pays d'origine and Conseils d'entretien follow a rule stated for each (Mixte and Adulte when the article names no gender or age, Taille unique for an accessory sold without sizes, and so on). Claude declares each value as read from the sheet or assumed, and an assumed one gets a dashed border and an « Assumed, check it » tag, and is named in the message, so it is read over before saving. Any other attribute stays strict: an assumption on it is refused. The country of origin and the care advice are statements to the customer, so check them.
- **Offers sent to Octopia now carry all three taxes, at zero.** Cdiscount France rejected the offers for lacking an eco-tax and a D3E tax, though Octopia's documentation lists them as optional. VAT, Ecotax and Deatax are all sent as 0, and the VAT setting of the Offer panel is removed since it no longer has any effect. A listing saved earlier with another VAT is not sent with it. The offers rejected before this must be sent again.
- **« Check the result » says where an offer package stands.** Octopia has no results for a package it has not finished processing, and asking early was answered with an error. The page now says the package is still being processed, with its state, and to check again in a minute. Octopia's refusals are shown by their own title instead of a screenful of JSON, and a rejected offer no longer starts with a stray colon.

**No migration.**

## 2026-09-21 · v1.48.1 · build EKDKW9

### Admin

- **Products sent to Octopia carry their meta description as their description, when they have one.** Octopia files a product by reading its description, and the long one, full of the uses and materials of the article, kept sending products to another category than the one chosen. The meta description says what the article is in a couple of sentences, which is what the category is meant to be read from. A product without a meta description sends its long description as before, and the « Description » check on the Cdiscount page reads the same value, so a product with only a meta description counts as having one.

**No migration.**

## 2026-09-21 · v1.48.0 · build ZL3FJY

### Admin

- **Cdiscount now works through Octopia's API, and the Excel templates are gone.** A category is read straight from Octopia with the seller's credentials instead of from an .xlsm file Octopia gave out: the Cdiscount page has a search over Octopia's 7,600 categories (by name or 6-character code, accents and case set aside), a « Read it » button that keeps what the category asks, and « Refresh from Octopia » to read it again. The upload, the parser and the filled-file download are removed. The category codes are the same ones the templates used, so answers already given on products stay valid. The credentials are three variables, `OCTOPIA_CLIENT_ID`, `OCTOPIA_CLIENT_SECRET` and `OCTOPIA_SELLER_ID`, and until they are set the page says so instead of offering a search that can only fail. If Octopia refuses them, the page shows its answer rather than « no match ».
- **Each product has an Offer panel on its Cdiscount page**, beside the category's own attributes: condition, a markup on the shop price, VAT, preparation time, and each way of delivering (tracked, signed, Mondial Relay) with its cost and the cost of each further item. Until a product has settings of its own the defaults stand: 40% markup, 0% VAT, one day to prepare, delivery at 3 €, 5 € and 0 €. A « Sold on Cdiscount at » block shows the price the customer will pay, one per variant, and follows the markup as it is typed. A promotion goes out with the undiscounted price struck through, and the stock is the shop's own, variant by variant. The product page gets a fourth mark, Offer.
- **The Cdiscount page sends to Octopia in two steps.** « 1. Send the products » creates the product sheets in Octopia's catalogue, « 2. Put them on sale » sends the price, the stock and the delivery. Lines with something missing (an EAN, a description, a photo, a required attribute, the offer) cannot be ticked, and the page names what is missing beside each. Pictures must be served over https, so a send from a site served over http is refused: send from production. Both steps ask for confirmation.
- **Octopia's answer is kept and shown per line.** Each batch is listed with its package id, and « Check the result » asks Octopia what became of it: Integrated, Refused, Rejected or still being processed, with Octopia's own error messages next to each line. Nothing is retried by itself when a send goes wrong, so a batch is never submitted twice.

**Migration:** three, run with `php artisan migrate`. The first drops the Excel file columns of `octopia_templates` and adds `synced_at`, the second creates `octopia_submissions`, the third adds `offer` to `cdiscount_listings` and `kind` to `octopia_submissions`. Categories and answers already saved are kept. Before sending from production, add the three `OCTOPIA_` variables to its `.env`.

## 2026-09-20 · v1.47.0 · build JL80PR

### Admin

- **A product can have several Vinted listings.** The same article can be posted again with other wording or other photos, and each draft is written and kept on its own. « Vinted listing » on the product page now opens a list of the product's drafts, and a New listing button starts another, blank: nothing is carried over from the product page or the other drafts. The draft that existed before is kept as it was and becomes the first of the list.
- **The list shows each draft at a glance.** Its id, the first Vinted photo, the title with the opening of its description, the price, the four marks of the product page (title, text, price, photos, filled when done), and when it was saved. The product page follows the oldest active draft for its marks and says how many drafts there are when there is more than one.
- **Each draft has a page of its own**, with the same fields, copy buttons and photos as before, at its own address. A draft can only be opened or changed through its own product.
- **Two tabs, Active and Archived, each with its count.** Archive takes a draft out of the working list without losing its wording or photos, and Restore brings it back. A draft cannot be deleted, only archived. An archived draft no longer speaks for the product on its page.
- **« Write with Claude » avoids repeating the product's other drafts**, archived ones included, as it already does for the listings of neighbouring products in the category, so that two drafts of one article do not open with the same sentence.

**Migration:** two, run with `php artisan migrate`. The first replaces the one-draft-per-product constraint on `vinted_listings` with a plain index. The second adds a nullable `archived_at` column. Existing drafts are untouched and none is archived.

## 2026-09-19 · v1.46.0 · build 6PY04Q

### Admin

- **The Cdiscount card on the Marketplaces page opens a page of its own.** Octopia takes no feed: it takes the Excel template of a category, filled in. The page keeps the templates uploaded from Octopia, one per category, and gives back the same file with the chosen lines written in, macros and drop-down lists untouched. The card shows how many templates are kept and is no longer faded.
- **Each product has a Cdiscount listing page.** It picks the category whose template describes the product, then asks that category's own attributes, one field per column of the template with its constraint beside it. Answers can be given once for the product or, for the attributes that differ, per variant. A link from the product page shows how far the listing is: category chosen, an EAN on every line, and the required answers.
- **The export writes one line per variant, starting at row 9**, the template's first data row, with the variant's own answers winning over the product's. Descriptions go in as plain text, since the template refuses HTML. The file is named after the category, date and time, and never passes 40 characters, extension included.
- **The template's own layout is kept.** Text goes through the file's shared string table and the sheet's declared range is widened to hold the lines, so a reader that trusts either sees the products. Octopia only accepts image addresses in https, so the page warns when it is used from a site served over http: export from production.

**Migration:** one, run with `php artisan migrate`, creating the tables that hold the templates and the Cdiscount listings.

## 2026-09-19 · v1.45.0 · build NT7Y6F

### Admin

- **The NaturaBuy Not listed tab can be filtered by availability.** A dropdown next to the search offers In stock, Last pieces, Restocking, At supplier and Out of stock, the same states as the chips in the Availability column, and combines with the search and the paging. An unknown value is ignored and shows every product. The tab count still counts all unlisted products.
- **« Write with Claude » no longer writes Vinted listings that read alike for neighbouring products.** The same article sells in several colourways, one product each, and each listing was written without knowing the others: three cagoules came back with titles differing by one word, which Vinted reads as duplicates. The brief now carries the listings already written for the category's other products, titles and a first line of description, and asks for another opening, another turn of phrase and another pick of facts. The wording varies, never the facts.

**No migration.**

## 2026-09-17 · v1.44.2 · build 1VBFBO

### Admin

- **« Write with Claude » now writes Vinted titles that say what the article is.** It used to hand back the catalogue name with its adjectives stacked up, which reads as a list of keywords rather than a listing. A title now opens with the article itself, capitalised, then the brand, then the word a buyer actually searches it by when the sheet words it differently (a cagoule is also looked for as a cache-cou), then the sheet's concrete facts: material, pattern, size, colour, capacity, number of pieces. Empty words such as « qualité », « pratique » or « professionnel » are refused, as is anything belonging in the description.
- **Titles use the room Vinted gives them.** The field takes 100 characters, not 60, and the instruction aims for 75 to 100, since the title is where the search happens and a forty-character one loses buyers. Nothing is invented to fill the space, and the first sixty characters still have to identify the article on their own, because that is where Vinted cuts the display on a phone. The title counter and hint on the listing page follow the same 100.
- **Camouflage patterns follow the catalogue's naming rule** in the listings too: named by family (multi-terrain, désert, forêt, neige), never « CP », with « type Multicam » kept to a single mention in the description.

**No migration.**

## 2026-09-17 · v1.44.1 · build 3VG112

### Admin

- **A product with variants stays in NaturaBuy's Not listed tab until every variant is listed.** It used to leave the tab as soon as one variant matched a listing, so the sizes or colors still missing from NaturaBuy went unnoticed. Every active variant now needs a listing, matched exactly or by code prefix as before, whatever its stock. A variant without a SKU can match nothing and keeps its product in the tab, and inactive variants are ignored. The tab count follows the same rule.
- **A partly listed product names the variants still missing** under its title, each with its label and SKU, or "no SKU". A product with no variant listed yet keeps its row as it was.

**No migration.**

## 2026-09-17 · v1.44.0 · build H9ONP2

### Storefront

- **A variant can show up to three photos on the product page.** Selecting a variant that has photos of its own replaces the gallery with them: the main image, the thumbnails beneath it and the full-screen viewer. Selecting a variant without photos brings back the product's own gallery. The page opens on the photos of the variant selected by default, so nothing flickers on load.

### Admin

- **Each variant card has three photo slots: Main photo, Photo 2 and Photo 3.** Each slot has its own Add or Replace button and, once filled, a Remove box, a JPG download and a click to view it full screen, with arrows stepping through that variant's photos only. Saving closes up emptied slots so the first is always the main photo, the one the variant chip, cart, checkout and orders show. Replacing or removing a photo, or deleting the variant, deletes the old file.
- **Variant photo downloads are named after the variant SKU and position**, `_1.jpg` to `_3.jpg`, like the product's own photos.
- **The admin API lists a variant's photos** in a new read-only `images` field, main photo first, next to `image`.

**Migration:** one, run with `php artisan migrate`, adding nullable `image_2` and `image_3` columns to `product_variants`. They start empty, and every existing variant keeps its photo as the main one.

## 2026-09-17 · v1.43.3 · build MM5PNR

### Admin

- **Every photo on the product edit page can be downloaded as a JPEG.** Each saved tile in the Images panel and each variant's own photo has a JPG link beneath it that hands over the full-size image, converted from the WebP the shop stores. Tiles are named after the SKU (or the slug when there is none) and their saved position, the cover being `_1`; variant photos are named after the variant's SKU. The "Cover as JPG" button stays where it was.
- **Clicking a photo on the product edit page opens it full screen.** A click without dragging on a tile, saved or just dropped in, or on a variant photo opens a viewer whose arrows, left/right keys and swipes step through the set it came from, in on-screen order. Esc or a click beside the image closes it, and Enter on a focused tile opens it too. Dragging a tile still reorders it.
- **The NaturaBuy listings offer to copy our title and long description.** Every listing matched to a catalogue product, and every product on the Not listed tab, has "Copy title" and "Copy description" buttons under its title. The description is copied formatted, rewritten for NaturaBuy's basic editor so the bold survives the paste: headings become bold paragraphs, bold and italic use the tags that editor writes, and lists become bulleted lines. Plain text goes along for editors that take nothing else.

**No migration.**

## 2026-09-17 · v1.43.2 · build 7JIMT4

### Admin

- **The ammunitions list now shows stock and price per caliber**, right in the header: total rounds on hand and the weighted average price paid, pooled across every ammunition of that caliber rather than read off a single one.
- **Clicking a caliber narrows the table to it.** The KPI row itself never filters out, so every caliber's totals stay visible while you're looking at just one of them; clicking the active caliber again clears the filter.
- **Fixed low-contrast chip text** on the ammunitions pages, which used the muted text color over a near-transparent background.

**No migration.**

## 2026-09-16 · v1.43.1 · build JUYPTF

### Admin

- **A sized product whose variants all have a GTIN no longer sits in the Missing GTIN tab forever.** The tab and its count only checked the product's own `gtin` column, which a sized product never sets since the code lives on each variant instead. It now follows the same rule the Missing SKU tab already uses: a product drops out once nothing is left to fill in, on the product or on its variants.

**No migration.**

## 2026-09-16 · v1.43.0 · build 59CT66

### Admin

- **A new FFTIR section tracks weapons, ammunition and range sessions**, reachable from the nav next to Accounting, owner-only. Weapons and ammunition are permanent records (a type or caliber picked from a fixed list, an optional price) that can be corrected but not deleted, so stock and cost figures stay trustworthy over time.
- **Ammunition keeps a full stock ledger.** Adding stock records the price paid for that batch; the price shown per round is the weighted average across every priced addition rather than a typed-in figure, so it follows what was actually spent rather than what was last entered.
- **A session logs a range visit as one or more weapon, caliber, distance and quantity lines.** A line can name the exact box of ammunition used, which deducts its stock and refuses ammo of the wrong caliber for the weapon, or be left as "don't know / any" when the box isn't remembered, which records the caliber and rounds fired without touching any box's stock. Deleting a session, or correcting a single line afterward, reverses whatever stock it had deducted and reapplies the new amount: the original ledger entries stay put, and an offsetting one is added rather than history being rewritten.
- **The weapons list shows rounds fired and price per round fired**, amortizing the weapon's own price over every round tracked through it and adding the ammunition's cost, falling back to the caliber-wide average price for lines that only named a caliber.

**Migration:** thirteen, run with `php artisan migrate`: the `fftir_weapons`, `fftir_ammunitions`, `fftir_ammunition_stock_movements`, `fftir_sessions` and `fftir_session_lines` tables, plus the price, quantity, type and caliber columns added along the way. All start empty, and nothing outside FFTIR reads them.

## 2026-09-15 · v1.42.5 · build H6WN3D

### Admin

- **« Write with Claude » now writes Vinted listings within Vinted's catalogue rules.** A generated balaclava listing was flagged: it named airsoft and described the balaclava worn under a helmet or a mask. Vinted bans replicas such as airsoft and BB guns, and the instruction neither listed those words nor kept them out of how it introduced the shop. It now spells out what Vinted bans (weapons and ammunition, replicas, pointed knives, official army, police or emergency uniforms and insignia), keeps a much longer list of words out of every title and description, describes face coverings as protection against cold, wind, sun or dust, and allows no links, platform names or unrelated brands.
- **An item Vinted bans outright is no longer renamed until it passes.** The generator titles it « Article interdit sur Vinted », says which rule it breaks, and leaves the price field as it was.

**No migration.**

## 2026-09-14 · v1.42.4 · build V8PL2N

### Admin

- **The product list can be narrowed by AI review.** Next to category and supplier, a filter shows only pages already reviewed, or only those still waiting. It holds across tabs.
- **The same bar now filters by SEO lengths.** OK keeps products whose title sits in 20–60 characters and whose meta description sits in 80–160, the ranges the SEO column already checks. Off keeps the rest.

**No migration.**

## 2026-09-14 · v1.42.3 · build T4KQ8M

### Admin

- **The received purchase orders list now counts valid labels.** After Created, a chip shows how many lines can print, from the same four checks as the order page. Green when every line is ready, amber when some are, red when none are. Open, draft and cancelled tabs stay as they were.

**No migration.**

## 2026-09-14 · v1.42.2 · build R7NH4C

### Admin

- **A received line now says what still blocks its label.** Instead of a GTIN chip, each fully received row lists the gaps Catalog › Labels already checks — title, subtitle, SKU, GTIN — named the same way and read from the size when the line is a size, not from the product. A line that can print shows nothing above the buttons.
- **Download label takes the ready green when it can go.** The live button is tinted like the other ready chips, so it stands out from the grey Edit label beside it. An article still short of something keeps the grey, disabled button.

**No migration.**

## 2026-09-14 · v1.42.1 · build B6QT9L

### Admin

- **A fully received purchase order now offers its labels from the line.** Once every unit has arrived, each row carries two buttons at the end. Edit label opens Catalog › Labels in a new tab, already filtered on that product. Download label prints the sheet when the article has a title, a subtitle, a reference and a barcode — the same four Catalog › Labels checks before it offers the button.
- **A size ordered as a variant downloads that size's sheet.** An article still short of something keeps the download button in place but switched off, so the row does not rearrange. A line whose product has since been deleted keeps the column and says nothing.

**No migration.**

## 2026-09-14 · v1.42.0 · build Q8LT2V

### Storefront

- **Three new guides bring the shelf to fourteen**, each on a narrow question shooters actually search for, with an instrument of its own, a questions panel and its sources listed. Every figure was checked against those sources by a domain expert, and each page was then proofread.
- **« Quel plomb pour sa carabine à air ? »** explains head shapes (flat, round, pointed, hollow), 4,5 or 5,5 mm, grains and grams, and head diameters, and why a pellet has to be tried in your own barrel. Its calculator takes the rifle's energy, the pellet's weight and the use, and returns the muzzle speed on a bar whose zone past 900 FPS is hatched, the lightest pellet worth shooting at that energy, the legal category and the head shape to pick. It says plainly that French law allows neither game nor pest destruction with an air gun, and where the EU lead restriction stands for pellets. 15 sources.
- **« Réplique CO2 et froid »** explains why a CO2 replica weakens in the cold and in rapid fire: while liquid remains, a cartridge's pressure follows its temperature, not what is left inside. A gauge driven by a temperature slider reads the pressure from the NIST table and says what each range changes. The page also covers shots per 12 g cartridge, CO2 against gas in winter, and how to oil, store, empty, throw away and carry a cartridge, by car or by plane. 14 sources.
- **« Modérateur de son et audition »** says what French law allows: not a weapon, allowed for hunting since 2018, but bought only with a permit or licence and the gun's own title. It gives the 17 to 24 dB a moderator actually takes off at the ear, and why a shot still sits around the 135 to 140 dB(C) limits. A calculator estimates the peak at the ear by gun, moderator and hearing protection, labelled as an order of magnitude. The page says openly that the shop sells moderator covers, not moderators. 15 sources.
- **Each new guide answers for its rayon and is linked from the shelf.** The pellets, CO2 cartridges and moderator accessories pages point to their guide. The joules guide links the pellet and CO2 guides, and the where-to-shoot guide links the moderator guide. The guides index now counts fourteen, and all three pages are in the sitemap.

**No migration.**

## 2026-09-14 · v1.41.1 · build M4RQ7T

### Storefront

- **A guide's illustration now shows whole in its hero.** The picture used to sit behind the title as a background, cropped to the height of the text beside it, so most of it was cut away on a computer. It is now a real image at its own proportions. On a computer the kicker and title sit on its left and the introduction runs beneath it with the tags. On a phone the title comes first, then the picture, then the introduction. Guides without a picture keep their hero as it was.
- **The data protection guide opens on its illustration**, an identity record linked by a dotted line to the door of a house, which is also the picture shown when the page is shared.
- **The classification guide gets an illustration too**: four steps climbing a hill, D to A, from an open padlock to a no-entry sign. It shows in the hero and on shared links.

**No migration.**

## 2026-09-14 · v1.41.0 · build AB2Y54

### Storefront

- **An eleventh guide answers the worries of a weapon holder whose data has leaked.** Four files touching French shooters and hunters leaked in a year: the FFTir, the SIA, Armurerie Lavaux and NaturaBuy. « Détenteur d'arme : protéger ses données et son domicile » says what each one exposed, field by field, why an address matters more than the weapons behind it, how fake police officers have used these files, and which reflexes stay under the reader's control. It opens on a plain warning: the police never call or come to collect weapons after a leak, and the number to ring is the 17.
- **The guide carries a « Suis-je concerné ? » checker.** The reader ticks their accounts and a record of their own data fills in, each field marked exposed, not exposed or « Non précisé » where the sources say nothing, with the checklist that applies beneath it. Nothing is sent anywhere, and the page reads in full without JavaScript.
- **Its facts were checked against the sources before publishing**, which corrected the post it grew from: the FFTir leak also held e-mail addresses and dates and places of birth, the SIA extraction covered exactly 62 511 weapons, and Lavaux's e-mail addresses did not leak. The guide says plainly that the shop also sells on NaturaBuy, cites eleven sources, and is linked from the transport guide, the guides index, the sitemap and the home page.
- **The home page's guides now change every hour, at random.** The two guides beside the latest article used to slide one step along the shelf each day, so a returning visitor saw the same pair all day and could guess the next. They are now drawn at random each hour: every visitor of that hour sees the same pair, and every guide comes up within two days.

### Fixed

- **The questions panel no longer loses its bottom edge** on the four guides that follow their questions with further reading and buttons: cibles, classification, entretien and joules.
- **The guides index description fits a results page.** It had grown to 303 characters, twice what a search result shows; it now reads in 149.

**No migration.**

## 2026-09-14 · v1.40.2 · build S2GILD

### Storefront

- **Product descriptions written as a short article now read like the blog.** Their headings were barely bigger than the text and their bullets were plain black dots. They now take the blog article's styling: a warm orange title, section headings with the orange bar beside them, square orange bullets, and the blog's link underline and quote rule.
- **Plain descriptions, most of the catalogue, open like an article too.** The opening sentence carries the same orange bar as the section headings, and paragraphs get the blog's spacing and more even line endings.
- **The characteristics answer in the same orange.** Rows are banded instead of ruled, every other one carrying a soft orange tint, and each label opens on the description's square bullet. On a computer the row under the pointer lights up, carrying the eye from a label to its value. Labels use a darker orange than the headings so small text stays readable, above 4.5:1 contrast.

**No migration.**

## 2026-09-14 · v1.40.1 · build XFY7HO

### Storefront

- **A product's description and characteristics now share one sheet.** They were two full-width panels: the text stopped two thirds of the way across and left the rest empty, a rule between every paragraph chopped it into separate notices, and the characteristics were thirteen identical grey boxes. On a wide screen the description now reads on the left and the characteristics sit on the right, on the same split as the photo and the buy box above, with one rule under both headings and a divider between them.
- **The description reads as one text.** Paragraphs are separated by space instead of rules, and the opening sentence is set larger so a shopper who reads nothing else still reads what the product is. Bold words keep the size and colour of their sentence, where they used to shrink to small grey text.
- **The characteristics read as a list, not a wall of boxes.** Each row pairs an olive label with its value on a thin rule, so the eye runs down the labels and across to the answer. When the description runs longer, the list stays in view on screens tall enough to show it whole.
- **Tablets and phones get their own layout.** Below 1024px the characteristics follow the description, both on one comfortable reading width; on a phone each label sits above its value, so a long value keeps the full width.

**No migration.**

## 2026-09-14 · v1.40.0 · build UQCU2O

### Admin

- **The admin API learns to manage product discounts.** Discounts could only be set in the web admin; the API now lists them (by status or product), creates, fetches and edits them, under the web form's own rules: a percentage up to 100 or an amount in euros, one discount per product, an end date on or after the start. A change of type must restate the value, since the unit changes with it, and deleting stays an owner action in the web admin. Every create and edit lands in the activity log marked (API), and the contract is documented beside the products endpoints.
- **One call lists every product with its stock and what it really cost.** `GET /api/admin/discounts/products` gives each product's available stock and the « Average paid, incl. VAT » figure of its edit page, from the same calculation, with the units it is drawn from and the product's current discount. A discount can be priced against cost without opening two hundred edit pages.
- **A runbook puts five random products on sale for a week.** `docs/admin/weekly-discounts.md` picks five active products with more than two in stock and no running discount, draws a 20 to 30 % discount that still leaves the price at three times the average paid, and shows the picks for approval before creating anything. It was run end to end on the local copy.

**No migration.**

## 2026-09-14 · v1.39.16 · build 0P2RN6

### Storefront

- **The product page price and stock now share one bordered plate.** The row used to line up four boxes of the same weight: the discount chip, the struck price, the price, and a stock chip that read like a second discount. The price now leads, in larger type, with the struck price and a solid olive discount tag on its baseline to the right. Availability fills its own zone in the tint each stock state already has, with a dot for stock on the shelf, a ring for stock on its way and a bar for none.
- **On a phone the availability zone becomes a strip under the price**, and the discount tag drops onto a second line when a long price runs out of room instead of spilling out of the plate.
- **Screen readers hear the prices in order**, « 9,81 € 10,90 € -10% », now that the discount tag follows the two prices.

**No migration.**

## 2026-09-14 · v1.39.15 · build 2QEZ40

### Storefront

- **Euro discounts now read as a percentage wherever a shopper sees them.** A fixed discount showed « -2,00 € » on product cards, the product page, the cart, checkout and the order page, while the homepage sale slide spoke in percentages. Each badge now states the share of the price the discount comes off: 2,00 € off 16,90 € reads « -11% ».
- **The figure is rounded down**, so a badge never claims more than the shopper saves. The homepage slide uses the same calculation, so its « Jusqu'à » can never exceed a badge it leads to. A discount worth under 1% keeps its euro amount rather than reading « -0% ».
- **Orders placed before the change read the same way.** The order page works the percentage out from the two prices each line kept. A discount saved as a percentage is shown as it was, since the rounded prices can put it a point lower.

The admin order page still shows the label saved at checkout.

**No migration.**

## 2026-09-13 · v1.39.14 · build F6UXYW

### Storefront

- **The homepage sale slide gives a figure for euro discounts too.** It only read percentage discounts, so a shop whose promotions are all taken off in euros fell back to « Des prix réduits » with no number. A euro discount is now measured against the price it comes off and rounded down, so « Jusqu'à » never promises more than the shop gives: 2,00 € off 16,90 € reads « Jusqu'à -11% ». The largest reduction of either kind sets the figure, and one under 1% sets none.

**No migration.**

## 2026-09-13 · v1.39.13 · build MS0Z3C

### Storefront

- **The homepage's « Accessoires » chip opens the gun accessories.** It led to the range category, while the accessories now have a category of their own.
- **The clothing chip says « Vêtements ».** Beside « Accessoires », the category's full name, « Vêtements et accessoires », said accessories twice. Only the chip is shorter: the category keeps its name everywhere else.

**No migration.**

## 2026-09-13 · v1.39.12 · build Q0XM7S

### Storefront

- **The homepage headline now names what the shop actually sells.** It promised « entretien » and « airgun » while clothing, the largest part of the catalogue, went unmentioned. It now reads « Cibles de tir, accessoires et camouflage pour le stand et le terrain », and the text under it lists the aisles that sell.
- **The first slide's chips are links.** They looked clickable and did nothing. Cibles, Accessoires and Vêtements now open their categories, and a category that is renamed or removed drops out rather than leading to a missing page. The second button, which repeated the next slide's « Voir les nouveautés », now offers every category.
- **The sale slide no longer claims a deadline it does not have.** « Des prix en baisse cette semaine » ran over discounts that mostly have no end date. It now states the deepest percentage currently on offer, and only appears while something is actually reduced, so it can no longer open an empty promotions page.
- **With nothing on sale, that slide offers free shipping instead.** It gives the live threshold and names the carriers the offer covers, since it does not extend to every one of them.
- **The new arrivals slide counts only when the count flatters.** It gives the number of products added in the last 30 days from ten upward, and describes the page below that.
- **The best sellers slide quotes the customer rating** in place of a claim about products proven « au stand comme sur le terrain » that nothing backed up.

**No migration.**

## 2026-09-13 · v1.39.11 · build 55MS5H

### Storefront

- **The home page can now turn up in a Google search box.** The site's own search form went undeclared to search engines, so Google had no way to offer it as a shortcut under the listing. The WebSite data now names it.
- **The shop's own rating now travels with its business listing**, the same average and count already shown beside the customer quotes, so a search engine that already names the shop can show its score next to it.
- **The hero carousel's photos actually exist in the page.** They were CSS backgrounds: the pictures search engines are told about elsewhere on the page appeared nowhere in its actual content, and no screen reader could describe them. They are now real images, each with its own description, sized and loaded the way the largest one on the page should be.

### Housekeeping

- **The changelog is now entirely in English.** A handful of entries drifted into French; they're translated back, without touching the quoted French UI copy, legal wording, and product names the rest of the file already carried correctly.

**No migration.**

## 2026-09-13 · v1.39.10 · build 2VOLWK

### Storefront

- **The homepage hero photo no longer looks washed out.** A white scrim covered nearly the whole image behind the carousel, from the text card's edge out to 84% of the width, plus a tint top and bottom. It now sits only behind the text card, leaving the rest of the photo at full contrast.

**No migration.**

## 2026-09-13 · v1.39.9 · build X040LP

### Storefront

- **The legal warranties finally say what they are worth.** Article 9 of the terms and conditions named the conformity warranty and the hidden defects warranty without saying how long they last, which tells the buyer nothing. It now gives two years from delivery for conformity, two years from discovery for a hidden defect, the choice between repair and replacement, and the address where to invoke them.
- **Delivery now has a deadline and a remedy.** Delivery times used to be « donnés à titre indicatif », with nothing behind that. Failing any other indication, delivery now happens at the latest thirty days after the order; past that point, the article explains the formal notice and then contract termination, and states the moment risk passes to the Customer. An exception is added for items not every carrier accepts, such as gas cartridges.
- **Prices no longer claim to include a VAT that is not charged.** The shop falls under the VAT exemption for small businesses (franchise en base), yet the terms and conditions spoke of prices « toutes taxes comprises ». They now carry the same wording as the legal notice page, in the same place, so the two pages can no longer disagree.
- **Payment now names the provider.** The terms and conditions used to point to « moyens de paiement proposés au checkout »; they now state card payment via Stripe, and that the shop keeps no banking data. The article on orders also describes the summary shown before payment and the archiving of contracts above 120 euros.
- **The right of withdrawal now uses the law's own wording.** « Quatorze jours » replaces « 14 jours francs », which is not the term used in the code and is not counted the same way. The page adds the starting point for when an order arrives in several parcels, the possible deduction for depreciation, and clearly states that return costs are borne by the Customer, which the law only allows when this was stated before the order was placed.
- **An exception that applied to nothing was removed.** The page excluded products « susceptibles de se périmer rapidement », which the shop does not sell. The remaining exceptions are now presented for what they are: the closed list in article L221-28.
- **The privacy policy now describes reviews and details cookies.** Publishing a review signed under one's own name is a form of data processing, and the page said nothing about it. It now describes that, and gives a table of cookies with their issuer, purpose and duration, where the text used to make do with a paragraph. It also states where Stripe and Sendcloud process data, reconciles the right to erasure with the ten years of accounting retention, and sets the minimum age for an account.
- **The list of carriers is now read from the database.** It used to be written by hand and named three out of five. It is now built from the active carriers, and can no longer go stale the day one of them changes.
- **The host's phone number is now labelled as such** in the legal notice, instead of following the address as an unlabelled number.

**No migration.**

## 2026-09-13 · v1.39.8 · build CHMBQW

### Storefront

- **A card that cannot be bought now offers something.** An out-of-stock product had neither button nor link: just a gap where other cards have an action. It now leads to the product page, the way a card with variants already does. In the best sellers, these products also now sink behind everything actually on sale, while keeping their own sales order among themselves.
- **A card now says when some variants are missing.** An item available in five sizes with only one in stock used to show « En stock », which is true of the product and false of the size wanted. It shows « Stock partiel » instead.
- **A listing page's banner now loads without waiting for the stylesheet.** It is the largest image on the page, and the browser used to discover it only after reading the CSS. The first eight thumbnails of the grid also now load immediately, instead of two, matching what a wide screen shows before scrolling.
- **« Derniers stocks disponibles »** used to be written in the singular.
- **Listings now describe their products with an image** in the structured data sent to search engines, and the new arrivals listing now finally gives the name of each product, which it used to omit.
- **A product's rating can now be read aloud.** The stars are decorative: a screen reader used to hear only a number in parentheses. It now hears « Noté 4,5 sur 5, 13 avis », or « Pas encore d'avis ». The product name, which used to be announced twice per card, is now announced only once.

### Fixed

- **Product grids were requesting reviews one card at a time.** A list of fifty-nine cards spent fifty-nine pairs of queries for figures that two aggregate queries give at once, and the homepage paid that cost three times over for its three grids. Measured on twenty-five cards: fifty extra queries before, none after. The nine places that build card grids now request the totals.
- **The partial stock label overflowed the price line.** The pill does not compress, and the text was longer than anything that line had ever carried.
- **An out-of-stock card no longer had room for its button**, which had just been given back to it.

**No migration.**

## 2026-09-13 · v1.39.7 · build KJ94MX

### Storefront

- **The homepage's first banner now shows a new landscape.** The opening panel used to show a scene of gear: a standing target beside a jerrycan and a bag. It now shows an illustration of a lake at sunset, with a target composed into the right side of the image. The panel's framing is unchanged: same format and same weight as the carousel's three other views, and the target stays whole on both phone and wide screens.
- **This image is not only used on the homepage.** It is also the default image for social sharing, the one sent to Google in the organization data, and the fallback used by the ten guides that do not yet have their own. Link previews now show a landscape where they used to show gear.

**No migration.**

## 2026-09-13 · v1.39.6 · build M99CNM

### Storefront

- **A blog article's image now actually exists in the page.** A blog article's banner was a CSS background image: the photo announced to search engines and social networks appeared nowhere in the page's actual content. It is now a real image, with its alt text, its dimensions and the loading priority that goes with them, which makes it visible in Google Images and stops the page jumping while it loads. The display is unchanged, on both mobile and wide screens.
- **A lone article no longer leads to a dead end.** The suggested articles at the bottom of the page were limited to the same category, so a category with only one article suggested none at all. They now fill in with the rest of the blog when the category does not have enough.
- **Descriptions that ran too long are now trimmed.** Seven articles, including the four on weapon categories, had a description Google cut off mid-sentence in its results. They now fit within the space available, without losing the figures and dates that make people want to click.
- **Two section titles finally state their numbers.** « Deux seuils de puissance » becomes « Deux seuils de puissance : 0,5 et 2 joules », and « Quelle corde pour quel calibre » becomes « Quelle corde pour quel calibre : du .17 au calibre 12 », which is what readers actually type into a search engine.

### Fixed

- **The blog was announcing to Google articles modified before they were even published.** An article written on Tuesday and scheduled for Friday declared Tuesday as its last-modified date, a date earlier than its own publication. Four live articles and the three scheduled ones were affected. The rule is now written in a single place and applies to the structured data, social sharing and the sitemap, whose categories no longer claim to be older than the articles they list.
- **The sitemap did not list articles' images**, and page 2 of the blog repeated page 1's description word for word.

**No migration.**

## 2026-09-13 · v1.39.5 · build X9M4DK

### Storefront

- **A cart line reads as one card on a phone.** The price, the discount chip and the « Retirer » button used to fall one under the other against the right edge, each on a line of its own, while the quantity sat on the left: two columns arguing over a card the width of a thumb. They share one footer row now, under a hairline: the chip, the old price and the unit price on the left, the line total in bold, and « Retirer » holding the right edge. Where the four figures of a discounted line would not fit, they compress and the unit price gives way first, since the total beside it already says what is owed. The button never drops to a line of its own. The desktop cart is untouched.

**No migration.**

## 2026-09-13 · v1.39.4 · build JCKUKO

### Admin

- **A marketplace order can record what the marketplace paid on top of it.** An order placed by hand on a marketplace sometimes brings in more than the order itself is worth. The Marketplace panel of an order now takes that figure in euros, beside the commission and the shipping paid, and an empty field clears it. It is money received, never a cost: it is left out of the recorded costs and added to what the order actually brought in.
- **The figure follows the money wherever it is counted.** The orders list shows it under the total, beside the commission and shipping lines, and counts it in the perceived total and in the profit. The monthly sales page gives it a column of its own, adds it to the month's perceived figure, and says so under the table. The sales journal prints it in the same column and counts it in « Perçu ». The dashboard carries it inside the revenue term of « What the shop kept », where the note says how much of the revenue is bonus.
- **A bonus typed on a month already filed marks that month as changed.** The month's copy is compared on what the journal prints, so a bonus recorded after the fact asks for the sheet again, on the month's own page and on its card in the list. A month that has no bonus is untouched, so nothing already filed is disturbed.
- **The French journal says « Vente stock » where it said « Vente sur stock ».**

### Fixed

- **The « Total perceived » figure on the orders page disagreed with the column beneath it.** It counted the costs but not what a marketplace had paid on top, so the card and its own rows told different stories. The dashboard had the same gap in its ledger, where the profit counted a bonus its revenue did not, leaving the bar's three shares adding up to more than the bar itself.

**No migration for existing data.** The bonus column is created on deploy and starts empty.

## 2026-09-11 · v1.39.3 · build PPDGBP

### Storefront

- **The light and dark switch is set aside for now.** The storefront header no longer shows the sun and moon button, neither on desktop nor in the mobile row beside the contact icon, and every storefront page renders in the light theme. A visitor who had picked the dark theme before gets the light one too, rather than being left in a theme with no way back out. Nothing is removed: setting `theme_switch` back to true in `config/shop.php` restores both buttons and each visitor's remembered choice. The back office keeps its own switch.
- **New banners for Nouveautés, Promotions and Meilleures ventes.** The three listing pages open on new hero images.

**No migration.**

## 2026-09-11 · v1.39.2 · build M0TD0X

### Storefront

- **The rest of the home page takes the illustrated heroes' colours.** After the category marks, five more blocks trade their single olive for the palette of the category illustrations: forest teal, sunset orange and sun amber. In « Nos engagements », the numbers 01 to 04 are a teal outline over a wash of amber and the Armo Outdoor stamp is pressed in orange ink. In « À propos », the three points are marked with a three-colour target and held by an orange rule. The guide cards name their kind in teal, with an orange dash and an orange underline under « Lire le guide ». The reviews carry amber stars, a teal edge and a teal score. The catalogue band sits on a warm amber ground, with teal figures and button and orange target rings behind the count. Section headings keep the site's olive.
- **Every new colour was checked for legibility, in both themes.** « Plus de » above the catalogue count is a deeper orange in the light theme, where the plain orange was too faint for text that small. The dark theme gets lighter amber washes, so the catalogue band, the review monograms and the rating chip stay warm without turning brown, and the band's thin orange lines read as orange rather than brick.
- **The shop's score shows a partial star.** The unearned part of the stars beside the score is a pale grey now, so 4,44 reads as four stars and a bit, including for visitors who do not see colour well.
- **A reviewer signing with a single word wears two letters.** A username such as « lynxronin » put a lone L in the review's monogram; it shows LY now. A name in two words still takes one letter from each, so « Yvon P. » stays YP.

### Fixed

- **The outlined 1 and 4 of « Nos engagements » had a stray line inside them.** The outline was also drawn where the digit's own strokes overlap. The fill now covers the inside of the outline, so each digit shows only its outer edge.

**No migration.**

## 2026-09-11 · v1.39.1 · build 57Q2YK

### Storefront

- **The category marks are drawn in the colours of the illustrated heroes.** The eight icons on the home page tiles and on the « Toutes les catégories » page were a single olive, a colour the category illustrations never use. They take the illustrations' own palette now: deep forest teal for the main shape, sunset orange for a second part such as the shirt's sleeves or the airsoft pistol's muzzle tip, and sun amber for small highlights such as the centre of the target or the tent's lit doorway. The shapes are still the Font Awesome 7 Free Solid ones, kept as colour copies in the shared icon registry beside the plain ones, which the header menu still uses. The squares behind them take a light warm tint instead of the olive one, and the teal is lightened in the dark theme so it stays legible on a dark background.

### Fixed

- **Google Ads page-view pings were blocked by the site's security policy.** The Ads tag sends them to pagead2.googlesyndication.com, a host the Content Security Policy did not list, so the browser refused every one. The host is allowed now alongside the other Google Ads hosts, and only when a Google Ads ID is configured. Consent still decides whether the tag runs at all.

**No migration.**

## 2026-09-11 · v1.39.0 · build P5VHDM

### Storefront

- **A product taken off sale keeps its page.** Deactivating a product used to turn its address into a 404, so search engines dropped it and every link to it went dead. The page stays up now as an unavailable page: photos, description and specifications are all still there, marked « Indisponible », with a notice that the product is no longer offered for sale and a link to the rest of its category, or to all products when that category has nothing else on sale. There is no add to cart, no wishlist button, no supplier lead time, no discount badge or countdown, and the structured data declares it out of stock. An address the product carried before a rename now redirects to this page instead of ending in a 404. The sitemap, the Merchant feed, search and listings still leave inactive products out.

### Fixed

- **A cart could still reach checkout holding nothing buyable.** A product deactivated while it sat in a guest's cart stayed in that cart, was carried into the account at login, and still counted as an item, so checkout opened and could place an order with no items that charged shipping alone. The cart now checks only products still on sale before checkout, the header badge counts only those, a guest cart merged into an account at login leaves inactive products behind, and a quantity change on an inactive product is refused.
- **The wishlist accepted inactive products.** A hand-built request could save one, in a row the wishlist then hid. It is refused now, the same way the cart refuses it, while removing a product that went inactive after being saved still works.
- **A product without a photo published a broken image address in its structured data.** It pointed search engines at the image folder itself. A product with no photo now simply declares no image.

**No migration.**

## 2026-09-11 · v1.38.4 · build J8RTC2

### Storefront

- **The blog shows thirteen articles on its first page, then twelve a page.** The newest article keeps its place on top as the large card, with twelve in the grid beneath it, and every later page is a plain grid of twelve. The newest post is left out of the paged list on every page rather than only the first, so page two starts at the fourteenth article instead of repeating or skipping one at the seam. A rubrique such as Conseils follows the same rule.

### Fixed

- **Page two of the blog opened on a featured card it had no reason to have.** The large card was drawn by a first-child rule, so whichever post happened to open a page got enlarged, on every page. It is drawn from an explicit featured flag now, which only the newest post on page one carries.
- **The blog's pager counted articles as products.** Its status line read « Produits 1 à 12 sur 18 », the wording shared with the shop's listings. It reads « Articles 1 à 13 sur 18 » now, with the featured article counted back in, while the product and category listings keep their own line unchanged.

**No migration.**

## 2026-09-11 · v1.38.3 · build Q7MWZ4

### Storefront

- **The notice under a product's photos is hard to miss now.** On a product whose photo may not match what ships, it used to be a small grey chip the size of its own text, its border barely darker than the page, easy to scroll past on exactly the products where it mattered. It spans the photo column now as an amber band, with a thick orange left rule, a warning triangle, bold amber text and colours of its own in the dark theme. The text holds at least 5.7:1 contrast in both themes. The triangle joins the shared icon registry, taken from the official Font Awesome 7 Free Solid set like the site's other icons.
- **Its wording says what actually varies.** It reads « Visuel non contractuel, la couleur du produit livré peut légèrement varier selon l’approvisionnement. » now. It used to say the product itself might vary, when what changes from one batch to the next is the colour, and only slightly.

**No migration.**

## 2026-09-11 · v1.38.2 · build H4JQNX

### Fixed

- **Every product page was missing `validFrom` in its offer.** Google Merchant Center flagged it across the whole catalogue: the JSON-LD block stated when a price stops being valid (`priceValidUntil`) but never when it started. It states one now, an active discount's own start date first, that discount's own creation date when it was never given a start, and the product's own creation date when there is no discount at all.

**No migration.**

## 2026-09-10 · v1.38.1 · build M6TPXV

### Storefront

- **The contact message field counts down now.** The textarea's five thousand character limit was enforced only by the browser refusing to take another key, with no warning on the way there. It carries a live, quiet count now, the same mechanism the admin's product form already uses, given its own French wording rather than the admin's search-preview copy. Name and e-mail also fill in faster, with autocomplete turned on.

**No migration.**

## 2026-09-10 · v1.38.0 · build R2FYQ8

### Storefront

- **A blog article now opens on a plan, not a wall of prose.** A long read had no way to say where it went. Each section heading gets an id at render time, since the sanitiser strips ids on save, and a jump strip lists them, one numbered link per section, in the same recipe the guides already use. On a screen wide enough to hold it the plan moves to a sticky sidebar beside the article instead of a strip above it, bounded by the article's own height so it can never run past the footer. Below that width the strip stays where it was.
- **The article gained a measure and a hand.** The prose was set the full width of its card, near a hundred and thirty characters a line; it reads at a column now, about seventy. Each heading carries the same number as its line in the plan, the accent bar that used to sit under it is gone, and the number does that job instead. A heading sits closer to the text it introduces than to what came before, a sentence ending in a colon hugs the list it announces, and lists take square markers instead of the browser's round ones.
- **The section headings and the plan's numbers took a colour of their own.** Warmer than the olive the rest of the page speaks in, an orange darkened off the value NaturaBuy uses for itself, since a heading is not a marketplace badge.
- **Comments moved up to sit right after the article and its sources**, ahead of the contact box and the related products and posts, rather than at the bottom of the page past all of it.
- **The blog article hero's picture stretches to its row now**, the same fix the category hero already carried: centred, it used to float in a row its own copy had made taller than its 16:9 box, leaving white above and below it whenever a title ran to two lines. Its byline is one quiet line now, matching a blog card's, in place of a bordered grid of labelled cells with less padding than the article text sitting under it.

### Fixed

- **Bold text across the site was never actually bold.** The font file is Inter's variable weight axis, a hundred to nine hundred, declared as three fixed faces at four hundred, five hundred and six hundred: every heavier weight the stylesheets asked for, the seven fifty on an h2, the eight hundred on a hero title, snapped to the six hundred face. One face declared over the whole axis now, and the weights that were written render.

**No migration.**

## 2026-09-10 · v1.37.1 · build W3KDX9

### Fixed

- **The site plan linked three guides out of ten.** They were typed into the page by hand, so the shelf outgrew it in silence: seven guides, including the newest, were never reachable from the one page meant to link everything, though every one of them was always in the XML sitemap and in the ordinary guide index. It reads the shelf itself now, the way the XML sitemap already did, so an eleventh guide will not repeat the mistake.
- **The sitemap wrote no date for any of its sixteen static pages.** Most have no single moment that counts as their own, and naming one would have been a guess. The four legal pages are the exception: each already states its own last updated date to a reader, and the sitemap reports that same date now rather than staying silent about pages that do have one.
- **The blog article hero's picture left white above and below itself whenever the title ran to two lines.** Centred in a row its own copy had made taller than its 16:9 box, the picture floated rather than filled it, the same bug the category hero had already been through. It stretches to the row now and keeps the ratio only as a floor, the fix the category hero already carries.
- **The same hero read as cramped once the picture stopped leaving it room to be short.** Its byline was a bordered grid of labelled cells the rest of the blog does not use, set in a panel with less padding than the plain article text sitting under it. The byline reads as one quiet line now, the way a blog card already states its category and date, reading time moved down beside the view and comment counts, and the panel's padding catches up to the body below it.

**No migration.**

## 2026-09-10 · v1.37.0 · build N7QXD2

### Storefront

- **A tenth guide, « Transporter son arme et ses munitions ».** Category B has one real rule, article R315-4: not immediately usable, by a locked case or a removed part. Categories C and D are comparatively silent, and the page says so rather than inventing a requirement, while correcting a genuine mix-up of its own: the two shipments twenty four hours apart of article R315-13 govern a carrier's parcel, not a personal drive to the club. Seven sources, cross-linked from « Votre première séance au stand » and to « Classer son arme » and « Où tirer légalement » rather than repeating either.

### Fixed

- **The three footer promises stacked oddly on a phone.** Icon on the left, two lines of text on the right, worked as one of three columns but read off centre alone in a single narrow one, since nothing sat on the icon's left to balance it. Under 640px the mark sits above the words now, both centred on the same line.
- **The « Dans le sac » panel on the first session guide nested a border inside a border.** It already sat inside the section's own bordered card, and drew a second, near identical rectangle one step in, which read as a mistake rather than a layer. It takes the accent top border treatment « Entretenir son arme » and « Bien choisir sa cible » already use instead, and the numbered items are the only boxes left.
- **The admin changelog page had stopped reading the date, version and build off every release since v1.31.2.** The heading's separator changed from an em dash to a middle dot, in the same pass that took the em dashes out of the changelog's prose, and the parser was never told: eleven releases printed their whole heading as the date, with no version and no build. It reads either separator now, and a heading written with a middle dot has a test of its own.

**No migration.**

## 2026-09-10 · v1.36.1 · build 4ABV25

### Fixed

- **The home page and the back office reported two different records for the same shop.** The page put the rating at 5 / 5 over 132 reviews while the admin reported 4,98 over 133, and a visitor comparing the two would have been right to trust neither. The count had been narrowed to reviews on a product still on sale, so every review left on a retired one fell out of the public figure: it counts them all now, which is what the back office reports and therefore the only figure the two pages can agree on. Deactivation was the only way a review could go missing, since a product's reviews are deleted with it by cascade and a stranded row cannot exist. The quotes underneath keep the narrower population on purpose, and that is the distinction the single filter had been blurring: a testimonial names and links the product it judged, and a link to a product nobody can open reads like an invention. A retired product's review counts towards the score and is never quoted.
- **The shop was claiming a perfect score it has not got.** The rating was rounded to one decimal, so 4,98 became 5,0 and printed as « 5 / 5 ». It is given to the hundredth now, in the figure, in the line a screen reader announces, and in the width of the painted stars, which are still filled from the rounded number so the stars and the figure cannot disagree. Per-product averages are left at one decimal: this was the shop's own score, and « 5,00 sur 5 » under a product with a single review reads worse than « 5,0 ».

**No migration.**

## 2026-09-10 · v1.36.0 · build QHEZ34

### Storefront

- **Two guides, for the two questions the shelf could not answer.** « Régler sa lunette » exists because every French page on the subject converts clicks at a hundred metres, and nobody who buys here shoots at a hundred metres. It is written for ten, twenty five and fifty, where a quarter-MOA click moves the impact by less than two millimetres and a three centimetre correction takes forty crans rather than four. The instrument is a converter: the offset you measured on the carton in, the number of clicks on each turret out, twice, because a scope is turned twice and one number is half a zero. Under it the same click is priced at each of the four distances, which is the whole surprise of the page. The shop sells no riflescope, so the guide says so and links what it does sell: the cibles à grille that turn a group into a measurement, the pastilles that reclaim the carton, the longues-vues that save the walk downrange, the télémètres that replace a guessed distance.
- **« Votre première séance au stand » exists because what stops a beginner is not the law, it is not knowing what happens at the door.** The déroulé with its durations, the pièce d'identité and why it is asked for, the four règles in the fédération's own terms, the three commandements, and the four things a circulaire de sécurité says are never done on a pas de tir. Its selector fills the bag from two answers, and for a séance de découverte the answer is « almost nothing »: the club lends the arme, the munitions, the cibles and the protections, and will refuse yours until the licence is delivered. The page says that rather than selling into the one visit where the honest advice is to buy nothing.
- Both cite their sources in a block of their own, seventeen between them, declared to search engines as citations the way the guide on where one may shoot already did. The shelf is nine guides now, and the two new pages are reachable from the two that lead to them rather than from the index alone.

### Admin

- **A review the shop typed in itself can be corrected.** Copying one over from a marketplace goes wrong the ordinary ways typing goes wrong: a name misspelt, a star short, the whole thing filed against the wrong product. The only repair was to delete it and type it again, which threw away the date it was published on. There is an Edit form now, carrying the product, the name, the stars, the words, the marketplace and the date, and a refused submission reopens it with what was typed still in it. Leaving the date blank leaves the review where it already sorts, because reading a blank as « today » would push a two year old review to the top of a product page every time somebody fixed a typo in it. Only the hand-typed ones: a customer's review is that customer's words under a name the shop reads back to them on the product page, and the back office keeps exactly one power over those, which is to take them down.
- **The page says where the reviews came from.** It counted eighteen without saying that seventeen were earned on the shop's own pages and one was borrowed, which is the number that decides whether to go and fetch more. A card splits them by channel: direct first or by weight, then each marketplace by name, then the hand-typed ones nobody wrote a source on. Ties break by name and the unnamed one always sits last, so the order does not shuffle between two loads of the same page.
- **Both breakdowns are the filters as well as the counts.** You click the number you were already reading, and clicking the one already on takes it off. Channel composes with rating and with the search, and one button drops all three. That retired the row of subtabs under the cards, which was a second copy of the same five figures. A filter bookmarked on a marketplace the shop has since left shows everything rather than stranding the page on an empty list with no way back, and the cards above keep describing the whole shop whatever the list below is showing.
- **The average is given to the hundredth, over a catalogue that is mostly still silent.** One decimal moves in visible jumps and hides the direction the figure is drifting in. Beside it, the three numbers the average cannot carry: how many products have anything said about them at all, how many there are, and the share that gives.
- **The band around all this was four boxes of unrelated shapes.** It is three cards on the grid every other admin page uses. The review rows underneath had their stars inline after the product name, so the rating landed at a different place on every row and nothing could be read down the page; the rating has a column of its own now, the words are set as a quote against a rule at reading size rather than as the smallest type on the card, the reviewer is the only part of the meta line in the page's own colour, and Delete stops wearing the same button as the two actions that can be undone.

### Fixed

- **The shop's own search could not find the reviews the shop writes itself.** It joined products and it joined customers, and a hand-typed review has no customer row, so searching for the name printed on one returned nothing. It searches the author and the marketplace now, which is also how you find every review copied from one place at once.
- **An empty star was drawn as a washed-out full one**, which read as a rendering fault rather than as a rating, and could not have shown a 4.44 in any case. A rating is now two layers of the same five glyphs with the amber one clipped to the score, so four and a bit stars are drawn as four and a bit. Written once and used by the reviews page, the customer page and the rows on both.

### Under the hood

- **What a guide corrects and the receipts it shows moved into the shared chrome.** Both were filed under the fence of the guide that first needed them, though neither was scoped to it, and three guides read them now. The rule that a guide asks for the shared script at most once let two pages ship with an instrument on them and nothing behind it: it says that a page carrying an instrument carries the script exactly once, and that a page with no instrument asks for no script.

**No migration.**

## 2026-09-09 · v1.35.0 · build A5W84P

### Storefront

- **The guides read as one shelf rather than as seven pages.** A reader who has read one should know where to look in the next, and they did not offer that: two names for a block that rendered identically, two markups for the questions, the warning printed in three different places, and one guide's receipts printed after the buttons that end the page. Every part is a section now, the questions are a section like any other, the warning comes straight after the plan on every guide, and the sources sit with the reading rather than after the way out.
- **The shelf says what the guides cover.** It is the page best placed to answer a broad question about the sport and it answered none: a title of one word, a heading of one word, and three hundred words on it. It now says what the seven cover, in the order they are read, and what these pages are: each answers a question that keeps coming back, cites its texts where there are any, and admits what it does not know.
- **Fifteen rayons name the guide that answers for them.** A category page could reach the shelf only through a link to the shelf itself, which is the least useful link the shop could offer someone already looking at targets. Targets, clothing, replicas and gun care now carry the guide that serves them, and a rayon no guide answers for says nothing rather than pointing at the shelf and hoping. The camouflage guide stops being an orphan while we are here: it was the newest page and the one nothing pointed at, in a shelf where three other guides had three inbound links each.

### Fixed

- **Two guides had been answering with another guide's recommendations.** Three guides run a two-answer selector, and while they had a script each in a file each, every one of them could look for a nameless attribute and find its own. Once the six scripts became one file, in v1.34.1, they all ran on every guide, they all found the same nameless root, and the last to run painted its own recommendations over the others: the targets guide and the classification guide answered with cleaning rods. Every selector names the guide it belongs to now, and a test fails if one goes back to the bare attribute.
- **A crawler was told nothing about when any of this changed.** Each guide wrote its own publication dates into its structured data while the sitemap read the shelf, which is two places that could not both be right the first time a guide was revised, and the sitemap printed no lastmod at all. The dates live on the shelf now, with the route each guide answers to and the picture it is about, and both the page and the sitemap read that one row. No Article declared an image either, which search engines ask for: the camouflage guide points at its own photograph, and the same photograph now draws its preview card, which had been borrowing the shopfront.

### Under the hood

- **Four selectors became one engine.** Three guides name a handful of products and the camouflage guide ranks seven motifs, but the chips, the state, the pressed class and the rendering were the same work written four times. Each guide supplies only what it knows: a function turning two answers into a sentence and a list of cards. The camouflage ranking is one of the answer shapes rather than a script of its own, which is why a card's rank is a word there and a number elsewhere, and why every field but the title is optional. The guides' script went from 917 lines to 765, and their stylesheet from 2736 to 2667.

**No migration.**

## 2026-09-09 · v1.34.2 · build 8M2A2W

### Admin

- **A photo added to a Vinted listing keeps the shape it was shot in.** The upload squared every one of them to a thousand by a thousand, which is what the catalogue does to a product shot and the wrong thing to do to a listing: Vinted shows the picture as it is, so squaring added transparent bands the marketplace renders in white and threw away the framing the seller had chosen. The proportions are kept now, with the smallest side set to a thousand pixels, which is what the marketplace actually asks for. That floor is a floor and not a ceiling: a photo already above it is scaled down, one below it is scaled up, since six thousand pixels of width help nobody and eight hundred get the photo refused. Written as a normaliser of its own rather than as a ratio passed to the square one, because the product pages depend on that square and a shared ratio finds its way onto them sooner or later.

**No migration.** The photos already uploaded keep the square they were saved in; only new ones take the listing's own shape. Re-uploading a listing's photos is enough to bring the old ones over.

## 2026-09-09 · v1.34.1 · build 1K1PIU

**There is no v1.34.0.** That release was cut, pushed and served in production, then withdrawn: its commits were reset off the remote and the work in it was rebuilt rather than restored. The number is skipped instead of reused, so a build reporting v1.34.0 is the withdrawn release and not an ancestor of this one. The two bugs it fixed, the double-escaped Open Graph tags and the structured data no crawler could read, were fixed again and are listed under Fixed below.

### Storefront

- **A seventh guide: choosing a camouflage.** The shop sells clothing and had written nothing about which motif to wear. The guide opens on the argument that the motif is the fifth of the five things that give a shooter away, and that the four ahead of it, movement, shine, silhouette and shadow, are free while the fifth is the only one that is sold. Then the seven families, each photographed rather than described, with what each is worth on French ground. Between the two sits a selector: a terrain and a season, ten choices in all, few enough to show as pressed pills rather than hidden in two dropdowns, which ranks the seven in three steps and says the answer as a sentence. Snow is the honest exception and is written as one, since none of the seven is a winter pattern and a page that ranked seven wrong answers would be worse than a page that admits it. The panel is revealed by its script rather than shipped open, so a visitor without JavaScript still finds every family listed with its terrains and its seasons in words, and the page promises no control it cannot honour.
- **The guides took the shape of a document you consult.** Nobody reads a buying guide start to finish: someone arrives with one question, answers it, and comes back a month later with another. They were not laid out for that, being a stack of boxes and not-boxes, every part the same weight, with a short olive rule floating unattached above each title and a tinted toolbar of dot-separated links standing in for a plan. Every part is numbered now, and the number is what the plan points at; the rule that used to float is the top edge of that number, which is one mark doing two jobs instead of two doing one. Each part is a sheet of paper laid on the page, the way the shop already presents an article, so a guide reads as one document in several parts. The cards inside them take the page's own ground, because a white card on white paper is a hairline and nothing else. The plan is a row of pressable places rather than a toolbar, and the glossary's alphabet is now the same object: it had been a solid olive slab, which made the index the loudest thing in the guides and the entries under it the quietest.
- **The seven motifs are photographs of the cloth.** They were drawn in CSS gradients, which held their scale honestly and cost nothing to load but could only ever suggest a palette and the size of a blob, on a page whose entire subject is what a motif looks like. Each family now shows the weave, and each carries an alt describing the colours and the shape of the blobs, which is the pair of facts the guide itself says survives at twenty metres: someone who cannot see the photograph chooses on the same two facts as someone who can.

### Fixed

- **A shared link printed its apostrophes as code.** Every Open Graph tag on the site escaped its text a second time, so a link posted to a forum, a group or a chat drew a card reading "d&amp;#039;Armo Outdoor" where it should have read "d'Armo Outdoor". The framework escapes the string form of a section itself, which is why the page title and the description in the head are printed raw; the preview card was passing the same already-escaped content through the escaping helper again. This affected every page of the shop, not only the guides.
- **One guide's structured data could not be read at all.** The template language owns the at sign, so an unescaped context key compiles as a directive rather than as text. The camouflage guide shipped three blocks of structured data whose first key was a fragment of source code, and a block without a context is discarded: the article, the questions and the breadcrumb trail were all invisible to a crawler. The seven other guides escape it correctly and were never affected.
- **The questions were numbered twice on four guides**, because the panel wrapping them and the block inside it both counted as parts. Classification was the only guide that never printed its plan, and the only one built of four boxes with no open ground, so its table and its four legal chapters became parts in their own right. The glossary's index, filter and entries were loose children of the page and so never sat on a sheet at all. And two selector fieldsets stretched to equal height, leaving half a panel of white under the shorter one.

### Under the hood

- **The shelf is served from one stylesheet and one script.** There were eight of each, of which a single page used one plus the shared one: eight requests, and eight places to look for a rule. They are one file each now, fenced into named sections in the order the shelf presents them, and both sit beside the shop's own sheets rather than in a folder of their own. Grouping every rule by its declarations then turned up twelve things written out more than once, always the same object living in two files: the prose link, said five times; the uppercase micro-label, seven; the place cards and the segmented range of chips, written out identically by two guides each; the answer measure of the questions, by four; and the square of paper the cards are cut from, a surface and a hairline that twelve rules were each declaring for themselves. 2816 lines became 2681, and the design did not change: thirty seven computed properties and the box of every element under the main tag, on all eight pages, in both themes, snapshotted before and after, nineteen hundred and sixty six elements, none of them different.

**No migration.**

## 2026-09-09 · v1.33.0 · build OMAPHH

### Storefront

- **The footer became the floor of the page.** It kept the surface colour and read as one last white band with links in it, so the eye ran off the bottom of the site rather than arriving somewhere. It stays light, and what closes the page instead is structure. An olive rule opens it, the same device a category hero carries. Under it, three promises ruled apart: free shipping, secure payment, returns. The page now opens and closes on the same three facts, since those are the ones the strip below the hero makes, and the threshold is read from the setting that strip reads rather than written out a second time, so the two cannot name different figures on one page. The column headings gained an edge, a micro label over a short rule, because four lists of links read as one field of grey text without one. The small print moved onto a tinted band outside the container, so its rule reaches both edges rather than stopping where the container does.
- **Where else the shop sells is finally clickable.** The NaturaBuy and Vinted addresses were already declared in the structured data and shown to nobody. They sit under the blurb now, and only when an address has been filled in, since a footer link to nothing is worse than no link at all. Conseils held two links and left the grid ragged, so the guides and the blog moved in with Aide & infos, which is the same errand.
- **A category card is marked by its edge rather than its shadow.** The cards carried a shadow each and a circle around every icon, the last of the soft styling on a page that squares everything else. What marks one now is an olive edge down its left, faint at rest and full olive under the pointer, the way a divider marks a drawer of index cards. Each says how many pieces are behind it, a count that already existed and was shown only where a category had neither a written blurb nor a description, so the aisles described best were the ones that said least about their size. The name has the card's full width above the mark, where the longest of them used to take two lines and leave its copy sitting lower than its neighbours'. Eight aisles now lie four across, which fills the grid exactly.

**No migration.**

## 2026-09-09 · v1.32.3 · build 7RDMYS

### Storefront

- **The category hero fills with its photograph again.** The hero is two columns, and the copy is the taller of them as soon as the title wraps onto a second line, so the copy set the height of the row and the picture, centred inside it, floated with white above and below. Measured on the clothing category: a panel 330 pixels tall holding a picture of 296, seventeen either side. The picture stretches to the row now, and the ratio it carries is not lost by that, since a row is never shorter than the item that sizes it: 21/9 still governs wherever the picture is the taller column, and on a phone where the two are stacked and there is nothing to stretch against. It is the floor rather than the height. Its width is pinned to the column as well, because a stretched picture has a definite height and the ratio would otherwise work backwards from it and run 765 pixels wide inside a column of 691, which the panel clipped on the right. Only the picture stretches, not the grid, so the copy stays centred in the panel rather than riding at the top of it.

**No migration.** Where the copy is the taller column the picture is drawn a little squarer than 21/9 and the crop takes about five percent from each side, which is the price of filling the height and a good deal less than the half of every hero the full bleed version used to throw away.

## 2026-09-09 · v1.32.2 · build 9L5PWX

### Storefront

- **The footer blurb no longer speaks for the category pages in Google.** Searching for the clothing category returned its own title, and under it the sentence from the site footer, the one that sits on every page of the shop, in place of the description that page sets for itself. The description was being served correctly all along, in the head, in the Open Graph tags and in the structured data: Google was simply choosing the footer instead, as it does whenever it judges page text a better answer than the description offered. The blurb is now withheld from snippets, which leaves it on the page and leaves the page indexed exactly as before. It is wrapped rather than marked in place because the attribute counts on a div, a span or a section only, and on a paragraph it would have been ignored without a word.

**No migration.** Two things worth expecting: a snippet is chosen per query and per crawl, so this takes days rather than minutes, and withholding one candidate does not install another. The category pages carry a single sentence of prose each, which is the same sentence as their description, so the lasting fix is the buying guide the template already renders and forty of the fifty-four categories have yet to be given.

## 2026-09-09 · v1.32.1 · build U6NMI6

### Admin

- **The blog list shows each article's cover.** An article is recognised by its picture before its title, and the list is where one goes looking for a particular one. The column carries the card thumbnail rather than the hero, since the full image is a banner and twenty of them would be fetched to be drawn four rems wide, and it is landscape rather than the square the product list uses, a cover being composed wide and a square crop throwing away the half that says which article it is. A post with no cover says so instead of leaving a hole: the thumbnail helper answers an empty string when there is no image, so an unguarded picture would draw as broken on every coverless row, and three posts have no cover today.

**No migration.**

## 2026-09-09 · v1.32.0 · build 4UR8TB

### Admin

- **A manual order paid by PayPal can record what PayPal kept.** A card order is told its fee by Stripe, which knows the real figure and is asked for it. Nothing in the shop can ask PayPal, and a fee worked out from a published rate would be a guess about an account that may not be on that rate, so the figure is read off the statement and typed in. The field sits in the order sidebar beside the marketplace commission and the shipping paid, which are entered the same way and for the same reason, and it appears only on an order the shop typed in itself and marked as paid by PayPal. Left empty it stores nothing rather than zero: zero would tell the profit figures the sale cost nothing to collect, where an empty field only means nobody has looked it up yet. A hint under the field names the usual French rate and what it would come to on that order, as something to check the statement against rather than a value the shop stores.
- **Nothing else needed changing to show it.** The Payment section of an order already displayed whatever fee an order carried, with its share of the total, and named Stripe only for a card. So a PayPal fee, once entered, reaches the orders list, the profit calculation and the accounting export exactly as a Stripe one does.

**No migration.** The column already existed and was only ever filled by Stripe.

## 2026-09-09 · v1.31.2 · build 5J9DF0

### Admin

- **A manual order records how it was actually paid.** The payment method was hardcoded in the code that saves one, so every order typed in by hand, marketplace sales included, was stored as a card payment. The request had no rule for the field and the form had no box, which left neither the back office nor the API able to say anything else. The field is now optional in validation, present on the create form, and read where the value used to be fixed. Creating and updating go through the same method, so an absent field cannot mean the same thing in both: what is submitted wins, failing that the order keeps the method it already carries, and only a genuinely new order falls back to card. This is an accuracy and reporting fix. The orders list and the order page show the right thing, the invoice never showed it, and payment fees are stored separately, so no total moves.

**No migration.** One limit worth knowing before correcting orders already recorded: the list of methods holds card and PayPal only, so a Naturapay payment or a four-instalment card cannot yet be described as itself.

## 2026-09-08 — v1.31.1 — build ZTU2K5

### Storefront

- **The catalogue count lands in a target.** The figure was a statistic on a beige panel and the ground under it belonged to no trade in particular. Every discipline this shop equips is scored on concentric rings, so the count now sits in one — drawn at a fifth of the olive, masked to fade outward, cut by the panel's own edges. Glance at it and the numeral is still the only thing there; look at it and the numeral is in the ten. There is no filled centre: the first pass had one and it read as a smudge across the middle digit. Everything around the mark got quieter to pay for it — the numeral grows and the two counts beside it grow with it, having been dwarfed at the old size; the sentence stops being a caption, since at fifteen pixels of grey it sat under a headline that needs none, and weights its own second half, the range being a fact and where it ships from a promise; the dividers rule only the height of the lines they separate, where full-height rules drew a column holding nothing; and the button is sized like the way in rather than like a link.
- **The four promises under the hero are one band.** They were four white cards with a shadow each and a circle around every icon — the softest, roundest things on a page that squares everything and carries no shadow anywhere else, and four frames for a single row of facts. They are cells of one panel now, separated by the grid's own gap showing the ground through, which gives a hairline between neighbours at four columns, at two and at one without a divider having to know where it sits. The circles went with the cards: at the weight of the text beside it, the mark reads as part of the line. The titles come out of eight-hundred-weight capitals and back to sentence case at reading size, which is also what stops the longest of the four wrapping onto a second line while the other three sit on one. The threshold takes the olive stamp it already has in the band at the top of the page: of the four facts here it is the one being counted on.
- **Two of those promises now say something.** « Carte bancaire (PayPal bientôt) » announced a missing feature at the moment somebody decides whether to trust the shop, where naming Stripe borrows a name they already trust. « Vous êtes informé » promised nothing checkable — informed of what, and where — and the tracking number is on the order page, so that is what it says. Deliberately not « par e-mail »: no shipment mail is sent, and the stronger sentence would have been the false one. The headset goes with them, in both places it appeared, since the shop answers by mail and an icon offering a line nobody picks up is a promise broken at the first call.
- **« Pourquoi choisir Armo Outdoor ? » is set as a statement the shop signs.** It was four bordered cards inside a bordered panel, each with a circled icon and a number floating in its corner: frames within a frame. Two of the four also said what the strip under the hero already says, better and higher up — so they are gone, and in their place a fourteen-day return and the invoice, both of which the site actually honours and neither of which is said anywhere else. What is left is what the block always was. Nothing boxed and nothing ruled, the header ranged left with the clauses rather than centred above them. The numbering comes back as the article numbering of an undertaking, which is where a count from one to four finally says something true — how many promises there are, and that each is its own — and it is stencilled rather than printed, a solid figure that size having out-shouted the promise beside it. The question itself takes the olive and the highlighter stroke the other section titles wear, and the line under it drops a claim that the products were « testés, approuvés » in favour of how the catalogue is actually built. An ink stamp closes the sheet, in the corner opposite the heading on a wide screen and centred at the foot on a phone: a statement is signed, and a stamp is a mark the shop can make, where a handwritten signature would be a person the page cannot produce.

**No migration.**

## 2026-09-08 — v1.31.0 — build 5YPV58

### Admin

- **Claude writes the Vinted listing.** The title and the description are what take the longest on that page and what get rewritten the most, and nothing was prefilled there on purpose — a filled field gets corrected rather than written. A button is not a prefill: it drafts on demand, into fields that were empty until asked, and it asks before replacing anything already typed. What comes back is written for Vinted rather than summarised from the catalogue — short lines, the two or three facts that matter, the newness, the shipping note — because the shop page is read by somebody who navigated to it and a listing is read by somebody deciding in three seconds. Nothing is saved: the wording lands in the form and Save still decides.
- **The wording keeps clear of what Vinted's moderation removes a listing for.** The shop sells accessories for shooting sports, and the vocabulary alone takes an annonce down before a human reads it. So the instruction is to describe the accessory and never what it mounts on — most of this catalogue is bags, optics, clothing and targets whose sheets name the weapon only in passing — and to leave out the words that trip it, along with any mention of legislation or age categories. A test holds that instruction in place: it is the reason a generated listing survives, and it would otherwise be the first thing tidied away in a later pass.
- **A price comes with it, priced for being haggled over.** Every Vinted listing gets an offer ten to twenty percent under what it asks, so a price set at the figure one would accept is a price one ends up below. The suggestion is that figure raised by about fifteen percent to leave the room the offer will take — under the shop price, and never under the purchase cost, which now travels with the product sheet so the floor is something Claude can see rather than infer.
- **The three fields are asked for as a tool call**, not as JSON written in prose. Prose came back inside a code fence, then with a French decimal comma, then without the price at all, and each of those cost a field that filled with nothing and said nothing about it. Declared as a schema the keys are required and the price is a number by the time it arrives, and where a suggestion still cannot be read the strip says so instead of leaving an empty box to be noticed.
- **What Claude refused is said in the page.** The button first answered `invalid_request_error`, and the reason sat in the log: an API key made at the account level belongs to no workspace, and the call is refused until one is named. The message named the fix and only the log ever saw it. The API's own sentence is now what the strip shows, and a workspace can be configured for the keys that need one — sent only when set, so a key made inside a workspace still needs nothing.

**No migration.** Two settings, both optional: `ANTHROPIC_API_KEY` in the environment, without which the button is absent rather than present and broken, and `ANTHROPIC_WORKSPACE_ID` only for a key that was not made inside a workspace. The API is billed separately from any subscription. `composer install` is needed on deploy: the official Anthropic PHP SDK joins the dependencies.

## 2026-09-08 — v1.30.1 — build Q69SZZ

### Storefront

- **The home page says that the shop's pages elsewhere are the same shop.** Searching the wordmark's one-word spelling finds nothing while the spaced one finds the shop, and the token itself was never missing — the logo renders as two adjacent spans and reads as ArmoOutdoor twice on the page. What was missing is anything joining that string to a business a search engine recognises: the Organization node carried a name and a legal name and nothing else of the kind. It now names the one-word spelling as a name of the same business, and declares the shop's marketplace pages through `sameAs`, which is how a search engine folds pages that are plainly one shop into one entity. None of it manufactures recognition — a one-word brand query on a young domain is won by pages elsewhere that name the shop, and this only lets a search engine connect the ones that already exist.

### Admin

- **A Vinted address joins the NaturaBuy one in the marketplace settings.** It goes where the same kind of fact already lives rather than starting a second place to keep it: two copies drift, and the page would then link one shop while the markup declared another. Nothing of it is shown on the site — it exists for the structured data — and an address left blank is left out entirely, since the claim is that these pages are this business and a dead address makes it falsely. The page holds two marketplaces now, so it is named for them and they take a card each, side by side.

**Migration:** one, run with `php artisan migrate`, a nullable `vinted_url` column on `marketplace_settings`. It starts empty and nothing is declared until it is filled.

## 2026-09-08 — v1.30.0 — build 8FMAHX

### Admin

- **A product keeps its Vinted wording between two postings.** Vinted opens no API for depositing a listing, and just as well: the moment of posting is the moment one decides it goes up. What was missing was everything before that — the title rewritten each time from memory, the description composed again in the box on Vinted's own page and lost the moment it is submitted. The product page grows a Vinted button, and behind it a page that holds the wording and sends nothing. Each field carries a copy button in the same place on every step, since the work is transferring text into another window and the hand goes back and forth a dozen times per listing; the price copies with a comma and no symbol, which is what Vinted's field accepts, while the page shows it with the symbol, which is what a person reads. The four steps are numbered — they are the fields of Vinted's own form, in the order it asks for them, and one descends this page while filling that one.
- **Nothing is prefilled.** Starting from the catalogue was tried and is worse: a filled field gets corrected rather than written, and the shop's own phrasing ends up on a marketplace where it does not belong. What sits beside the price field instead is what one needs to set it — the shop's price and what the unit cost to buy, since above the cost there is money and above the shop price the shop competes with itself. An unknown cost shows a dash: no purchase history is not a cost of zero.
- **The photos are the listing's own**, in their own directory, not the catalogue's. On Vinted an article is photographed worn, on a table, in the light of the room, and tying the two libraries together would have forced each to change with the other. The first is marked Cover, being the only one many people will see, and each can be taken away as a JPEG — decoded, laid on white since a JPEG has no transparency, re-encoded, the file on disk untouched — because Vinted's uploader will not take the WebP the shop stores. The name is the SKU and the photo's rank, carried by the link itself and not only by the response header, since a browser that thinks it sees a burst of downloads drops all but one of them silently.
- **The product page says what the listing still needs.** Title, text, price and photos, a filled dot for what is done and a hollow ring for what is not, so the shape says it and the colour only agrees; photos count against two, which is what Vinted asks and what a listing needs to sell anyway. All four done and the control turns olive and reads Ready. Opening the listing to find out is what one did ten times an afternoon.

### Under the hood

- **This session's comments are in English.** The repository is commented in French from before and the standing rule is that new comments are written in English regardless; this session wrote French throughout, and twenty-eight files are now put back. Only the comments added here — the French that predates the session stays where it is, since translating it would rewrite someone else's voice across a diff nobody asked for.

**Migration:** one, run with `php artisan migrate`, a `vinted_listings` table holding one row per product and a `vinted_listing_images` table for its photos. Both start empty, both fall with the product they belong to, and nothing in the shop reads them.

## 2026-09-08 — v1.29.5 — build NZSQ34

### Storefront

- **The category hero shows its photograph whole.** With an image the hero was a content-height box that a background filled to cover, and a box like that has no ratio of its own: measured across the breakpoints it ran from 3.47 on a desktop down to 1.14 on a phone, so the crop threw away whatever did not fit — half the height of every picture on a wide screen. It is two columns now, the copy beside the picture rather than washed over it, and the picture carries the 21/9 the files already are. The wash goes with the crop, having existed to keep a title legible over a photograph, and the frosted card under the copy with it: beside a picture, on the hero's own ground, it was a panel drawn on a panel. Under 900 pixels the photograph takes the full width at the same ratio and the copy sits beneath.
- **The about block stops looking like a form telling you a field is valid.** Its two promises each sat in a grey box behind a green tick, which is the grammar of a page answering you back rather than of a shop saying what it chooses to stock — and three bordered boxes inside a bordered block gave the section four frames. They are held by an olive rule down the left now, separated by a hairline and with no fill at all, and the tick becomes the shop's own bullseye at the size of the text: a circle drawn around a circle was doing nothing, and the target is the one glyph that belongs to this trade. Its box is exactly one line tall so the mark stays on its line when the text wraps, where the hand-set offset it replaces drifted. A third line joins them, saying where an order is prepared, that it is tracked, and that it reaches a door or a relay point — the two above it say what the shop chooses, this one says what it does with it, and it is the only place those words appear in prose rather than as icons. The button's arrow moves a hair on hover, and holds still for anyone who has asked the page to.
- **A drawn packing bench behind the about block**, in the family the hero panels use: a bench, a figure packing a box, shelves of stock behind, in place of a photograph that belonged to nobody in particular. Cut to exactly the size the markup declares, and its subject sits left, where the crop is anchored and the copy column is not.

**No migration.**

## 2026-09-08 — v1.29.4 — build Z5BEW9

### Storefront

- **The free-shipping strip is the first thing the page says.** It sat above the header as a wash of olive on cream, at the weight of the rule beneath it, and read as chrome — the one sentence on the homepage that changes a basket was the easiest thing on it to skim past. It is a filled band now, the darkest thing above the fold, cream type at 6.8:1 in the light theme and 8:1 in the dark one, the polarity the same in both so switching mode does not flip the page. The threshold stops being a highlight and becomes the ticket the code already called it: a stub with notched ends, light paper on the dark ground, falling back to a plain rectangle where the shape cannot be cut. Both ends of the band are hatched on the diagonal like the border of an airmail envelope, faded out before they reach the words and dropped altogether on a phone, where there is no width to spend on a border; a gradient was the alternative and would have meant nothing. The truck becomes a parcel drawn in line with three lines of travel behind it — the truck said truck, this says on its way — at twenty-eight pixels rather than fifteen, where the filled silhouette was a blot.
- **The photo gallery and the discount countdown are built out of nodes.** Neither was exploitable: the countdown's labels come from the translation files and the gallery's thumbnail addresses are read back from `src`, where the browser has already encoded anything that could close an attribute. Both were safe by what happens to feed them, which is not the same as being safe, and is the kind of safety a later edit removes without anyone noticing. The countdown pasted its label into an HTML string, where a chevron left in a translation would have become a tag; the gallery interpolated the photo's alt text behind a hand-written quote escape, and each thumbnail's address into a `src` with none at all. Both now set properties on real elements, and the hand-written escape goes with them.
- **Choosing a relay point copies its card instead of reprinting it.** The card was serialised to HTML and read straight back by the parser to fill the summary slot — never a way in, since the point's name, street and hours are posed as text on the way in, but the same work done twice. Its nodes are cloned and moved across now, the way the other route to the same panel has always done it.

**No migration.**

## 2026-09-08 — v1.29.3 — build K77HJM

### Admin

- **The dashboard can look at the whole shop.** Five periods, none longer than three months, could say what the last quarter did and never what the shop has done. « All time » joins them, opening at the first sale rather than at a round date — test orders excluded, or a stray one from two years back would open every chart on months the shop never lived. It has no earlier period and says so instead of inventing one: every delta reads as a dash, and the revenue chart drops its ghost line, its legend entry and the Previous column of the table beneath, a comparison series that is zero at every point being worse than none. Past four months the charts count by month; a hundred and fifty-five daily points is hair rather than a line, and a table twin of as many rows is not a reading either. Everything that names the bucket follows it, and the line stops smoothing, a curve between two months inventing a dip nobody measured.
- **The order pipeline wears the colours of the orders list.** Each stage now takes the tint its status already has on the list one arrives from — green shipped, violet in transit, blue delivered — rather than a second palette to learn for the same six words; a test holds each token against the badge it copies. Refunded joins them, last, since it is where an order leaves the queue rather than advances in it. The bar itself only scales what is still open: delivered stood at 185 of 211 and that share only grows, so it and refunded keep their swatch and their count under a rule, where they are totals rather than a queue. An empty queue says so in a line instead of drawing a bar over nothing.
- **A banned account stops being counted as a customer.** It leaves the shop accounts, the new customers, the buyers of the period, the returning and repeat shares, and the average spent per customer — that last one loses their orders too, since dividing everyone's money by the crowd that remains would flatter it. What stays is the revenue: that money really was taken, and dropping it would have the dashboard report less than the orders list for the same period.
- **The stock alerts say how much of the shortage is already on its way.** Sixty-two out of stock sent the reader to sixty-two product pages, eight of which needed nothing — the order was placed and only the postman was still owed. Both stock chips now carry that second figure, counting references rather than units, and reading the product's own purchase lines as well as its declinations'. A purchase order fully received stops counting, or the chip would go on promising a delivery that arrived last week.
- **Recent orders say what is in the box and where the sale came from.** How many items, and the marketplace's logo where one is uploaded, its name otherwise, and a word for the shop's own sales — written at the end of the facts rather than in a chip, six identical boxes reading « direct » having pushed each amount a different distance and broken the one column the eye follows down a list of prices.
- **Top products say what the unit sold for and what it cost to buy**, side by side, so the margin on a best seller reads without arithmetic; a cost is absent rather than zero when nothing has been received. The panel also gained its rank, which the row order was the only thing saying, and the share bar moved out from behind the product name onto its own rule beneath, where lengths compare down the column. The SKU sits under the name, that being what one reads aloud to a supplier, and the table no longer scrolls sideways inside its panel: the numbers keep their line and the title truncates.
- **The warehouse says what the shelves would fetch, not only what they cost.** Both figures stand at its head, at today's price with discounts applied. The margin between them covers only the references whose cost is known — the shelf value spans everything while the cost spans what has been received, and subtracting one from the other would have claimed three times the profit actually waiting there.

**No migration.**

## 2026-09-08 — v1.29.2 — build 4Q67EQ

### Admin

- **The dashboard opens on what the shop kept, not on what went through the till.** Revenue stood alone at the top of the page, and a thousand euros taken says nothing about whether the month was worth having — the answer existed on the orders list, profit against average purchase cost, and was never brought back here. The page now opens on the subtraction itself: revenue, less what selling it cost, less what the goods cost, leaving profit and its margin, with the operators written between the terms because they are what makes four figures one sentence. A bar underneath gives the same three shares to scale. It divides by the revenue of the orders that could be priced rather than by all of them: costs cover every order while the goods cover only those with a purchase history behind every line, and mixing the two bases gave three shares totalling thirty per cent of nothing.
- **Three panels join it.** The warehouse says what the shelves are worth at purchase cost, what is committed to suppliers and what is still owed, taking in the four catalogue tiles that held the same space without ever saying what any of it cost; a reference in stock with no purchase history is set aside rather than valued at zero, which would drop the total as the catalogue grew. The customers panel gives what a customer is worth over their life, new against returning on the period, and how many have ever come back. The channel split gains commission and net, a channel that sells more and hands more back not being the better one.
- **The layout was wrong, and visibly.** Columns fitted automatically at 21rem came out four across on a wide screen, which cut the top-products table off inside its own panel and left three quarters of a row empty beneath the last one. The rows are named now — two to one for the charts, seven to six for a table beside a list, thirds for the rest — and a panel with less to say pushes its footnote to the bottom edge instead of leaving a hole. Orders per day sit in bars beside the revenue line, counted per interval rather than flowing; their table twin is the neighbouring panel's, whose Orders column holds the same values day by day.
- **Stock is valued on declinations when a product has them**, as the catalogue count has always done. Adding the product's own column to theirs counted twenty-five units twice and had two figures of one panel disagreeing.

**No migration.**

## 2026-09-08 — v1.29.1 — build 7KU7LP

### Admin

- **Profit says what it is worth against what the goods cost.** The figure stood on its own, in euros, so twelve euros made on a forty-euro order and twelve made on a four-euro one read the same, though only one of them says the stock is working. Each row now carries that share in brackets beside the amount, and the Results card carries the same share over the orders it could price. It divides by the product cost rather than by what was perceived — the question being what a euro spent on goods brings back — so the figure runs past 100 % and is meant to. An order whose goods cost nothing gets the euros and no bracket, a percentage of zero being a division rather than a number, as does one whose cost is unknown, which is already the rule for the profit itself.
- **The row actions menu is set aside.** Every action it offered is still written in the view; a flag in the shop configuration decides whether the column is rendered, and it is off. It takes the header cell with it, so nothing stands empty at the end of the row, and two invoice-warning tests turn it back on before looking for the link they are about, or they would quietly become tests of the flag.

**No migration.**

## 2026-09-08 — v1.29.0 — build 8PJ1ZW

### Storefront

- **New illustrations on the four hero panels.** Flat sunset drawings in place of the photographs: a target on the range, a crate of new stock, a price tag, and four figures walking out. Each carries its subject on the side its panel leaves uncovered, so the card sits over open sky rather than over the thing the picture is of, which is the side each slide's focus point already named. They keep the shape they were drawn at, wider than the 16/9 the photographs used: the panel is nearer four to one and crops top and bottom whatever it is handed, so a wider file loses less of itself. The four come to 134 ko against 604 for the photographs they replace, and their addresses carry each file's own timestamp, so they arrive without anyone clearing a cache.
- **The stacked hero shows the picture it is built around.** On a phone the panel reserved a band for its image and framed what landed there against the top, which on these drawings is the empty sky above the horizon: the band came out a stripe of cream and the picture never arrived. Nor was that band the same height twice, panels stretching to the tallest of them and the difference falling into the image, which bought the promotions slide some 130 pixels of extra sky. The picture now has a band of its own, cut two to one and centred on the file, so every slide shows the same picture and the same amount of it, and the whole panel is shorter than the band alone used to be on the short ones.
- **The carousel answers a finger.** Its track is moved by a transform inside a clipped frame, so there was nothing for a thumb to push and the dots were the only way to the next panel, whatever the comment in the source claimed. A drag follows the finger now, resists at both ends, waits until the gesture is clearly sideways before taking it from the page, and swallows the click when a swipe finishes on a button. The arrows, meanwhile, were hidden below 640 pixels only, which left them sitting on the card from there to 900: at 760 the previous arrow covered the title. They go for the whole stacked range, and the dots keep their look while growing a target a thumb can actually find.

### Under the hood

- **The project's own tooling configuration is in the repository.** The agents, skills, commands, hook handlers, the server declaration and the CLAUDE.md that says how this repository expects to be worked on had been sitting outside version control, so anyone cloning it got a project whose instructions lived on one machine. What stays out is the part that is not the same twice: the runtime state the tooling writes as it runs, and one file holding an absolute path into the cache of whichever machine set it up, which is wrong everywhere else and names its user for nothing.

**No migration.**

## 2026-09-08 — v1.28.4 — build DNK4NV

### Storefront

- **The footer's bottom line keeps the size it was given on a phone.** It came out larger than the legal links beneath it, though the two have been declared at the same size all along and measure the same in a desktop browser at phone width. The size was never the problem: Safari and Chrome inflate text inside a wide block of their own accord, and nothing on the site had ever declined that, so the copyright line was boosted as one long paragraph while the links beside it, short items in a flex row, were not. Only that line declines it. The boost is doing the reading pages a favour on a phone, and switching it off everywhere would shrink guide and article prose with it.

**No migration.**

## 2026-09-08 — v1.28.3 — build TVQ92A

### Storefront

- **A replaced photograph reaches people who have already been here.** The four carousel panels, the picture on the about page and the card a link carries when a page has none of its own now go through the same helper the stylesheets use. They keep their filenames when they are swapped, so until now a returning visitor held on to the old picture until they emptied a cache, which nobody does. The stamp is the file's own timestamp rather than the release number, exactly as it is for the stylesheets: a picture that changes reaches people the day it changes, and one that has not changed is left alone in their cache. The five swapped yesterday would have arrived on upload rather than waiting for a release.
- **The card a shared link brings with it refreshes on its own.** The picture behind that card carries the same stamp, so replacing it is enough: the services that cache a preview against its address see a new one instead of holding the old picture on every message and post already sent.

**No migration.** The preload on the first panel reads the address the panel paints rather than writing its own, so the two still agree and the photograph is still fetched once; a test now holds them together, that being how this goes wrong.

## 2026-09-07 — v1.28.2 — build MDOUU8

### Storefront

- **The picture at the top of an article is no longer cropped.** The banner held every hero at a fixed height and filled it, cutting the top and bottom off a set of photographs that are all 1600x900 to begin with. It runs as two columns now, the copy beside the picture rather than washed over it, and the picture carries the 16/9 itself. Giving the whole banner that shape was tried first and made a hero of nearly seven hundred pixels with the title adrift in the middle of it; a column comes to 390, which is close to what the banner stood at while it was still cropping. Narrow, the two stack and the picture keeps its shape above the title.
- **Three things came off with it.** The white veil, which existed to keep the title readable over a photograph and was washing out most of a picture the title no longer sits on. The frosted card behind that title, which is a panel on a panel once it is not floating. And the minimum height on small screens, which stopped the copy overflowing the picture back when it sat inside it, and would now only add empty banner beneath the two of them. A test holds the shape of every hero on disk as well, so a portrait upload fails out loud instead of being quietly cropped again.

**No migration.**

## 2026-09-07 — v1.28.1 — build Y59HXU

### Storefront

- **New photographs on the home page and the about page.** The four carousel panels and the picture on « À propos », at the same 1280x720 the panels are built around. They also weigh a great deal less than the ones they replace, 76 ko across the set where it was 604, and the first of them is fetched before anything else on the home page rather than lazily, so that saving lands on the slowest moment of the visit rather than on a later one.

**No migration.**

## 2026-09-07 — v1.28.0 — build 1DRYQU

### Storefront

- **The home page says how much there is.** A band under the offers row carrying the size of the catalogue: how many references, across how many rayons and how many categories, with the way into all of it beside them. A product sold in several sizes counts as its sizes rather than as itself, the parent being nothing anyone can buy. The figure is rounded down to the fifty, so « plus de » stays true between two stock takes, and no band is drawn at all below the first fifty, « plus de 0 » not being a boast. The two smaller counts hold only shelves a visitor can reach: a rayon counts through its subcategories, and a subcategory holding nothing buyable counts for nothing, which is three fewer than the table has rows.
- **The band is built as two panels against each other.** Figures on the left, the way in on the right, divided by the border they share rather than by a hairline floating in padding, with an olive rule across the top. « Le catalogue » sits above the figure as a filled label, in the same olive stub the button and the review score already wear, and the counts are divided from the numeral and from each other so the cluster reads as one plate of figures. The order in the markup is the order on the screen, so what a keyboard reaches matches what an eye reads, the link carries a focus outline of its own, and its arrow stands still where motion is not wanted. Narrow, the copy drops under the figures and the shared border turns; narrower still, the two counts sit side by side under the numeral and split the width.

**No migration.**

## 2026-09-07 — v1.27.3 — build 1RSQG8

### Storefront

- **« Ce que disent nos clients » ends on the shop's own score.** A chip at the far end of that header, carrying the average rating out of five and the number of reviews behind it. Only reviews on a product a visitor can still open are counted, the same ones the quotes below are drawn from: a review stranded on a deactivated product would move a figure nobody can go and check. Nothing is drawn at all before the first review, « 0 / 5 » being a verdict rather than an absence. The stars are one element rather than five, a five-star mask over a gradient that turns at the score, so 4,4 cuts the fifth star at its own fraction instead of rounding down to four, and they are painted to the same rounded figure the number shows so the two cannot disagree. It sits outside the heading on purpose, the page's outline being the shop's own sections.
- **The rule in that header still meets what it leads to.** That hairline is placed for the baseline of a text link, and the chip is more than twice a link's height, so the two had to be reconciled: the rule keeps the place it holds in every other section, and the chip hangs half of itself below it. The line goes through the chip's middle rather than across its bottom corner, and the gap down to the testimonials is the one every other section has. Narrow, where the header stacks and the rule is hidden, the chip simply sits under the title.

**No migration.**

## 2026-09-07 — v1.27.2 — build 9XGU1X

### Storefront

- **A listing page holds 24 products instead of 20.** Both on a category and on the whole catalogue. The grid runs two, three or four columns depending on the width of the screen, and 24 is the first number above 20 that divides by all three: at the middle breakpoint, 20 ended the page with two products alone on a row. It also means a category of 24 or fewer stops needing a second page at all. Page addresses now cut the list at different places, which costs nothing since each page has named itself as its own canonical since v1.1.5.

**No migration.**

## 2026-09-07 — v1.27.1 — build CT3LCH

### Storefront

- **A refused visit is now counted without anything being kept on the visitor.** Google's tag runs under Consent Mode v2 rather than not running at all: its consent default is queued before the tag is fetched, since a default that arrives once the tag has started is one that arrived too late. A refusal and an unanswered banner mean the same thing, no cookie, nothing read from the device, the advertising click identifier stripped out of the request, and Google left with something it can only count in aggregate. Accepting sends an update rather than fetching anything, the tag being already there. Personalisation of advertising is refused on either answer, alongside the two flags that already said so: the shop measures its own advertising and does not build audiences out of the people who walk past. Google Ads has required this since March 2024 for anyone advertising in the EEA, which the shop was not doing.
- **The privacy policy says what a refusal actually buys.** It stated three times that refusing loaded nothing and sent nothing, which the above makes untrue. It now separates the two: PostHog is not fetched at all, while Google's tag stays loaded in a mode that writes and reads nothing, and the page says what the remaining request carries and what becomes of the address in it. A policy that overstates what a refusal is worth is a worse thing to ship than the tag it describes. PostHog itself is unchanged, having no consent mode of its own.
- **A purchase reaches both tools rather than whichever one happened to be ready.** An event captured while PostHog was still loading was dropped instead of held, so a sale on a freshly opened confirmation page was counted by Google and by nobody else. It waits in order now and is replayed once the library arrives. The same event had two call sites, one of them unreachable, which is a sale counted twice waiting for the day it stopped being unreachable.

**No migration.**

## 2026-09-07 — v1.27.0 — build F9LLHK

### Storefront

- **The shop has a mark, and it is on the page.** The A with its bar and the ring beneath it, sitting left of the name and the line under it in the header, drawn rather than photographed so it stays sharp at any size and on any screen. It takes the page's own colours, the ink following the text and the ring the accent, which means it reverses with the dark theme instead of sitting in a pale box of its own.
- **The tab carries it too.** The favicon is the same mark, with its ink flipped by the browser's light or dark setting, since a near black A disappears against a dark tab strip. A 32 pixel PNG stands behind it for browsers that want one, and a padded 180 pixel version covers the iOS home screen, where the system rounds the corners and paints anything transparent black.

### Admin

- **The invoice and the delivery slip carry the mark.** Beside the wordmark and squared to it, the ink starting on the cap height and finishing on the tagline. It is the drawing that goes into the PDF rather than a picture of one, so the paperwork prints at whatever resolution it is sent to.

The mark is kept once, as the file it arrived in, and everything above is derived from it: the header, the two icons, and a print variant for the paperwork. That last one exists because the PDF renderer measures a drawing whose box has an offset origin wrongly, and given a height drew the ink at about two thirds of it; cropping the box to the artwork makes it behave like any other image. A test holds every copy to one definition of the three shapes, so a new logo cannot leave one of them behind.

**No migration.**

## 2026-09-07 — v1.26.0 — build 1F19CE

### Storefront

- **The NaturaBuy block says how much the shop has sold there.** A line under the rating, on two lines of its own, reading « Déjà plus de X articles vendus et autant d'acheteurs qui nous font confiance ». The break is built in rather than left to whatever width the column happens to have, and the sentence closes on the buyers instead of repeating the review count already shown beside the score. The two figures now take the marketplace's own orange, the one its mark carries.

### Admin

- **A fourth field on the NaturaBuy settings page.** Optional, so the block keeps standing on the address, the rating and the count alone: an empty field drops the line and leaves the rest, and a zero drops it too, « plus de 0 articles vendus » being a boast nobody wants to make. The figure prints exactly as typed, « plus de » doing the softening, so the claim stays one the shop chose.

**Migration:** one, run with `php artisan migrate`, a nullable `naturabuy_sales` column on `marketplace_settings`. It starts empty and the line stays hidden, which is what the block did before.

## 2026-09-07 — v1.25.1 — build KN75QI

### Admin

- **The NaturaBuy settings page stops shadowing the marketplace list.** Its update route took a name the list already owned, the one that attaches an order to a marketplace. Laravel tolerates that at runtime and lets the last one win in silence, refusing only when the routes are serialised, so nothing showed until the deploy cached them. The page is now settings.naturabuy, which is what it holds anyway: the address and the standing of one marketplace rather than the list of those an order can belong to. Its card and its title say NaturaBuy too, so the two entries under Settings cannot be taken for each other. A test walks the registered routes and refuses a name used twice, which turns the whole class of failure from a deploy into a local one.

**No migration.** The table added in v1.25.0 is unchanged; a deploy that has not run it yet still needs `php artisan migrate`.

## 2026-09-07 — v1.25.0 — build 5DG0DV

### Storefront

- **The home page says where else the shop sells.** A block low on the page, under the readings and above the engagements, carrying the NaturaBuy seller rating, the number of reviews it rests on, and a link to check it. The figures are typed in the back office rather than fetched, the marketplace publishing no feed for them: a number nobody can refresh is better shown as a number somebody owns. Nothing appears until the address, the rating and the count are all filled, since a block that claims a standing has to carry what the standing rests on and half a claim is worse than none. The link goes to the seller shop rather than a listing, in a new tab and in nofollow: the visitor may follow it, a crawler competing for the shop's own product names may not. The line is not a heading either, the home page's outline being the shop's own sections. The marketplace's mark ends that line in place of its name, drawn inline so the wordmark, a green within a few percent of the dark theme's surface, can be reversed there instead of reading as a blank space.

### Admin

- **A Marketplaces page under Settings.** The NaturaBuy shop address, the rating out of five, the review count, and a switch to show the block. The rating is kept in tenths, so 4,9 does not become 4,8999 between the form and the page.

**Migration:** one, run with `php artisan migrate`, a `marketplace_settings` table holding its single row. It starts empty and the block stays hidden, which is exactly what the home page did before.

## 2026-09-07 — v1.24.3 — build GMIZD9

### Storefront

- **A filter that divides nothing is no longer offered.** The cagoules rayon showed six filter groups of which four could not change the page: every cagoule is a cagoule, in polyester, integral and in one size, so clicking any of them reloaded eighteen products out of eighteen. Cache-cou carried two of these, and the only group casquettes had was one of them. A group with a single option is now left out. The attributes stay on the products, since it was the display that was wrong and not the data: the day a cotton cagoule or a half-face cut arrives, the group comes back by itself with nothing to edit. One case survives, a value picked from a typed address still shows its group, otherwise the visitor would be held in a filtered listing with no way to let go of it.

**No migration.**

## 2026-09-07 — v1.24.2 — build C9LR0B

### Storefront

- **The Merchant Center feed sends the whole gallery, not one photograph.** The field it used holds one image and only one, so every item showed Google a single picture while the rest of the gallery sat unused. Those go in their own repeated tag now, of which Merchant Center takes ten. The main image is kept out of that list, since a gallery that repeats it would spend a slot on a picture the shopper has already seen, and the ceiling is named rather than written as a bare number: the largest gallery in the catalogue holds eight, and the day it grows is the point of having a ceiling. The gallery is loaded with the products, two hundred and forty-four items being two hundred and forty-four queries otherwise.

**No migration.**

## 2026-09-07 — v1.24.1 — build PNS5H9

### Storefront

- **A product is no longer pushed down the listing for selling well.** The first key of the pertinence sort asks one question, can this be bought today, and « Derniers stocks disponibles » answers it as plainly as « En stock ». Ranking it a step below sent good products to the bottom of a category for the sole reason that they were running out, which is to say for the sole reason that they were selling. The two share the top rank now, and the keys underneath decide between them as before: units sold over the year, then views, then the hand ranking. The three states that cannot be bought today move up a step to close the gap. Category pages and the catalogue page both read the same sort, so both change.

**No migration.**

## 2026-09-07 — v1.24.0 — build BSQGWF

### Admin

- **A tab lists the products carrying a single photo.** The main image is always set, so the gallery is what decides: a product with no gallery row shows one picture and nothing else, which is the state of two hundred and seven of the two hundred and sixty-nine active products. Nothing in the back office said so. The tab counts active products only, like Missing GTIN and Missing weight beside it, since a disabled product with one photo is not work waiting to be done, and the export honours it too. It is named for what it shows rather than for what is missing, because « Missing images » would be false of every row in the catalogue.

**No migration.**

## 2026-09-07 — v1.23.1 — build HNGPJR

### Admin

- **The changelog reads in one language, and drops a punctuation mark it leaned on.** Five releases had been written in French and are English now, keeping in French only what is quoted from the shop itself and the shooting vocabulary the glossary entry is about: translating la ligne de mire would have described words the site does not use. Four hundred and fifty-eight em dashes leave the body, read for what each was doing rather than swapped for a single replacement: a colon where the dash opened an appositive, commas or brackets where a pair enclosed an aside, brackets whenever that aside already carried commas of its own. The release headings keep theirs, since the page reads the version and the build number off them.

**No migration.**

## 2026-09-07 — v1.23.0 — build OXGX4U

### Storefront

- **A sixth guide: where one may legally shoot.** At home, on an airsoft ground or at an approved range, with the question that actually decides drawn at the top of the page: the cone stops neither at the target nor at the fence, and what closes it is the point d'arrêt. The guide also says what each category may do and where. Category D at home under four conditions, at a range, never in a public place. Category C lawful on one's own ground in strict law and far more demanding in fact, since past twenty joules the backstop that held a pellet no longer holds. Category B at the range and nowhere else, the arm travelling unloaded and cased between the two.

- **Two texts the web copies backwards are corrected.** Article R. 312-40 is presented everywhere as permission to shoot at home: it governs sport shooting and does the opposite, reserving those arms to the ranges of the approved associations. The hundred and fifty metres are presented as a safety distance: they come from article L. 422-10 of the code de l'environnement, which withdraws from a communal hunt the land lying within that radius of a dwelling. The rule that does govern bears on the direction of the shot. Eight sources are listed and declared as citations, because a legal page nobody can check is worth nothing.

- **The joules and où-tirer guides can be read at a glance.** Each opens on its own plan, the conditions and the steps become numbered lists, cards say what is worth keeping, and the joules table finally explains its own shading.

### Under the hood

- **Each guide has its own stylesheet.** A single file had reached nineteen hundred lines and every guide loaded all of it, although only twenty-six of its hundred and thirty-one classes serve more than one page. The trunk keeps those, the rest lives beside it, one sheet per guide. The two oldest guides now load four hundred and sixty lines instead of nineteen hundred. The thousand and eight declarations of before are the thousand and eight of after, and for each of the seven pages the rules that apply to the classes it renders are the same as before.

**No migration.**

## 2026-09-07 — v1.22.0 — build T3AU9K

### Storefront

- **The glossary goes from forty words to seventy-one, and the alphabet has no holes left.** Thirty-one terms of the shooting sport join the catalogue's vocabulary: la ligne de mire and its two sights, la dérive and l'élévation, le groupement, la détente and its break, le zérotage and la trajectoire that explains why a zero exists at one distance only, la portée utile which is not the maximum range, the four safety rules, le pas de tir, le cessez-le-feu, bench rest and plinking, le canon rayé, le carnet de tir, l'écouvillon, the ultrasonic bath, the windage engraved on the turret, the inner ten that scores nothing and breaks ties, and the yard that is enough to shift a zero when it is taken for a metre. All twenty-six letters now open something: an index that skips a letter sends the reader looking for what is missing rather than for what is there.

- **A word may now earn its definition without the shop selling anything for it.** An entry could only exist hooked to a rayon or to a filter. Twenty-five of them have nothing to sell and name instead the part of the sport they belong to, la visée, la technique, la sécurité, la balistique, la compétition, keeping the column's shape in the page's own greys rather than spending a colour they have not earned.

### Under the hood

- **An accented word now files under its plain letter.** The sort key folded accents, the initial did not: « Élévation » would have opened a group É after Z and left E empty, which is exactly the opposite of what an index is for.

**No migration.**

## 2026-09-07 — v1.21.0 — build DPXHUP

### Storefront

- **A fifth guide: the glossary.** Forty words from the shelves, defined one by one: AEG, hop-up, MED, diabolo, QD, M-LOK, MOLLE, paracorde, keffieh, grille graduée, témoin de chambre vide, and the camouflage sigils eighty-five products wear without the site ever having said what « CP » meant. It is not a dictionary but a legend for the catalogue: every entry says where the word is met in the shop and leads there. Nine of them land on a rayon already filtered, with the number of products answering to that filter today; the rest on a rayon, a guide or an article. A filter that finds nothing, or a rayon this shop does not carry, keeps its definition and loses its link rather than leading to an empty shelf.

- **The glossary reads like an inventory sheet.** The word and its definition on the left, the place it lives on the right, in a column of the same width from end to end: the numbers line up instead of trailing behind forty paragraphs. Each destination wears the colour of what it is, stock you can filter, a shelf, or what the shop has written, in the palette the catalogue already uses to mean something. The letter follows its group like the thumb tab of a dictionary, and the index shows the whole alphabet, spent letters included: an index that quietly skips G reads as broken. The search field ignores accents and knows the synonyms, but it only appears if the page has JavaScript; the list and the index work without it.

- **A link already broken in production is repaired.** The pastilles rayon had been renamed, and the glossary pointed at the old address. All twenty-two rayons it cites were checked one by one.

### Under the hood

- **A test failed one run in a hundred, with nothing broken.** It looked for « 1a » in the whole page of the cibles guide, and the CSRF token in the head is forty letters and digits drawn at random: measured over two hundred thousand draws, such a token carries « 1a » 0.99 % of the time. The test now reads the guide rather than the page around it.

- **The guides sitemap follows the shelf.** The glossary enters it without anyone having to write it in.

**No migration.**

## 2026-09-07 — v1.20.1 — build LSL68W

### Storefront

- **The terrain limits are named on the joules and FPS guide's axis.** The three marks carried only a tooltip, and the text below never said those scratches were the limits it was describing: three unreadable ticks. They sit within seven per cent of the axis, so a single brace names all three rather than three labels fighting for the same sliver of rule.

**No migration.**

## 2026-09-07 — v1.20.0 — build UDEJZF

### Storefront

- **A fourth guide: joules and FPS.** The shop quotes FPS, the law counts in joules and so do the grounds, and nothing on the site joined the two. The guide carries the formula, a calculator taking a bille and a speed in either unit, a table of forty-nine conversions computed rather than copied, the reasons a single replica never chronographs the same way twice, and five questions. The whole page rests on an axis from 0.08 to 20 joules, logarithmic because a linear one would crush everything an airsoft player cares about into its first two per cent: the calculator walks a needle along it, and the terrain limits line up just short of the legal mark, where they actually are. The table darkens as it approaches 2 joules and flags the cells that have crossed. Without JavaScript the calculator does not appear at all and the table answers in its place.

### Under the hood

- **The sitemap reads the shelf instead of copying it.** The guides were listed there by hand: one guide more and it was missing from the sitemap with nothing to say so. It now walks the same list as the index page and the home page.

**No migration.**

## 2026-09-07 — v1.19.0 — build RT5Q4J

### Storefront

- **The catalogue page chooses its order.** The five orders the category pages offer lived where only a category page could reach them, which is why the page listing every product had no sort at all. Named once now, both listings read the same list and neither can drift from the other. Asking for the order the page was already in goes back to the bare address instead of standing beside it as a second one, and a reordered listing stops claiming a page number that belongs to another order: page two of the cheapest-first does not hold what page two of the default holds.

- **The catalogue stops leading only back into itself.** Fourteen pages listing every product, and nothing in the body pointed at the categories: the pages a search engine has the best reason to rank. The rayons now sit in the toolbar with their counts, a rayon holding nothing for sale is not offered, and a line below the grid hands the reader over to the guides. Each product in the page's own schema is named as well as linked, so the list says what it contains without being crawled first.

- **The home page's guides turn over every morning.** The strip had room for two and the shelf held three, so the two that showed were the two that had been typed into the page: the third was advertised nowhere but the footer. The window slides by one guide a day, read off the date so a day looks the same to everyone, and it turns at French midnight rather than UTC's. The shelf itself is written once and read by the guides index too, so a fourth guide is one entry in one file and joins the rotation on its own.

- **Each reading card says what it is and which rayon it advises on.** « Guide » alone did not say which shelf, and an article labelled « Conseils » alone did not say it came from the blog.

- **The testimonials read like a range ticket.** An olive stub across the top marks the card the way the shipping strip is marked, the score is drawn rather than typed, and a logbook rule runs from the last star to the edge so the row reads as a rating and not decoration. The reviewer signs with their monogram, cut from the same cloth as the blog comments' avatars, and dark mode warms the card with a little of the same olive.

**No migration.**

## 2026-09-07 — v1.18.1 — build YQDWSB

### Storefront

- **The free-shipping strip reads like a postal marking.** The threshold becomes a ticket stub in olive on the strip's own wash, the truck sits in a bordered square, and the qualifier below it stops competing with the sentence it qualifies.

### Under the hood

- **A killed backup can no longer hold a day hostage.** The schedule's lock had no expiry, so a run cut short mid-zip (a deploy, a reboot) would keep its mutex for twenty-four hours and silently stop every backup behind it. Ten minutes now. The backup doc stops handing out cron lines that send their output to nowhere, gives `php` its absolute path, and gains the checklist for the day nothing runs: the PATH cron actually has, who owns the crontab, who owns the storage directory.

**No migration.**

## 2026-09-07 — v1.18.0 — build NDM589

### Storefront

- **The home page says what a catalogue cannot say about itself.** Two strips before the engagements: what customers wrote, five stars only and each still linking the product it judged (an untraceable testimonial reads as invented) and what the shop wrote, the two guides and the latest article. The editorial hung off one footer column until now, with the body linking none of it. The h1 stops shouting an imperative and names the aisles instead, and a reviewer's initial is upper-cased on the way out, so a name typed in lower case still signs properly.

- **The hero gives back a quarter of its height.** Its longest title line did not fit the card and wrapped, so the heading cost a whole extra row: the type is sized to that line now and the card widened to hold it. The panel loses seven rem of minimum height and a rem of padding, the copy block tightens its rhythm, and the stacked layout gives back part of its photo band: the products sit nearer the top of the first screen.

**No migration.**

## 2026-09-06 — v1.17.0 — build HPKV56

### Under the hood

- **The database is archived every five minutes.** The images and the private files are what make a full archive heavy, and they change rarely: taking the database alone is what makes that rhythm affordable, about 860 KB an archive. The scheduled ones are named apart from the archives taken by hand, pruned to a day of history, and the pruning never touches what somebody deliberately made. A failure is logged at error level, and an archive that caught nothing now says so rather than reporting success over a file that was never written. A docs page carries the rest: the cron entry the server still owes, and the rclone procedure that copies the archives to Drive behind a crypt remote, so what leaves the machine is bytes Google cannot read.

### Storefront

- **The product node gains an address, a seller and a price horizon.** It now names itself and its page, every offer names the same business node the home page declares rather than describing it again, and a price without a discount carries a rolling year instead of nothing: the page is rendered on every visit, so the date never falls into the past.

- **The delivery estimate says how long the shop keeps a parcel.** Search Console asked for handlingTime; the shop already had the answer. Nought or one business day, the ten o'clock rule either way, plus the supplier's lead time for a product that must be ordered first: the same figure the cart quotes. The cutoff and the business days join it, the offset following Paris rather than frozen at one season.

**No migration.**

## 2026-09-06 — v1.16.1 — build 1NKZB5

### Storefront

- **The guides wear the shop hero, and call themselves Guides.** The three pages open on the category hero instead of a one-off header; without a photograph the empty height is gone, and classification carries D, C, B and A as tags. The index, the trail, the schema, the plan du site and the category kicker all drop d'achat: Guide on a page, Guides on the section.

**No migration.**

## 2026-09-06 — v1.16.0 — build 3AH1GU

### Storefront

- **A third guide classifies the weapon.** Classer son arme, first on /guides, relates the shop's articles on categories D, C, B and A: sous 2 joules, de 2 à 20, dès 20, then the autorisation. A selector, a table of five régimes, and Les seuils en détail as a card each (D, C, B, A and the shop) with room to breathe. Search Console gets /sitemap-guides.xml; the plan du site gets its own Guides d'achat block, apart from the ordinary pages.

- **The two older guides keep to the shelf.** The metal target is airguns 4,5 and 5,5 mm, not 22 LR; the entretien page aligns its calibres, FAQ and schema; and the body copy no longer leans on em dashes.

**No migration.**

## 2026-09-06 — v1.15.1 — build WKGGVX

### Storefront

- **The home strips keep rupture off the page.** Les offres du moment, Sélectionné pour vous and Encore plus dans la boutique still show what is in stock, restocking or at the supplier: never the pieces that would wear « Rupture de stock ». A strip with nothing left to show simply is not there.

### Admin

- **The card leads, the balance closes.** The entry modal's payment list now starts with the way most purchases are paid, already selected, and ends on a way that pays nothing at all: a supplier deducting the amount from a balance the shop already holds with them, Déduit du solde in the French books. One constant feeds the select, the validation and the PDFs alike.

**No migration.**

## 2026-09-06 — v1.15.0 — build 3KTFPE

### Admin

- **The dashboard opens on the catalogue's standing.** Four tiles outside the period, above the alerts: the references a customer can pick (an active product without declinations, or each active declination of an active product, an empty shelf counting like a full one) and the units on those shelves, active only on both counts. Then what the open purchase orders still owe, split the same way: references not yet for sale waiting on their first delivery, and the units the shelves of what is on sale will gain. The incoming pair wears a dashed stroke: promised, not shelved.

**No migration.**

## 2026-09-06 — v1.14.1 — build DOTBDA

### Storefront

- **The cart draws the road to free shipping.** Under the shipping estimate, a sentence in euros over a slim olive bar: « Encore 51,00 € pour la livraison gratuite », warming whole once the basket crosses the line. The bar reads the same threshold the cart's prices do, follows every quantity change without a reload, and where no threshold is configured it simply does not exist.

**No migration.**

## 2026-09-06 — v1.14.0 — build Z7AQ6T

### Storefront

- **Google Ads learns when an ad becomes an order.** The conversion tag from Merchant Center rides the existing gtag loader, behind the same consent as everything else: nothing loads on refusal or silence. The purchase conversion fires once, on the redirect that follows payment, carrying the order number as Google's dedupe key with the amount and currency (never a name, an address or an item) and the Content-Security-Policy opens the Ads hosts only where the id is configured.

- **The cookie banner slims to the CNIL's first layer.** Purposes, actors, the right to change one's mind: the details keep living behind « En savoir plus », and the exempt cookies no longer take up room in a consent request they never needed. The privacy policy and the mentions légales both name the third tool, say exactly what travels, and the old no-ad-tracking claim narrows to the precise truth: no personalisation, no profiling.

**No migration**: but the production `.env` needs `GOOGLE_ADS_ID` and `GOOGLE_ADS_CONVERSION_LABEL` for the tag to load.

## 2026-09-06 — v1.13.0 — build TPLUEF

### Storefront

- **The blog learns to converse.** A comment thread under each article, in a white card the article's full width: a guest signs with a pseudonym, an account with its first name and last initial (the reviews' privacy rule) and the shop answers one level deep under its badge and its AO monogram. Everything publishes at once, so every comment mails the shop and the inbox is the moderation queue; an off-screen honeypot and a throttle keep the bots out. Comments come lettered, an initial avatar each, timestamped to the hour, and drafts accept none.

- **Each article says its weight before the click.** A reading time from the body's own word count (200 words a minute, never below one) as a clock chip on the cards and a cell in the byline. Beside it on the cards, a speech-bubble chip that fills olive once someone has written; under the title, the article's pulse: human views and the thread's count, linking down to it. The schema says the same engagement: commentCount, the first five comments as nodes, the reading time as a duration, the views as a ReadAction counter.

- **The footer opens a reading column.** « Conseils », right of Aide & Infos (Les guides, Le blog) taking the Guides d'achat link with it, and the footer's top row learns to use its whole container, the leftover space spread between columns.

### Admin

- **The comments get their own tab, and a curtain.** Every comment newest first in the blog admin (author chipped as shop or guest, the article a click away) where pruning lives now: the article page keeps only the reply form. Between keeping and deleting hangs Hide: a hidden comment leaves the thread, the counts, the chips and the schema, but keeps its row and its way back. Each comment carries a ten-character reference only admins see on the page, salted unique and indexed, that the tab's search takes however it was pasted. Both directions of the curtain write to the activity trail.

- **The blog list reads like a dashboard.** Human views (the 30-day pulse over the lifetime total, counted through the PHP bot verdict SQL cannot run) then comments, products and sources, each post's numbers on its row. And the compose page takes the whole screen, its side column pinned at its old measure.

**Three migrations**, all on blog comments: the table itself, the searchable reference, the hidden_at curtain.

## 2026-09-05 — v1.12.1 — build AF5LA8

### Admin

- **The blog list opens its posts.** Each row carries the edit page's own pair: « View » on a published post, the admin-only « Preview » on a draft or a scheduled one, the article one click away without passing through its edit form.

**No migration.**

## 2026-09-05 — v1.12.0 — build AFPPAA

### Admin

- **A draft can be seen as the page it will become.** An unreferenced address behind the back-office login renders the exact frontend page, products and related posts included, wearing an « Aperçu » banner and a noindex so it can be mistaken for nothing and picked up by no crawler. The public slug stays a 404, guests and customers are sent to the admin login, and the edit page's hero grows the matching button: Preview on a draft, View on a published post.

- **The citation-marker convention is written down.** The API docs explain the Unicode superscript digits that point body sentences at the numbered source cards: the characters survive the sanitizer where sup tags and styled spans do not, the digit follows the source's position, and keeping the two consistent is the author's job.

**No migration.**

## 2026-09-05 — v1.11.0 — build W7D52W

### Storefront

- **An article can show its sources.** A Sources card under the blog form's SEO block (label and URL per row, a spare row always ready, blank rows dropped at save) and the same shape over the admin API, rows without a URL dropped, null to clear, the docs saying the contract. At the foot of the article the sources wear the post's own section voice: numbered cards in a grid, the label over its cleaned domain, an external arrow saying where the link goes, olive wash on hover. The links are followed rather than nofollowed (citing real references is the honest posture) and the Article schema cites the same sources as named works, label and URL together. A shop that shows its sources reads as a shop that checked them.

**One migration**: a `sources` column on blog posts.

## 2026-09-04 — v1.10.2 — build U3KOWF

### Storefront

- **« Discret » leaves the brand voice.** The shop is not black ops: the tagline under the logo, the home page's title, the « Pourquoi choisir » intro and both engagement cards drop the adjective rather than replace it, « Du matériel pour le stand et le terrain », plainly. The /produits line « du plus pertinent au plus discret » stays, a pun about the relevance sort rather than a brand claim, and the product and blog copy keep their own senses of the word.

- **The site tells Google its other spellings.** alternateName on the WebSite node: « ArmoOutdoor » as the logo writes it, « armooutdoor » as the address bar does, recognition, not label, the display name staying « Armo Outdoor ».

**No migration.**

## 2026-09-04 — v1.10.1 — build BWH1NJ

### Admin

- **The buying guide's heading convention is said where guides get written.** Sections in h3, because the panel's own « Bien choisir » title is the page's h2: the first two guides shipped as sibling h2s before the rule was written anywhere. The category form's hint and the API docs now state it, and the docs also warn that the categories tree does not return the guide: only the create and update responses carry it.

**No migration.**

## 2026-09-04 — v1.10.0 — build AB47YH

### Storefront

- **The shop opens a guides section.** A /guides index in the footer's Aide & Infos column (its head a card of its own, big uppercase title on the olive band, numbered cards washing olive on hover) fronting two guides written against what the shelves actually hold. « Bien choisir sa cible » : a distance-and-purpose selector, the four families in one table, the rayon in detail, the FAQ. « Entretenir son arme » : the safety strip first, a calibre-and-place selector whose bench answer offers the rod kit only for the bores it actually reaches, rope versus rods, the six cordes calibre by calibre. Both speak schema (Article with its dates, FAQPage, the breadcrumb trail) the selectors' default answers are server-rendered so their links exist without JavaScript, the prose links every subcategory it names, and each guide closes by sending the reader to its sibling.

- **Each category can carry a buying guide.** A guide column on categories, written from the back office or over the admin API through the product descriptions' own sanitising door, rendered under the product grid on page one only: dressed as a panel in the site's about-section voice, kicker, highlighter band and olive markers included. Empty stays invisible, page two never repeats it, and the API docs say the contract. The Cibles guide is written and awaiting its push to production.

### Under the hood

- **The guides get their own asset folders.** The section's CSS and JS live under css/guides/ and js/guides/, and the deploy minifier learns to look one folder deep so stylesheets in subfolders still ship compacted.

**One migration**: a `guide` column on categories.

## 2026-09-03 — v1.9.1 — build F1I16L

### Admin

- **The GMC pill flips in place.** One click, no page reload: the switch follows the supplier toggle's own pattern, the form intercepted, the server answering JSON, the pill swapping its state class while a toast says what happened. Both drawings live in the markup and CSS picks one, a browser without the script keeps the ordinary redirect, and any error falls back to a full submit so the refusal is shown whole.

**No migration.**

## 2026-09-03 — v1.9.0 — build ELWHUX

### Admin

- **A category can step out of the Google feed.** A GMC column on the categories list, wearing the product list's own clickable pill: check = its products feed Google, cross = kept home, one click flips it and the activity log remembers who changed what. A parent switched out takes its subcategories' products along: the switch exists for Google's per-aisle policy refusals, and those come by aisle. Everything starts checked, so the feed changes only where an admin says so.

- **The feed states the parcel's weight.** Merchant Center asks for `shipping_weight` when shipping is priced by weight; each weighed product now says its grams, and a product that has not been weighed says nothing rather than 0 g.

**One migration**: a `google_feed` flag on categories, on by default.

## 2026-09-03 — v1.8.0 — build YJT0DO

### Storefront

- **The catalogue learns to speak Merchant Center.** A feed at /feed/google.xml says every active product in the g: vocabulary Google's free listings ingest: the SKU as the stable id, the price the page actually charges (a product sold in declinations leads with its cheapest buyable one), availability in Google's three words (with « dispo fournisseur » said as a backorder, not a shortage) and the GTIN or brand when the product knows them. A product that knows neither declares identifier_exists: no, which is what spares it a disapproval. Submitting the feed and claiming the domain happen in Merchant Center; the shop's side is ready.

- **The product schema says what delivery really costs.** Offers gain OfferShippingDetails, priced the way the cart would price them for the product bought alone: every eligible carrier, the product's own carrier rules and weight limits respected, through the weight tiers and the free-shipping threshold, cheapest wins. A 176 € réplique announces free delivery, not the 3,90 € the cart would never charge, and the transit days are read off the winning carrier's own eta rather than guessed.

**No migration.**

## 2026-09-03 — v1.7.3 — build LHG1NZ

### Storefront

- **Marketplace reviews say where they were verified.** A review copied in by hand from a marketplace carried no badge at all, sitting unmarked beside the shop's own « Achat vérifié ». It now wears the same green chip with the honest wording (« Achat vérifié via NaturaBuy » when the review remembers its marketplace, « Achat vérifié via Marketplace externe » when it does not) and its hover text says the purchase happened over there and was copied in by the shop.

**No migration.**

## 2026-09-03 — v1.7.2 — build 51061K

### Storefront

- **The blog dresses for the search results.** The posts each declared themselves; the shelf they sit on said nothing. The index now carries a Blog node tied to the site's own identity, plus the breadcrumb trail its page already drew, and the card titles become real headings so the outline lists the posts instead of jumping from « Le blog » to the footer. The unfiltered page gets a title that names its themes (conseils tir, airsoft, réglementation) and a description that says what the guides actually teach.

- **A post's outline belongs to the post.** The article page borrowed the storefront's product card, h2 included, so seven product names could sit level with the post's own sections. The card's heading level is now a parameter (h2 on listing pages as before, one level down inside an article) and the post hands social previews the article dates its JSON-LD already carried.

**No migration.**

## 2026-09-03 — v1.7.1 — build 2PAMPI

### Admin

- **The discount card says what it gives.** The 70 × 50 mm code card carried the code alone; whoever received one had to type it in to learn what it was worth, or whether it still was. Under the code now: the amount in bold (« -10% », « -5,00 € », the storefront's own wording for a free relay delivery) and, for a code that expires, « Valable jusqu'au » over its date, day first. A code without a deadline keeps just its amount, and a card printed before this keeps being a card.

**No migration.**

## 2026-09-03 — v1.7.0 — build IUMLFQ

### Admin

- **A Lettre suivie envelope gets its address label.** A letter has no parcel to slip a delivery slip into, so the admin order page now offers a 70 × 50 mm label cut from the discount codes' card stock: the recipient in bold, the street, postal code and city, and the country below them (France included) and nothing else. No order number, no phone, no price. The font follows the longest line down to a floor of 11 pt, past which a long street name wraps onto a second line rather than shrinking the label into small print, and the block keeps a clear margin off the card's edges. The button sits beside the delivery slip's, appears only once the order is real, and only when the order actually ships by letter: any other carrier answers with a 404.

**No migration.**

## 2026-09-02 — v1.6.3 — build MDTFU4

### Admin

- **The purchase order PDFs speak the shop's language.** The bon de commande and the receipt sheet both led each line with the supplier's reference, falling back to the SKU. Reversed outright: the lines carry the shop's own SKU and nothing else, the code the shelves are labelled with, on both documents, and the tests now refuse a supplier reference on either.

**No migration.**

## 2026-09-02 — v1.6.2 — build PUYUUO

### Storefront

- **The shop stands beside its own forms.** Login and register gain a brand panel on the left, starting where the header does: the shop's kicker, the name under its highlighter band, the pitch, four checked promises, and a quiet link to the À propos. It speaks in the home sections' title voice rather than the hero's, so « Connexion » keeps the loudest word and the form keeps the only button on the page. On mobile it steps aside: the visitor came for the form.

- **The home title leads with the brand.** Google was swapping the aisles-first title for the bare name on the homepage result. Now it reads « Armo Outdoor : du matériel discret pour le stand et le terrain », the name first so Google keeps what follows, the aisles staying in the meta description where they already were.

**No migration.**

## 2026-09-02 — v1.6.1 — build VQIJEB

### Storefront

- **The auth pages grow up.** Their card titles become the h1 each page lacked. Every password field gains a show/hide eye (built at runtime, so no dead button ships without JavaScript) and the email inputs stop mobile keyboards « correcting » addresses. The register form says its password rule before it fails, and the legal line becomes what it should have been: an unchecked box to tick. The form goes novalidate and a script warns field by field in the shop's own words (the first fault takes focus, each warning clears as it is fixed) while the server refuses the same things in the same words for whoever has no script.

**No migration.**

## 2026-09-02 — v1.6.0 — build OLI8MP

### Storefront

- **« Pertinence » means something now.** It sorted category pages by creation date, « Nouveautés » wearing a different label. With no search query to be relevant to, relevance is business sense: what can be bought leads, then what sold over the last year (revenue only, a refunded sale recommends nothing) then what gets looked at per the site's own analytics, then the hand-ranking as the stable tiebreak. A sold-out best seller sinks below anything buyable.

- **« Voir tous les produits » finally has a page holding them all.** The home page's shop links landed on whichever category sorted first. /produits lists the whole catalogue, paginated and ordered by that same relevance, the scoring shared so the two cannot drift, with paginated titles and canonicals, collection markup, and a sitemap entry. All four home links moved there.

- **« En savoir plus » got an À propos worth the label.** A real page at /a-propos in the help section's shell: who the shop is, why it was created (a small team fifteen-plus years into sport shooting, come up through airsoft, airguns and the range, .22LR to .308 and the traditional 9mm) its engagements as check-led cards, delivery and payment in brief, a paragraph for the hunters checked item by item against the catalogue, and the company identity pointing at the mentions légales. AboutPage markup resolves to the Organization; the footer links it too.

- **The FAQ catches up with the shop.** Ten questions become fifteen: stock that is really stock, ordering from the supplier's shelf, discount codes, the invoice available from dispatch, reviews written only by buyers. The adults answer tells the real flow (the order goes through, the proof is asked before dispatch and the document deleted once verified) payment names Stripe and 3-D Secure and notes possible installments by eligibility, the title stops saying FAQ twice, and the closing banner writes to the contact form instead of the mentions légales.

- **Lettre suivie joins the carrier lists, said as what it is** (for small and light articles, straight into the letterbox) across the home page, the FAQ, the help pages and À propos. On Livraison & Retours the five carriers sit on one line and each card opens its carrier's own tracking page, derived from the same templates the order pages use. The FAQ and help section titles wear the aisle olive with its short highlighter rule, like the home sections and the filters before them.

**No migration.**

## 2026-09-02 — v1.5.2 — build WO80U9

### Storefront

- **A new account is welcomed.** The first email a customer receives says what their account actually does (adresses gardées, panier retrouvé d'une visite à l'autre, suivi des commandes) points the contact form for questions, and offers one button to the shop. Warm and practical, no promise the shop does not make elsewhere, and no discount machinery to walk back later.

### Under the hood

- **Customer mail gets its own door.** The counterpart of the admin notices' AdminMail: a CustomerMail that takes an account holder or a bare guest address, defers past the response, and logs an outage without breaking the action that earned the email. The five existing customer sends move onto it (the conversation reply's guest-or-account ternary collapsing into the recipient argument) so every email in the application now leaves through one of two doors, each naming its audience, and nothing outside them touches the deferral machinery.

**No migration.**

## 2026-09-02 — v1.5.1 — build L58EZF

### Admin

- **The shop's own notices speak French.** All four admin mails (the new order with its age-proof panel, the message turning a thread unread, the proof of age received, the Stripe payment without an order) arrive in the language their reader answers customers in. The channels say « Site » and « Commande manuelle » ; the marketplaces keep their own names.

- **And a fifth: a customer created an account.** Informational rather than actionable (it waits on nobody) but a small shop likes to know who walked in. One line with the name, a button to the customer record, on the same sending path as the rest.

**No migration.**

## 2026-09-02 — v1.5.0 — build U70HML

### Admin

- **The shop is emailed the three silences that cost orders.** Beside the new-order notice it already had, three things waited for somebody to think of logging in. A conversation turning unread now emails once per transition: judged before the message lands, so a burst of follow-ups is a single notice, and reading the thread re-arms it. A proof of age arriving emails at once, a paid restricted order possibly sitting held on that review. And a Stripe session paid whose order could not be created emails from the webhook's own failure: money taken, nothing to ship, the one silence that must not wait. All four notices now ride one sending path with the house rules: deferred past the response, an outage logs and never breaks the action, empty address skips: behind a new `ADMIN_NOTIFICATION_EMAIL` that falls back to the orders address, so production changes nothing to start hearing about all of it; the order notices keep their own knob for the day the two should part.

**No migration.** `ADMIN_NOTIFICATION_EMAIL` is optional: unset, everything goes where the order notices already go.

## 2026-09-02 — v1.4.2 — build Z0N5NN

### Under the hood

- **The stylesheets ship minified, the sources stay readable.** PageSpeed counted nine kibioctets left on the table. The shop has no bundler and gains none: the deploy now compacts the served copies in place on the server, after the reset that restores readable sources for the next one, cache-busted by the mtime stamp the assets already carry. The minifier is deliberately conservative: comments go via a character walk, since a regex would read « l'olive » in a French comment as an opening quote; quoted strings pass through verbatim; and nothing inside parentheses is reshaped, calc() dying without its operator spaces. Twenty-nine percent off the main sheet.

**No migration.** The gain lands on the next `deploy.sh` run.

## 2026-09-02 — v1.4.1 — build LL2K1K

### Under the hood

- **The lightbox is held to what it promises.** It lives entirely in the script, so the tests pin what can be pinned: the page ships the hooks the script reads and none of the lightbox itself, the no-JavaScript guarantee, the script keeps every exit path and the accessibility contract, and the stylesheet knows each class the script writes, the markup-pointing-at-nothing fault that once shipped the FAQ unstyled.

**No migration.**

## 2026-09-02 — v1.4.0 — build ZPQF2S

### Storefront

- **The product photographs open in a lightbox.** A catalogue of gear is shopped by looking, and the photographs were capped at the size of their column. Clicking the main photo (or reaching it by keyboard, the stage having become a real stop) opens the gallery over a darkened page: chevrons hugging the image rather than the screen edges, arrow keys, a swipe on touch screens, a live « 2 / 5 » counter and a thumbnail strip for direct jumps. Escape, the backdrop or the cross leave it, focus returning exactly where it was. The whole thing is built by the script at runtime: a visitor without JavaScript ships no dead controls, and the page's markup does not change at all.

**No migration.**

## 2026-09-02 — v1.3.0 — build PXHGHG

### Admin

- **The product list judges each page's SEO lengths.** A new SEO column after GTIN, wearing the check-or-cross pill of its neighbours: title between 20 and 60 characters (meta title first, the name as fallback) and meta description between 80 and 160. The fallback is measured strictly, so a product whose meta description was never written reads as a cross: the column doubles as a to-do list for the SEO fields, and the cross's tooltip names exactly what fails. A Missing SEO tab after Missing weight gathers the failing products under a count, the verdict resolved in PHP since it lives on the model (meta fields first, HTML stripped) where SQL cannot ask it.

- **The meta description counts itself like the name does.** The SEO textarea gains the same live counter: grey and « a bit short » under 80 characters, green to 160. No red state: the field keeps its hard cap of 160, the length a result shows, backed by validation and by the promise that nothing written there is ever truncated. The make-products-ok guide gains the matching requirements: title 20–60, meta description 80–160, and when a meta title earns its keep.

- **Each product row sheds what it did not need.** The Edit button goes, the thumbnail and the name already open the form, View becomes an eye icon in a column slimmed to match, and the AI OK header sheds its OK.

**No migration.**

## 2026-09-01 — v1.2.2 — build M2WG09

### Admin

- **The product name counts itself against a search result.** A live counter under the Name field: grey and « a bit short » under twenty characters, green and « reads well » up to sixty, red and « longer than a search result shows » past that, sixty being where a result truncates a title, the number the SEO pass already wrote into the meta fields. Advisory only: the field keeps the column's hard limit of 120 and nothing is ever blocked. The counter is generic, ready to sit under the meta title or a blog headline when wanted.

**No migration.**

## 2026-09-01 — v1.2.1 — build Y2IWUR

### Under the hood

- **The threshold memo stops evicting itself as it forms.** The dashboard's flat-query-count test caught the new setting reading through `firstOrCreate`: the insert fired `saved()`, whose cache flush emptied the very memo being written, so the first render paid a query the second did not. The threshold now reads with a plain lookup falling back to 2: the row only comes to exist when the settings page saves it, and that save still flushes the memo.

**No migration.**

## 2026-09-01 — v1.2.0 — build 2DLAOR

### Admin

- **The low-stock threshold is a setting, not a scattered 2.** At or below it, a product or a size reads « Derniers stocks disponibles » rather than « En stock ». The number was hardcoded in five places (the product, its variant branch, the variants themselves, and the dashboard's low-stock count and alert list) so changing what "last pieces" means meant a deploy. A new Products section under Settings drives them all through one row, memoized per request so a listing of twenty cards does not ask twenty times. Default 2: nothing moves until the number is edited.

**Migration:** one, run with `php artisan migrate`, a `product_settings` table holding its single row.

## 2026-09-01 — v1.1.17 — build 3VETKQ

### Storefront

- **The category filters fold away instead of scrolling away.** Each group collapses onto its header and opens whole on a click: the group whose filter is applied opens by itself, and while collapsed its header recalls the chosen value, so an active choice is never invisible. On mobile the whole panel folds behind a « Filtres » button. Born collapsed, too: the marker gating the fold is set before first paint rather than by a deferred script, which had every filter flash open and snap shut. The panel is dressed for it: a carded sidebar speaking the section-title olive, hover-tinted rows, counts in pills, an olive reset: and the subcategory chips wear the same aisle olive. The spacing between collapsed groups came out uneven and the separators invisible: both were the fieldset laying its legend out in the border area, so the box moved to ordinary elements and every gap is identical.

### Under the hood

- **The private pages tell crawlers they are not theirs to index.** Google referenced pages gated behind the login. Account, orders, checkout, cart, wishlist and the token-bearing links now carry an X-Robots-Tag noindex (a header rides the guest's 302 redirect, which a meta tag in a page never rendered cannot) and robots.txt stops disallowing /cart and /checkout, a URL that cannot be fetched being a URL whose noindex is never read, left lingering as « indexed, though blocked ». The login and register doors stay indexable.

- **Error responses get their security headers back.** A response rendered from an exception (that same guest redirect, any 404) bypassed the middleware stack and shipped with no security headers at all, Content-Security-Policy included. The headers are applied from the exception handler as well now.

- **New comments speak English.** The filter work arrived commented in French, matching the codebase's older habit; the rule is English, and they were rewritten. The make-products-ok guide also now spells out that an existing SKU is never changed unasked.

**No migration.**

## 2026-09-01 — v1.1.16 — build JWEGN2

### Admin

- **The product list says what a product costs before it was reduced.** It printed the discounted figure alone, so a reduced product showed a price that was not its catalogue price with nothing saying why. The catalogue price leads now, being the figure that is managed, and the reduction sits under it carrying how deep it goes: the amount on its own leaves the reader subtracting one from the other to find out. The variants inside an expanded row get the same, on a rule of their own rather than the parent's: a variant carrying its own price is sold at it, discount or none, the reduction belonging to the product's price and a variant that overrides that price having stepped outside it. Shown as the parent's, it would have announced a reduction on variants that are not reduced.

### Under the hood

- **The discount rides along with the page.** It was not loaded with the products, so asking each row whether it had one cost a query apiece: twenty a page, to print a figure. A test holds twelve reduced products to a fixed budget, which an N+1 would pass on the first row.

**No migration.**

## 2026-09-01 — v1.1.15 — build J10QRJ

### Storefront

- **« Les offres du moment », entre les promesses et les rayons.** The home page said what the shop guarantees, then asked where the visitor wanted to go, with nothing in between to make them want to stay. A row of five sits there now, whatever the width, and the rest scroll. Only what is genuinely reduced, and nothing at all when nothing is: an offers heading over an empty row is worse than no heading. The query is the promotions page's own, both asking `hasDiscount()` after `whereHas()`, since a discount row outside its dates is not an offer and the strip must not disagree with the page it links to. It advances a card every four seconds and glides back to the first, on the rhythm the hero carousel already keeps, and stops for a pointer, a tab, a finger, a hidden tab, and for anybody who has asked their system for less motion: it never starts at all then.

- **The section titles are dressed rather than shouted.** Four headings set in uppercase at weight 800, which sits oddly under a tagline promising discretion. The uppercase note moves to a small accent label above (the kicker the hero and the legal pages already use) and the title comes down to sentence case: the label names the aisle, the title says what is in it. They take the olive the category hero gives its own, text and the highlighter band under it alike, and a hairline runs from the title to the link, dropped on a narrow screen where the link sits under the title and a line would only separate them from each other.

### Under the hood

- **The legal notice's cookie section catches up with the policy.** It said no audience-measurement cookie is dropped without consent, which is true and stops one sentence short: it was written when the shop had no third party at all and never learnt what happens once consent is given. It names PostHog and Google Analytics now, says where each is hosted and that neither is loaded on a refusal, and links to the policy for the detail rather than repeating it: repeating it is how the two drifted apart. A test holds the two pages to the same tools.

- **The heading olive is a variable, not a seventeenth copy.** The literal the shop has used raw in sixteen other places has no dark value, so on a dark ground it stays dark olive on dark. This one is lightened for that theme the way the taupe accent already is. The sixteen are left as they are, being a sweep of their own.

**No migration.**

## 2026-09-01 — v1.1.14 — build B1998L

### Storefront

- **« Mes documents », pour prouver sa majorité.** The CGV reserve the right to ask for a proof of age before shipping a restricted article, and there was nowhere to send one. The account now takes a carte d'identité, a passeport or a permis de conduire. The file is encrypted before it is written, so the plaintext never reaches the disk even for an instant and a stolen backup is a file of noise; it is stored outside anything the web server serves, under a name nobody can guess. The customer can withdraw or replace one at any moment, and sees how long the proof lasts: or, once it does not, that it has lapsed and what to do about it.

- **The basket says what will be asked, before it is asked.** A restricted article said so on its own page and nowhere else, so a customer could fill a basket, pay, and first learn a proof was wanted when the parcel did not move. The basket now says it and says where they stand: nothing sent, being looked at, verified until a date, lapsed, refused. A guest gets the requirement and somewhere to go, having no status to have. **Nothing is ever barred**: every wording says the order goes through, the proof being wanted before dispatch and not before payment. The notice keeps up when a line is removed without a reload, the entry going with the article and the wording following the count.

- **An order says the same, in the tense of an order.** « Votre commande partira une fois la vérification faite » rather than « vous pouvez commander ». It stops once the parcel has gone: asking then is describing a door that already closed. The list of orders marks the ones concerned in two forms: amber for a proof the customer must send, grey for one already being read, since a warning nobody can clear only makes the ones that matter harder to see.

- **Both confirmation e-mails carry it.** The customer's names the articles and where they stand, with a link to « Mes documents » only when something is wanted: inviting a verified customer to send a second passport puts one more file on disk for nobody. The shop's says whether the parcel may go. Both add that the status is as at the moment of sending, an e-mail being read days later.

### Admin

- **A document is read once, by one person, and then destroyed.** Identity documents are readable by owners alone, opened in a tab and never as a download, and every look is written to the activity log. Recording a verdict deletes the file in the same breath: the shop keeps proof that it checked somebody's age and does not keep a copy of their passport. A verification carries the expiry date read off the document itself (required to verify, meaningless to reject) and is compared when asked rather than written down by a nightly job, so a proof that lapsed at midnight has lapsed whether or not anything ran.

- **Where a restricted order stands, wherever it is met.** A check above the items of an order, a chip on the order list and on the customer's own orders, a verdict on the customer record, and a count in the menu for what is waiting. The menu badge is owner-only: pointing an admin at a door that answers 403 is worse than no badge. Twenty rows cost a fixed number of queries, not forty.

- **« Mark as being prepared » is held until the proof is good.** Disabled rather than hidden, so the reason is legible, and the route refuses the same request: a control that lives only in the markup is one form submission away from not existing. This is the one place the shop blocks: the customer is never stopped from ordering.

- **The shop hears about a new order before the customer does.** Both e-mails are handed to the sender in the same terminating phase, so a sender that limits messages per second refuses the second one. It was the shop's notice, every time. Losing the message that says a sale needs handling costs more than delaying a receipt the customer can also read in their account.

### Under the hood

- **The privacy policy accounts for all of it.** Five places rather than one: what is collected and that handing it over is optional, why, the legal basis it rests on, that this is the one category of data reaching no processor at all, and, the sentence the CNIL reads first, that a document is deleted as soon as it has been verified, only the verdict and its dates surviving.

**Migration:** two, run with `php artisan migrate`, an `identity_documents` table, and the expiry date on it. Nothing existing changes: a shop whose customers have sent nothing behaves exactly as before.

## 2026-09-01 — v1.1.13 — build Q5IF8K

### Under the hood

- **Google Analytics, behind the same gate as PostHog.** The tag is not fetched and nothing is sent until the visitor accepts; refusal and silence both mean the script is never requested. Advertising signals and personalisation are off and the address is anonymised, this being measurement rather than advertising. Google is a United States processor, so the banner names it apart from the one hosted in the Union, and the privacy policy states the basis for the transfer, the adequacy decision of 10 July 2023, rather than leaving a reader to assume there is one. The Content-Security-Policy now gathers its hosts from whichever tools are configured instead of knowing about a single one; with neither configured it is the closed policy it always was.

- **The shop's events, said in the vocabulary Google reads.** GA4 reserves `add_to_cart`, `begin_checkout` and `purchase`, files anything else as a counter that ticks and never reaches a revenue report, and reads « items » as a list of products where the shop was sending a count: so the install would have been decorative without this. Both vocabularies are spoken from one call site now: PostHog keeps the shop's own names and figures, Google takes its reserved ones with the products written out, priced and counted. The purchase carries a transaction id, without which a customer refreshing the confirmation page books the sale a second time, and its lines are read from the order's own rows rather than from the products they point at, since renaming or repricing a product after a sale must not change what the sale is reported to have been.

- **Each test is fed only the arguments it takes.** Four of the layout and breadcrumb tests declared one parameter while their data provider handed over two. PHPUnit does not fail on that, it warns, so the suite came out green and seven warnings went by unread.

**No migration.** The measurement id is set in the environment: production needs `GA_MEASUREMENT_ID` in its own `.env` and the config cache rebuilt.

## 2026-09-01 — v1.1.12 — build KVCAQG

### Storefront

- **The six help and legal pages sit on the same edges as the shop.** They stopped at 48 and 52 rem inside a container twice that wide, so they floated in the middle of the page looking like a different site. The width is not spent on the prose, which stays at a length it can be read at: it goes to the pages themselves. What was a row of pills above the document is now a column beside it, sticky, so a reader who came to the CGV looking for the return policy can see where it lives without scrolling the CGV to find out. Under sixty rem it lies back down as a wrapped row, a sidebar the width of a telephone being a lid.

- **Each of them is headed by its own title, once.** The four legal pages had no `h1` at all: their title was an `h2`, which passed unnoticed while the wordmark in the site header was still a heading. The title block was bare text sitting above two bordered panels and read like a heading that had wandered in from another page; it takes the same surface and border as the index beside it and the document below, with the accent rule down its edge that the index already uses to mark where you are. One idea said twice rather than two decorations.

- **The legal pages stop claiming they were rewritten today.** The revision line printed the current date, so the CGV announced a revision on whatever day somebody happened to read them: the one thing that line exists to say, said wrong every time. Each page takes its date from configuration now, bumped when the text actually changes, and shows it as a quiet marker at the far edge instead of in the sentence slot. That frees the line it was occupying, so every legal page finally says what it is for.

- **A page's trail names the section it belongs to.** Accueil, then Aide or Informations légales, then the page. « Aide » is a link: rather than write an index page holding four links and nothing else, the FAQ takes the title it had already earned with thirteen hundred words and ten questions, and wears the section's header and index. « Informations légales » is named and not linked, that group having no page of its own and a crumb landing you on a sibling being worse than one that goes nowhere.

- **PayPal's « Bientôt disponible » badge reads as a badge.** It had markup and no rules behind it, so it inherited the tile label's uppercase and weight and came out as one run of capitals, indistinguishable from a method you could pay with today. The tile now says it twice: the logo drained of most of its colour and the label lightened, so the difference reads before anything is read, and a neutral pill underneath confirming it.

- **The em dashes are gone from the legal pages.** The shop dropped them from its prose a while back, keeping them only as tab-title separators; the four legal pages never got the same pass. Thirteen article headings and four sentences take colons and parentheses instead.

### Under the hood

- **The legal pages declare their trail.** They carried no `BreadcrumbList` where the help pages beside them did. They have one now, of two steps while the visible trail shows three: Google wants an address for every element but the last, the legal section has none, and a name without one is not markup it accepts.

- **Two faults of the same shape, and a test for each.** The FAQ was given the help layout and kept only its own stylesheet, so a correct grid and sidebar rendered as unstyled stacked blocks; the payment badge named two classes that were never written. Both are markup pointing at rules that do not exist, and nothing anywhere fails when that happens. A test now holds each page to the stylesheets its layout lives in, and another walks the pages sitemap to check every address in it still answers.

**No migration.**

## 2026-09-01 — v1.1.11 — build 6YY1WU

### Storefront

- **The cookie banner asks a different question.** It used to offer measurement « par le site lui-même et sans aucun tiers ». PostHog is a third party, so the sentence would have become untrue the moment it loaded: it now names PostHog, says its servers are in the European Union, and says plainly that refusing means it is not loaded. The privacy policy gained a processor entry of its own, names PostHog among the recipients, and describes what is sent: pages viewed and four shop events, never anything a customer types.

### Under the hood

- **The shop measures its audience with PostHog, once asked.** It has counted its own visits for a while, but nothing told it what a visitor did: where a basket was abandoned, which page came before a sale. PostHog answers that from its European servers, so nothing leaves the Union and no transfer has to be justified to anyone. It loads only after the visitor says yes: not on refusal, and not while the banner is still unanswered, since a script already running cannot be un-run by a later click on « Refuser », the gate sits before the fetch rather than inside it. Accepting loads it there and then, so somebody who agrees is counted from that click rather than from whatever page they open next. Autocapture is off, session recording is off and text is masked, because a shop handles addresses and card details and a tool that records every click by default has no business near either. Four events are sent, each a name and a few figures: a page view, a basket addition, a checkout reached, a sale. The site's own measurement carries on regardless of the answer, which is why the two will never report the same number.

- **No key, no change.** Where `POSTHOG_KEY` is empty, no script is emitted and the Content-Security-Policy stays exactly as closed as it was. Where it is set, the policy opens for that one host on `script-src` and `connect-src` and for nothing else: no wildcard, and a test holds it to that.

**No migration.** The key is set in the environment, not in the repository: production needs `POSTHOG_KEY` added to its own `.env`, and the config cache rebuilt for it to take effect.

## 2026-09-01 — v1.1.10 — build LF0786

### Admin

- **A product's brand has a field of its own.** The maker was a « Marque » row in the free-form characteristics list (the place for describing an article, not for a fact search engines read back against merchant feeds) and thirty-eight products carried one, only because somebody remembered to type the label exactly right. It is a proper field now, sitting above the category on the product form, and it suggests the brands already in use as you type: free text rather than a list to choose from, so « ASG » and « ASG (Blaster) » stop drifting apart without a brand never sold before becoming impossible to enter. A suggestion list shows nothing of itself, so the field draws a small chevron to say it has one, tinted to the accent colour while the field is focused, with Chrome's own button hidden so there are never two. The field goes through the admin API as well, which is how two hundred products get a brand without two hundred visits to the form.

### Under the hood

- **The brands already recorded were carried across.** The migration reads both the characteristics and the filters and fills the new column from either: forty-nine products, fourteen brands. The old entries are left exactly where they were, because the category filters are built generically from `filter_attributes` and removing them would have taken the brand filter down too. The column is read first and the characteristic stays as the fallback, so a product the migration did not reach still declares its maker.

**Migration:** one, run with `php artisan migrate`, a nullable `brand` column on `products`, backfilled in the same pass. Products with no recorded brand stay null and publish none, which is what they did before.

## 2026-09-01 — v1.1.9 — build II22AN

### Under the hood

- **Search results stay out of the index.** A results page is assembled per visitor and worth nothing to anybody arriving cold on it: « cible » and « cibles » are two addresses holding the same products, and a search engine can invent as many more as it cares to type, none of which is a page of the shop. It asks not to be indexed now, and the layout gained the section it needed to say so. Follow stays on, so the products it links to are still reached through it. It is deliberately not disallowed in `robots.txt`: a page that is never fetched is a page whose noindex is never read, and the two directives would cancel each other out, leaving the address in the index with nothing behind it. A test holds that door open, since the fix looks like an omission.

- **The sitemaps list the pages and the photographs they were leaving out.** « Nous contacter » is an ordinary page of the shop, and the HTML plan du site is a crawl hub (one page linking every category, product and article the XML enumerates) which made its own absence from that XML the odd one. The product entries now carry their photographs as well: a catalogue of gear is shopped by looking as much as by reading, and Google Images had no way of learning that a thousand pictures of it existed. The full photograph goes in rather than the four-hundred-pixel thumbnail, a crop of a picture not being the same picture. Every sitemap is now checked for well-formedness, the urlset having gained a second namespace to get any of it said.

- **A product photograph declares the size it actually is.** The card said its picture was 900 by 1200; it is 400 by 400 (a three-by-four box reserved for a square image) and the detail view claimed 900 square for a photograph normalised to a thousand. Both numbers were written out by hand and had drifted from the thumbnailer that makes the files. Nothing was shifting on screen for it, since the stylesheet sets an explicit `aspect-ratio` on the card image and wins the argument; but the browser was being told one thing and handed another, and the next stylesheet to leave the ratio to the markup would have found out the hard way. Both read the thumbnailer's own constants now.

**No migration.**

## 2026-09-01 — v1.1.8 — build YTVKJ3

### Under the hood

- **A product says who made it and how it can be sent back.** Two of the three things a listing is judged on beyond its price were missing. Google prints the return window beside a free listing, and a shop that declares none is read as a shop that gives none: the opposite of what the droit de rétractation page promises. That page is now said in a form a search engine reads as well: fourteen days, return by post, postage at the customer's charge, with who pays stated and no figure invented, since the terms name none and the amount is the customer's rather than ours. The brand comes from the « Marque » characteristic: read from the filters too: which thirty-eight products carry: Umarex, Mechanix, Specna Arms, ASG. The other two hundred and twenty-nine publish no brand at all rather than the shop's own name, because Armo Outdoor did not make the gloves it resells and brand is one of the fields Google reads back against merchant feeds; a gap it forgives, a wrong answer it does not. Filling in a Marque now improves the listing and the filters at once.

- **An article says when it was written and who wrote it.** The blog declared a breadcrumb trail and nothing else: seven pieces of three thousand words apiece, each written to be found, none of them saying when it was published, who published it or what it is, which is less about themselves than a category listing manages. Each is a `BlogPosting` now: headline, description, picture, section, and the two dates a reader judges advice by. No article carries a byline, so the shop stands behind its own writing rather than a name invented to sign it, and the modified date falls back to publication: an article nobody has touched was last correct on the day it went up. The publisher is written out rather than pointed at: the whole organisation lives on the home page where Google looks for it, and an article carries a short form under the same identifier, so the page stands on its own if read alone while the two still resolve to one business.

**Shipping stays out of it.** What a parcel costs depends on its weight tier, its carrier and the cart total (delivery is free above forty-nine euros on the order, not on the product) and collapsing that into a single per-product figure would publish a delivery price that is not the one charged.

**No migration.**

## 2026-09-01 — v1.1.7 — build K078GQ

### Under the hood

- **Every page is headed by what the page is about.** The wordmark in the site header was an `h1`, and it is the same on every page, so all 268 product pages shared one heading that read "ArmoOutdoor" while the product's own name sat in an `h2` underneath: the clearest signal a page has of its subject, spent on the brand instead. The home page was the same; category and article pages carried two `h1` elements, their own title and the wordmark, which is the same fault in different clothes. The wordmark is a paragraph now, the product name and the leading carousel panel are the `h1`, and every page has exactly one. Only the leading panel: four would be no better than none, and the panels behind it are `aria-hidden` already. Nothing moves on screen: the styles involved are class-based over a universal margin reset, so no rule was reading the tag.

- **A product's title and description are written for a search result.** A result shows about sixty characters of title and a hundred and sixty of description. Names here run to a hundred and twenty because they describe the article in full (format, count, size, colour, zones) which is the right name on the page and the wrong length for a result; the description was cut at exactly 160 characters, which landed mid-word about as often as not, one page offering « visible d'un coup d'œil depuis le pas... » and breaking off before the phrase said anything. The description is now cut at the last whole sentence that fits, falling back to a word boundary and a real ellipsis when no sentence ends in time: four of the first six products need no ellipsis at all under that rule. For the rest there are `meta_title` and `meta_description`, empty everywhere to begin with, since an empty field means "derive it" and a product whose description is edited keeps a description that matches. They are named for what the blog already calls them, sit under an SEO heading in the form as they do there, and go through the admin API, so a shorter title can be written for two hundred products by script rather than by hand.

**Migration:** one, run with `php artisan migrate`, two nullable columns, `meta_title` and `meta_description`, on `products`. Both start empty on every existing product, which is the same behaviour as before: the name and the description are used.

## 2026-09-01 — v1.1.6 — build E9EEDP

### Under the hood

- **A shared link brings a card with it.** The shop published no `og:` tags at all, so a link posted to a forum, a group or a chat arrived as a bare URL, no title, no picture, nothing to say what waited on the other end. For a shop found through hunting and shooting communities rather than through advertising, that is how most people meet it first. The tags are assembled once in the head from the title, description and canonical every page already declares, and a view overrides only what is genuinely its own: a product its photograph, an article its hero, a category its shelf. The title suffix comes off, since `og:site_name` already carries the brand and a card would otherwise say "Armo Outdoor" twice; only `twitter:card` is written out, X falling back to the `og:` tags for the rest. The photographs are WebP: Facebook, X, Discord, Slack and Telegram render it, WhatsApp and LinkedIn are unreliable with it and would want a JPEG copy of the fallback picture.

- **The category pages say what they hold.** They carried no structured data whatever (no trail, no list) while the category index and the nouveautés, promotions and meilleures ventes pages beside them had both. They are the pages that matter commercially and they were the ones left out. Each declares a breadcrumb trail and a collection now, the list holding the products of the page being read rather than of the whole category: naming products the visitor cannot see would describe a page that does not exist. Positions carry on across pages, so the twenty-first product of a category is the twenty-first.

- **The business behind the catalogue is declared.** Products, categories, articles and the FAQ each said what they were; the company selling them never did, and nothing tied the shop to a business with an address, a contact and a registration number: what separates a shop from a page that happens to list prices. The home page carries one now, built from the same company settings the legal pages read, so the address in the mentions légales and the address published to search engines cannot drift apart. A field the company never filled in is left out rather than published: the settings hand back a bracketed placeholder so a human sees what is missing, and « [Numéro de TVA] » offered as a VAT number would state something untrue about the business.

- **Every JSON-LD block is parsed before it ships.** A bare `@context` compiles as a Blade directive of its own and takes the key with it, leaving markup that reads correctly in the page source and that no search engine can make sense of: the kind of fault that ships unnoticed, since nothing on the page looks any different. The blocks on each kind of page are now decoded and checked for what they claim to be.

**No migration.**

## 2026-09-01 — v1.1.5 — build 02TMCK

### Under the hood

- **The shop answers on one address.** `armooutdoor.fr` and `www.armooutdoor.fr` both served the whole catalogue, and every page under www named itself as its own canonical: Laravel builds absolute URLs from the request it was handed, not from `APP_URL`, so each duplicate calmly certified its own duplication. Search engines were shown two complete copies of the shop, some three hundred and thirty pages apiece, with neither copy pointing at the other and the standing of every page divided between them. A request arriving on www is now turned around before the session, the CSRF check or the database ever see it: reads get the 301 a search engine follows, anything else keeps its method through a 308. The redirect sits in the application rather than in nginx because the server configuration does not live in this repository: nginx would answer sooner and would make this a no-op, never a conflict.

- **The homepage has a title.** It was "Armo Outdoor": thirteen characters, not one of them a word anybody types into a search box, on the single page that carries the most weight. Every other page in the shop builds its title from its own name; the homepage had no name to build from, so it says one outright: « Cibles, matériel de stand et kit terrain, Armo Outdoor », inside the sixty characters a result truncates at, and leading with the aisles rather than the brand, since nobody searches for a shop they have not heard of yet.

- **Page two of a category stops calling itself page one.** Every paginated listing named the first page as its canonical, which tells a search engine that everything past the first twenty products is a duplicate not worth indexing: most of a catalogue of 268 products spread across 53 categories. A page is its own canonical now, and gives its number in its title, since wearing page one's title would file the two as copies just the same. Sorting and filtering stay out of it: they reorder or narrow the same products rather than showing others, so those URLs still point back at the plain listing. A page number typed past the end keeps naming the page it actually served: the category controller already pulls it back inside the listing's bounds.

**No migration.**

## 2026-08-31 — v1.1.4 — build D9R9OY

### Under the hood

- **The blog sitemap's dates pass Search Console again.** The blog index and category entries built their `lastmod` with `max('updated_at')`, which hands back the database's raw string (no Carbon, no W3C formatting) and Google rejected all five as invalid dates. They now go through the same Atom formatting as every other sitemap entry, pinned by a test that holds each `<lastmod>` to the strict format.

## 2026-08-31 — v1.1.3 — build EKQ82A

### Storefront

- **The homepage category blurbs hold their line.** Two lines then an ellipsis: a category whose description runs long (the new Optiques, say) no longer stretches its card taller than its neighbours in « Achetez par catégorie ».

## 2026-08-31 — v1.1.2 — build OZAHMO

### Storefront

- **Two categories get their icon back.** *Accessoires de l'arme* is new and *Optiques* never had one, so both drew the generic box in the menu, on the homepage and on the category index: the icon map is keyed by the root category's slug and returns a plain default for anything it does not know, so nothing ever failed loudly enough to be noticed. *Accessoires de l'arme* takes the screwdriver-and-wrench freed by retiring *Quotidien*; *Optiques* takes a pair of binoculars, drawn from Font Awesome's own path data rather than by hand, so the licence note at the head of the icon registry still describes what is in it.

**No migration.**

## 2026-08-31 — v1.1.1 — build 4YMTCU

### Storefront

- **The category menu shows five subcategories, and owns up to the rest.** Four was one short now that Cibles counts five children. Past five, the link under the list stops saying a vague "Voir plus" and counts what's missing, « + 2 autres sous-catégories », in the same dress as the "Voir la catégorie" link it replaces; nothing hidden, and it reads as before.

## 2026-08-31 — v1.1.0 — build LW4P6D

### Under the hood

- **The admin API learns to manage categories.** It could list them and nothing more; it now creates, edits and deletes them too. Creation derives the slug from the name and suffixes collisions rather than refusing; edits touch only the fields sent; deletion keeps the back-office rule: a category still holding products or subcategories is a 422, never an orphaning. The two-level tree holds (only roots can be parents, a parent with children can't become a child), the image is writable as a path string while file uploads stay the web admin's job, and the whole surface is documented beside the products endpoints.

## 2026-08-31 — v1.0.2 — build VRRM6U

### Storefront

- **The homepage carousel stops repeating itself.** Its four panels shared one photograph: the words changed every six seconds, the picture behind them did not, and the slider read as stuck. Slides two to four have their own now (a delivery opened on a workbench, a crate of gear on a wall, a bag worn soft by use) each with its subject on the side the panel leaves free. Stacked on a telephone the panel turns portrait while the photographs stay wide, so every slide names the column its gear sits in and the crop keeps the gear instead of the mist; the copy card no longer covers the picture down to a thin strip.

- **The photographs weigh half what they did.** The five homepage images are WebP, a megabyte down to six hundred kilobytes, at the same dimensions so nothing shifts as the page settles. The first panel's photograph is also announced in the page head: it is the largest thing the homepage paints, it arrives as a background image, and until now the browser could not learn of it until the stylesheet had been fetched and read.

- **The category cards are counted, not carried.** Showing seven cards their product totals loaded two hundred and sixty-seven products, their variants and their suppliers on every visit: and the totals were rarely printed, since a card prefers its written blurb. The number is counted in the database now: two queries where there were six, and the page that comes out is byte for byte the one that came out before.

- **A paragraph that had drifted right.** In the carousel panels whose text sits on the right, the description was nudged in from the edge every other element started at. The mirror moves the whole card; it has no business realigning what is inside it.

### Admin

- **Bounces stop crushing the user flow.** One-page sessions fed a "Left the site" node that owned the whole diagram and squeezed real journeys into slivers. They leave the flow entirely now, counted in the panel note and in a Bounce rate stat tile with its raw base, while nodes and ribbons gain a minimum height so rare paths stay visible on busy ranges. A range that is nothing but bounces says so plainly instead of drawing one absurd bar.

### Behind the scenes

- **Every script is versioned, not just the stylesheets.** Thirteen stylesheets carried a cache-busting marker; fifty-seven scripts carried nothing. A release rebuilt the CSS in every visitor's browser while the JavaScript beside it stayed as it was: the cookie banner, the checkout, the cart and the whole back office among them. All of them are marked now, and the marker is each file's own modification time rather than the site version, so a fix reaches everyone whether or not the version was bumped, and an unchanged file stays in the visitor's cache instead of being thrown out with the rest.

**No migration.**

## 2026-08-30 — v1.0.1 — build 0E41U4

### Storefront

- **A cookie banner, honestly earned.** Essential cookies (cart, login, theme) stay exempt from consent; the one processing that deserved a question is the session-id audience measurement, and that is precisely the question the banner asks. Declined or unanswered, the visit is still recorded without the identifier; accepted, it groups the pages of a single visit. Two real same-size buttons, a choice that holds for six months, and a "Cookies" footer link to change one's mind: the privacy policy tells the whole story.

- **The copy stops congratulating itself for being French.** The selection is no longer "written in French" and prices no longer proudly "stay in euros": this is a French shop selling in France, those feats go without saying. In their place, the one claim that means something: prices are shown TTC. The airgun becomes the airsoft the catalogue actually sells (hunting stays, it earns its keep in search), the imaginary workshops close, and the em dashes in visitor-facing prose give way to commas and colons: tab-title separators and empty-cell dashes remain.

### Admin

- **The visitor's path draws itself.** Analytics gains an eight-step flow diagram: entrance to order, every drop-off draining into "Left the site". Sessions group by the real session id every visit now carries (two visitors behind one IP no longer blur together); older rows fall back to the IP-and-thirty-minute-gap approximation. Hovering a node dims everything not connected to it, a legend names the page groups, labels go quiet on nodes too thin to carry them, and the table view groups by step with amber-tinted leaks and share bars.

- **Abandoned carts get their page.** Sales → Carts lists what logged-in customers left sitting in their basket (items, quantities, value, last activity) searchable by name or email. A cart empties itself the instant its order completes, so every row is a purchase still hanging in the balance; guest carts live in their own browsers and never appear.

**Migration:** one, run with `php artisan migrate`, a nullable, indexed `session_id` column on `site_visits`. Existing rows stay null and keep working through the fallback.

## 2026-08-30 — v0.37.0 — build FQ83MN

### Admin

- **Analytics now knows which product and category got looked at.** Every recorded visit resolves its product and category from the route (a product page carries both, a category page carries its own) so the trend the last release added finally has a palmarès to match: Top products and Top categories sit beside Top pages and referrers, humans only, each name linking straight to its edit page. No extra query: the ids ride along on the same visit row, counted in the pass the other palmarès already runs.

**Migration:** one, run with `php artisan migrate`, two nullable `product_id`/`category_id` columns on `site_visits`, both null on delete. Existing rows stay null; only visits recorded from here on carry them.

## 2026-08-30 — v0.36.0 — build BSJ9T7

### Admin

- **Analytics tells when, and what.** The page had breakdowns and a raw log but no trend and no palmarès. A visits-over-time chart now leads (humans and bots stacked apart, bucketed by hour on 24 hours, by day on 7 and 30, by month on all time) drawn like the dashboard's revenue chart: colors from the theme, and a table twin rendered server-side so no value lives only in a tooltip. Top pages and top referrers get their panels, humans only, since a scraper inhaling the catalogue says nothing about what interests anyone; referrers keep external sites only. Everything is counted in the single pass the donut charts already made: the page runs no extra query for any of it.

- **The visit log can hide the bots.** "Bot" on this page is a verdict, user-agent signatures plus the request-burst heuristic, not a database column, so the toggle excludes exactly the rows that verdict flagged rather than approximating it in SQL. The page also reads in order now (trend, palmarès, composition, journal) the two donuts that duplicated the stat tiles are gone, and the header keeps only its live visitor chip instead of restating every tile in one dense line.

## 2026-08-30 — v0.35.0 — build WI1B7V

### Admin

- **The shop hears about its own orders.** Every path that makes an order real (the checkout, the Stripe finalizer, a manual creation, a validated draft) now also emails the address in `ORDER_NOTIFICATION_EMAIL` (blank meaning nobody). The full receipt, headed by the channel (website, manual, or the marketplace's name) and buttoned straight to the admin order page; the subject alone carries number and total, so the inbox list reads as a sales feed. Drafts stay silent until validated, and a mail outage logs rather than failing the order.

### Storefront

- **The legal pages caught up with the shop.** The CGV stop announcing themselves as a template, reserve regulated products (airsoft replicas, knives) to adults, what the product pages already promised, say delivery is mainland France only, and cite L612-1: the consumer mediator is named from two new company settings once the shop joins a scheme, with the EU dispute-resolution platform linked either way. The privacy policy owns up to the site's own audience measurement (visited pages and IP, cookieless, first-party) and names the actual processors: Stripe, the carriers, Sendcloud, the host. The withdrawal delay now runs from receipt by the customer or a designee. The wording still deserves a professional read before launch.

- **Nothing promises PayPal any more while the checkout has it disabled.** The FAQ, whose answers feed its search-result markup, the secure-payment page, the footer and the homepage badges all said card or PayPal; they now say card, PayPal soon. The payment page keeps the PayPal logo, greyed, wearing the checkout's own "Bientôt disponible" chip, and finally names who actually handles the card: Stripe, with 3-D Secure. The FAQ's contact answer points at the real contact form, and every delivery mention agrees on France métropolitaine.

**Migration:** one, run with `php artisan migrate`, two nullable mediator columns on company settings. Nothing is deleted.

## 2026-08-30 — v0.34.1 — build 3ZX692

### Under the hood

- **The back-office can leave `/admin`.** Its URL prefix now comes from the environment: set `ADMIN_PATH` in production and the admin moves to a path a scanner won't guess, without the secret ever entering git; route names and the token-protected `/api/admin` stay where they were. `robots.txt` only names the path while it's still the default, since a path renamed to be unfindable has no business printed in the first file every scanner reads: a `noindex` header covers the admin pages whatever they're called instead. The login throttle: five attempts a minute, counted before the password check: already existed; a test now pins it so it can't quietly disappear.

## 2026-08-30 — v0.34.0 — build 3D5HZM

### Storefront

- **A carrier can now carry a maximum weight.** Above it, the carrier stays visible at checkout but greyed and unselectable, its delivery estimate replaced by the reason (« votre commande dépasse le poids maximum de ce transporteur ») and the server refuses the order even posted by hand. The default selection skips it, a free-relay code can no longer claim to waive delivery on a carrier that won't take the parcel, and the cart's « à partir de » shipping estimate stops quoting the price of a choice the weight has already greyed out.

### Admin

- **The shipping settings page answers "what do we charge?" at a glance.** Each carrier is now a rate card: logo, a Home or Relay point chip, and a "Free above" badge when the free-shipping rule covers it, so the two panels finally read against each other. Below, a menu-style table with dotted leaders running from weight range to price: the default price becomes the first range, each tier bounds the one before it, and the new weight limit closes the last. The maximum weight is set in the same per-carrier modal as the tiers; a carrier without one says "No limit" rather than leaving a blank.

- **Package types read as tags**, each carrying how many orders used it: one grouped query for the whole page. The count matters most in the removal dialog, which now says what's at stake: "No order ever used it" reads differently from "12 orders used it and keep it on their tracking". The panel moved up beside Free shipping, in a left column that stacks its own panels so the tall carrier list opposite can't open a blank between them.

**Migration:** one, run with `php artisan migrate`, a nullable maximum-weight column on carriers. Nothing is deleted.

## 2026-08-30 — v0.33.0 — build OKGYB1

### Admin

- **An order can offer a thank-you code.** One click on the order page creates a 10 % code (a single use, for any customer, valid three months from the order's date) and remembers which order it was offered for, a different fact from which order later spends it. One per order: the panel then shows the code, its live state (valid until, used, expired) and hands it straight to the PDF card below. The code reads MERCI- plus six letters drawn without vowels or 0/O/1/I, so it retypes from a card without hesitation and spells no word. The customer's own order page never shows it (a code slipped into a parcel is handed over by the shop, not announced by the site) and a test holds that door shut.

- **A discount code prints as a 70 × 50 mm card**, from a PDF button on the codes list: only the code on it, to slip into a parcel. The type size is computed from the card's width and the code's length, worst-case letter and spacing included, rather than guessed by steps: the first guesses cropped an eight-character code, and a floor set too generously cropped the longest ones. A test now sweeps every admissible length against the same arithmetic.

- **"Available at supplier" flips from the product list.** A new At supplier column carries a clickable Yes/No chip, flipped in place without a reload; the row's availability reading redraws from the server's own verdict, since the flag can swing a product between "At supplier" and "Out of stock". A product sold in sizes shows a dash (the flag lives on each size) and one with no supplier a disabled chip, both refused server-side too.

- **The product list tightened by a column.** Supplier is gone (the name is one click away on the edit page, and the new chip already says what the list needs) and Status now wears the same pastille as GTIN and AI OK beside it, a green check or a red cross, still clickable to flip. On the way, the test guarding the variant panel's colspan turned out to count `<thead>` itself as a column: the panel had been declared one column wider than the table all along, silently clamped by browsers.

**Migration:** one, run with `php artisan migrate`, a nullable origin-order column on discount codes. Nothing is deleted.

## 2026-08-30 — v0.32.1 — build TCVQSU

### Storefront

- **Card is back at checkout.** It had been switched off, showing "Bientôt disponible" like PayPal still does, until the shop had a live Stripe account to actually take a payment against. That account is live now, so the card option is on again: PayPal stays off.

## 2026-08-30 — v0.32.0 — build O4MGCS

### Storefront

- **The order writes again when someone starts packing it.** A short note this time ("votre commande est en préparation", we'll tell you when it ships, a button to follow it) rather than a second receipt. Sent only on the actual move into preparation, so an admin re-clicking the status never writes the customer twice, and to the same audience as the confirmation: marketplace orders and hand-typed accounts hear nothing. The policy the two emails share now lives under one name on the order, ready for the shipping email when its turn comes.

## 2026-08-30 — v0.31.0 — build 2ESZMM

### Storefront

- **Ordering finally answers back.** The shop never sent an order confirmation: a customer checked out and heard nothing. Every real order now mails its receipt, dressed like the rest of the shop's email: the items in a table with the totals beneath, the carrier and delivery address, or the relay point, and a button to follow the order. When payment wasn't captured by card at checkout, a panel says so plainly: the order ships once the payment is confirmed.

  "Every real order" is a policy the code states in one place: orders from the site, card or not, wherever the Stripe finalizer runs; manual orders an admin places for a real customer, phone orders included, and drafts the moment they're validated. Marketplace orders stay silent (the marketplace already confirmed them) and the shadow accounts behind hand-typed customers are never written to, their address having been typed by an admin rather than verified by its owner.

### Under the hood

- **One way to send mail from a request.** The deferred, guarded send that conversations pioneered (after the response, a log line on failure, never a broken page) became `DeferredMail`, and every email the application owes a request now goes through it.

## 2026-08-30 — v0.30.0 — build UT2962

### Storefront

- **The emails put on the shop's own coat.** Every notification the shop sends (password resets, "we've answered you", the guest's private link) used to go out in Laravel's stock grey: its font, its near-black button, its rounded corners, its "© Laravel" heritage showing at the seams. The mail templates are now the shop's: the two-tone ArmoOutdoor wordmark as a text header no mail client can strip, the site's warm palette on a hairline-bordered square card, the action button in the shop's accent, and a footer that goes somewhere, la boutique, nous contacter. One theme file dresses them all, so the next email the shop learns to send is born wearing it.

### Admin

- **The test email now tells the truth.** It had its own hand-built design: prettier than what customers actually received, which defeated a test email's purpose. It renders through the shared theme now, panel and button included, so what lands in the inbox from Settings → Email test is exactly what every real email looks like.

## 2026-08-30 — v0.29.0 — build ENB06K

### Storefront

- **A guest can now hold a real conversation.** Writing through the contact form without an account used to be a message in a bottle: readable in the back office, unanswerable anywhere. It now mints a private link, emailed straight back ("votre message est bien arrivé"), opening a page where the whole exchange reads as one letter-like card: subject up top under a liseré in the shop's colour, the messages as bubbles on a softly recessed ground, and the reply box attached at the foot of the same sheet. Replies send in place with the usual spinner and toast, and each answer from the shop lands in the guest's inbox with the same link.

  The link is the whole key: 48 random characters, hidden from search engines, and a page that answers 404 to anything it doesn't recognise, expired links included. It works while the conversation is open and for thirty days after it closes; after that, old links in inboxes go quietly dead. A closed thread still reads during those thirty days, but no longer answers.

- **The account's conversation page wears the same card.** Same recessed ground, same accent edge, same moored composer: at the account page's own width, with its breadcrumbs and navigation untouched.

### Admin

- **Guest threads lost their dead-end.** The "no account, reply by email" note is gone: a guest conversation takes replies in the normal chat composer, with a line underneath saying where they land, the private emailed link, minted on the spot for threads that predate it, including threads whose customer account has since been deleted.

## 2026-08-29 — v0.28.0 — build 23WERS

### Admin

- **The shop now knows who's at the door.** Every public page view is written down (path, referrer, country and city, browser, device) and a new Analytics page under System reads it back: stat tiles for the chosen range, donut charts breaking traffic down by country, operating system, device, browser and logged-in versus guest, and a paginated log of every visit, each line linking a signed-in customer to their page. Bots are counted apart from people, caught two ways: by what they call themselves, and by how they behave, an IP firing twelve page loads inside a minute is automated no matter how honest its user agent looks, and gets flagged as such in the log. Four range tabs (24 hours, 7 days, 30 days, all time) frame everything on the page at once.

  The recording itself costs the visitor nothing: it runs after their page has already been sent, and the geo lookup (CDN headers first, then a cached lookup, a day per address) is skipped entirely for bots and never allowed to wait long. The same visit log is also served as JSON at `/api/admin/analytics`, behind the same token as the rest of the admin API.

- **A live pulse in the nav bar.** Next to the search field, a chip counts distinct visitors seen in the last two minutes, refreshing itself every ten seconds and glowing green when someone's actually there. It links to the Analytics page, where the same figure sits among the tiles, split into logged in, guests and bots.

## 2026-08-28 — v0.27.0 — build PT7XEW

### Storefront

- **The forgot-password form stops answering questions nobody should ask it.** It used to say "impossible d'envoyer" for an address without an account: and its cooldown only ever fired for addresses *with* one, so either message told a prober which emails are registered here. Unknown and known addresses now get the same neutral answer, and the one-per-minute cooldown is keyed on the address as typed rather than on the broker's table of real accounts, so the two cases are indistinguishable at every step. A retry inside the cooldown says a link is already on its way instead of pretending failure.

  The form also stopped reloading the page: it asks over AJAX with a small spinner in the button, confirms with the site's usual toast, shows cooldown and rate-limit answers inline under the field, and locks itself once the link is sent. If JavaScript is broken it falls back to the plain form post rather than dead-ending.

- **The reset form no longer knows your email.** The link in the email used to carry the address in its URL (lingering in browser history and server logs) and the form displayed it and sent it back with the new password, making the token only half the secret. The link now carries the token alone; the server works out whose it is by checking the hash against the broker's open resets, and the form shows nothing but two password fields.

## 2026-08-28 — v0.26.0 — build GFF5VT

### Admin

- **An email test bench, under Settings.** Owner only: type an address, your own is already filled in, press send, and a branded test email goes out, stamped with when it was sent and through what transport, so two tests can't be mistaken for one another. It's also the shop's first real HTML email, styled to the site's palette, so the test doubles as a look at what Armo Outdoor mail looks like in an inbox. Beside the form, the current mail configuration read straight from the environment: transport, host, port, encryption, whether the username and password are filled in but never their values, and the From identity. A dead SMTP server answers on the page as the error it raised, not a stack trace; the `log` transport gets an amber warning saying emails end in a file and nothing will be delivered. Encryption reads "auto (STARTTLS when offered)" rather than a false "none" when no scheme is forced: the transport upgrades on its own whenever the server allows. Every send lands in the activity log.

## 2026-08-28 — v0.25.1 — build PGMT88

### Under the hood

- **One test caught up with v0.25.0, no shipped code touched.** The test-order check still looked for the customer page's old "15,00 € spent" chip; the amount lives in the "Total spent" tile now, on its own line, and the test reads it there.

## 2026-08-28 — v0.25.0 — build 8IGRZ0

### Admin

- **A customer can be banned.** Owner only, from their page, behind the usual confirmation dialog: and reversible from the same spot. The ban closes every door at once: the login form refuses the account with its own message rather than a misleading wrong-password error, sessions already open are cut on their very next request, remember-me cookies included, and database-held sessions are purged the moment the ban lands. What the customer already did: orders, reviews, messages: stays untouched; a ban stops the future, it doesn't rewrite the past. Banned accounts leave the regular customer tabs and counts entirely and gather on their own Banned tab, kept apart at the far right of the row. Admin accounts can't be banned, and every ban and unban is written to the activity log.

- **The customer page reads like a dossier now.** The flat run of chips under the name becomes four tiles (total spent, orders, average order, customer since) each carrying its footnote, the way the dashboard already counts. Three things the page only counted, or didn't mention at all, now show themselves: the reviews the customer posted, their contact conversations (matched by account *and* by email, so messages sent before signing up surface too) and the wishlist's actual products with thumbnails and prices. The email gained a copy button, order lines carry their total right beside the number instead of a View button at the far end, and "Create manual order" opens the form with the customer already picked. The initials avatar squares up to the full height of the name-and-email block beside it.

## 2026-08-28 — v0.24.2 — build 3OZJC4

### Under the hood

- **Two test repairs, no shipped code touched.** The authorization sweep, the test that walks every admin route as a guest and expects the login door, was never given a review to build the delete-review URL with, so it knocked on a literal `{review}` and read the 404 as an unguarded route; it now carries a manual review among its fixtures. And the order-lifecycle test only passed while the clock stood still: it appended `orderBy('id')` to a relation that already orders newest-first, which merely tiebreaks, so a run crossing a second boundary flipped the history it was asserting. It now replaces the ordering instead of appending to it.

## 2026-08-28 — v0.24.1 — build 1D4MMA

### Storefront

- **Fixed:** in the rating distribution under "Avis clients", a full bar drew longer than the empty rails beside it, a rating holding every review ran past where the other lines end and touched its count. The rails are painted with an inset at each end, and the cell was meant to carry matching padding so the filled bars sit exactly on them; a blanket cell rule with higher specificity was silently zeroing that padding. The padding rule now out-specifies it, and every bar: full, partial or empty: ends on the same line.

## 2026-08-28 — v0.24.0 — build 3WGTAI

### Admin

- **A review posted elsewhere can be copied home.** The shop sells through marketplaces too, and a review left there was stranded: invisible to anyone reading the product page here. The Reviews page now opens a form in a dialog: pick the product by name or reference through the same search the discount form uses, then the customer's name as the marketplace showed it, the stars picked by clicking them, and the review itself. Optionally, which marketplace it came from and the date it was posted there: a backdated review sorts among the others as if it had always been here.

  On the shop it reads like any other review; only the admin list marks it with a quiet chip naming its marketplace, or "Added manually". Under the hood a review no longer requires a customer account and an order: the two are optional now, filled only when a review was really posted here, and the imported name travels in its own column.

## 2026-08-28 — v0.23.1 — build A3119V

### Admin

- **A review can be read where the customers read it.** Each line of the Reviews page now carries a "View in shop" button next to Delete, opening the product's storefront page in a new tab, landed directly on its reviews section rather than the top of the page. It shows for every admin, not just the owner (reading the shop isn't a destructive act) and steps aside when the review's product has since been deleted, there being nothing left to view.

## 2026-08-28 — v0.23.0 — build 1YH5FE

### Admin

- **Reviews get their own page, under Catalog.** Until now a review could only be read where it was written: on its product's page, one product at a time. The new page reads the shop's whole voice at once: every review newest first, each carrying its product, its customer, its order and its date, all linking to their own admin pages. A strip up top gives the average rating, the total, and how the stars spread from five down to one; subtabs narrow the list to a single rating, and a search finds reviews by product name, reference, customer name or email.

  A review that shouldn't stay can be deleted (owner only, like the rest of what destroys data) behind the admin's usual confirmation dialog, and the deletion lands in the activity log. It disappears from the product page for good; the customer isn't notified.

## 2026-08-28 — v0.22.0 — build JMRP3F

### Storefront

- **The mobile header carries only what fits.** Below 640px, the top bar used to repeat itself: a cart button up top, a second one lower down, a full name and a "Déconnexion" button squeezed into a row of their own. All of it now folds into five equal icon buttons next to the hamburger: cart, account, contact and theme, each the same fixed width so the row reads as one control strip rather than five different-sized boxes. A cart carrying items, or an account with unread messages, is the one exception: those two widen just enough for their badge rather than clipping the number.

  Nouveautés, Promotions, Meilleures ventes and Blog moved out of that bar entirely and into the opened category menu, at its top, two per row above the categories themselves. Only Contact stays in the bar's icon row, since the storefront's mailbox is a text form, not phone support: it reads as an envelope now, not a headset.

- **The opened category menu no longer traps itself off-screen.** It used to cap its own height and lock the page behind it from scrolling, which meant a menu opened before the page had scrolled, subheader not yet stuck to the top, could render its bottom edge past the visible viewport with no way left to reach it. It now measures where the subheader actually sits the moment it opens and pins itself to the viewport instead, so the whole menu is always reachable and scrolls on its own.

- **The account hub page ends on a logout button** instead of leaving the header as the only way out. Styled deliberately quieter than the navigation cards above it: a plain bordered button behind a hairline, not another destination to click into.

- **A pretty maintenance page.** `/503` used to fall back to Laravel's bare default. It now matches the site's own 404 and 500 pages: except it deliberately doesn't share their layout, since that layout queries the database for its category menu, and a 503 fires exactly when the database might be mid-migration or unreachable. Verified with a test that it renders zero database queries.

### Under the hood

- **`deploy.sh` no longer serves a half-updated site while it deploys.** It now wraps the risky window (pulling code, installing dependencies, migrating) in Laravel's maintenance mode, and checks the site actually responds before taking it back out of maintenance; a failed health check leaves the maintenance page up rather than exposing a broken one. PHP-FPM is reloaded rather than restarted, so in-flight requests aren't dropped, and the code is now pulled with `fetch` + `reset --hard` instead of `pull`, closing off the chance of a surprise merge commit on the server.

- **`robots.txt` is generated instead of shipped as a static file.** The static one was still pointing at a local development URL, which would have gone dead the day the site actually launched. It's now built from the live `sitemap.xml` route, and disallows `/admin`, `/cart` and `/checkout`.

- **Every response now carries a baseline of security headers**: CSP, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, and HSTS once a request is actually over HTTPS.

- Fixed a CSS cascade bug hit twice this cycle: two rules setting the same property for overlapping `max-width` breakpoints resolve to whichever one is written later in the file, not the narrower one. Both the category menu's column count and the mobile cart button's default visibility had fallen on the wrong side of that, in different files, before the fix.

## 2026-08-28 — v0.21.0 — build EKT5MZ

### Storefront

- **Card and PayPal are both off at checkout for now.** Neither the live Stripe account nor PayPal is configured yet; each option stays visible with a "Bientôt disponible" badge rather than disappearing, so the choice is still legible while nothing can actually be selected. Checkout cannot be completed until at least one comes back.

- **The product-card grid gives ground below 640px.** The homepage's category grid drops to one per row, a card's price and stock chip stop crowding side by side and stack instead, and the low-stock, supplier-availability and restocking chips swap to a shorter label rather than wrapping.

- `robots.txt` is now generated from the current `sitemap.xml` route instead of shipped as a static file: it was still pointing at a local dev URL, which would have gone dead the day the site actually shipped. `/admin`, `/cart` and `/checkout` are disallowed too.

### Admin

- **A month's accounts can carry the supplier's own paperwork.** A purchase line takes its invoice as a PDF, held on the private disk and served through the same owner-only door as the rest of the accounts: nothing under `public/` for anyone to guess at. The file opens named after the supplier and the invoice number, uploading again replaces what was there, and a PNG renamed `.pdf` is turned away because the check reads the file rather than its name. The month list now says how many of its lines are still owed a PDF, and detaching one asks first, in the same dialog the rest of the admin already uses.

- **The shop can back itself up from the admin.** One archive holding the database, the product photographs and the other private files: the code itself stays out, since it already lives in git. The button says what it's about to do, then says it again while it works, and can't be pressed twice; the archive lives outside `public/`, and its own directory is excluded so a backup never nests the ones before it.

- **An empty category can be deleted.** Products cascade with their category, and a category with children would have dropped them back to root, so deletion only opens up once a category holds nothing: no products, no subcategories. A category still in use shows the site's usual disabled-button tooltip instead.

- **A variant's own wording sits under it on the printed label**, not just its reference: two sizes of the same product used to print identical words, and the reference alone is easy to misread on a shelf. "Respirant: M" now reads directly, or the full wording where a variant names more than one thing.

- **The cover photo can be pulled as a JPEG.** The shop stores WebP, which a marketplace form, a supplier or a printer won't take. The Images panel now offers the cover full size, converted on the way out and flattened onto white first since a JPEG has no transparency to keep. Nothing stored is touched: the copy is made for the download and thrown away after.

- **Admin users can now be listed and edited over the same JSON API used for the catalogue** (name, email, role and password) with the same guardrails as the web admin: the last remaining owner can't be demoted, and every change is written to the activity log.

### Under the hood

- **Every web response now carries a baseline of security headers**: CSP, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, and HSTS once the request is actually over HTTPS.

- **Nine admin areas that were only reachable through their activity-log row, or not reachable by a test at all, are now covered directly**: settings that store euros as cents, a carrier-tier grid that replaces rather than appends, a checkbox that has to be coerced because an untouched one sends nothing, and six more guards, each checked by reverting the line it protects and watching the test fail.

- `deploy.sh` added: pull, install dependencies, build assets, migrate, recache config/routes/views, restart PHP-FPM. Points at `armooutdoor.fr`, the domain the site is shipping under.

- The backup tests were deleting the site's own real backups: the suite swaps the database for one in memory but never moved the storage path, so every run wiped the real archive directory. Where archives live now comes from config, like the rest of the backup code already did, and a test asserts the real path and the test path are never the same.

- `.env.example` no longer lists three NaturaBuy keys the real `.env` doesn't set: they still work through their own defaults in `config/services.php` if ever needed, so nothing changes; the example file just stops overpromising.

### Catalogue

- Several products gained real photographs.

## 2026-08-26 — v0.20.0 — build 49Y3T8

### Admin

- **Every article can be given a printed label.** An article is a product without sizes, or one size of a product that has them: each carries its own reference and its own barcode, and each is one sheet. The label prints the name, the line under it, the reference, an EAN-13 barcode, the importer, the origin, the batch date, and optionally what the article is made of and a warning to show.

- **A page under Catalog lists every article that could wear one**, with its thumbnail, its size, its two codes and a button to print. The wording is typed on the line it is read on, saved without leaving the page, and the button switches on the moment an article has everything it needs. Products taken off the shop, and sizes withdrawn from products still on it, are left out: a retired article needs no label.

- **Tabs sort the work.** Ready and Incomplete for a sweep, then one tab per missing piece (title, subtitle, reference, barcode) because a list of what has no barcode is a different job from a list of everything unfinished. Every count speaks for the whole catalogue rather than the page in hand.

- The name and the line under it are stored in capitals, so a label reads the same whoever typed it.

### Under the hood

- The barcode is drawn from the encoding itself, ninety-five bars and their three guards, rather than by pulling in a library to paint rectangles. A twelve-digit code is padded to thirteen; a length belonging to another symbology prints its digits alone rather than bars a scanner would misread.

- The label's wording lives in its own table rather than as four columns on every product, and a label emptied of every field is deleted: the row's existence is what "this product has wording" means.

- "Catalogue" in the admin menu is spelled Catalog, and the small heading over a field is named for what it labels rather than for the filter bar it was first written in.

## 2026-08-26 — v0.19.0 — build VEL512

### Admin

- **The shop keeps its own accounts.** A new Accounting section, owner only, holds two halves, sales and purchases, each listing every month from January 2026 onwards. A month appears by itself on the first, with nothing to create, and each card says how many lines it holds.

- **A month of sales shows what came in**, line by line: the date, the invoice number, the client, the channel it was sold through, the kind of sale, the total, the fees withheld and what is actually perceived once they are. The shop's own orders and anything typed by hand sit in the same table, sorted by date, since an entry written by hand is a line of the accounts and not an appendix to them. Refunded orders are listed struck through but join no total: the money went back out.

- **A month of purchases shows what went out**, entered as a supplier's invoice reads, the total paid and the rate charged, with the amount before tax and the tax itself worked back from those.

- **Either month prints as a journal for the accounting book.** One page per month, landscape, in French, carrying the company's letterhead and a blank block to date and sign. The sheet prints exactly the lines the screen shows.

- **A month cannot be printed while it is still running**, nor when it holds nothing: an accounting sheet that would say something different a fortnight later is worse than none, and an empty one is not a document. The button says which of the two it is.

- **Every copy taken out is written down** (which month, by whom, at what time) and each download keeps a fingerprint of what the sheet said. A month whose figures have moved since then says so and asks to be printed again, while a change the journal never prints, an internal note or a tracking number, says nothing. The list of months marks at a glance what has been filed, what has moved, and what is still waiting.

## 2026-08-26 — v0.18.0 — build XI4OWN

### Storefront

- **The product page finally tells search engines what it is selling.** The home page, the categories, the blog and the FAQ all emitted structured data; the product page, the one that matters most, emitted none. It now carries its price, its availability, its average rating and its reviews, plus a breadcrumb trail.

- **The four figures that decide a purchase sit next to the price**: quantity, size, material, colour. The full specification table still says everything, in two columns rather than one long fall: sixteen rows in a single column asked for a page of scrolling where every row looked equally important.

- **The stars were drawn and never said.** Every rating now carries its value in words for anyone using a screen reader, the rating at the top of the page leads to the reviews at the bottom, and the average shows the shape of its sample: three and a half out of two opinions is not a verdict, and a distribution says so better than an average alone.

- **The page says what the shop already enforced**, that only a customer whose order has shipped may leave a review, and marks each review as a verified purchase. It is a guarantee few shops can give and the page was keeping it to itself.

- "Accueil" leaves the main menu. The logo already led home, and the row of tabs is for the places that are not one click away anyway.

### Admin

- **A purchase order prints a receipt sheet to tick while unpacking.** It lists the lines with the quantity ordered, a box to write the count actually found, and two boxes to tick: Received and Handled. No prices: that is not what is checked with a crate open. The boxes print empty even on an order the system already counts as received, since a box ticked in advance invites trust in the paper rather than a look in the carton.

- Both the purchase order and the receipt sheet end with a signature block for ArmoOutdoor: name, date, and room for a real signature, all left blank.

## 2026-08-26 — v0.17.0 — build 8DISR4

### Storefront

- **A product's old address keeps working.** Every slug a product has ever carried is now kept, the current one marked active, and visiting a retired one answers with a permanent redirect to the page's current URL. Renaming a product used to break every link already in circulation: shared, indexed by search engines, or printed on a marketplace listing. A retired slug also belongs to that product for good: it can never be handed to another one, since the redirect would quietly start pointing at the wrong item. A product may always return to one of its own former addresses.

### Admin

- **The product list carries the slug and a review flag.** The slug sits under the name and reference in small monospaced type, cut with an ellipsis and shown in full on hover, since it is an address read character by character rather than a name skimmed. A new "AI OK" column shows a tick or a cross for `ai_validated`, a field that records whether a page has been reviewed and passed; it changes nothing on the storefront. The ID column no longer claims more width than a few digits need.

- The products API can now write the `slug` and the new `ai_validated` field. Uniqueness is checked against the whole slug history, so a generated slug skips past a retired one rather than stealing a live redirect.

### Documentation

- **How a product page is brought up to standard is written down**, in `docs/admin/make-products-ok.md`: what counts as finished, the order to work in, and the two steps that get skipped first and cost the most, looking at the photographs before writing about the product, and reading the rendered page before marking it validated. The products API reference gained the slug and review-flag rules alongside it.

### Catalogue

- Several products gained real photographs.

## 2026-08-25 — v0.16.0 — build K2GHJS

### Admin

- **A purchase order downloads as a PDF to send to the supplier.** It carries the lines ordered, the unit costs, shipping, any discount or additional costs, the VAT and the total to pay. What has already been received is deliberately absent: that figure keeps moving after the order is sent, and the supplier reads what is being ordered, not the state of our receipts. The document is dressed like the delivery slip, since both come from the same house: the designation takes the full width with the variant and supplier reference in small type underneath, rather than half-empty columns of their own.

- **The navigation is five entries instead of thirteen.** Sales, Catalogue and System gather what belongs together and open on a click, like the Actions menus in the lists. A folded group still carries the sum of the counts it hides, so putting Orders away does not hide the number that is looked at all day. System sits at the right edge: what is set once a month has no business in the middle of the bar.

- Two arrows next to an order number step to the order before and after it by date, whatever search or filter led there.

### Under the hood

- **Every PDF was embedding full-size product photographs.** A thousand-pixel-square picture was decoded whole and written into the document to print a 36-pixel square, which made one purchase order of eleven lines take six and a half seconds to build. Printed images are now shrunk once and kept aside, keyed on the source file's date so a replaced photograph regenerates its own copy. That order now takes two tenths of a second, and the file carries 66 kB of image data instead of 903 kB. The delivery slip and the invoice were doing exactly the same thing.

## 2026-08-25 — v0.15.0 — build YLJ6SS

### Storefront

- **The shop has a blog.** Articles carry a cover image, a category, a summary and their own meta title and description, and only show once they are published and their date has passed, so an article can be written today and appear on Monday. Categories have their own URLs. Bodies may contain images, but only ones served by this site: an article pulling a picture from somewhere else would break the day that somewhere else changes its mind. A cover can name its photographer, always printed as "Photo ©" so the wording never drifts from one article to the next.

- **An order that is on its way but not yet delivered says so.** "Shipped" covered both the parcel handed to the carrier this morning and the one out for delivery tonight. A new "In transit" status sits between shipped and delivered, in its own colour: the first one chosen looked like delivered at a glance, which defeats the point of a status.

- **A product waiting on a delivery says "Approvisionnement en cours"** instead of "Rupture de stock" or "Dispo fournisseur". Stock already ordered from a supplier is not stock you can promise: the product can no longer be bought against supplier availability while a purchase order for it is open, since a customer ordering it would be waiting on the same delivery, twice over.

- The contact page no longer prints a postal address, and the email address is now contact@armooutdoor.fr.

### Admin

- **The order list is split by status, the way the product list already was.** Every status has its own tab with its count, and Archived and Test sit apart at the far end since they are not stages of an order's life but places it is filed away.

- **The seven figures above the order list are now three cards** and hold on one line. They were laid out on a six-column grid, so the seventh dropped to a line of its own on every screen.

- **NaturaBuy listings are visible from the admin**, under a new Marketplaces section. The listing is compared with the catalogue by reference, falling back to a prefix when a listing covers several sizes sold here as separate variants, and tabs single out what disagrees: what is listed but not in the catalogue, what is in the catalogue but not listed, and where quantities or names differ between the two. Closed listings are left out. Everything can be resynced from the page.

- **An order number and each of its references copy on a click**, with a toast to confirm. Two arrows next to the order number step to the order before and after it by date, whatever search or filter led there: staying among orders of the same kind, since drafts, test orders and archived ones each have their own page and count differently everywhere else.

- Products on an open purchase order are marked as being restocked in the product list and on the product form, in their own colour, so it is clear the shelf is empty on purpose.

- The admin product API accepts everything the product form does, and both it and the new blog API are documented for whoever, or whatever, calls them.

### Catalogue

- The Walther PPK/S, the Beretta Px4 Storm spring replica, the Mechanix M-Pact Woodland gloves and the two M-Pact mitaine colourways are on sale. Several existing products gained real photographs.

### Under the hood

- The description editor destroyed every bulleted list it was asked to load. It wrote the stored HTML straight into the page instead of handing it to the editor's own parser, and the first save after that wrote back what was left. One article had lost seventeen blocks this way before it was caught.

- Relative dates in the admin were printed in French on an otherwise English back office.

- The shared pager was styled in a stylesheet the admin does not load, so it appeared unstyled on nine admin pages.

## 2026-08-24 — v0.14.0 — build UXT3NP

### Admin

- **The dashboard answers "how is this week going?" instead of "how has it gone since the beginning?"** Every figure on it was lifetime: lifetime revenue, lifetime orders, all-time best sellers that barely moved month to month. One period selector now frames the whole page, from today to the last ninety days, and each number carries how it compares with the previous stretch of the same length, named rather than left to guess at.

  Work to do and things to look at were drawn as the same card, so "three parcels without a tracking number" sat among figures nobody acts on. What needs attention now has its own strip at the top, and that strip disappears entirely when nothing is wrong: one that is always full teaches you to skip it. Purchase orders waiting to be received, unread messages, best customers and recent stock movements are on the dashboard for the first time.

  Revenue is drawn as a line against the previous period rather than seven bars, and every chart is doubled by a table underneath it: the figures stay readable when a chart cannot be, and no value is reachable only by hovering.

- **A purchase order can carry a discount and additional costs.** Both are typed the way the supplier writes them and follow the order's VAT rate, exactly like the shipping line already did: a rebate comes off the total, customs or a surcharge goes on. They appear on the order only when they are actually set, since most orders carry neither.

- **A product's average purchase cost now accounts for those discounts and costs**, shared across the order's lines in proportion to how much each one received: a line of nineteen pieces absorbs nineteen times what a line of one does. The "Average paid" figure on a product opens a page showing the arithmetic: one row per delivery received, and how the average was reached from them.

### Under the hood

- The dashboard's best-sellers query read every order line ever sold into memory and then fetched a product for each distinct reference, before keeping the top five; the database does the counting now. It groups by reference rather than by product, because a deleted product leaves its sales behind and they have to stay readable under the name recorded at the time of the sale.

- The daily revenue figures used a date function only SQLite understands, which would have failed outright on any other database. Three columns the dashboard and the order list filter on constantly (status, archive date, creation date) were not indexed.

- Charts are drawn with Chart.js 4.4.7, committed into the repository rather than loaded from a CDN, which would otherwise have been the only outside thing this site needs at runtime to work.

## 2026-08-24 — v0.13.0 — build JDO5AZ

### Admin

- **An order can be invoiced as soon as it's being prepared, not only once it ships.** The order was already confirmed and paid at that point; a customer still waits for the parcel, but the back office had no reason to wait too. The two audiences now read separate rules: a customer's own invoice still waits for shipping.

  Downloading that early can still be missing what the shipping label will carry (carrier, tracking number, package type) so the download now opens a warning listing exactly what's absent before it goes ahead. The download itself is never blocked: the warning is a courtesy, not a lock, and it works without JavaScript.

- **An invoice names the carrier that actually shipped the order**, not the one chosen at checkout. The two can differ: the correcting field already existed for exactly this, the invoice just wasn't reading it.

- **A product's edit page shows what it actually costs to buy**, averaged from its received purchase-order history and weighted by quantity: a nineteen-unit delivery counts for more than a one-unit one. A line ordered but never received doesn't enter the figure, since a promised price isn't a paid one.

- **The orders list prices each order's margin.** Two new columns, P. costs and Profit, and a KPI card summing profit across every order in scope. Both go blank the moment one line can't be priced (a deleted product, or one with no purchase history) rather than quietly summing only the lines that can; the KPI card says how many orders that leaves out of the total.

- **The Channel column shows the marketplace logo alone**, its name moved to a tooltip; a manual order with no marketplace reads as a dash instead of the word "Manuelle". Three column headers shortened to fit: Free del., Costs, Perceived.

## 2026-08-24 — v0.12.0 — build ZZJLBX

### Admin

- **Stock now comes from suppliers on purpose.** Restocking was a bare quantity field with no record of what was ordered, from whom, or at what cost. Purchase orders give it a lifecycle instead (draft, sent, received, possibly across several deliveries) and every receipt is written to a timeline naming who received what. Stock moves in exactly one place, at receiving, under row locks: a deleted product's receipt is booked without moving stock, and a product that gained variants since the order was raised is never credited directly, since the next reconcile would erase it.

  Prices are typed as the supplier shows them and stored excl. VAT; the rate itself is kept on the order, so reopening a draft shows the figures the way they were written rather than silently converting them a second time. VAT applies to the line total rather than to the unit price: rounding the unit first and multiplying was repeating the rounding error once per unit.

- **Every stock figure now says why it changed.** A number that looked wrong had no history to check: the activity feed is a free-text log, populated inconsistently, with no before-or-after. A page per product now lists every movement: when, how much, what it went to or came from, and who did it. Nothing calls a logger for this; an observer on the product and its variants writes the row whenever a quantity changes, which is what makes the ledger impossible to bypass. A change that declares no reason is still recorded, as Unattributed, rather than silently missed.

  A `stock:backfill-history` command reaches back over past orders and purchase-order receipts to fill the ledger in, without moving a single quantity, the balances are walked backwards from what's known today, so they land exactly on the current stock, though they describe a consistent past rather than a verified one.

- **A refunded line can be put back on the shelf.** Refunding an order only ever changed its status, since the refund and the physical return are different events: nothing declared the second one. Each line on a refunded order now carries a quantity field, capped at what's left to restock, and its own reason in the ledger. It can be restocked in more than one pass, the same way a purchase-order line can be received in several deliveries.

## 2026-08-23 — v0.11.1 — build Y6PLK4

### Admin

- **The product list gives its space to what is worth reading.** The barcode column printed thirteen digits on every row to answer a single question: is it set? A tick answers it now, and the count appears only when a product sold in several sizes is missing one, so the detail takes room where it earns it.

  The weight keeps its figure, since it reads at a glance and decides the price of a parcel. Its absence is what needed marking: two hundred and eleven active products carry none, and a dash there looks no different from an empty cell.

## 2026-08-23 — v0.11.0 — build X8RTM6

### Admin

- **The product list now says what its stock figures mean.** A number alone left the reading to you: zero could mean nothing left, or nothing here but the supplier can fetch it, and forty units looked no different from one. A new Availability column names the four states (in stock, last pieces, at supplier, out of stock) in the same colours the shop already uses for them, so a state does not change appearance between the storefront and the back office.

  A product sold in several sizes is judged on its sizes rather than on its total, since what matters is whether a customer can buy something on that page.

- **Out of stock now means out of stock.** Thirty of the fifty-one products it listed could still be ordered from the supplier, which buried the ones that genuinely needed restocking. Two tabs join it (In stock and At supplier) and the three now cover the active catalogue exactly once each. With eight tabs in the bar, a rule opens each family and Disabled sits apart at the end.

- **Products can be found by their reference.** The search read the name and the slug only, though the reference is what is printed on the article and what a marketplace sends back. It now covers the references carried by a product's sizes too: forty-six products hold none of their own, so the number on the item was the one way of finding them that did not work.

- **Missing SKU stops listing products that are done.** A product sold in several sizes carries its reference on each size, not on itself, so fifteen of the thirty-five rows had nothing left to fill in.

**Fixed:** the panel that opens under a product with sizes stopped one column short of the table it sits in.

## 2026-08-23 — v0.10.3 — build W7NKD5

### Storefront

- **An article available only from the supplier now says so plainly.** Its badge wore the same amber as low stock, so one colour meant two different things: almost none left, and none here but we can order it. The second state has its own slate blue now, on the listing cards, the product page and each size of a product sold in several.

  The product page also carries a short note above the delay: we do not have this article in stock, our supplier does, and we can order it for you. It appears and disappears with the size you pick, in step with the delay it explains.

## 2026-08-23 — v0.10.2 — build V4LQC8

### Storefront

**Fixed:** a double click on "add to cart" could leave the same article in the basket twice, each line carrying its own quantity. The rule meant to prevent it did not cover products sold without variants, because of how databases compare an absent value. It does now, and a second click quietly updates the line already there.

### Admin

**Fixed:** the "view in Stripe" links always pointed at Stripe's test data. The first real payment would have opened a page showing nothing: which reads as a missing payment rather than a wrong link. The link now follows the key the shop is configured with, and falls back to the test view when that key is anything unexpected.

**Fixed:** entering the same product on two lines of a manual order let stock fall below zero, each line was checked against the whole shelf, then both were taken from it. The two lines are now added together before any stock moves, so the order is either served in full or refused outright.

### Behind the scenes

- The rule for taking stock (sell it, put it on backorder, or refuse the line) lived in three separate copies that had already drifted apart. It now lives in one place, with the difference between a customer order and a manual one kept as a deliberate setting rather than an accident.

## 2026-08-23 — v0.10.1 — build T9YBQ4

### Admin

- **A manual order now records its pickup point.** Choosing a point from the carrier's list filled the shipping address and then forgot which point it was, so a relay order was saved without knowing where its parcel gets collected: the address carries the shop's name, not its identity as a pickup point. The point has its own fields now, filled by the picker and editable afterwards, because a marketplace imposes its own relay and that one appears in no list of ours.

  A relay delivery must name its pickup point before the order can be finalized. A draft may still be saved without one: a draft is work in progress, and the pickup point is often the last thing known.

## 2026-08-22 — v0.10.0 — build R2VKD7

### Admin

- **The changelog page was showing less than the changelog file.** It understood a release, a section and a bullet with its sub-bullets, and quietly discarded everything else: nineteen paragraphs in all. Every "Fixed" note closing a section had never been readable here, nor had the second paragraph of any longer entry. Both now appear: a continuation sits under the bullet it belongs to, and a closing note is set off by a rule against the section it ends.

  A test now walks every line of the file and checks it reaches the page, so the next piece of formatting the page cannot read will fail rather than disappear.

## 2026-08-22 — v0.9.9 — build N8QWJ2

### Admin

- **A draft order can be validated from its own page.** Turning a draft into a real order meant reopening the whole edit form just to press save-and-finalize, re-reading every line on the way. A Validate draft button now sits beside Edit draft and does the same work in one click: it takes the stock, sets the order to placed and opens its status history. A confirmation names what is about to happen, down to how many units leave the shelf.

  Stock is allowed to go negative rather than blocking the validation: a marketplace sale happened whatever the shelf says, and refusing would only stop the shop from recording it. Clicking twice cannot take the stock twice.

## 2026-08-21 — v0.9.8 — build M4XPZW

### Admin

- **An order address can now name ten countries instead of four.** Marketplace sales travel further than the shop's own checkout does, and a country missing from the list could not be saved at all: a Portuguese order already on file could not have its address corrected. Germany, Spain, Ireland, Italy, the Netherlands and Portugal join France, Belgium, Switzerland and Luxembourg. The dropdown reads France first, then alphabetically by name.

  The shop's own checkout is unchanged and still ships to France only: opening it further is a question of shipping rates, not of a list.

## 2026-08-21 — v0.9.7 — build K7VQD3

### Storefront

- **The homepage hero became a carousel of four panels.** One image and one message held the top of the page, and nothing else could be said beside it. The original hero is now the first of four: new arrivals, promotions and best sellers follow, each linking to the aisle it names. Panels alternate sides (text left, then text right) so a slide reads as a new one rather than the same block redrawn, and the mirroring is dropped on narrow screens where there is no image left for the text to sit against.

  It rotates every six seconds and stops the moment anyone shows interest: a pointer on the panel, a focused link inside it, or a tab moved to the background. Arrows, dots and the left and right arrow keys all move it by hand. Nothing rotates at all for a visitor whose system asks for reduced motion.

  All four panels are in the page as served, so a reader without JavaScript still gets the whole message; the arrows and dots are the reverse, shipped hidden and revealed by the script, since a control that does nothing is worse than no control. Panels waiting off-screen cannot be reached by keyboard.

  The three new panels borrow the existing hero image for now.

## 2026-08-21 — v0.9.6 — build H3KQ7M

### Admin

- **The orders list can be navigated again.** Past the first page there was only Previous and Next, no page numbers, no total, and no way to jump: reaching an order from three months ago meant clicking Next until it appeared. The list now numbers its pages, shows a sliding window of them around the current one with the first and last always reachable, and announces where you are: "Showing 21–40 of 83". Filters survive the jump. The other admin lists share the same pager and gain the numbers too.

- **The order total is broken down by status.** Next to the total count, three chips now give the shipped, delivered and refunded counts, each in the colour that status already wears in the table below. They cover the same orders as the total (archived ones included, test orders and drafts left out) so the figures can be read against one another.

**Fixed:** the coloured chips in list headers had no colour in light mode, and the muted chip on a customer's page was never dashed or greyed as intended. The variant rules were written before the rule they were meant to override, which at equal weight means they lost; only the dark theme, being more specific, came through.

## 2026-08-21 — v0.9.5 — build TR0RAN

### Orders

- **A cost of zero no longer looks like a cost never entered.** Commission and shipping paid both showed an em dash whether they had been checked and found to be nil or simply left blank, so an order already dealt with looked identical to one nobody had touched. A recorded zero now prints as 0,00 €; the dash is kept for the case it actually means.

**Fixed:** a marketplace order created before its platform had an invoice note printed without the legal mention about platform-collected fees, and would have kept doing so forever, since the note is copied onto the order at creation. The invoice now falls back to the platform's current note when the order carries none, while an order that already has one keeps its own wording, so invoices already issued cannot change retroactively.

### Admin

- Logos added for the Vinted and eBay marketplaces.

## 2026-08-21 — v0.9.4 — build 8XG4PS

### Admin

- **Top products now shows a thumbnail**, matching the Stock alerts panel beside it: the two sat side by side and only one showed what the product looks like. The tile links to the product, and shows the product's current image, so swapping a photo shows through straight away.
- A product with no image, or one since deleted, keeps a tile of the same size rather than losing it, so the text column stays lined up with the rows above.

## 2026-08-21 — v0.9.3 — build A7UMDY

### Orders

- **Orders can now be marked as delivered.** A shipped order stopped there and stayed until it was refunded or forgotten; delivered closes the useful part of its life. Set from the order page, one order at a time, behind the same confirmation as the other status changes.
- The status wears blue: the one colour the row had left, and far enough from the green of "shipped" that the two do not blur together in a long list. The customer sees "Livrée" on their own order.
- A delivered order can still be refunded. Returns and complaints arrive after delivery, so that is precisely when refunds happen.

**Fixed:** two things the new status would have broken quietly. The right to review a product required the order to be exactly "shipped", so marking it delivered would have removed that right at the moment the customer finally had the product in hand. Best-sellers ranked on placed, preparing and shipped, so delivered orders would have dropped out of the sales counts and demoted the products that sell best.

## 2026-08-21 — v0.9.2 — build K9VCB1

### Orders

- **A tracking number is now a link.** The shipping block on an order opens the carrier's own tracking page in a new tab, instead of leaving a number to copy into a carrier site by hand. Colissimo and Lettre suivie go to La Poste, both Chronopost offerings to Chronopost, and the rest to Mondial Relay: who want the recipient's postcode alongside the number, taken from the delivery address and falling back to the relay point.
- A carrier with no known tracking page keeps a plain, selectable number. So does a Mondial Relay parcel with no postcode on file: a link to an empty search form is worse than a number to copy.

**Known:** the link is admin-only for now. A customer looking at their own order still sees the number as plain text.

## 2026-08-21 — v0.9.1 — build TBSXWI

### Storefront

- **Category pages are paginated, twenty products a page.** Vêtements listed 119 products in one go, and every image on it loaded before a visitor could reach the second row. The pager shows a sliding window of five page numbers with first, last and ellipses, so a large category does not print thirty numbers in a row, and a line underneath says where you are: "Produits 21 à 40 sur 119".
- Filters and the sort still apply to the whole category, not just the page on screen, and changing either returns to the first page. A page number typed beyond the last falls back to the last rather than showing an empty grid.

**Fixed:** the product count in the category header counted what was on screen. Once paginated it would have announced twenty pieces for a category of 119.

## 2026-08-21 — v0.9.0 — build 1TX1B2

### Admin

- **A product now records what it costs and what it should sell for.** Two fields in the supplier panel: the purchase price excluding VAT, and the markup wanted on it. Neither is ever shown to a customer.
- Below them, the resulting **recommended price**: purchase plus 20% VAT plus markup, rounded up to the next ,49 or ,99. Never down: rounding down would eat the margin just asked for. It recalculates as either field is typed, and the rule is written out under the figure so the number can be checked rather than taken on trust.
- An **Apply** button fills the Price field, confirming first when a different price is already there. Nothing is saved until Save changes, and the modal says so. The Price field flashes so it is clear where the value landed.
- The supplier panel can now be **saved on its own**, behind a confirmation and a toast. Noting a purchase price should not republish the description, the photos and every variant row.

**Fixed:** creating an empty category took the homepage down with a 500, and so did deactivating the last product in a category, which is the same fault arriving by an unrelated route. The homepage's featured-product logic returned a collection its own callers could not use as soon as one root category had nothing to show.

### Under the hood

- Three tests fetched the homepage and all three stayed green through the outage above. Every fixture in the suite builds categories with products already in them, so a category with none was unreachable from test data. The homepage is now exercised against thirteen catalogue shapes an admin can actually create; five of them fail against the old code.
- Purchase price and markup are stored as integers, cents and basis points, because this schema has no decimal columns and a float has no business holding money. Basis points also keep a 32,5 % markup exact.
- The recommended price is capped at the maximum the Price field accepts. Above it, applying would have written an out-of-range value and the browser would have refused to submit without saying why, leaving the Save button apparently dead.

## 2026-08-21 — v0.8.2 — build RT4R3N

### Storefront

- **The product reference is now on the product page.** Every product carried a SKU that no customer could read. It sits under the title as a quiet "Réf." line: small muted label, monospace value, selectable in one click so it can be pasted into an email or an order without retyping. It follows the selected variant, the way the price and the lead time already do, since that is the reference actually going in the cart. A product without a reference shows no line rather than an empty label.

**Fixed:** every multi-paragraph product had a broken meta description. Plain-text extraction ran the end of one paragraph straight into the start of the next, "…et chargeur.Le DLV36 reprend…", because tags were stripped without leaving a space behind. Block boundaries now become spaces; inline tags still close up, so a bold word gains nothing.

### Catalog

- Seven airsoft replicas added: the Classic Army Nemesis LS-12, the ASG DLV36 pack, the Walther PPQ and Ruger P345 pistols, the ASG Urban Sniper and the Black Ops Kar 98K, each with full characteristics, supplier reference and package weight. Placeholder images stand in until the real ones arrive.
- The airsoft section was reorganised into **Répliques de poing**, **Répliques longues** and **Répliques sniper**. The Browning 1911 had been filed under Revolvers.
- Characteristics across the airsoft range now follow one schema and one order, so two fiches can be read side by side. Manufacturer references and EAN codes were dropped from the public specs.
- Six target listings rewritten against their own photographs. Several were wrong: one described colours it does not have, one was sold as reactive when it is a plain scoring target, and one had "test" as its entire description, which was also its Google snippet. Specifications that had been dumped into the description as paragraphs are now proper characteristics, with filters and package weights.

## 2026-08-21 — v0.8.1 — build TKBHYX

### Storefront

- **The free-shipping threshold now leads the homepage.** A quiet strip above the logo, with the amount carrying the weight. It was buried halfway down the page, below the categories, where someone deciding whether to add one more item never saw it. Homepage only, and it appears only when there is a real figure behind it.

**Fixed:** the homepage worked its free-shipping figure out from the threshold alone, but free shipping is granted per carrier. A threshold set with no carrier flagged had the homepage advertising a discount checkout would never apply. Both the new strip and the existing mid-page banner now require a carrier behind the number.

### Under the hood

- Nothing asserted that saving a draft order leaves stock alone, which is the whole reason deleting a draft is safe. Reserving stock at draft time would have made deletion quietly lose inventory with the suite still green. Three tests now cover it: a saved draft moves no stock, finalizing moves it exactly once, and deleting the draft takes nothing with it.

## 2026-08-20 — v0.8.0 — build LSPEJ6

### Orders

- **Orders placed while testing can be marked as such instead of deleted.** The record is kept in full, but the order leaves every figure in the admin: revenue, order counts, the charts, the marketplace breakdown, top products and the customer's lifetime spend. Marked orders move to a fourth tab of their own and carry a Test chip wherever they surface, including admin search: which stays the way to find one and unmark it.
- Marking is owner-only, like refunding rather than like archiving: archiving hides an order, this moves money out of the figures. It is reversible, singly or in a batch, and the activity log records both directions.
- **Nothing is undone by marking.** The stock the order took and the invoice number it used are not given back, and the confirmation says so plainly, so nobody marks a batch expecting their stock to return. Nothing about it reaches the customer.

### Changed

- **Archived orders now count towards the money.** Archiving tidies the working list; it does not unmake a sale. The euro KPIs, the order counts behind them, net revenue, the seven-day chart, the marketplace breakdown, top products and customer lifetime spend all cover archived orders again. What is left to prepare and what is missing tracking still exclude them, because archiving is exactly how you say you are done with an order.
- A customer's admin profile now lists their archived orders, with a badge. Their spend counts those orders, and a total covering rows the page does not show cannot be checked by anyone.
- **Drafts are deleted rather than archived.** A draft records nothing that happened (nothing charged, nothing shipped, no invoice number taken) so there is nothing to file away. Owners delete them from the row menu, the draft's own page or the Drafts tab in a batch; everything past draft refuses deletion just as firmly. Deleting is the one irreversible action here, so it is the only one wearing red.
- Drafts also refuse being archived or marked as test, so deletion is the only way one leaves the Drafts tab.

**Fixed:** the Orders tab count plus the Archived tab count came to more than the total the KPI above them reported, with nothing on the page to explain the gap. Archived was the only tab sweeping up archived drafts as well. Drafts now sit apart wherever they are, and the tab counts add up to the KPI.

**Migration:** two, run with `php artisan migrate`. One adds the column, one clears the archived flag from drafts that were archived while that was still allowed. Neither deletes anything.

## 2026-08-20 — v0.7.1 — build GQODHO

### Storefront

- The account section for discount codes is now called **Mes codes de réduction** rather than "Mes réductions", which read as money off: what a discount does, not what the page holds. Singular "réduction" to match the wording already used at the cart and checkout.
- The account nav tab now carries a **count of the codes the customer can use**, so a code reserved for someone is visible from any account page rather than only once they think to look. Tinted rather than filled, unlike the unread-messages badge beside it: an unread reply is something to act on, a standing count of codes is a fact.
- The hub card now reads that same count instead of working it out again. Both showed the same figure by running the same filter twice, which is a disagreement waiting to happen.

### Changed

- The figure on each account hub card (the email, the address count, the order count) sat in the same muted grey as the description right above it and read as a third line of blurb. Each card now closes on its figure: pushed to the foot on a hairline, in the body colour, with tabular figures so "0 commande" and "12 commandes" do not shift the line. The rules land at the same height across a row, which the ragged spacing had been hiding.
- The numbering on those cards sat over a centimetre from the title it labels, because the kicker carries a bottom margin sized for the homepage that landed on top of the card's own gap. Number and title now read as one heading.

## 2026-08-20 — v0.7.0 — build 9S4EA5

### Storefront

- **Customers can now see the discount codes reserved for them.** A new "Mes réductions" page in the account, listed as vouchers with the amount, the code and how many uses are left. Only codes tied to that customer appear; public codes stay as they are distributed rather than becoming a coupon directory for anyone who logs in.
- Whether a code is usable is decided by the same method checkout uses, so an expired, sold-out or already-used code drops off the page on its own. The one thing the account cannot judge is a free-relay code on a cart where relay delivery is already free, since that depends on the cart.
- Each voucher carries a **Copier le code** button rather than a link to the cart, with a toast confirming the copy and a fallback that selects the code where the clipboard is unavailable.
- Codes with a deadline show a **live countdown** that ticks down to the second, switching to the warning palette inside the last 48 hours. It renders server-side first, so it is right before any script runs and still shows a value without JavaScript. Seconds drop away past a week out.
- When a countdown reaches zero the voucher withdraws itself (struck through, dimmed, copy button disabled) so the page stops offering a code the checkout has already started refusing.
- The list is ordered by how soon each code lapses, with undated codes last. It was newest-first, which buried a code expiring tomorrow under one valid for three years.
- Deadlines falling in the middle of the day now show the time. The admin form defaults to 23:59, so existing codes read exactly as before, but a code ending at 09:00 no longer reads as valid all day.

### Under the hood

- Listing a customer's codes cost roughly three queries per code, and the account hub repeated the whole thing for its count. Twelve codes ran 41 queries; the listing query now aggregates each code's usage in one pass and the page stays under a dozen regardless of how many codes there are.
- Both surfaces share `User::usableDiscountCodes()` instead of repeating the eligibility filter, so the page and the hub's count cannot drift apart.

**Fixed:** the countdown showed "3j 03h" for a code with exactly three days and four hours left, `ends_at` is stored to the second while `now()` carries microseconds, so truncating the difference dropped a whole unit. Both the server and the browser now round up, which also keeps them agreeing at the handover to the first tick.

## 2026-08-20 — v0.6.2 — build NFYJQY

### Orders

- Marking an order as being prepared, shipped or refunded no longer reloads the page. The badge, the action buttons, the invoice and delivery-slip links, the status history and the confirmation dialogs all update in place, and a toast confirms the change.
- Anything unexpected falls back to the ordinary page submit, so a refusal (a staff member attempting a refund, say) is still shown in full. Without JavaScript the page behaves exactly as before.

**Known:** the count on the Orders nav item still reflects the old status until the next page load.

## 2026-08-20 — v0.6.1 — build Y0S29P

### Storefront

- The contact page now leads with a hero, matching the nouveautés, meilleures ventes and catégories pages. No background image yet: drop a `contact-hero.webp` into `public/images/pages/` and it picks one up.
- It also headed itself with an `<h2>` rather than an `<h1>`, unlike every other page; the hero corrects that.

## 2026-08-20 — v0.6.0 — build BSEIPM

### Orders

- **Select several orders and archive them in one go.** A checkbox per row with a select-all for the page, a bar that appears once something is ticked, and a confirmation naming the count. Shift-click selects a range. The Archived tab offers Unarchive instead.
- Selection covers the current page only, so the request carries the orders you actually ticked: the server never re-runs the list's filters, and cannot act on an order that arrived after the page was loaded.
- Orders archived by someone else in the meantime are skipped rather than failing the batch, and the message counts what actually changed. Each order still gets its own activity-log entry, so "who archived this order" keeps working.

### Admin

- Validation errors now appear as a banner at the top of admin pages. Previously only success messages were shown, so a form with no field to attach an error to, a bulk action, redirected back looking as though nothing had happened. Forms with inline field errors now show both, which is the usual error-summary pattern.

## 2026-08-20 — v0.5.2 — build 5KRG63

### Fixed

- **Card orders using a free relay-delivery code recorded the wrong total.** The customer was charged correctly, but the order was saved with the full delivery charge added back: on a 79,00 € basket, Stripe took 79,00 € while the order said 82,90 €. Card payments only; PayPal was unaffected. Because the waiver was not recorded, those orders also showed "No" under Free delivery, printed "Réduction −0,00 €" on the invoice, and exported a row that did not add up.
- On the same path, a code could be consumed without being worth anything.

**Existing card orders placed with such a code carry the wrong total and need correcting by hand: the fix only applies to new orders.** The affected ones are card orders whose discount code was a free relay-delivery one; their total is overstated by exactly the delivery charge.

## 2026-08-20 — v0.5.1 — build D1SSUL

Follow-ups to the free relay-delivery code added in v0.5.0.

### Fixed

- **The invoice didn't add up when a code waived delivery.** The waived amount appeared nowhere, so sous-total − réduction + livraison came to more than the Total TTC printed below it, by exactly the waived shipping. There is now a "Livraison offerte" line under Livraison, and "Réduction" only prints when something actually came off the goods. **Invoices already downloaded for such orders have the wrong figures baked in: regenerate them from the admin.**
- The orders list showed "No" under Free delivery for code-waived orders. A code waives the charge without changing the shipping figure, which keeps the carrier's real price for the invoice. The column now reads "Yes (code)" for a waiver, plain "Yes" when the cart reached the free-shipping threshold.
- Order pages, in the admin and the customer's account, showed "-0,00 €" beside the code instead of naming it.

### Changed

- The orders CSV export gains a "Free delivery" column, so a code-waived row reconciles from its own figures. **Total moves from column 12 to 13**: check anything reading that file by position rather than by header.

## 2026-08-20 — v0.5.0 — build IW7DUG

### Discounts

- **New discount code type: free relay-point delivery.** Waives the delivery charge when the customer checks out to a relay point. Unlike the percentage and fixed-amount codes it reduces the shipping line rather than the goods, so it has no amount to set.
- Refused when relay delivery is already free for that cart. Free shipping is configured per carrier, so this means free on *every* active relay carrier: if one still charges, the code still has something to do.
- Applying it before a carrier is chosen is fine: it shows "s'applique si vous choisissez un point relais" and only bites once a relay is selected. With home delivery it simply has no effect.
- Re-checked when the order is placed, in case the cart crossed the free-shipping threshold in the meantime. A code that would be worth nothing is dropped rather than consumed, so it stays usable for a later order.
- Recorded on the order as its own figure rather than folded into the goods discount, so the orders cost KPIs stay truthful.

### Under the hood

- `orders` gains `shipping_discount_cents`, and `discount_codes.value` becomes nullable: a free-delivery code has no amount, and a `0` would have read as "0% off". **Needs `php artisan migrate` on deploy.**

## 2026-08-20 — v0.4.2 — build L18919

### Admin

- New customers whose profile nobody has opened yet are now flagged: a badge on the Customers nav item, and a dot, "New" chip and tinted row on the list itself. Opening the profile clears it. Manual-order accounts stay out of it, since they never appear on that list.
- Right-aligned the View button on the conversations and activity tables, which were missing the wrapper every other admin table uses.

### Fixed

- **A customer replying to a closed conversation was shown the admin 403 page**: the back-office nav along with its shop-wide badge counts, including unread conversations across every customer. Replying to a closed thread no longer errors at all; it redirects back with an explanation. The 403 page now picks its chrome from who is asking, and the admin nav counts require an admin rather than merely a login.

## 2026-08-20 — v0.4.1 — build EUXF6Z

### Admin

- The Orders nav item now carries a badge counting orders nobody has started on yet: non-archived orders still at "placed". Narrower than the "to prepare" chip on the orders list, which also counts orders already being prepared.

## 2026-08-20 — v0.4.0 — build DUZR9H

### Messages

- **Contact messages are now two-way conversations.** They were flat rows an admin answered out of band with a `mailto:` link; they are now threads, answerable in the admin and readable and answerable by the customer in their account.
- Customer account gains "Mes messages": a thread list and thread view with a reply box, an unread badge in the account nav and on the account hub, and a count on the user's name in the site header.
- Admin gains a thread timeline with a reply box, Open/Closed tabs, and close/reopen: all recorded in the activity log.
- The customer is emailed when an admin replies. The email links to the thread and deliberately does not quote the reply, keeping thread content out of inboxes.
- An admin can correct their own reply for 30 minutes after sending it, inline and without a page reload. Both sides then see when it was edited.
- Admin replies are shown as coming from the shop, never from the staff member who wrote them; the authoring admin is still recorded for the audit trail.
- Guest messages stay one-way: there is no account behind them, so there is nowhere for a reply to be read. The admin gets the email fallback instead of a reply box.

### Under the hood

- `contact_messages` split into `conversations` + `conversation_messages`, with existing messages folded into a thread plus its opening message. **The migration drops `contact_messages`: take a database copy before deploying.**
- The reply notification needs real SMTP; `MAIL_MAILER` is still `log`. Everything else works without it.

## 2026-08-20 — v0.3.0 — build HGU8K1

### Storefront

- Contact form now validates and submits without reloading the page: fields are checked as you leave them, errors appear inline, and a toast confirms the send. Falls back to a normal form post if JavaScript is unavailable.
- Logged-in customers can attach one of their own orders to a message, so a question about an order arrives with the order already linked.
- Name and email are locked to the account's own values for logged-in customers: the fields are disabled, and the server ignores any submitted value regardless.
- Removed the phone number from the contact sidebar, dropped an em dash from the payment-canceled notice, and gave that notice room to breathe above the discount-code block.

### Admin

- Messages list redesigned: sender avatars, a message snippet under each subject, clearer unread rows, and stat cards for total/unread/last-7-days.
- Customer and order references on a message are now obviously clickable, and a guest message whose email matches a customer account shows a "possibly &lt;name&gt;" hint linking to that customer.
- Messages from an admin account show an "Admin" chip instead of a name link: those links pointed at the customer page, which 404s for an admin.

## 2026-08-20 — v0.2.9 — build D12L9R

### Admin

- Changelog entries now show a build number (random 6-character code) alongside the version, generated once and stored in `CHANGELOG.md` rather than recomputed on each page view.
- Backfilled build numbers onto all 79 existing changelog entries, and version numbers (v0.1.12–v0.1.14) onto the 3 oldest entries that predated versioning.

## 2026-08-20 — v0.2.8 — build BP0TL4

### Storefront

- Added a real Contact page: the nav/footer "Nous contacter" link was previously dead (`href="#"`). Open to guests and customers, with a honeypot and rate limiting; messages are stored for admins only, no emails sent.
- Checkout now shows a warning banner ("Le paiement a été annulé…") after a canceled or declined Stripe payment: previously the customer landed back on checkout with no explanation.

### Admin

- New "Messages" section (top-level nav, with an unread-count badge): lists and shows contact-form submissions.

## 2026-08-20 — v0.2.7 — build VPFYXH

### Admin

- Fixed a bootstrap lockout: `AdminSeeder` never set `role`, so a freshly seeded admin had `isOwner() === false` with no self-service fix (existing production admins were unaffected). The seeder now grants `owner`.
- The per-order Stripe metadata block (payment fee, payment intent ID, Stripe customer ID/links) is now owner-only, closing a gap where staff could still see it despite the RBAC rollout.
- "Deactivate admin" now asks for confirmation first, matching the rest of the admin's destructive actions.
- An owner demoting themselves to staff now gets a warning that they'll lose owner access immediately, and can still confirm.

## 2026-08-20 — v0.2.6 — build M713S7

### Admin

- Deactivated admins can now be reactivated (Settings → Admins), restoring access without recreating the account.
- Added owner/staff roles: staff can no longer refund orders, delete discounts or discount codes, view Stripe payment data, or manage admin accounts, owner-only.
- Activity log now also covers order status transitions (prepare/ship/refund), tracking and address edits, all settings pages, supplier/marketplace/package-type CRUD, and admin-user management: closing the gap where those actions left no trail.
- Deleting a discount, discount code, supplier, marketplace, or package type now asks for confirmation first, matching the existing order refund/archive/ship modals.
- Admins can edit a customer's name and email, and send them a password reset link, from the customer page: previously only a free-text notes field was editable.

## 2026-08-20 — v0.2.5 — build UYXMR7

### Admin

- Added admin-user management (Settings → Admins): create new admins, edit name/email/reset password, deactivate, no more direct DB access needed to onboard staff. Guards against deactivating yourself or the last remaining admin.
- Added 10 tests covering creation, validation, password reset, and deactivation guards; extended the route-authorization sweep to cover the new routes.

## 2026-08-19 — v0.2.4 — build SESHJG

### Orders

- Admin orders list: added a "Free delivery" column (Yes/No, based on charged shipping being zero).
- Admin orders list: row actions (delivery slip, invoice, archive) replaced with a single "Actions" dropdown, sized to match the other chips; removed the redundant "View" button since the order number already links to it.
- Admin marketplaces: added logo upload, auto-resized to 100×100px WebP; shown in the settings page and in the order list's Channel chip.
- Redesigned the Orders settings page as a card grid, matching the rest of the admin.

## 2026-08-19 — v0.2.3 — build VI990E

### Storefront

- Added a custom 500 page, matching the 404 page's design (shared `.error-page*` styles in `errors.css`), with "Réessayer" and "Retour à l'accueil" actions.
- Added a local-only debug route (`/debug/throw-500`) to preview the 500 page without needing a real server error.

## 2026-08-19 — v0.2.2 — build BIQ5LR

### Storefront

- Added a custom 404 page: search box, link back to the homepage, and a list of top-level categories, styled to match the shop and kept in its own `errors.css` stylesheet.
- Fixed a bug that crashed any 404 for an unresolved product or category route (`layouts.app` tried to read `->category` off the raw route parameter when implicit model binding failed).

## 2026-08-19 — v0.2.1 — build YVUJYG

### Orders

- Admin orders list: the cost KPI cards (own shipping cost, commission cost, payment fees) now show their share of both the total order amount and the total costs. Total costs and Total perceived show their share of the total amount too.
- Admin orders list: the Total amount KPI card is narrower, giving more room to the others.

## 2026-08-19 — v0.2.0 — build CVCH5V

### Payments

- **Stripe Checkout integration (sandbox/test mode)**: Carte bancaire now goes through a real Stripe Checkout session. The order is only created once payment is confirmed (via the success redirect, with a webhook (`checkout.session.completed`) as a backup) never at checkout submission, so no order exists for an unpaid cart.
- Reuses an existing Stripe Customer for a returning email instead of creating a new one on every order.
- New admin page: Settings → Stripe payments: lists every Stripe Checkout Session from the last 30 days (paid, pending, failed) with its matching order if any, KPIs (revenue, success rate, fees, orphaned payments), and status tabs.
- New admin diagnostic: orphaned-payment recovery (`StripeCheckoutFinalizer`/`StripePaymentController::finalize`) can recreate an order from a paid session that never produced one, kept out of the main listing page for now, available as a guarded fallback.
- Orders now store `stripe_checkout_session_id`, `stripe_payment_intent_id`, `stripe_customer_id`, and `payment_fee_cents` (generic column, ready for PayPal too) so the admin never needs to call Stripe just to render a page: a self-healing fallback fetches a missing fee once (a Stripe race condition can leave it briefly unset) and persists it.
- Admin order page: Payment card now shows the payment processor fee (amount + % of order total), payment intent id and Stripe customer id as linked chips into the Stripe dashboard; "Carte bancaire" reads as "Carte bancaire (Stripe)" in the admin only.

### Orders

- Admin orders list: new KPI row (total amount, own shipping cost, commission cost, payment fees, total costs, total perceived) and two new columns, "Various costs" and "Total perceived" (total minus commission, shipping paid, and payment fee).
- Admin orders list: Channel/Status/Tracking chips redesigned into one consistent component.
- Admin order page: moved Customer, Shipping address, Billing address and Payment into a single row above Status history.
- Admin order page: the order number is now clickable to copy it to the clipboard, with a confirmation toast.

## 2026-08-19 — v0.1.81 — build DTCE7N

### Orders

- Increased font sizes ~15% on the invoice and delivery slip PDFs for better readability.

## 2026-08-19 — v0.1.80 — build QBDU21

### Catalog

- Added an "image may vary" flag on products (admin checkbox, off by default) shown as a boxed notice on the product page when the delivered item's visual can differ from the pictures depending on supply.

## 2026-08-19 — v0.1.79 — build UHCIAK

### Storefront

- Widened the category-hero copy panel (`.cat-hero-copy`) so longer titles and accented text have more room before wrapping or clipping.

## 2026-08-19 — v0.1.78 — build Q54BK6

### Testing

- **Expanded the automated test suite from 53 to 206 tests**, covering password reset, wishlist, reviews, product/cart discounts and discount codes, storefront discovery (search, sitemaps, FAQ/help/legal, theme preference, 404s), a full admin-route authorization audit (every `admin.*` route rejects guests/non-admins), the admin JSON API, admin catalogue/order management, and unit tests for `Cart`, `ShippingEstimate`, `Csv`, `HtmlSanitizer`, and `SendcloudRelayClient`.
- Fixed 3 stale test assertions that no longer matched current app behaviour (uppercase-last-name formatting, products-list default sort).
- Fixed a pre-existing test (`AdminTest`) that was writing real image files to `public/images/products` on every run without cleaning up after itself; added the same safeguard to new tests that upload images.

## 2026-08-19 — v0.1.77 — build BW5OMX

### Storefront

- **Hero images for catalog listing pages**: added flat-icon hero banners to Meilleures ventes, Promotions and Nouveautés, matching the category page hero treatment.
- **Single-line title on Meilleures ventes hero**: added an opt-in `titleNoWrap` option to the shared page-hero partial, used only on that page; other heroes keep their existing wrapping.
- **Renamed hamburger menu label**: "Catégories" is now "Menu".

## 2026-08-19 — v0.1.76 — build TRPDDK

### Storefront

- **Shared page hero partial**: extracted a `partials.page-hero` component (kicker, title, description, tag chips) and adopted it on the all-categories, best-sellers, new-arrivals and promotions pages for a consistent header.

## 2026-08-19 — v0.1.75 — build RN106E

### Storefront

- **"Nous contacter" in the main nav**: added as the last item in the top nav bar, alongside Accueil, Nouveautés, Promotions and Meilleures ventes.

## 2026-08-19 — v0.1.74 — build 3E3VXX

### Storefront

- **Fixed account page order count**: it included archived orders; now only counts non-archived ones.

## 2026-08-19 — v0.1.73 — build 6NT0CR

### Admin

- **Tracking status "N/A"**: the orders list's tracking column now shows "N/A" for orders that have never been shipped, instead of "Missing", "Missing" is reserved for orders that were shipped but have no tracking number. Orders with a tracking number always show "Available", regardless of status.

## 2026-08-19 — v0.1.72 — build 65W5DN

### Admin

- **Shipping paid field for manual orders**: marketplace-linked manual orders now have a "Shipping paid" field, next to Commission, to record what you actually paid for shipping. Shown as a deduction chip on the orders list too.

## 2026-08-19 — v0.1.71 — build L94I6T

### Storefront

- **Order history explanations**: each status in "Historique de la commande" now shows a short note explaining what it means.

## 2026-08-19 — v0.1.70 — build ZDFAI6

### Storefront

- **Category hero redesign**: photo now bleeds from the right edge and fades into the page background on the left, with the title/description in a blurred glass card over the fade, replaces the flat dark-scrim overlay. Added hero photos for Stand de tir, Vêtements, Terrain, Quotidien, Munitions and Répliques airsoft.

## 2026-08-19 — v0.1.69 — build ZY17P7

### Admin

- **Invoice footer toggle**: the invoice settings page now has a "Show footer on invoices" switch, so the footer line can be hidden on PDFs without losing the saved text and URL.

## 2026-08-19 — v0.1.68 — build ZNP5P0

### Admin

- **Category hero images**: category edit pages now have an optional hero image field. Uploads are center-cropped to 21:9 and converted to WebP automatically. Shown as a full-bleed banner behind the category page header on the storefront.

## 2026-08-19 — v0.1.67 — build 3URQCM

### Storefront

- **French category URLs**: renamed 21 category slugs from English to French for SEO (e.g. `targets` → `cibles`, `apparel` → `vetements`, `ammo-boxes` → `boites-munitions`). Old URLs 301-redirect to the new ones, mapped in `config/category_slug_redirects.php`.

## 2026-08-19 — v0.1.66 — build 22FBGS

### Admin

- **De-duplicated category icon mapping**: the root-category-to-icon lookup was copy-pasted in 4 different views; it's now a single `Category::iconName()` method.

## 2026-08-19 — v0.1.65 — build ACJXUI

### Storefront

- **Unified category page header**: subcategory pages now use the same hero layout as root categories (icon, kicker, title, description, product count), with the kicker showing the parent category name instead of the generic tagline.

## 2026-08-19 — v0.1.64 — build 5WUJ1Z

### Storefront

- **Category icon in nav dropdowns**: each header submenu now shows the parent category's icon next to its subcategory list.
- **Multi-column nav dropdowns**: submenus with more than 6 subcategories now flow into 3 columns instead of one long list.

## 2026-08-19 — v0.1.63 — build RT36PR

### Admin

- **Fixed "quantité obligatoire" error on saving a variant product**: the quantity field was being fully disabled (not just read-only) once a product had variants, so browsers stopped submitting it and the required-field check failed. It's now read-only instead, and the server no longer requires it.

### Catalog

- **Added Mechanix M-Pact gloves (Noir)**: 1 product with 5 size variants (S–XXL) from DM Diffusion, filed under the existing Gants category.

## 2026-08-19 — v0.1.62 — build Y41OEZ

### Admin

- **Locked main product fields once variants exist**: SKU, GTIN, quantity and all Supplier fields on the product edit form are now disabled (and cleared) once a product has variants, since that data lives per-variant instead. Enforced server-side too, and cleaned up 15 existing variant products that still had stale values on the main product.

## 2026-08-19 — v0.1.61 — build 2VZWCR

### Admin

- **Prettier variant sub-table**: the products list now nests variants in a framed panel with one column per attribute present (e.g. Taille, Couleur), then separate SKU, GTIN, supplier and supplier-ref columns, plus stock chips for low/out and slightly faded inherited images.

## 2026-08-19 — v0.1.60 — build QGM3XG

### Admin

- **Variant details in the products table**: products with variants now show a sub-row with a compact table listing each variant's image, attribute (e.g. "Taille: S"), SKU, GTIN, supplier, supplier reference, price and stock.

## 2026-08-19 — v0.1.59 — build IKF81Q

### Store

- **Dynamic shipping delay on variant selection**: the "Délai d'expédition estimé" note on a product page now updates as you switch variants, showing/hiding and changing its day count based on the selected variant's own supplier.
- **Variant-aware product card badge**: category, home, search, wishlist and other product-card listings now show "Dispo fournisseur" when every variant is out of stock but at least one can still be backordered, instead of always showing "Épuisé".
- Renamed the product page's per-variant backorder chip label from "Sur commande" to "Dispo fournisseur".

## 2026-08-19 — v0.1.58 — build 62AFWM

### Store

- **Supplier badge for out-of-stock variant products**: on a product page, when every variant is out of stock but at least one can still be backordered from a supplier, the price-area badge now shows "Disponible chez notre fournisseur" instead of "Épuisé".

## 2026-08-19 — v0.1.57 — build AMCCY9

### Admin

- **Per-variant supplier fields**: each product variant now has its own supplier, availability, reference and product URL, independent from the parent product's supplier. Out-of-stock variants with a supplier can be backordered the same way non-variant products already could.

## 2026-08-19 — v0.1.56 — build AIC983

### Catalog

- **Added Mechanix M-Pact gloves (Coyote)**: 1 product with 5 size variants (S–XXL) from DM Diffusion, new "Gants" subcategory under Vêtements.

## 2026-08-19 — v0.1.55 — build FK1DO1

### Admin

- **Fixed squeezed product thumbnails**: long category and product names were forcing the products table wider, squeezing the thumbnail column off-square. Category names now hard-truncate to 20 characters and product names to 30, both with a full-text tooltip on hover.

## 2026-08-19 — v0.1.54 — build 8Z8Y38

### Admin

- **Products list defaults to newest first**: default sort changed from ID ascending to ID descending, so newly added products show up immediately without changing the sort.

## 2026-08-19 — v0.1.53 — build UQOQ4W

### Storefront

- **Shorter stock chip text on the homepage's 5-per-row grids**: "Disponibilité fournisseur" and "Derniers stock disponibles" now show as "Dispo fournisseur" and "Derniers stocks" there, so the badge doesn't overflow the card.

## 2026-08-19 — v0.1.52 — build WPBAYY

### Storefront

- **Product cards show supplier availability**: cards for out-of-stock, backorderable products now show a "Disponibilité fournisseur" chip, stay undimmed, and keep a working "Add to cart" button, everywhere the shared product card appears (homepage, search, category, wishlist).

## 2026-08-19 — v0.1.51 — build Q2HODH

### Storefront

- **Live cart shipping estimate**: removing a line from the cart now updates the estimated shipping date in place instead of requiring a full reload.
- **Backordered cart lines**: the quantity field and "Update quantity" button are hidden for lines available at supplier (always capped at 1 anyway), Remove stays available.

## 2026-08-19 — v0.1.50 — build JQ44SZ

### Storefront

- **Cart shipping estimate**: the cart page now shows an estimated shipping date at the top, computed live as "if you ordered right now", same 10am/weekend rules as the order page, factoring in any backordered line's supplier lead time.

## 2026-08-19 — v0.1.49 — build NT41KD

### Storefront

- **Estimated shipping date**: the customer order page now shows an estimated shipping date (before 10am ships same day, otherwise next day; weekends push to Monday), accounting for backordered items' supplier lead time, whichever is latest wins. Backordered line items also show a note under the SKU. Not shown on the admin order page.

## 2026-08-18 — v0.1.48 — build RT57KY

### Admin

- **Fixed products list "ID" sort**: sort links used to omit `?sort=id-asc` from the URL as a cleanup, since it was always the default. That broke once the last-used sort started being remembered via cookie: omitting it meant "keep the remembered sort" instead of "sort by ID". Every sort link now always includes `sort` explicitly.

## 2026-08-19 — v0.1.47 — build E70YX1

### Admin

- **Supplier reference & product link**: the product edit page's Supplier section now has fields for the supplier's own product code and a link to the product on the supplier's website.
- **Order detail supplier note**: when an order item is out of stock but available at its supplier, the order page now shows a note with the supplier name and lead time.
- **New catalog product**: added Specna Arms BIO Core 0,20 g airsoft BBs (3000-count bottle), filed under the existing Billes airsoft subcategory.

## 2026-08-18 — v0.1.46 — build DW9XMZ

### Storefront

- **Cart line supplier availability**: a backordered cart line now shows "Disponible chez notre fournisseur" with the supplier's estimated lead time, next to the SKU.

## 2026-08-18 — v0.1.45 — build 84H1I4

### Storefront

- **Backorder from supplier**: an out-of-stock product with a supplier assigned and "Available at supplier" checked can now be added to cart and ordered, capped at 1 unit, showing the supplier's estimated lead time with a Font Awesome hourglass icon.

### Admin

- **Fixed a 500 error** when sorting the products list by Supplier while also searching: the search filter's unqualified `name` column collided with the joined suppliers table's own `name` column. Now qualified as `products.name`.

## 2026-08-18 — v0.1.44 — build AQ5L4Q

### Admin

- **Products list sorting**: Price and Supplier columns are now sortable (base price, supplier name with unassigned products always last), matching ID/Name/Stock. The last-used sort is remembered in a cookie and reapplied on your next visit, unless the URL explicitly specifies one.

## 2026-08-18 — v0.1.43 — build P5GY3K

### Admin

- **Changelog page**: releases now sit on a vertical timeline rail instead of a plain stacked list.

## 2026-08-18 — v0.1.42 — build 6O7XJO

### Storefront

- **Category page redesign**: filters moved into a dedicated sidebar (radio buttons instead of dropdowns) on subcategory pages, with a reworked toolbar for subcategory navigation and sorting.

## 2026-08-18 — v0.1.41 — build 9IL488

### Storefront

- **Category filters restricted to subcategories**: the filter dropdowns no longer show on main category pages (those with subcategories), only on leaf subcategory pages. Filtering via URL still works either way.

## 2026-08-18 — v0.1.40 — build HVC5CM

### Storefront

- **Fixed category filters with numeric-only values**: PHP silently casts array keys that look like integers (e.g. "3300"), which broke selecting any such filter option: it always reset to "Tous". Fixed in `CategoryController::availableFilterValues()`.
- **New Billes airsoft filters**: added Quantité, Contenant, Poids and Bio facets across all 4 products in that subcategory, via the Admin API.

## 2026-08-18 — v0.1.39 — build PM48CE

### Storefront

- **Category sort options**: added "Pertinence" (now the default, first in the list) and "Nouveautés" to every category page's sort dropdown. Pertinence currently orders the same as Nouveautés (newest first) until real relevance scoring is added.
- **New catalog product**: added Specna Arms BIO Core 0,20 g airsoft BBs (5000-count, 1 kg sachet), filed under the existing Billes airsoft subcategory.

## 2026-08-18 — v0.1.38 — build 6RWZDE

### Admin

- **Available at supplier**: new switch in the product edit page's Supplier section, tracking whether the supplier currently has the item in stock for reordering. Defaults to on.

## 2026-08-18 — v0.1.37 — build 9CIM2K

### Admin

- **Product supplier**: products can now be linked to a supplier (optional, one per product) via a dropdown on the product edit page, below Carriers.
- **Products list**: shows the supplier per product, with a filter dropdown and a Supplier column in the CSV export.

## 2026-08-18 — v0.1.36 — build 5FC3AM

### Admin

- **Suppliers settings page**: new page under Settings to manually track suppliers, with name, website and lead time (days to deliver once an order is placed).

## 2026-08-18 — v0.1.35 — build 8OC9TB

### Storefront

- **New "Promotions" and "Meilleures ventes" pages**: Promotions lists every product with an active discount; Meilleures ventes ranks products by units sold across placed/preparing/shipped orders. Both linked from the footer, listed in both sitemaps, with full SEO (title, meta description, canonical, breadcrumb and CollectionPage/ItemList structured data).
- **New catalog product**: added Specna Arms BIO Core 0,20 g airsoft BBs (1000-count sachet), filed under the existing Billes airsoft subcategory.

## 2026-08-18 — v0.1.34 — build 89X0PD

### Storefront

- **Répliques airsoft icon**: the category now shows a Font Awesome gun icon on the homepage and the "Toutes les catégories" page, instead of the generic default icon.
- **Product card redesign**: the "add to cart" button now floats over the card corner instead of sitting in a fixed-width footer bar, with tighter card spacing.

## 2026-08-18 — v0.1.33 — build 1JEW70

### Storefront

- **New "Nouveautés" page**: lists the latest products added to the catalog, linked from the footer, with full SEO (title, meta description, canonical, breadcrumb and CollectionPage/ItemList structured data) and listed in both sitemaps.

## 2026-08-18 — v0.1.32 — build PQUUOP

### Storefront

- **New catalog products**: added a Browning 1911 Spring 6 mm BB airsoft pistol (with its full image gallery), in a new "Pistolets" subcategory under Répliques airsoft.
- **Subheader nav layout**: left-aligned instead of right-aligned, with bigger tap targets on category links and the dropdown menu.

## 2026-08-18 — v0.1.31 — build KDHJWW

### Storefront

- **New catalog products**: added two ASG Blaster 6 mm airsoft BB bottles (0,12 g and 0,20 g), in a new "Billes airsoft" subcategory under Munitions et Consommables.
- **CSS cache busting**: every stylesheet link now carries `?v=<site version>`, so a version bump forces browsers to fetch the latest CSS instead of a stale cached copy.

## 2026-08-18 — v0.1.30 — build 67OFZV

### Storefront

- **New "Toutes les catégories" page**: lists every category and subcategory with product counts, linked from the footer and the homepage's category section, with full SEO (title, meta description, canonical, breadcrumb and CollectionPage/ItemList structured data) and listed in both sitemaps.

## 2026-08-18 — v0.1.29 — build 9TPXT2

### Storefront

- **Paiement sécurisé page**: clarified that the invoice becomes available once the order ships or is refunded.

## 2026-08-18 — v0.1.28 — build PTB1WQ

### Storefront

- **New help pages**: added an FAQ page (with FAQPage structured data for SEO), a "Livraison & Retours" page and a "Paiement sécurisé" page, all reachable from the footer's "Aide & Infos" column and listed in both sitemaps.

## 2026-08-18 — v0.1.27 — build DQFDTI

### Admin

- **Marketplace commission**: manual orders placed for a marketplace now have an editable commission field on the order detail page; when filled, it shows as a deduction under the total on the orders list.

### Storefront & Admin

- **Consistent name formatting**: customer and address names now always display with the last name in uppercase and the first name capitalized, everywhere a name is shown (orders, invoices, delivery slips, accounts, admin lists).

## 2026-08-18 — v0.1.26 — build VLFZLH

### Storefront

- **HTML sitemap**: footer's "Plan du site" link now leads to a real page (`/plan-du-site`) listing every page, category/subcategory and active product, built dynamically from the same data as `sitemap.xml`.
- **Footer tidy-up**: added an "Aide & Infos" column, renamed "Compte" to "Mon compte" with direct links to orders/addresses/wishlist/profile, replaced "Boutique" with placeholder links (all categories, new arrivals, promotions, best sellers) for pages not built yet, and removed orphaned translation keys.

### Admin

- **Products list tabs**: "Out of stock", "Missing SKU", "Missing GTIN" and "Missing weight" no longer count or list disabled products; the "Disabled" tab moved to the end of the row.

## 2026-08-17 — v0.1.25 — build J4JW87

### Storefront

- **Homepage icons**: every hand-drawn icon (category tiles, reassurance strip, shipping banner, "Pourquoi choisir" and "Une boutique française" sections) is now a real Font Awesome Free icon, and the "Sélectionné pour vous" grid shows 10 products (5 per row) instead of 4.
- **Single icon partial**: all icons now render through one `partials.icon` component (a small registry of just the SVG paths actually used, not the full Font Awesome library); the old per-category `partials.category-icon` view is gone.

## 2026-08-17 — v0.1.24 — build CHMFE6

### Housekeeping

- **Rewrote README.md**: full description of the shop (catalog, storefront features, admin back office, brand/design notes), not just the old dev-setup summary.

## 2026-08-17 — v0.1.23 — build G0DCAL

### Housekeeping

- **Fixed the feature test suite**: `AuthTest`, `AccountTest`, `StorefrontTest`, and `ExampleTest` were still requesting `/fr`-prefixed URLs from before the app dropped locale-prefixed routing, and `AdminManualOrderVariantTest` still sent the removed `billing_same_as_shipping` flag instead of explicit billing fields. All 50 tests pass again.

## 2026-08-17 — v0.1.22 — build D8PXP9

### Admin

- **Order filters**: the Orders list can now filter by status, marketplace, and a date range, combinable with search and the Orders/Drafts/Archived tabs.
- **CSV export**: an "Export CSV" button on the Orders, Products, and Customers lists downloads the currently filtered/searched rows.
- **Customer notes**: each customer profile has a free-text notes field for internal use ("called about a return", etc.), and the email is now a clickable mailto link.
- **Activity log**: a new Activity page records admin actions on orders (archive/unarchive), products (create/update/enable/disable/restock), and discounts/discount codes (create/update/delete), each linking back to the affected record.

## 2026-08-17 — v0.1.21 — build MI1GT4

### Admin

- **Customer detail page**: clicking a customer now opens their profile, order history, addresses, and total spent, all excluding archived orders.
- **Global search**: a search box in the admin header looks up orders, customers, and products from one place, excluding archived orders.
- **Archive/unarchive from the order page**: same confirm popup as the orders list, now also available directly on an order's detail page, with an "Archived" badge next to its status.
- **Inline restock**: the dashboard's stock alerts list now has a quantity field and Save button per product instead of a read-only count.
- **Dashboard "External" stat**: now counts non-archived manual orders instead of external customer records, so archiving a manual order removes it from this count.

## 2026-08-17 — v0.1.20 — build BFATZP

### Orders

- **Manual order form's pickup point search**: a postal code field now sits above the relay/pickup point list, defaulting to the billing address postal code, editing it re-searches that postal code independently, without touching the billing address.

## 2026-08-17 — v0.1.19 — build 1U14DN

### Orders

- **Archive orders**: new "Archived" tab on the admin orders list, with an archive/unarchive icon button per row (confirm popup before either action). Archived orders drop out of the Orders/Drafts tabs, the admin dashboard's counts, charts, and top-products/marketplace stats, and the customer's own order list: direct links to an archived order now 404 for the customer, same as a draft.

## 2026-08-17 — v0.1.18 — build CSO6PS

### Admin

- **Changelog page**: this file is now browsable at Admin → Changelog, parsed into cards (version, date, category, bullets) newest first, with the latest release flagged and the version number in the admin header linking straight to it.

## 2026-08-17 — v0.1.17 — build VEK7H8

### Orders

- **Manual order form (admin)**: billing address now comes before shipping in the form order, and the shipping address section moved below the carrier so it can be filled from a relay point (see below). The "Same as shipping address" checkbox is gone: billing is now always its own required form.
  - Billing address prefills from the customer's default saved address; shipping is left blank rather than guessed.
  - Shipping first/last name auto-fill from the billing name as it's typed or prefilled, until manually edited.
  - Selecting Mondial Relay or Chronopost Shop2Shop shows the 10 nearest pickup points (name and address only) for the billing postal code; clicking one fills its name and address into the shipping address fields.
  - "Save as draft" and "Create order"/"Finalize order" stay disabled until the customer, products, carrier, and both addresses are filled in.
  - Submitting with no marketplace selected now asks for confirmation ("Are you sure you don't want to select a marketplace?") before continuing.

## 2026-08-17 — v0.1.16 — build GGD6QV

### Shipping & carriers

- **Checkout works fully without JavaScript**: relay-carrier selection now has a `<noscript>` fallback, a postal code field and "Rechercher" button trigger a real server-rendered relay point list (the picker still appears instantly on carrier selection too, via a CSS-only rule). The search reuses the main checkout form's fields so it always reflects whichever carrier is actually selected, rather than resubmitting a stale one.
- **Payment method locked until a relay point is picked**: for relay carriers, the payment cards stay visible but grayed out (and any prior selection is cleared) until a point is chosen, with a hint above them explaining why. "Valider la commande" is disabled until the whole form (address, carrier, relay point if needed, billing address, and payment method) is filled in.

## 2026-08-17 — v0.1.15 — build 1TTC1W

### Storefront

- **Mobile responsive layout**: the header now collapses to a grid (logo/cart/menu row, then a full-width search row) with the tagline hidden below 640px; the product detail page, category filters, and sort controls also get tighter mobile spacing and full-width stacking.
- **Website version**: now shown in the footer next to the copyright line (`shop.version` config, starting at 0.1.14).

### Shipping & carriers

- **Live relay/pickup points for Mondial Relay and Chronopost Shop2Shop**: checkout fetches real pickup points instead of a static seeded list, via Sendcloud's Service Points API (one account, both carrier networks, no separate Mondial Relay or Chronopost webservice integration needed). Points are searched by proximity (15 km radius around the postal code, not a strict postal-code-boundary match) so sparse/rural postal codes that used to return zero or one point now return a proper nearby list; results are capped at 40, sorted nearest-first, exact-postcode matches first. Cached locally so order snapshots keep working unchanged.
  - Only fetched once the customer actually selects a relay carrier (not on page load, which was adding significant load time) and re-fetched when they switch address. Mondial Relay and Chronopost Shop2Shop are fetched independently: selecting one never triggers a lookup for the other.
  - The list shows 10 points at a time with an "Afficher plus" button for more, 2 per row on desktop. Selecting a point collapses the search/list down to just that point's details, with a "Changer de point relais" button to go back.
  - Point titles and addresses always render uppercase.
- **Postcode/city autocomplete**: a new "Rechercher par ville ou code postal" search on the relay picker suggests matches as you type, backed by a new `GET /checkout/postal-codes` endpoint over a downloaded official French postcode dataset kept server-side (never shipped to the client).
- **Relay point opening hours**: now shown, condensed so consecutive days with the same hours collapse into one line ("Lun-Ven 09:00-19:00") instead of repeating per day.

## 2026-08-16 — v0.1.14 — build 47YJLZ

### Discounts

- **Discount codes**: new "Discount codes" tab on the admin Discounts page, alongside the existing per-product discounts (now labeled "Product discounts"). Admin CRUD for cart-wide coupon codes:
  - Percentage or fixed-amount off, applied to the whole cart total rather than a single product.
  - Optional customer restriction: leave blank for any customer, or pick one via the same searchable picker used for manual orders.
  - Optional quantity limit: leave blank for unlimited uses.
  - "Generate" button on the code field fills in a random 8-character code (uppercase letters/digits, excluding 0/O and 1/I/L to avoid ambiguity), checking it against existing codes via a new `GET /admin/discount-codes/check-code` endpoint before accepting it.
  - "Max uses per customer": a second, independent usage cap alongside the total quantity available, validated (client-side and server-side, `lte:quantity`) so it can never exceed the total quantity when one is set.
  - Discount codes list: an ID column, the code links straight to its edit page, and a dedicated copy-to-clipboard icon button next to it (falls back from the Clipboard API to `execCommand`, then shows an error toast if both fail), with a small bottom-center toast confirming "Copied "CODE" to clipboard."
  - **Deadline**: an optional expiry date/time, defaulting to 30 days from creation at 23:59. Shown on the edit form's live preview and as an "Expires…"/"Expired…" status on the codes list; clear the field for no deadline.
- **Discount code redemption at checkout**: new "Code de réduction" section on the checkout page, before the address section. Entering a code validates it (exists, not expired, customer restriction, quantity remaining, per-customer usage limit) and applies it to the cart total, with the grand total updating live as the carrier is picked. On order placement the code is re-validated under a row lock, its quantity decremented if limited, and snapshotted onto the order so it stays accurate even if the code is later edited or deleted: shown on the customer and admin order pages, and as a "Réduction" line (amount only, no code) on the invoice PDF.
- **Discount codes list**: sorted by ID descending, and split into Active/Expired/No usage remaining sub-tabs (like the product discounts tab). A code restricted to one customer now also counts as "no usage remaining" once that customer has hit their own per-customer cap, even if the shared quantity pool isn't exhausted.
- **Admin customer picker**: the searchable customer field (manual orders, discount codes) now renders each match as a two-line name/email row instead of plain "Name (email)" text.
- **Manual order discount**: the manual order create/edit form has a new "Discount" section, percentage or fixed euro amount off the subtotal, no discount code created. Shown as a generic "Discount"/"Réduction" line on the order pages since there's no code.

### Catalog

- **Product age restriction**: new "Vente libre aux plus de 18 ans" checkbox on the admin product form (also settable via the Admin API). When checked, the product page shows an amber notice that sales are restricted to adults, plus a note that proof of age will be requested at checkout.
- **Product page**: the "À domicile"/"Point relais" delivery lines now list only the carriers actually allowed for that product, and hide the line entirely if none apply.

### Orders

- **Order delivery slip**: new "Download delivery slip" PDF on the admin order page (`ds-<order-number>.pdf`), next to the invoice download, shipping address, tracking, and items with quantities, no prices. Available for any non-draft order. The invoice PDF filename is now `inv-<order-number>.pdf`. Both PDFs show each line's variant in its own column ("-" when there isn't one).
- **Order item pricing layout**: on both the customer and admin order detail pages, quantity and unit price are now grouped with the line total instead of a plain meta line, and the discount badge no longer duplicates the before/after price already shown next to the total.

### Storefront

- **Cart shipping estimate**: the cart summary now shows "À partir de X €" using the lowest active carrier price for the cart's contents (respecting per-product carrier restrictions and weight tiers), falling back to the free-shipping badge whenever that lowest price is 0.
- **Add-to-cart modal**: adding a product from a card (category, home, search) or the product page no longer reloads the page, a modal shows the product (image, name, variant, price/discount, quantity added) with "Continuer les achats" and "Voir le panier" actions, and the header cart badge updates live. A separate modal explains when stock is too limited to fulfill the request. Falls back to a normal page reload if the request fails or JS is unavailable.
- **Product cards for products with variants** now show a "Voir les options" link to the product page instead of a quick-add button that silently failed (there's no variant picker on the card): fixes a "nothing happens when I click add to cart" bug on those products.
- **Cart quantity/removal**: updating a line's quantity or removing it is now real-time too, line total, unit price, subtotal, item counts, shipping estimate, and the cart badge all update in place, with a success toast. The "too many requested" warning moved from the browser's native tooltip to the same toast. Both fall back to a normal page reload when JS is unavailable.
- **Checkout discount codes** are now validated in real time too: applying or removing a code swaps the section in place, updates the order summary's discount row and grand total live, and shows a toast for every outcome, no page reload, falls back to a normal form submit when the request fails or JS is unavailable.
- **Toasts** (cart, checkout): bottom-center, color-coded left border for success/error, longer 4.5s display, and a `status` ARIA role.
- **Customer address country**: the account address book and checkout's new-address form now only offer France (client and server-side). Admin manual order addresses are unaffected and still offer all shop countries.

### Admin

- **Admin products list**: numbered pagination with clickable page links, a bold ID column, and disabled Previous/Next buttons that are now actually inert (not just visually dimmed) on the first/last page.

### Admin API

- New `GET /api/admin/products/{product}` route returning a single product's full details (category, images, variants), `GET /api/admin/products` for a paginated list (50 per page), and `GET /api/admin/categories` returning every category with its products' IDs and names.

### Housekeeping

- **routes/web.php**: reorganized into commented sections (Sitemap, Admin, with sub-comments per resource, Storefront, Cart, Customer auth, Customer account) and grouped/alphabetized the `use` imports. No route path, method, name, or middleware changed: verified byte-identical route definitions before and after.

## 2026-08-15 — v0.1.13 — build QZA3NF

### Shipping & carriers

- **Per-product carrier restrictions**: each product's edit page has a new "Carriers" section (below Price and stock) to uncheck which carriers can ship it. If any product in a cart restricts a carrier, that carrier is hidden at checkout for the whole order: and if that empties out the "À domicile" or "Point relais" group entirely, that section is hidden too instead of showing empty.
- **New carrier**: "Lettre suivie", 3,50 €, home delivery.
- **New Settings → Carriers page**: edit every carrier's shipping price in one batch update.

### Catalog

- **Product weight**: products (not variants) can have a weight in grams, editable on the product form.

### Variants & stock

- **Variant display on cart, checkout, and order pages**: the variant is now shown as its own labeled pill instead of being crammed into the SKU line ("Label · SKU xxx"), and the cart/checkout line thumbnail shows the variant's own image when it has one instead of always the parent product's.
- **Variant picker redesign**: the product page's variant selector is now a chip grid with a thumbnail per variant (when it has one), swapping the main product image on selection and showing the current pick's label next to the "Variantes" heading. Per-variant price is only shown when variants are actually priced differently.
- **Stock badge now reflects total product stock**: the "En stock"/"Rupture de stock" badge next to the price used to follow whichever variant was selected, so picking a sold-out variant made a product with plenty of other stock look unavailable. It now always reflects the product's overall stock (the sum across all variants), while the add-to-cart controls (quantity stepper, submit button) still correctly disable when the *selected* variant specifically is out of stock.
- **Product stock accuracy**:
  - `Product.quantity` is now reconciled immediately after a variant sale (checkout and admin manual orders), fixing a bug where the admin products list, dashboard low-stock widget, and product edit page could show a stale quantity until the product was resaved.
  - Removing a product's last remaining variant now resets its quantity to 0 instead of leaving it frozen at the old variant sum, which previously made a product with zero variants look like it still had stock.
  - Fixed the variant delete button in the admin product form: it silently hid the row without disabling submission of a stale hidden field, making deletion look broken. Now shows a "marked for deletion" state with an undo option.
  - Deleting a variant no longer erases its SKU/label from past orders: `order_items` snapshots them at purchase time, same as the product SKU.
- **Variant SKU display fixes**: the variant label was replacing the SKU instead of showing alongside it on the cart, checkout, and order pages; the invoice PDF's SKU column only ever looked at the parent product, which is null once a product has variants. Now shows "Label · SKU xxx" everywhere and reads the SKU from the variant when one is selected.

### Admin

- **Admin products list**: long titles now truncate with an ellipsis; added Variants and Weight columns (em-dash when a product has neither). Also now shows SKU and GTIN per product.
- **Admin product form redesign**: two-column panel layout (Images/Product/Characteristics on the left, Description/Price and stock on the right), and variants are now cards with a live title (from the attributes field), an inline photo preview, and an empty-state message when a product has none yet.

### Invoicing

- **Invoice footer link**: new Settings → Invoice page for an optional footer text + URL, shown on every invoice PDF under the VAT mention.

## 2026-08-14 — v0.1.12 — build Z6VTMW

### Variants

- **Product variant selection**: shoppers can now actually pick a variant (size, color, etc.) instead of just seeing them listed, the product page renders active variants as selectable cards inside the add-to-cart form, with price/stock/quantity updating live as the selection changes; a variant is required before adding to cart when the product has any.
  - **Cart**: `cart_items` gained `product_variant_id`; guest (session) and signed-in (DB) carts both key by product + variant, so two variants of the same product form separate lines with their own price and stock limit.
  - **Checkout & orders**: `order_items` gained `product_variant_id`/`variant_label`; placing an order decrements the chosen variant's stock (not the parent product's), and the variant is shown on the cart, checkout summary, order confirmation, admin order detail, and invoice PDF.
  - **Admin manual order creation**: the product line-item picker now exposes a variant dropdown, validated and priced the same way as the storefront, with the same stock decrement behavior.

### Manual orders

- **Draft manual orders**: manual orders can now be saved as a draft (still fully validated, stock untouched) and edited completely (customer, items, carrier, marketplace, both addresses) via a new edit page, until explicitly finalized into a real order. The admin orders list is now split into "Orders" and "Drafts" tabs with a count on each; drafts are hidden from the customer's own order pages and excluded from dashboard/order-count revenue aggregates.
- **Manual order creation**: email is now optional for a new external customer. `users.email` made nullable (unique constraint still allows multiple customers with no email); admin order pages no longer show a dangling separator or blank line when a customer has none.
- **Manual order creation for admin** (`/admin/orders/create`):
  - Pick an existing customer or create a lightweight "external" one inline (hidden from the customers list and dashboard count).
  - Add products with quantities and optional per-line price overrides, a required carrier (priced via the normal free-shipping rules, with an optional shipping price override), and shipping/billing addresses. Payment method is fixed to card.
  - Stock is decremented in a locked transaction, matching the regular checkout flow.
  - Customer and product fields use a searchable autocomplete widget; picking an existing customer can reuse one of their saved addresses.

### Marketplaces

- **Marketplaces**: each marketplace can now have an invoice note, printed in the invoice's Notes section (snapshotted onto the order, so it survives the marketplace being renamed or deleted). Orders placed via a marketplace also get a "Paiement sur \<marketplace\>" line above that note.
- **Admin orders list**: added a "Channel" column showing which marketplace an order came from (or "Manuelle" for a manual order with none), as a chip, shown only for manually created orders. Backfilled via a new `orders.is_manual` flag distinguishing manual orders from regular checkout orders.
- **Marketplaces**: new admin-managed list (Settings → Orders) of external marketplaces the shop also sells on, seeded with NaturaBuy, CDiscount, Ebay, LeBonCoin, Vinted.
  - Manual order creation now has an optional marketplace selector; the chosen name is snapshotted onto the order so it stays accurate even if the marketplace is later renamed or deleted.
  - Shown in its own "Marketplace" section on the admin order detail page, placed above the Shipping section.

### Orders

- **Breadcrumbs**: order detail page now links through Accueil → Votre compte → Commandes instead of jumping straight to the order.
- **Customer order pages**:
  - Added a "Télécharger la facture" button on the order detail page and a matching download icon on each card in the orders list, both shown only once an order is past *placed*/*preparing*.
  - New `orders.invoice` route, ownership-checked, reusing the same PDF as admin.
  - Refunded orders now show the refunded amount under the order total.
  - The hero message under the order number now reflects the actual status (placed, preparing, shipped, refunded) instead of one static sentence for every order.
- **Refunded order status**: new terminal status, selectable from any point in the order lifecycle (placed/preparing/shipped) via its own confirmation modal; styled consistently across badges and the status history timeline in both themes.
- **Order shipping/billing address editing**: admins can now edit an order's addresses from a modal while the order is still *placed* or *preparing*. Editing only overwrites the order's own address snapshot: the customer's saved address book is never touched. Editability is allowlist-based so future statuses are locked out by default.
- **Package types**: new admin-managed list (Settings → Shipping) of shipping package types, selectable when adding tracking to an order. The chosen name is snapshotted onto the order so it stays accurate even if the package type is later renamed or deleted; also shown on the customer-facing tracking section.

### Customers

- **Customers now have a first and last name** instead of a single "name" field:
  - `users.first_name`/`users.last_name` (NOT NULL), `name` column dropped; existing users backfilled by splitting the old name, with a fake surname generated for single-word names.
  - `User::name` kept as a computed accessor so the many places that just *display* a name (order facts, header greeting, admin lists) needed no changes.
  - Registration, account profile editing, and the manual-order "new external customer" form all collect first/last name separately; admin customer/order search now matches against both fields.

### Admin

- **Admin UI polish**: restyled the admin nav bar (brand mark, section links moved to their own row) and the manual order creation page (sections now use the same card style as the rest of the admin).
- **Admin dashboard**: replaced the three bare counters with real sales and stock data, net/refunded revenue, average order value, a 7-day revenue chart, recent orders, top-selling products, orders by status, sales by channel, and low-stock alerts.
- **Admin orders list**: added quick stats (orders to prepare, missing tracking) and a per-row invoice download icon, consolidated into the actions column next to "View".

### Admin API

- **Token-authenticated admin API** (`/api/admin/...`, bearer token via `ADMIN_API_TOKEN`):
  - `PATCH /products/{id}`: partial update of a product's core fields.
  - `POST /orders` and `PATCH /orders/{id}`: create/update a draft order with the same validation as the admin form; always saves as a draft regardless of what's sent, and 404s if the target order isn't a draft.

### Invoicing

- **Invoice PDF**:
  - Rebuilt as a real Blade template rendered with `barryvdh/laravel-dompdf` (company header, order/invoice/date meta, shipping & billing addresses, itemized table with product thumbnails, shipping notes, totals): replaces the original hand-rolled placeholder PDF.
  - Fixed page margins (top/bottom/left/right) via body padding after `@page` margin proved unreliable in dompdf.
  - Refunded orders: Total TTC is zeroed and a "Remboursement" line (negative of subtotal + shipping) is added.
  - VAT footer mention set to the CIBS article reference.

### Storefront

- **Legal pages**: extracted a shared header/nav partial across the four legal pages (CGV, mentions légales, confidentialité, droit de rétractation) and switched mentions légales to a definition-list layout for company facts.

### Housekeeping

- **README**: replaced the default Laravel boilerplate with real project documentation covering storefront/admin features, stack, and local setup steps.
