# Stijlboek Opdrachtbevestiging.nl

Concrete vormgeving voor de app (dashboard, inloggen, admin, onderteken-pagina).
Bouwt voort op de algemene principes in `design.md` (Work Sans, `#FBFAF8`,
randen in plaats van schaduwen, radius 5px, geen onderstreping, maximaal 24px).

Doel: professioneel en zakelijk. Rustig, strak uitgelijnd, weinig kleur. Kleur
betekent altijd iets: een actie of een status.

---

## 1. Techniek

- Eigen CSS met variabelen in `resources/css/`. Geen UI-framework (geen Flux,
  Bootstrap of losse Tailwind-classes voor componenten).
- Waar het hoort:
  - variabelen en basis: `app.css`
  - knoppen: `buttons.css`
  - formulieren: `forms.css`
  - dashboard (panelen, tabellen, badges): `dashboard.css`
- Gebruik altijd een variabele uit sectie 2, nooit een losse hex-waarde in een
  component.
- Bestaat er al een class voor iets (`.btn`, `.dashboard-panel`), hergebruik die
  dan. Maak geen variant die bijna hetzelfde is.

---

## 2. Design tokens

### Kleuren

| Variabele | Waarde | Gebruik |
|---|---|---|
| `--color-bg` | `#FBFAF8` | Achtergrond van elke pagina |
| `--color-bg-white` | `#FFFFFF` | Panelen, kaarten, velden, tabellen |
| `--color-surface-muted` | `#F5F6F8` | Tabelkop, toolbar, uitgeschakeld veld |
| `--color-border` | `#DEDEDE` | Alle randen en scheidingslijnen |
| `--field-border-hover` | `#BFBFBF` | Rand van een veld bij hover |
| `--color-text` | `#333333` | Gewone tekst en koppen |
| `--color-text-soft` | `#4B5563` | Uitleg onder koppen, labels in lijsten |
| `--color-text-subtle` | `#94A3B8` | Hulptekst, placeholders, lege waarden ("-") |
| `--color-primary` | `#2F5F80` | Primaire knop, actieve navigatie, links, focus |
| `--color-primary-strong` | primary 75% + zwart | Hover van de primaire knop |
| `--color-danger` | `#DC2626` | Verwijderen, intrekken, foutmeldingen |

- **Eén accentkleur:** `--color-primary`. Gebruik geen tweede kleur voor knoppen
  of links.
- **Geen gradients en geen gekleurde achtergrondvlakken achter hele secties.**
  Een kleurvlak mag alleen bij een melding of badge (sectie 7 en 9).

### Typografie

Work Sans voor alles. Maximaal 24px.

| Rol | Grootte | Gewicht | Kleur |
|---|---|---|---|
| Paginatitel (h1) | 24px | 600 | `--color-text` |
| Paneeltitel (h2) | 18px | 600 | `--color-text` |
| Sectiekop in formulier (h3) | 16px | 600 | `--color-text` |
| Lopende tekst | 15px | 400 | `--color-text` |
| Uitleg onder titel | 15px | 400 | `--color-text-soft` |
| Label | 14px | 600 | `--color-text` |
| Tabeltekst | 14px | 400 | `--color-text` |
| Tabelkop | 13px | 600 | `--color-text-soft` |
| Hulptekst, badge, meta | 13px | 500 | `--color-text-subtle` |

- Regelhoogte: 1.6 voor lopende tekst, 1.25 voor koppen.
- Nooit hoofdletters (`text-transform: none`), ook niet in tabelkoppen of badges.
- Geen letterspatiëring, behalve `0.01em` op knoppen.
- Geen gewicht 800/900. Dikker dan 600 oogt schreeuwerig.
- Getallen in tabellen en bedragen: `font-variant-numeric: tabular-nums`.

### Ruimte

Alles is een veelvoud van 4px. Gebruik de `--space-*`-variabelen.

| Waar | Afstand |
|---|---|
| Label → veld | 6px |
| Veld → volgend veld | 20px |
| Twee velden naast elkaar | 18px (kolomafstand) |
| Padding in een paneel | 24px (mobiel 16px) |
| Paneel → paneel | 16px |
| Paginatitel → eerste paneel | 24px |
| Knoppen naast elkaar | 10px |

### Radius, randen en schaduw

- Radius **5px** voor alles: knoppen, velden, panelen, tabellen, meldingen.
  Badges uitgezonderd (999px, pilvorm).
- Rand altijd `1px solid var(--color-border)`.
- **Nooit box-shadow.** Ook niet bij hover of focus. Alleen dropdowns en
  zwevende panelen mogen een schaduw: `0 4px 12px rgba(0,0,0,.06)`.

---

## 3. Knoppen

### Basis (`.btn`)

- Hoogte minimaal **40px**, padding `10px 16px`.
- Work Sans **15px**, gewicht 600, regelhoogte 1, `white-space: nowrap`.
- Radius 5px, rand 1px (altijd aanwezig, ook als hij transparant is, zodat alle
  knoppen even hoog zijn).
- Icoon (Phosphor) links van de tekst, 18px, **8px** ertussen.
- Overgang: `background-color, border-color, color` in 0.15s. Geen
  `transform`/opschuiven bij hover; dat oogt speels.

### Varianten

| Class | Achtergrond | Rand | Tekst | Hover | Gebruik |
|---|---|---|---|---|---|
| `.btn-primary` | `--color-primary` | `--color-primary` | wit | `--color-primary-strong` | De belangrijkste actie op het scherm |
| `.btn-secondary` | wit | `--color-border` | `--color-text` | rand `#BFBFBF`, achtergrond `--color-bg` | Overige acties (Annuleren, Bewerken, Downloaden) |
| `.btn-ghost` | transparant | transparant | `--color-text-soft` | achtergrond `--color-surface-muted` | Minder belangrijke acties in tabellen en panelkoppen |
| `.btn-danger` | wit | `--color-border` | `--color-danger` | rand en tekst `--color-danger`, achtergrond `#FEF2F2` | Verwijderen, intrekken |

- De secundaire knop krijgt een **grijze rand en donkere tekst**, geen blauwe
  rand. Zo valt de primaire knop meer op en oogt het geheel rustiger.

### Maten

| Class | Hoogte | Padding | Tekst |
|---|---|---|---|
| standaard | 40px | 10px 16px | 15px |
| `.btn-small` | 32px | 6px 12px | 14px |
| `.btn-icon` (alleen icoon) | 40×40px (small 32×32px) | 0 | icoon 18px, altijd met `aria-label` |

### Toestanden

- **Focus:** `outline: 2px solid var(--color-primary); outline-offset: 2px;`
  alleen bij toetsenbord (`:focus-visible`). Geen schaduwring.
- **Uitgeschakeld:** opacity 0.5, `cursor: not-allowed`, geen hover-effect.
- **Bezig** (na klikken, bij versturen): knop uitschakelen en de tekst
  vervangen door de werkwoordsvorm met "...": "Versturen...". Zo voorkom je
  dubbel versturen.

### Regels

1. **Maximaal één primaire knop per scherm.** Op een detailpagina is dat de
   hoofdactie ("Per e-mail versturen"), in een formulier de opslaan-knop.
2. **Volgorde:** de primaire knop staat **rechts**, Annuleren/Terug links
   ervan. In een smalle kolom (sidebar, rechterkolom) staan knoppen onder
   elkaar, volle breedte, de primaire bovenaan.
3. **Tekst:** zelfstandig naamwoord + werkwoord, maximaal 3 woorden:
   "Opdracht versturen", "Wijzigingen opslaan", "PDF downloaden". Nooit alleen
   "OK", "Verzenden" of "Klik hier".
4. **Verwijderen en intrekken** altijd met `.btn-danger` en altijd met een
   bevestigingsvenster (sectie 10). Nooit de browser-`confirm()`.
5. Een link die eruitziet als knop gebruikt dezelfde classes (`<a class="btn">`).
   Een actie die iets wijzigt is altijd een `<button>` in een `<form>`.

---

## 4. Formulieren

Volgt `design.md` → Formulieren. Aanvullend:

- **Veld:** hoogte 40px, padding `10px 12px`, 15px, gewicht 400 (niet 300: te
  licht voor zakelijke invoer).
- **Placeholder:** `--color-text-subtle`. Alleen een voorbeeld ("Bijv. 1234 AB"),
  nooit als vervanging van het label.
- **Hover:** rand `#BFBFBF`. **Focus:** rand `--color-primary`, geen schaduw.
- **Alleen-lezen veld:** achtergrond `--color-surface-muted`, tekst
  `--color-text-soft`.
- **Verplicht:** niets markeren. Markeer juist optionele velden met
  "(optioneel)" achter het label, in `--color-text-subtle`.
- **Fout bij een veld:** rand `--color-danger` en direct onder het veld de
  melding in 13px `--color-danger`, met een waarschuwingsicoon. Daarnaast boven
  het formulier één samenvattend blok (sectie 7).
- **Indeling:**
  - Lange formulieren opdelen in panelen met een sectiekop (bijv.
    "Bedrijfsgegevens", "Adres", "Contactpersoon").
  - Formulier maximaal 720px breed, ook op grote schermen.
  - Velden die bij elkaar horen naast elkaar: voornaam/achternaam,
    postcode/plaats, huisnummer/toevoeging (smal).
- **Knoppen onder het formulier:** rechts uitgelijnd, buiten het laatste paneel.

---

## 5. Pagina-opbouw (app)

- **Sidebar** links, 260px, witte achtergrond, rand rechts. Op mobiel
  inklapbaar via een menuknop.
  - Navigatie-item: 40px hoog, icoon 18px + tekst 15px gewicht 500.
  - Actief: tekst `--color-primary`, achtergrond 8% primary, gewicht 600.
- **Inhoud:** maximaal 1100px breed, padding 32px (mobiel 16px), achtergrond
  `--color-bg`.
- **Elke pagina begint met een paginakop:**
  - links de titel (h1, 24px) en daaronder één zin uitleg (15px, soft);
  - rechts maximaal één primaire actie, verticaal gecentreerd op de titel.
- Daarna meldingen (sectie 7), daarna de inhoud.

---

## 6. Panelen

- Witte achtergrond, rand `--color-border`, radius 5px, padding 24px.
- **Kop van een paneel:** titel (18px, 600) links, eventueel één kleine actie
  rechts (`.btn-small .btn-secondary` of een link). Onder de kop 16px ruimte.
  Geen lijn tussen kop en inhoud, tenzij er een tabel volgt.
- **Tabel in een paneel:** de tabel loopt tot aan de randen van het paneel
  (geen extra witruimte links en rechts).
- Geen panelen in panelen. Groepeer binnen een paneel met een sectiekop of een
  scheidingslijn.

---

## 7. Meldingen

Eén vorm voor alle meldingen: blok met rand, lichte achtergrond, icoon links,
padding `12px 16px`, radius 5px, tekst 14px.

| Soort | Rand | Achtergrond | Tekst | Icoon |
|---|---|---|---|---|
| Succes | `#BBE5C8` | `#F0FAF3` | `#1F7A46` | `ph-check-circle` |
| Info | `#C9D9E5` | `#F3F7FA` | `#2F5F80` | `ph-info` |
| Waarschuwing | `#F3D9A4` | `#FFFAEB` | `#92400E` | `ph-warning` |
| Fout | `rgba(239,68,68,.35)` | `rgba(239,68,68,.08)` | `#7F1D1D` | `ph-warning-circle` |

- Een melding heeft optioneel één kleine knop rechts ("Bedrijfsgegevens
  invullen").
- Succesmeldingen na een actie verdwijnen niet vanzelf. Rustig en
  voorspelbaar.

---

## 8. Tabellen en lijsten

- Volle breedte van het paneel, witte achtergrond.
- **Kop:** 13px, gewicht 600, `--color-text-soft`, achtergrond
  `--color-surface-muted`, lijn eronder.
- **Rijen:** hoogte minimaal 52px, padding `12px 16px`, lijn tussen rijen,
  hover-achtergrond `--color-bg`.
- **Tweede regel in een cel** (bijv. e-mailadres onder bedrijfsnaam): 13px,
  `--color-text-subtle`.
- **Uitlijning:** tekst links, bedragen en datums rechts (tabular-nums), acties
  helemaal rechts.
- **Acties per rij:** maximaal twee. De belangrijkste als `.btn-small
  .btn-secondary`, de andere als icoonknop (`.btn-icon .btn-ghost`).
- **Lege waarde:** "-" in `--color-text-subtle`.
- **Zoeken:** overzichten met meer dan ~10 items krijgen een zoekveld boven de
  tabel (max. 320px breed), met rechts het aantal resultaten.
- **Mobiel:** de tabel scrollt horizontaal binnen het paneel. Nooit tekst
  afkappen.
- **Lege lijst:** gecentreerd in het paneel een icoon (32px, subtle), een korte
  kop, één zin uitleg en één primaire knop om de eerste aan te maken. Nooit een
  leeg scherm.

---

## 9. Statusbadges

Pilvorm, padding `3px 10px`, 13px, gewicht 500, zonder rand. Altijd deze kleuren:

| Status | Tekst | Achtergrond |
|---|---|---|
| Concept | `#475569` | `#F1F5F9` |
| Verzonden | `#1D4ED8` | `#EFF6FF` |
| Bekeken | `#B45309` | `#FFFBEB` |
| Getekend / Geaccepteerd | `#15803D` | `#F0FDF4` |
| Ingetrokken / Afgewezen / Verlopen | `#B91C1C` | `#FEF2F2` |

- De tekst in de badge begint met een hoofdletter ("Verzonden").
- Gebruik badges alleen voor status, niet als decoratie of label.

---

## 10. Bevestigingsvenster

Voor elke actie die je niet ongedaan kunt maken (verwijderen, intrekken).

- Wit venster, maximaal 440px breed, radius 5px, padding 24px, rand.
  Achtergrond erachter: `rgba(0,0,0,.4)`. Hier mag een schaduw
  (`0 4px 12px rgba(0,0,0,.06)`).
- **Opbouw:** titel als vraag ("Opdrachtbevestiging intrekken?"), één zin over
  het gevolg ("De opdrachtgever kan daarna niet meer tekenen."), knoppen rechts
  onderaan: "Annuleren" (`.btn-secondary`) en de actie (`.btn-danger`, met
  dezelfde tekst als de knop die het venster opende).
- Sluiten met Esc of een klik naast het venster.

---

## 11. Iconen

- Phosphor Icons, regular-variant (`ph ph-...`), in `currentColor`.
- Maten: 18px in knoppen en navigatie, 16px in tekst en tabellen, 32px bij een
  lege lijst.
- Een icoon staat altijd naast tekst, behalve bij een icoonknop met
  `aria-label` en een tooltip (`title`).

---

## 12. Tekst en notatie

- Nederlands, je-vorm, kort en zakelijk. Zie `tone-of-voice.md`.
- Bedragen: `€ 1.234,56` (spatie na het euroteken, twee decimalen).
- Datums: `1 december 2026` in lopende tekst, `01-12-2026` in tabellen.
  Maandnamen met een kleine letter.
- Tijd: `14:30`.
- Btw: "excl. btw" / "incl. btw", in kleine letters.

---

## 13. Niet doen

- Schaduwen op knoppen, velden of panelen.
- Onderstreepte links, ook niet bij hover.
- Knoppen die bij hover verschuiven of groeien.
- Meer dan één primaire knop op een scherm.
- Teksten groter dan 24px of gewicht boven 600.
- Hoofdletters in labels, tabelkoppen of knoppen.
- Gradients, emoji's of decoratieve illustraties in de app.
- Nieuwe kleuren buiten sectie 2, 7 en 9.
