# Design-richtlijnen Opdrachtbevestiging.nl

## Basis
- Gebruik ALTIJD Flux-componenten. Geen eigen CSS, geen losse Tailwind-styling
  voor dingen die Flux al heeft (knoppen, inputs, modals, badges, tabellen).
- Oude CSS uit /resources/css/legacy niet uitbreiden; bij aanpassen van een
  pagina die pagina meteen omzetten naar Flux.
- Accentkleur: [kies er één, bijv. blue]. Basiskleur: zinc. Dark mode ondersteunen.

## Layout
- App-pagina's gebruiken de sidebar-layout uit de starter kit.
- Elke pagina begint met: flux:heading size="xl" + flux:subheading (1 zin uitleg),
  rechts daarvan maximaal één primaire actie.
- Maximaal één variant="primary" knop per scherm. Overige acties: standaard of ghost.
  Verwijderen: variant="danger", altijd met bevestigingsmodal.

## Statussen opdrachtbevestiging (altijd flux:badge, altijd deze kleuren)
- Concept → zinc
- Verzonden → blue
- Bekeken → amber
- Ondertekend → green
- Verlopen / Geweigerd → red

## Formulieren
- Altijd flux:field met label; foutmeldingen via flux:error.
- Lange formulieren opdelen in secties met een kopje, niet alles op één scherm.

## Lijsten
- Overzichten (opdrachten, klanten) als tabel met zoeken bovenaan.
- Lege lijst: korte uitleg + knop om de eerste aan te maken. Nooit een leeg scherm.

## Tekst en notatie
- Nederlands, je-vorm, kort en zakelijk. Knoppen beginnen met een werkwoord
  ("Opdracht versturen", niet "Versturen van opdracht").
- Bedragen: € 1.234,56 · Datums: 1 december 2026 of 01-12-2026.
