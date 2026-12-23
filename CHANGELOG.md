# Versions-Historie

- 2.0.1 @ 23.12.2026 15:23
  - Änderung: Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_ im neuen Panel „Protokollierung und Debug“ statt im Experten-Bereich
  - interne Änderungen
    - Übersetzungsdateien: eindeutige Gliederungs-Marker (gültiges JSON)
  - update submodule CommonStubs
    - Panel „Protokollierung und Debug“ mit Modul-Informationen/Ressourcenverbrauch, verdeckte Felder mit _einblenden_, Zuordnung des WebHooks prüfbar, Datenfluss-Helfer, Listen im Formular (Referenzen, Ressourcenverbrauch) 5 bis 20 Zeilen hoch

- 2.0 @ 19.12.2026 14:17
  - Änderung: Umstellung auf die Basisklasse `IPSModuleStrict`
    - die Statusvariablen sind schreibgeschützt, `SetValue()` aus eigenen Skripten ist nicht mehr möglich
  - Änderung: Mindestversion Symcon 8.2
  - interne Änderungen
  - update submodule CommonStubs
    - Unterstützung von `IPSModuleStrict`

- 1.29 @ 18.12.2026 15:00
  - Neu: optional Darstellungen statt Variablenprofilen (ab Symcon 9.0; Voreinstellung bei neuen Instanzen); Speichergrößen abgestuft (B/KB/MB/GB/TB), Zeitangaben als Dauer; bei Darstellungen werden keine Variablenprofile mehr angelegt, nicht mehr benutzte lassen sich im Experten-Bereich löschen
  - Änderung: Konfigurationsformular: Modul-Informationen und Ressourcenverbrauch im Experten-Bereich, Version in der Kopfzeile
  - Änderung: Variablenprofile werden erst beim Übernehmen der Konfiguration angelegt
  - Änderung: Mindestversion Symcon 8.0
  - Fix: Dokumentation (Standardwert des Aktualisierungsintervalls, HDD-Temperatur, Variablenprofile)
  - Änderung: Voreinstellung „Darstellungen statt Variablenprofilen“ jetzt über `Migrate()`: bestehende Instanzen behalten beim Update verlässlich die Variablenprofile, neue Instanzen erhalten Darstellungen
  - update submodule CommonStubs
    - Darstellungen statt Variablenprofilen
    - Formular: Modul-Informationen als Dialog und auch im Debug
    - Darstellungen: negative Werte in roter Schrift, Wertanzeige mit Abstufung der Einheit bzw. als Dauer
    - Prüfung von Werten gegen die Profil-Definition auch ohne angelegtes Variablenprofil
    - ApiCallCollect(): wechselnde Zahlen im Fehlertext von curl vereinheitlicht
    - Darstellungen: bei Einheit dBm keine rote Schrift für negative Werte
    - Darstellungen: Hilfsfunktion für eine Datenrate mit Abstufung der Einheit
    - bestehende Instanzen behalten beim Update die Variablenprofile (über `Migrate()`)

- 1.28.1 @ 07.12.2026 12:30
  - update submodule CommonStubs
    - MaskSecrets(), optional unmaskierte Ausgabe im Panel „Information“
    - GetOAuthState(), CheckOAuthState(), ClearOAuthState(), UnregisterOAuth()
    - Fix UnregisterHook()

- 1.28 @ 30.11.2026 12:59
  - Fix: Update-Timer wird beim Systemstart nur noch bei aktiver Instanz gestartet (nicht bei deaktivierter Instanz oder ungültiger Konfiguration)
  - Fix: Betriebssystem-Version (Docker) ohne PRETTY_NAME/NAME in /etc/os-release führte zu einem Fehler
  - Fix: Speicherbedarf (resident) des Symcon-Prozesses auf der SymBox ggf. falsch berechnet
  - Fix: Auswertung der ps-Ausgabe (Symcon-Prozess) robuster
  - Fix: Berechnung der CPU-Auslastung abgesichert (Division durch 0)
  - Fix: Fehler beim Auslesen der Temperatur einer Festplatte verhindert nicht mehr die Abfrage der übrigen
  - Fix: Partitionen: nicht gefundenes Device setzte die Werte stillschweigend auf 0; jetzt Debug-Meldung, Werte bleiben unverändert
  - Änderung: Partitionen: `df` wird nur noch einmal aufgerufen, mit festen 1K-Blöcken und POSIX-Format (`df -kP`)
  - Änderung: Versions-Historie aus README.md in CHANGELOG.md verschoben
  - interne Änderungen
    - GitHub-Action (Style-Check) entfernt
  - update submodule CommonStubs
    - GetArrayElem() korrigiert
    - GitHub-Action und Submodul .style entfernt

- 1.27 @ 09.05.2026 11:36
  - Fix: Änderung von deprecated php code
  - update submodule CommonStubs

- 1.26 @ 29.03.2026 14:57
  - Fix: Anpassung für IPS 9
  - update submodule CommonStubs

- 1.25 @ 08.04.2025 10:33
  - Änderung: Möglichkeit, das Auslesen von Festplatten-Temperaturen zu deaktivieren
    Grund dafür ist die Tatsache, das das dafür verwendete Hilfsprogramm "hddtemp" in neuen Linux-Versionen nicht mehr unterstützt wird

- 1.24 @ 02.01.2025 14:28
  - interne Änderung
  - update submodule CommonStubs

- 1.23 @ 24.02.2024 14:17
  - Fix: Korrekturen für Docker
    - Information zum Symcon-Prozess
	- Auswertung der Betriebssystem-Version
  - update submodule CommonStubs

- 1.22 @ 06.02.2024 09:46
  - Verbesserung: Angleichung interner Bibliotheken anlässlich IPS 7
  - update submodule CommonStubs

- 1.21 @ 03.11.2023 11:06
  - Fix: Information zum Symcon-Prozess für Symbox adaptiert
  - update submodule CommonStubs

- 1.20 @ 03.10.2023 14:36
  - Neu: Ermittlung von Speicherbedarf und Laufzeit (aktuell und für 31 Tage) und Anzeige im Panel "Information"
  - update submodule CommonStubs

- 1.19 @ 30.08.2023 11:00
  - Neu: Informationen zum Symcon-Prozess (Laufzeit, Memory- und CPU-Nutzung)
  - Fix: Korrektur der Berechnung der lesbaren Darstellung der Uptime
  - update submodule CommonStubs

- 1.18 @ 04.07.2023 14:36
  - Vorbereitung auf IPS 7 / PHP 8.2
  - update submodule CommonStubs
    - Absicherung bei Zugriff auf Objekte und Inhalte

- 1.17.1 @ 01.01.2023 15:13
  - Fix: es wurde versucht, die Bezeichnung des Variablenprofils zu übersetzen

- 1.17 @ 16.12.2022 10:40
  - Neu: Angabe der Einheit (GB/MB) der Partitionsgrößen
  - update submodule CommonStubs

- 1.16.1 @ 07.10.2022 13:59
  - update submodule CommonStubs
    Fix: Update-Prüfung wieder funktionsfähig

- 1.16 @ 05.07.2022 15:44
  - Verbesserung: IPS-Status wird nur noch gesetzt, wenn er sich ändert

- 1.15 @ 22.06.2022 09:57
  - Fix: der Update-Timer wurde initial nicht mehr gesetzt
  - Fix: Angabe der Kompatibilität auf 6.2 korrigiert
  - update submodule CommonStubs
    Fix: Ausgabe des nächsten Timer-Zeitpunkts
  - interne Funktionen sind nun private und ggfs nur noch via IPS_RequestAction() erreichbar
  - Fix: Angabe der Kompatibilität auf 6.2 korrigiert

- 1.14.1 @ 17.05.2022 15:38
  - update submodule CommonStubs
    Fix: Absicherung gegen fehlende Objekte

- 1.14 @ 06.05.2022 15:19
  - IPS-Version ist nun minimal 6.0
  - Anzeige der Modul/Bibliotheks-Informationen, Referenzen und Timer
  - Implememtierung einer Update-Logik
  - Überlagerung von Translate und Aufteilung von locale.json in 3 translation.json (Modul, libs und CommonStubs)
  - diverse interne Änderungen

- 1.13 @ 21.10.2021 16:35
  - es gibt nun auch "Raspberry Pi (Docker)"

- 1.12 @ 16.07.2021 14:47
  - Anpassungen an IPS 6.0
    - "Docker" heisst nun "Ubuntu (Docker)"

- 1.11 @ 15.07.2021 10:15
  - PHP_CS_FIXER_IGNORE_ENV=1 in github/workflows/style.yml eingefügt
  - Ermittlung von "CPU-Name" verbessert
  - Schalter "Instanz ist deaktiviert" umbenannt in "Instanz deaktivieren"
  - Ausgabe der unterstützten Betriebssysteme

- 1.10 @ 30.08.2020 12:40
  - LICENSE.md hinzugefügt
  - lokale Funktionen aus common.php in locale.php verlagert
  - Traits des Moduls haben nun Postfix "Lib"
  - GetConfigurationForm() überarbeitet
  - define's durch statische Klassen-Variablen ersetzt
  - Fix: fehlerhafte Variablenbezeichnung verwendet bei 2. Partition
  - Fix für Raspberry: Erkennung CPU-Modell und akt. CPU-Frequenz korrigiert
  - Temperaturüberwachung der Festplatten nur durchführen, wenn Festplatten eingetragen sind; damit ist das Programm "hddtemp" in dem Fall auch keine Voraussetzung mehr.
  - Ergänzung um die Platformen "SymBox" und "Docker"
  - Anzahl der Festplatten und Partitionen von 2 auf 4 erhöht
  - optionale Information zu dem Auslagerungsbereich (SwapTotal, SwapFree) hinzugefügt

- 1.9 @ 30.12.2019 10:56
  - Anpassungen an IPS 5.3
    - Formular-Elemente: 'label' in 'caption' geändert

- 1.8 @ 10.10.2019 17:27
  - Anpassungen an IPS 5.2
    - IPS_SetVariableProfileValues(), IPS_SetVariableProfileDigits() nur bei INTEGER, FLOAT
    - Dokumentation-URL in module.json
  - Umstellung auf strict_types=1
  - Umstellung von StyleCI auf php-cs-fixer

- 1.7 @ 09.08.2019 14:32
  - Schreibfehler korrigiert

- 1.6 @ 06.05.2019 16:03
  - Prüfung der Systemvoraussetzungen im Konfigurationsdialog
  - Konfigurationsdialog ist reduziert, wenn Systemvoraussetzungen fehlen

- 1.5 @ 29.03.2019 16:19
  - SetValue() abgesichert

- 1.4 @ 21.03.2019 17:04
  - Anpassungen IPS 5, Abspaltung von Branch _ips_4.4_
  - Schalter, um ein Modul (temporär) zu deaktivieren
  - Konfigurations-Element IntervalBox -> NumberSpinner

- 1.3 @ 21.12.2018 13:10
  - Standard-Konstanten verwenden

- 1.2 @ 19.08.2018 12:01
  - define's der Variablentypen
  - Schaltfläche mit Link zu README.md im Konfigurationsdialog

- 1.1 @ 15.08.2018 16:03
  - CPU-Temperatur/Ubuntu: da die Ermittlung der Temperatur aus _/sys/class/thermal/thermal_zone_ Hardware-abhängig ist, wird nun die höchste der dort ausgelesenen Temperaturen verwendet.<br>
  Das ist zwar nicht unbedingt "die" CPU-Temperatur, aber besser etwas zu hoch angegeben als zu niedirg.

- 1.0 @ 14.08.2018 17:21
  - Initiale Version
