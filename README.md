# Hundegebiss-Zahnformel von Hello Hund

Die Hundegebiss-Zahnformel ist eine offene, einbettbare Quellenkarte zum typischen vollständigen Gebiss des Hundes. Sie zeigt Zahnzahl, Zahnarten, Kieferverteilung und Reißzahnpaar in einer kompakten Darstellung.

[Zahnformel, Zahnwechsel, Warnzeichen und veterinärmedizinische Quellen bei Hello Hund](https://hello-hund.de/zahnpflege-beim-hund/?utm_source=github&utm_medium=software_documentation&utm_campaign=hundegebiss_zahnformel)

## Was die Quellenkarte zeigt

- typisches vollständiges Erwachsenengebiss mit 42 Zähnen;
- 20 Zähne im Oberkiefer und 22 im Unterkiefer;
- Milchgebiss mit 28 Zähnen;
- 12 Schneidezähne, 4 Fangzähne, 16 Prämolaren und 10 Molaren;
- Reißzahnpaar aus viertem oberen Prämolar und erstem unteren Molar.

## Wichtige Grenze

Die Zahlen beschreiben das typische vollständige Gebiss. Ein einzelner Hund kann fehlende, nicht durchgebrochene, doppelte, abgebrochene oder bereits entfernte Zähne haben. Die Karte diagnostiziert keine Zahn- oder Kiefererkrankung und ersetzt keine tierärztliche Untersuchung.

Mundgeruch, gerötetes oder blutendes Zahnfleisch, Schmerzen, ein veränderter Biss, ein abgebrochener Zahn oder eine Schwellung gehören tierärztlich beurteilt.

## Einbettung

Der vollständige Code liegt in [`embed-code.html`](embed-code.html). Die Kurzfassung:

```html
<iframe
  class="hello-hund-dentition-widget"
  src="https://contentkueche.github.io/hello-hund-hundegebiss-zahnformel/widget.html"
  title="Hundegebiss in Zahlen von Hello Hund"
  width="100%"
  height="760"
  loading="lazy"
  sandbox="allow-scripts allow-same-origin">
</iframe>
```

Für eine automatisch angepasste Höhe sollte der vollständige Code verwendet werden. Er akzeptiert Größenmeldungen ausschließlich vom Ursprung `https://contentkueche.github.io` und vom eingebetteten Frame. Die identische redaktionelle Fassung steht außerdem unter `https://hello-hund.de/hundegebiss-zahnformel-widget/` bereit.

## WordPress-Plugin

Version `1.0.0` stellt die Zahnformel zusätzlich als dynamischen Gutenberg-Block und Shortcode bereit. Das Plugin arbeitet vollständig lokal, setzt keine Cookies, lädt keine externen Dateien und erfasst keine Daten. Der optionale Hello-Hund-Quellenlink ist standardmäßig deaktiviert und erscheint nur nach einer bewussten Publisher-Auswahl.

- [WordPress-Plugin 1.0.0 herunterladen](https://github.com/contentkueche/hello-hund-hundegebiss-zahnformel/releases/download/v1.0.0/hundegebiss-zahnformel-1.0.0.zip)
- Quellcode: [`wordpress-plugin/hundegebiss-zahnformel`](wordpress-plugin/hundegebiss-zahnformel)
- Block: „Hundegebiss-Zahnformel“
- Shortcode: `[hello_hund_hundegebiss]`
- Optionaler Quellenlink: `[hello_hund_hundegebiss quellenlink="ja"]`
- Mindestversionen: WordPress 6.5, PHP 7.4
- Getestet mit WordPress 7.0.2; offizieller Plugin Check ohne Fehler
- Paket-SHA-256: `4e4f34f95942c548bbb10226081e9f96185fb6205eb0621c20c2251931d8e35a`

Der Plugin-Quellcode steht unter GPL-2.0-or-later. Einbettungscode und übrige Repository-Dokumentation bleiben unter der MIT-Lizenz.

## Quellenstand

Die redaktionelle Zusammenstellung wurde im Juli 2026 anhand folgender veterinärmedizinischer Quellen geprüft:

- [Vetmeduni Wien: Zahngesundheit von Anfang an](https://www.vetmeduni.ac.at/universitaet/infoservice/news/news-detail/zahngesundheit-von-anfang-an)
- [MSD Veterinary Manual: Dentition of a dog](https://www.msdvetmanual.com/multimedia/image/dentition-dog)
- [MSD Veterinary Manual: Dental Development of Dogs](https://www.msdvetmanual.com/dog-owners/digestive-disorders-of-dogs/dental-development-of-dogs)
- [WSAVA Global Dental Guidelines](https://wsava.org/global-guidelines/dental-guidelines/)
- [AVMA: Pet Dental Care](https://ebusiness.avma.org/files/productdownloads/petdentalcare_brochure.pdf)

## Datenschutz

Die GitHub-Pages-Fassung der Quellenkarte:

- setzt keine Cookies;
- lädt keine Werbung, Analyse- oder Drittanbieter-Skripte;
- enthält kein Formular und fragt keine personenbezogenen oder tiermedizinischen Angaben ab;
- sendet ausschließlich ihre benötigte Darstellungshöhe an die einbettende Seite;
- ruft beim Öffnen keine Hello-Hund-Seite ab; erst ein bewusster Klick auf den Quellenlink führt zur vollständigen Einordnung.

Weitere Einzelheiten stehen in [`PRIVACY.md`](PRIVACY.md).

## Zitierhinweis

> Hello Hund Redaktion (2026): Hundegebiss-Zahnformel, Version 1.0.0. Quellenstand Juli 2026. https://hello-hund.de/zahnpflege-beim-hund/

Maschinenlesbare Angaben stehen in [`CITATION.cff`](CITATION.cff) und [`codemeta.json`](codemeta.json).

## Lizenz

Einbettungscode und Dokumentation stehen unter der MIT-Lizenz. Der WordPress-Plugin-Quellcode steht unter GPL-2.0-or-later. Die verlinkten Fachquellen behalten ihre eigenen rechtlichen Bedingungen.
