# Historical Calendar Generator

**A PHP application for generating printable monthly calendars using the Julian calendar, the Gregorian calendar and selected historical calendar reforms.**

The application generates a complete twelve-month calendar for a selected year, including the dates omitted during historical calendar changes. It also models Sweden's unusual calendar between 1700 and 1712, including 30 February 1712.

## Features

- Years from **AD 1 to AD 32767**.
- Julian and Gregorian calendar calculations.
- Eight selected historical civil-calendar systems, each with its own transition date.
- Correct weekday continuity across the omitted dates of the supported reforms.
- Special handling of the Swedish calendar in 1700–1712.
- Printable A4 portrait layout, arranged in three columns.
- No database or third-party PHP library required.

## Requirements

- PHP **8.0 or later**.
- PHP's `calendar` extension (`ext-calendar`) enabled.
- A web server capable of running PHP, such as Apache, Nginx or the PHP built-in development server.

The application has been written for PHP 8.0+ syntax. It should also run on later PHP 8.x releases, but compatibility should be tested on the target server before deployment.

## Installation

1. Download or clone this repository.
2. Copy the `historical-calendar-generator` directory into the document root of your PHP-enabled web server.
3. Check that PHP 8.0 or later and the `calendar` extension are enabled.
4. Open the directory's `index.php` in a browser.

For a quick local test, open a terminal in the project directory and run:

```bash
php -S localhost:8000
```

Then visit <http://localhost:8000>.

No database, Composer installation or configuration file is needed.

## Supported calendar systems

The country and territory choices below model selected **civil-calendar** changeovers. They are not intended to describe every local, religious or administrative calendar practice within those places.

| Selection | Calendar model | Changeover / special dates |
|---|---|---|
| Catholic European territories | Julian, then Gregorian | 4 October 1582 was followed by 15 October 1582. This represents territories adopting the initial Gregorian reform in 1582, not every Catholic country or territory. |
| Great Britain and its American colonies | Julian, then Gregorian | 2 September 1752 was followed by 14 September 1752. The selection refers to British rule and the colonies at the time, not to the later United States as an independent country. |
| Russia | Julian, then Gregorian | For civil purposes, 31 January 1918 was followed by 14 February 1918. The Russian Orthodox Church did not make the same change to its liturgical calendar at that time. |
| Greece | Julian, then Gregorian | For civil purposes, 15 February 1923 was followed by 1 March 1923. This does not model the later ecclesiastical calendar reform. |
| Sweden | Julian, Swedish transitional calendar, Julian, then Gregorian | Special calendar rules in 1700–1712; 17 February 1753 was followed by 1 March 1753. See the dedicated section below. |
| Bulgaria | Julian, then Gregorian | 31 March 1916 was followed by 14 April 1916 for civil purposes. The church calendar followed a different history. |
| Romania | Julian, then Gregorian | 31 March 1919 was followed by 14 April 1919 for the modelled civil changeover. Regional and ecclesiastical histories can differ. |
| Serbia | Julian, then Gregorian | 31 December 1918 was followed by 14 January 1919. This selection models Serbia's changeover; it does not represent every territory later incorporated into Yugoslavia. |
| Always Gregorian | Proleptic Gregorian | Gregorian leap-year rules are applied to every supported year, including dates before the historical introduction of the calendar. |
| Always Julian | Proleptic Julian | Julian leap-year rules are applied to every supported year. |

## Sweden: the exceptional calendar

Sweden did not move directly from the Julian to the Gregorian calendar in 1753. Its intermediate experiment is represented as follows:

- **1700:** Sweden omitted 29 February. Therefore February 1700 has 28 days in this application.
- **1 March 1700 to 29 February 1712:** Swedish dates ran one day ahead of Julian dates. The application maps these dates to the corresponding preceding Julian day when calculating weekdays.
- **1712:** Sweden returned to the Julian calendar by inserting **30 February 1712**. The application recognises this as a valid date and calculates its weekday between 29 February and 1 March.
- **1 March 1712 to 17 February 1753:** the Julian calendar was used again.
- **1753:** 17 February was followed by 1 March, and the Gregorian calendar was adopted.

The program models the civil date sequence and weekdays. It does not attempt to reproduce every historical detail of Swedish almanacs, feast days or Easter calculations.

## Known limitations and historical scope

1. **Selected territories, not a complete world history.** The application includes only the systems listed above. Many other countries and regions adopted the Gregorian calendar on different dates.
2. **Civil calendars.** The country-specific options generally model civil use. Religious calendars, local customs, dual dating and the date of adoption by individual churches may differ.
3. **Catholic Europe is a shorthand.** The 1582 option represents the initial Gregorian reform in territories that adopted it then. Adoption was not simultaneous across all Catholic countries.
4. **Great Britain and the colonies.** The 1752 option represents Great Britain and its American colonies under British rule. It does not attempt to model every legal convention concerning the start of the year in older British records.
5. **Serbia is not all of historical Yugoslavia.** The 1919 option models the Serbian changeover. Other territories later associated with Yugoslavia had different administrative histories and, in some cases, had already adopted the Gregorian calendar.
6. **Romania and regional differences.** The 1919 option is a simplified national civil model. Transylvania and other regions had different prior administrative histories; church calendars are outside the scope of this tool.
7. **Russia.** The 1918 changeover represents the official civil reform. It does not imply that all institutions or religious communities immediately adopted the Gregorian calendar.
8. **Proleptic calendars.** “Always Gregorian” and “Always Julian” apply their respective rules backwards and forwards throughout the supported range. They are mathematical calendar models, not claims about historical usage.
9. **Year numbering.** The application uses AD/CE year numbering and does not provide a year zero or BC/BCE dates.
10. **Historical research.** The dates included here are a deliberately limited model. Users researching a particular historical document should verify the local calendar, legal year convention and dating practice relevant to that document.

## Running the smoke tests

From the project directory, run:

```bash
php tests/smoke.php
```

The tests check year-input validation, the Swedish special dates and weekday continuity across the supported calendar reforms.

## Project structure

```text
historical-calendar-generator/
├── index.php
├── README.md
├── LICENSE
├── .gitignore
├── src/
│   └── Calendar.php
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── print.css
│   └── js/
│       └── calendar.js
└── tests/
    └── smoke.php
```

## License

This project is distributed under the **GNU General Public License, version 2 or (at your option) any later version**. See [`LICENSE`](LICENSE).

## Historical references

These references provide background for the transition dates and, in particular, the Swedish calendar. The application intentionally implements only the limited models described above.

- US Social Security Administration, *Gregorian/Julian Calendar* — country-by-country calendar adoption information: <https://secure.ssa.gov/apps10/poms.nsf/lnx/0200307180>
- Claus Tøndering, *The Gregorian Calendar* — explanation of the Swedish calendar experiment: <https://www.tondering.dk/claus/cal/gregorian.php>
- Claus Tøndering, *30 February* — evidence and explanation of 30 February 1712: <https://tondering.dk/article/en/calendar/60-30feb.php>
- Calendrical library documentation, *Sweden* — a concise technical description of the Swedish calendar's component transitions: <https://calendrical.hexdocs.pm/2.5.0/Calendrical.Reform.Sweden.html>
- Lex.dk, *Svensk kalender i 1700-tallet* — historical overview by Jürgen Beyer: <https://lex.dk/svensk_kalender_i_1700-tallet>
