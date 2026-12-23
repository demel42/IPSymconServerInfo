# IPSymconServerInfo

[![IPS-Version](https://img.shields.io/badge/Symcon_Version-8.2+-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
![Code](https://img.shields.io/badge/Code-PHP-blue.svg)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg)](https://creativecommons.org/licenses/by-nc-sa/4.0/)

## Dokumentation

**Inhaltsverzeichnis**

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Installation](#3-installation)
4. [Funktionsreferenz](#4-funktionsreferenz)
5. [Konfiguration](#5-konfiguration)
6. [Anhang](#6-anhang)
7. [Versions-Historie](#7-versions-historie)

## 1. Funktionsumfang

Abrufen von Betriebssystem-Informationen.

## 2. Voraussetzungen

 - Symcon ab Version 8.2

Hinweis: Die Statusvariablen werden ausschließlich vom Modul beschrieben; ein `SetValue()` aus eigenen Skripten auf diese Variablen ist nicht möglich (ab Version 2.0).

## 3. Installation

### a. Betriebssystem vorbereiten

#### Raspbian

#### Ubuntu

`sudo apt-get install hddtemp`<br>
`sudo chmod u+s /usr/sbin/hddtemp`

### b. Laden des Moduls

Die Konsole von IP-Symcon öffnen. Im Objektbaum unter Kerninstanzen die Instanz __*Modules*__ durch einen doppelten Mausklick öffnen.

In der _Modules_ Instanz rechts oben auf den Button __*Hinzufügen*__ drücken.

In dem sich öffnenden Fenster folgende URL hinzufügen:

`https://github.com/demel42/IPSymconServerInfo.git`

und mit _OK_ bestätigen.

Anschließend erscheint ein Eintrag für das Modul in der Liste der Instanz _Modules_

### c. Einrichtung in IPS

In IP-Symcon nun _Instanz hinzufügen_ (_CTRL+1_) auswählen unter der Kategorie, unter der man die Instanz hinzufügen will, und Hersteller _(sonstiges)_ und als Gerät _ServerInfo_ auswählen.

## 4. Funktionsreferenz

### zentrale Funktion

## 5. Konfiguration:

### Variablen

| Eigenschaft                  | Typ     | Standardwert | Beschreibung |
| :------------------------    | :------ | :----------- | :----------- |
| Instanz deaktivieren         | boolean | false        | Instanz temporär deaktivieren |
|                              |         |              | |
| Aktualisiere Daten ...       | integer | 0            | Aktualisierungsintervall, Angabe in Minuten |
|                              |         |              | |
| Gerät für Partition ...      | string  | s.u.         | nur Patitionen mit Dateisystem |
| ... Einheit                  | integer | s.u.         | Einheit der Größenangabe (GB/MB) |
| Gerät für Datenträger ...    | string  | s.u.         | nur Datenträger mit S.M.A.R.T |
|                              |         |              | |
| Auslagerungsbereich anzeigen | boolean | true         | Auslagerungsbereich anzeigen |
| CPU-Temperatur anzeigen      | boolean | true         | CPU-Temperatur anzeigen |
| HDD-Temperatur anzeigen      | boolean | true         | Temperatur der Datenträger anzeigen |
| Symcon-Prozess ...           | boolean | true         | Informationen des symcon-Prozesses zusammenstellen |
|                              |         |              | |
| Darstellungen statt Variablenprofilen verwenden | boolean | _[1]_ | ab Symcon 9.0 _[1]_ |

| Betriebssystem | Partition 1     | Datenträger 1 |
| :------------- | :-------------- | :------------ |
| Ubuntu         | /dev/sda1       | /dev/sda      |
| Rasbian        | /dev/root       | nur unterstützt für HDD, keine SD-Karten (/dev/mmcblk0) oder USB-Sticks |

Bei einer Symbos ist _/dev/mmcblk0p2_ = _/mnt/system_ und _/dev/mmcblk0p3_ = _/mnt/data_; Datenträger werden hier nicht unterstützt.

_[1]_: Darstellungen statt Variablenprofilen<br>
Variablen erhalten statt der Variablenprofile eine Darstellung (_Wertanzeige_), ebenso die Variablen mit Standardprofilen (`~UnixTimestamp` als _Datum/Uhrzeit_).
Speichergrößen (Arbeitsspeicher, Auslagerungsbereich, Partitionen, Symcon-Prozess) werden dabei abgestuft angezeigt (B, KB, MB, GB, TB; Faktor 1024), unabhängig von der für eine Partition gewählten Einheit; Zeitangaben in Sekunden (Laufzeit, CPU-Zeit) als Dauer (s, min, h, d).
Bei Darstellungen legt das Modul keine Variablenprofile an; vorhandene bleiben erhalten und lassen sich im Experten-Bereich mit „Nicht mehr benutzte Variablenprofile löschen“ entfernen (nur Profile, die keine Variable mehr verwendet; Verwendung z. B. in Skripten wird nicht geprüft).
Voreinstellung: bei einer neu angelegten Instanz Darstellungen, bei bestehenden Instanzen weiterhin Variablenprofile. Eine eigene Darstellung bzw. ein eigenes Profil an einer Variable hat Vorrang.

Im Panel _Protokollierung und Debug_ stehen die Schaltflächen _Modul-Informationen_ und _Ressourcenverbrauch_.

### Aktionen

| Bezeichnung                | Beschreibung |
| :------------------------- | :----------- |
| Daten aktualisieren        | Daten sofort abrufen |
| Experten-Bereich           | Variablenprofile erneut einrichten bzw. nicht mehr benutzte löschen |

### Variablenprofile

Es werden folgende Variablenprofile angelegt (nur ohne Darstellungen, s. _[1]_):
* Integer<br>
ServerInfo.Duration,
ServerInfo.Frequency

* Float<br>
ServerInfo.GB,
ServerInfo.Load,
ServerInfo.MB,
ServerInfo.Temperature,
ServerInfo.Usage

## 6. Anhang

GUIDs

- Modul: `{20AACCAE-F43C-40C2-BECF-DFCCB70558D0}`
- Instanzen:
  - ServerInfo: `{99B3B506-0808-433A-9745-32CDD63BC307}`

## 7. Versions-Historie

Siehe [CHANGELOG.md](CHANGELOG.md).
