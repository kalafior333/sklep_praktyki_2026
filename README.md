# eSKLEP 360
### **Autorzy projektu:** *kalafior333* i *tokipoki*
### **Spis treści**




| Rozdział | Temat | Opis |
| :--- | :--- | :--- |
| **01** | [Wstęp](#wstęp) | Cel projektu i założenia |
| **02** | [Architektura](#architektura) | Schemat działania systemu |
| **03** | [Implementacja funkcji](#implementacja) | Własne funkcje, struktura katalogów |
| **04** | [Skrypt konfiguracyjny](#skrypt-konfiguracyjny) | Skrypt pozwalający na łatwą konfigurację |
| **05** | [Wdrożenie](#wdrożenie) | Jak wdrożyć projekt? |
| **06** | [Podsumowanie](#podsumowanie) |Podsumowanie i propozycje rozwoju |



## Wstęp
Projekt wykonany w ramach praktyk zawodowych w szkole średniej. Celem projektu jest poznanie technologii występujących na egzminie INF03. 
> Co obejmuje projekt?

Stworzyliśmy system do obsługi sklepu np. spożywczego składający się z trzech głównych segmentów:
- eKasa -> Kasa samoobsługowa, w której możemy wybierać produkt z listy i wprowadzić jego ilość
- eMagazyn -> Podgląd stanu magazynu, wprowadzanie dostaw
- eAplikacja -> Aplikacja dla klientów sklepu z promocjami i prezentacją oferty sklepu

Postanowiliśmy wybrać języki i technologie, które występują na egzaminie:
- Struktura i wygląd strony:  <img src="https://img.shields.io/badge/html5-%23E34F26.svg?style=for-the-badge&logo=html5&logoColor=white" align="absmiddle" /> <img src="https://img.shields.io/badge/css-%23663399.svg?style=for-the-badge&logo=css&logoColor=white" align="absmiddle" />

- Działanie strony po stronie klienta: <img src="https://img.shields.io/badge/javascript-%23323330.svg?style=for-the-badge&logo=javascript&logoColor=%23F7DF1E" align="absmiddle" />

- Skrypty po stronie serwera, backend: <img src="https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white" align="absmiddle" />

- Baza danych: <img src="https://img.shields.io/badge/mysql-%234479A1.svg?style=for-the-badge&logo=mysql&logoColor=white" align="absmiddle" />


Struktura plików i katalogów:

```text
eSKLEP360/
├── baza/
│   ├── create.sql
│   └── insert.sql
├── ikony/
├── produkty/
├── zdjęcia/
├── uslugi/
│   ├── auth_csrf.php
│   ├── db.php
│   ├── dostawa.php
│   ├── dostepnosc.php
│   ├── kategorie.php
│   ├── kup.php
│   ├── lista.php
│   ├── magazyn.php
│   ├── produkty.php
│   └── wyloguj.php
├── mobilka/
│   ├── aktywuj_kupon.php
│   ├── auth_csrf.php
│   ├── db.php
│   ├── index.php
│   ├── klient.php
│   ├── kod.php
│   ├── kupony.php
│   └── login.php
├── kasa-index.html
├── kasa.css
├── kasa.php
├── kasa2.css
├── kasa.js
├── podusmowanie.php
├── aplikacja.php
├── magazyn-logowanie.php
├── magazyn.js
├── panel.php
├── python/
│   └──pliki skryptu python
└── README.md
```
## Architektura 
System posiada wspólną bazę danych. Wyznaczmy dwie główne odnogi:
- Klient sklepu - aplikacja mobilna
- Właściciel/Pracownik sklepu - kasa samoobsługowa + panel magazynu

Niektóre funkcje realizowane są przez formularz i obsługę PHP, a niektóre odczytywane js przez funckję `fetch()`. Pliki PHP są odpowiednio zabezpieczone wykorzystując mechaniki CORS i generowanie tokenu bezpieczeństwa.

## Implementacja funkcji

Omówmy teraz zadania poszczególnych plików

### Część 1 - pliki magazynu

`magazyn-logowanie.php` -> strona z logowaniem dla pracownika

`panel.php` -> strona magazynu - dashboard

`magazyn.js` -> skrypt js obsługujący funkcje magazynu np. wyświetlanie produktów

### Część 2 - pliki kasy samoobsługowej

`kasa-index.html` -> strona startowa kasy samoobsługowej

`kasa.css` -> style do strony startowej

`kasa.php` -> główny trzon funkcjonowania kasy

`kasa.js` -> skrypt js obsługujący funkcje kasy np. wprowadzanie ilości produktów

`kasa2.css` -> style do kasy samoobsługowej

`aplikacja.php` -> podstrona, gdzie użytkownik wprowadza kod klienta z aplikacji

`podsumowanie.php` -> końcowy punkt kasy, wyświetla podsumowanie zamówienia np. kwotę końcową

### Część 3 - aplikacja mobilna

`aktywuj_kupon.php` -> aktywowanie kuponu

`auth_csrf.php.php` -> obsługa tokenu bezpieczeństwa

`db.php` -> połączenie z bazą danych

`index.php` -> strona startowa aplikacji

`klient.php` -> widok główny aplikacji bo zalogowaniu

`kod.php` -> widok kodu klienta

`kupony.php` -> generowanie listy kuponów dla js

`login.php` -> strona rejestracji i logowania

### Część 4 - usługi php

`auth_csrf.php.php` -> obsługa tokenu bezpieczeństwa

`db.php` -> połączenie z bazą danych

`dostawa.php` -> ubsłużenie wprowadzenia dostawy

`dostępnosc.php` -> sprawdzenie czy produkt jest w magazynie

`kategorie.php` -> generowanie listy kategorii

`kup.php` -> podsumowanie zamówienia, obliczenie ceny, rozliczenie kuponów

`lista.php` -> generowanie listy produktów w danej kategorii dla wprowadzenia dostawy

`magazyn.php` -> generowanie listy produktów w magazynie

`produkty.php` -> generowanie listy produktów w danej kategorii dla widoku w kasie

`wyloguj.php` -> wylogowanie pracownika z magazynu

## Skrypt konfiguracyjny

Dla łatwiejszego zarządzania sklepem stworzyliśmy skrypt w Pythonie, który ułatwia dodawanie: kuponów, produktów, kategorii itp.
Jest to narzędzie terminalowe.

Szczegóły instalacji Pythona w następnym rozdziale o wdrożeniu


## Wdrożenie

Postaraliśmy się, aby wdrożenie aplikacji było jak najłatwiejsze

#### Hosting
Nasz hosting musi wspierać obsługę języka PHP. Musimy też mieć bazę MySQL. 
Zalecamy pliki z katalogu `mobilka` umieścić na osobnej domenie dla klientów, a reszta to będzie domena dla obsługi sklepu

Plików z katalogu `python`nie wrzucamy na hosting

### Konfguracja bazy i zdjęć

- uzupełniamy pliki `db.php` adresem do naszej bazy danych
- zdjęcia produktów umieszczamy odpowiednio w katalogach `produkty`
- ikony kategorii umieszczamy w katalogu `ikony`
- tworzymy tabele za pomocą kodu z `create.sql`

### Użycie skryptu python

Na początku musimy zainstalować pythona u siebie na komputerze

```powershell
winget install -e --id Python.Python.3.13
```

Potem potrzebne biblioteki

```powershell
python -m pip install mysql-connector-python
```
```powershell
python -m pip install bcrypt
```
Konfigurujemy bazę w pliku `db.py`
Uruchamiamy program `main.py` będąc w dobrym katalogu (klikamy prawym otwórz w terminalu)

```powershell
python main.py
```
Wszystkie nowe kwerendy znajdują się w pliku kwerendy.sql

UWAGA!! Ścieżki do ikon muszą zaczynać się od `./ikony/` a do produktów `./produkty/`

Należy je wykonać w termianlu MySQL na serwerze z bazą



## Podsumowanie

Oczywiście nie jest to system gotowy do wdrożenia w realnym sklepie. Brakuje tu obsługi kasy fiskalnej, skanera kodów kreskowych czy obsługi bezpiecznej płatności. Jest to tylko prezentacja "symulatora" takiego rozwiązania.

Mogliśmy poznać jednak różne technologie związane z egzaminem INF 03. 

Możliwe poprawki i nowe funkcje:
- dodanie interfejsu do skryptów python
- nowe funkcje w magazynie np. statystyki
- edycja nazwy sklepu + tłumaczenie na angielski
- itp.

KONIEC


