# SHARP SOCIETY BARBER

**System rezerwacji usług barberskich**  
Dokumentacja użytkowa i techniczna · Projekt semestralny · Etap 5

> Jedna aplikacja, trzy role, wspólny terminarz. Od wyboru usługi do zakończenia wizyty.

| Informacja | Wartość |
|---|---|
| Autorzy | Franciszek Cabaj, Aleksander Somla |
| Typ aplikacji | Serwerowa aplikacja internetowa z dynamicznym kalendarzem AJAX |
| Technologie | PHP 8+, MySQL / MariaDB, PDO, HTML5, CSS3, JavaScript |
| Środowisko lokalne | XAMPP, Apache, phpMyAdmin |
| Repozytorium | [GitHub](https://github.com/franciszekc/sharp-society-barber) |
| Język interfejsu | Polski |
| Stan dokumentacji | Na podstawie przekazanego archiwum projektu; wdrożenie i testy integracyjne do potwierdzenia |

## Spis treści

1. [Przeznaczenie systemu](#1-przeznaczenie-systemu)
2. [Role i uprawnienia](#2-role-i-uprawnienia)
3. [Uruchomienie lokalne](#3-uruchomienie-lokalne)
4. [Konta demonstracyjne](#4-konta-demonstracyjne)
5. [Instrukcja klienta](#5-instrukcja-klienta)
6. [Instrukcja pracownika](#6-instrukcja-pracownika)
7. [Instrukcja administratora](#7-instrukcja-administratora)
8. [Struktura projektu](#8-struktura-projektu)
9. [Architektura systemu](#9-architektura-systemu)
10. [Baza danych](#10-baza-danych)
11. [Mechanizm rezerwacji](#11-mechanizm-rezerwacji)
12. [Zabezpieczenia](#12-zabezpieczenia)
13. [Warstwa wizualna](#13-warstwa-wizualna)
14. [Testowanie](#14-testowanie)
15. [Wdrożenie na InfinityFree](#15-wdrożenie-na-infinityfree)
16. [Rozwiązywanie problemów](#16-rozwiazywanie-problemow)
17. [Utrzymanie i ograniczenia](#17-utrzymanie-i-ograniczenia)

---

## 1. Przeznaczenie systemu

Sharp Society Barber zastępuje ręczne umawianie wizyt wspólnym systemem, w którym klient wybiera usługę, barbera i termin, pracownik obsługuje przypisane wizyty, a administrator zarządza ofertą i dostępnością. System uwzględnia czas trwania usługi i zajęte przedziały godzinowe, nie tylko godzinę rozpoczęcia.

Projekt przedstawia pojedynczy salon. Publiczna strona prezentuje markę i ofertę; właściwe operacje rezerwacyjne wymagają zalogowania. Dane kontaktowe na stronie głównej są demonstracyjne — nie skonfigurowano rzeczywistego adresu salonu.

## 2. Role i uprawnienia

Gość nie jest rolą zapisaną w tabeli `users`. To osoba niezalogowana. Rejestracja tworzy konto z rolą `client`.

| Operacja | Gość | Klient | Pracownik | Administrator |
|---|:---:|:---:|:---:|:---:|
| Strona publiczna | Tak | Tak | Tak | Tak |
| Rejestracja / logowanie | Tak | — | — | — |
| Edycja własnego profilu / hasła | — | Tak | Tak | Tak |
| Tworzenie rezerwacji | — | Tak | — | — |
| Przeglądanie wizyt | — | Własne | Przypisane | Wszystkie |
| Anulowanie | — | Własne przyszłe | Przypisane wg statusu | Wg statusu |
| Potwierdzanie i kończenie wizyt | — | — | Przypisane | Tak |
| Zarządzanie ofertą, kontami i grafikiem | — | — | — | Tak |

## 3. Uruchomienie lokalne

### 3.1. Wymagania

- PHP 8.0 lub nowszy (kod używa m.in. typu `array|false`); zalecane PHP 8.2+.
- Rozszerzenia PHP `pdo_mysql` i `mbstring`, obsługa sesji.
- MySQL lub zgodna MariaDB z InnoDB i obsługą ograniczeń CHECK.
- Apache, przeglądarka z włączonym JavaScript i cookies.
- Git jest potrzebny do pracy z repozytorium, ale nie do działania aplikacji.

### 3.2. Pobranie i uruchomienie

W PowerShell:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/franciszekc/sharp-society-barber.git
```

Alternatywnie rozpakuj projekt do `C:\xampp\htdocs\sharp-society-barber`. Nie twórz dodatkowego poziomu katalogów o tej samej nazwie. Uruchom Apache i MySQL w XAMPP Control Panel. Otwórz `http://localhost/phpmyadmin/`.

**UWAGA — import niszczy istniejące dane.** Plik `database/database.sql` wykonuje `DROP DATABASE IF EXISTS sharp_society_barber`, następnie tworzy bazę od nowa. Jeżeli baza już istnieje, najpierw wykonaj eksport SQL w phpMyAdmin. Nie importuj pliku ponownie w celu zwykłego uruchomienia projektu.

W phpMyAdmin wybierz Import i wskaż `database/database.sql`. Po imporcie powinna istnieć baza `sharp_society_barber` z siedmioma tabelami. Sprawdź `config/database.php`:

```php
$host = 'localhost';
$dbname = 'sharp_society_barber';
$username = 'root';
$password = '';
```

Są to ustawienia lokalne dla domyślnego XAMPP; jeżeli Twoje konto MySQL ma inne dane, dostosuj je. Nie stosuj pustego hasła root na publicznym serwerze.

Otwórz [stronę lokalną](http://localhost/sharp-society-barber/public/). Sprawdź rejestrację, logowanie i kalendarz. Do codziennego uruchomienia wystarczy włączyć Apache i MySQL; nie trzeba ponownie importować bazy.

## 4. Konta demonstracyjne

| Rola | E-mail | ID w świeżej bazie |
|---|---|---:|
| Administrator | admin@sharpsociety.pl | 1 |
| Pracownik — Jan | jan@sharpsociety.pl | 2 |
| Pracownik — Michał | michal@sharpsociety.pl | 3 |
| Klient — Piotr | piotr@sharpsociety.pl | 4 |
| Klient — Kamil | kamil@sharpsociety.pl | 5 |

W dostarczonym SQL wszystkie konta mają ten sam przykładowy hash. Nie podano jego hasła jawnego; sprawdzenie popularnego hasła `password` zwróciło `false`. Aby móc zalogować się podczas prezentacji, ustaw własne hasło demonstracyjne **wyłącznie w lokalnej bazie testowej**.

W PowerShell wygeneruj hash:

```powershell
& 'C:\xampp\php\php.exe' -r 'echo password_hash("DemoSSB!2026", PASSWORD_DEFAULT), PHP_EOL;'
```

Jeżeli powłoka zgłosi problem z cudzysłowami, utwórz tymczasowy plik PHP poza `htdocs` zawierający `<?php echo password_hash('DemoSSB!2026', PASSWORD_DEFAULT);` i uruchom go przez PHP CLI. Skopiuj wynik (cały hash, wraz z `$`). W phpMyAdmin wybierz bazę i zakładkę SQL:

```sql
UPDATE users
SET password = 'WKLEJ_TUTAJ_WYGENEROWANY_HASH'
WHERE email IN ('admin@sharpsociety.pl', 'jan@sharpsociety.pl',
'michal@sharpsociety.pl', 'piotr@sharpsociety.pl', 'kamil@sharpsociety.pl');
```

Po wykonaniu zapytania hasłem tych kont będzie `DemoSSB!2026`. Nie publikuj tych kont z takim hasłem na produkcji. Daty wizyt z SQL są stałe (wrzesień 2026), więc po ich upływie utwórz nowe wizyty do testów przyszłych terminów.

## 5. Instrukcja klienta

### 5.1. Rejestracja i profil

Na stronie głównej wybierz założenie konta. Podaj imię, nazwisko, e-mail, telefon i dwukrotnie hasło. E-mail oraz telefon muszą być unikalne. Walidacja serwerowa telefonu dopuszcza od 1 do 9 cyfr. Hasło musi mieć 8–64 znaków, maksymalnie 72 bajty, małą i wielką literę, cyfrę oraz znak specjalny. Po rejestracji zaloguj się.

W profilu można zmienić imię, nazwisko i telefon, ale nie adres e-mail. Zmiana hasła wymaga podania dotychczasowego hasła oraz nowego zgodnego z wymaganiami.

### 5.2. Umawianie wizyty

1. Przejdź do usług w panelu klienta.
2. Wybierz usługę i barbera wykonującego tę usługę. Listy są wzajemnie filtrowane.
3. Poczekaj na pobranie dostępności. Kalendarz obejmuje dziś i 30 kolejnych dni.
4. Wybierz dzień oraz dostępną godzinę. Sprawdź cenę, czas trwania i podsumowanie.
5. Zatwierdź rezerwację. Serwer ponownie sprawdzi dostępność; wyświetlenie terminu nie jest jego blokadą.
6. Po sukcesie wizyta otrzymuje status `pending` (oczekująca). Pracownik lub administrator może ją potwierdzić.

| Stan kalendarza (API) | Znaczenie |
|---|---|
| `closed` | Brak grafiku danego dnia |
| `full` | Brak możliwego terminu |
| `partial` | Istnieją wolne terminy i zajęte przedziały |
| `free` | Są wolne terminy, brak pobranych zajętych przedziałów |

Klient może posiadać najwyżej trzy przyszłe aktywne wizyty. Nie może umawiać nakładających się wizyt nawet u różnych barberów. Anulowanie własnej przyszłej wizyty zwalnia miejsce w limicie. Nie ma funkcji bezpośredniego przełożenia wizyty: należy anulować starą i utworzyć nową, o ile termin jest nadal dostępny.

## 6. Instrukcja pracownika

Po zalogowaniu pracownik trafia do `public/employee/index.php`. Panel pokazuje informacje o przypisanych wizytach. W `reservations.php` można przeglądać i filtrować własne rezerwacje oraz zmieniać ich status zgodnie z dozwolonymi przejściami. Pracownik nie zarządza ofertą ani grafikiem całego salonu. Aktywność konta i profilu pracownika mają znaczenie dla dostępu i dostępności.

| Stan początkowy | Dozwolony stan następny |
|---|---|
| Oczekująca | Potwierdzona, anulowana |
| Potwierdzona | Zakończona, anulowana |
| Zakończona | Brak |
| Anulowana | Brak |

Nie należy kończyć wizyty przed jej faktycznym wykonaniem. Statusy końcowe nie mogą być przywracane zwykłą operacją panelu.

## 7. Instrukcja administratora

Administrator zarządza danymi w następującej kolejności: konto pracownika → profil barbera → kategoria i usługa → przypisanie usługi → tygodniowy grafik → rezerwacje. Brak któregokolwiek z wymaganych elementów może uniemożliwić klientowi wybór terminu.

| Podstrona | Przeznaczenie |
|---|---|
| `admin/index.php` | Podsumowanie i statystyki |
| `admin/users.php` | Konta, role, aktywność |
| `admin/categories.php` | Dodawanie, edycja i usuwanie kategorii |
| `admin/services.php` | Nazwa, kategoria, opis, czas, cena, aktywność usług |
| `admin/employees.php` | Profile pracowników powiązane z kontami |
| `admin/employee-services.php` | Przypisanie usług do pracowników |
| `admin/availability.php` | Dodawanie, edycja i usuwanie przedziałów tygodniowego grafiku |
| `admin/reservations.php` | Lista wizyt, filtrowanie i zmiana statusu |

### 7.1. Oferta i pracownicy

Utwórz kategorię, następnie usługę. Czas usługi jest liczbą całkowitą od 1 do 480 minut, cena jest nieujemna z maksymalnie dwoma miejscami po przecinku. Aby klient mógł ją zarezerwować, usługa, konto pracownika i profil pracownika muszą być aktywne, a para pracownik–usługa musi istnieć w `employee_services`.

### 7.2. Grafik

Grafik jest tygodniowy: 1 = poniedziałek, 7 = niedziela. Godzina początku musi być wcześniejsza od końca. Przedziały tego samego pracownika nie mogą się nakładać. Można tworzyć rozdzielne przedziały, np. 09:00–12:00 i 13:00–17:00. Wizyta musi zmieścić się w jednym przedziale pracy. Nie ma osobnej tabeli urlopów.

### 7.3. Rezerwacje

Administrator może filtrować wizyty i wykonywać dozwolone przejścia statusów. Przy potwierdzaniu kod dodatkowo sprawdza konflikt z potwierdzonymi lub zakończonymi wizytami barbera. Nie usuwaj historycznych danych ręcznie tylko po to, aby zwolnić termin — korzystaj z anulowania.

## 8. Struktura projektu

[Otwórz edytowalny diagram SVG](docs/diagram/project-structure.svg)

![SSB 01 — struktura projektu](docs/diagram/project-structure.svg)

```text
sharp-society-barber/
├── config/                 # konfiguracja PDO
├── database/               # SQL, DBML, ERD
├── docs/
│   ├── diagram/            # trzy diagramy SVG
│   └── test-report.md       # raport i scenariusze
├── includes/               # wspólne funkcje PHP
├── public/
│   ├── admin/              # panel administratora
│   ├── client/             # panel klienta i API rezerwacji
│   ├── employee/           # panel pracownika
│   ├── assets/             # ikony, ilustracja, tekstura
│   ├── css/                # style wspólne i modułowe
│   ├── js/                 # skrypty przeglądarkowe
│   └── *.php               # strona publiczna, konta i profil
├── .gitignore
└── README.md
```

Diagram przedstawia pliki źródłowe i dokumentację, nie wewnętrzny katalog `.git`. Katalog `docs/diagram/` zachowuje nazwę istniejącą w repozytorium. Podglądy PNG są pomocnicze i nie są wymagane w repozytorium.

| Wspólny plik | Odpowiedzialność |
|---|---|
| `config/database.php` | Utworzenie połączenia PDO, kodowanie utf8mb4, wyjątki PDO |
| `includes/auth.php` | Sesja, identyfikator, rola, wymuszanie logowania i odświeżanie konta |
| `includes/booking-rules.php` | Konwersje czasu, kolizje, limit klienta |
| `includes/profile-functions.php` | Odczyt i aktualizacja profilu |
| `includes/admin-nav.php` | Wspólna nawigacja administratora |

## 9. Architektura systemu

[Otwórz diagram SVG](docs/diagram/system-architecture.svg)

![SSB 02 — architektura systemu](docs/diagram/system-architecture.svg)

Aplikacja jest klasyczną aplikacją PHP renderowaną na serwerze, nie osobnym frontendem SPA. Przeglądarka wysyła żądania HTTP/HTTPS, Apache uruchamia skrypty PHP, a PHP komunikuje się z bazą przez PDO. HTML jest zwracany jako dokument; API kalendarza zwraca JSON. Warstwy diagramu są podziałem odpowiedzialności, nie osobnymi serwerami. Pliki stron bezpośrednio dołączają konfigurację i potrzebne funkcje `require_once`.

| Warstwa | Zadanie |
|---|---|
| Prezentacja | HTML, CSS, JS, formularze i kalendarz |
| Aplikacja | PHP, autoryzacja, walidacja, reguły biznesowe |
| Dane | MySQL/InnoDB, relacje, indeksy, transakcje |

## 10. Baza danych

[Model ERD](database/erd.png) · [Definicja DBML](database/erd.dbml) · [Schemat SQL](database/database.sql)

![ERD bazy danych](database/erd.png)

Źródłem prawdy o fizycznym schemacie jest SQL. Model DBML jest dokumentacją i może upraszczać typy lub ograniczenia.

| Tabela | Klucz główny | Odpowiedzialność |
|---|---|---|
| `users` | `id` | Konta, hash hasła, role, aktywność |
| `service_categories` | `id` | Kategorie oferty |
| `services` | `id` | Usługi, cena, czas, kategoria |
| `employees` | `id` | Profil barbera; unikalny `user_id` |
| `employee_services` | `employee_id, service_id` | Relacja wiele-do-wielu |
| `employee_availability` | `id` | Przedziały tygodniowego grafiku |
| `reservations` | `id` | Klient, barber, usługa, data, godziny, status |

Relacje: kategoria 1:N usługi; konto 1:0..1 profil pracownika; pracownik N:M usługi przez tabelę pośrednią; pracownik 1:N przedziały grafiku; klient, pracownik i usługa mają po jednej relacji 1:N do rezerwacji. Klucze obce chronią spójność. `ON DELETE RESTRICT` chroni m.in. powiązania istniejących wizyt; `CASCADE` dotyczy wybranych zależności profilu i tabel pomocniczych.

Indeksy rezerwacji obejmują `user_id`, `(employee_id, reservation_date)` oraz `status`. SQL wymusza unikalność e-maila i telefonu, klucz złożony przypisań oraz poprawną kolejność godzin. Sam indeks nie zabrania nakładających się wizyt — to zadanie logiki aplikacji.

Przykładowe zapytanie diagnostyczne (tylko odczyt):

```sql
SELECT r.id, r.reservation_date, r.start_time, r.end_time,
       u.email, s.name AS service, r.status
FROM reservations r
JOIN users u ON u.id = r.user_id
JOIN services s ON s.id = r.service_id
ORDER BY r.reservation_date, r.start_time;
```

## 11. Mechanizm rezerwacji

[Otwórz diagram SVG](docs/diagram/booking-flow.svg)

![SSB 03 — proces rezerwacji](docs/diagram/booking-flow.svg)

### 11.1. API

Oba endpointy są obsługiwane przez `public/client/services.php` po kontroli sesji i roli klienta.

| Metoda | Parametry | Wynik |
|---|---|---|
| GET `?api=slots` | `service_id`, `employee_id` | JSON `days`: data, status, tablica godzin |
| POST `api=book` | `csrf_token`, `service_id`, `employee_id`, `date`, `time` | JSON `success` albo `error` |

POST używa `application/x-www-form-urlencoded`. Daty mają format `YYYY-MM-DD`, godziny `HH:MM`. Serwer sam oblicza koniec wizyty z czasu trwania usługi, zamiast ufać wartości przekazanej przez klienta. Kalendarz generuje początki co 15 minut, ale długość usługi nie musi być wielokrotnością 15. Strefa czasowa rezerwacji: Europe/Warsaw.

### 11.2. Kolizje

Dwa przedziały `[start, end)` i `[busyStart, busyEnd)` kolidują, gdy:

```text
start < busyEnd AND end > busyStart
```

| Istniejąca wizyta | Nowa wizyta | Wynik |
|---|---|---|
| 10:00–10:45 | 10:15–11:00 | Kolizja |
| 10:00–10:45 | 09:45–10:15 | Kolizja |
| 10:00–10:45 | 10:00–10:45 | Kolizja |
| 10:00–10:45 | 09:30–11:00 | Kolizja |
| 10:00–10:45 | 10:45–11:15 | Brak kolizji |

Barber: blokują `pending`, `confirmed`, `completed`. Klient: blokują `pending`, `confirmed`. `cancelled` nie blokuje. Limit trzech dotyczy wyłącznie przyszłych wizyt `pending` i `confirmed`.

### 11.3. Transakcja i współbieżność

1. Walidacja tokenu, identyfikatorów, pary usługa–barber, daty i godziny.
2. `beginTransaction()`; blokada rekordu klienta `FOR UPDATE`, następnie rekordu pracownika.
3. Ponowna kontrola aktywnej pary, grafiku, kolizji pracownika i klienta oraz limitu.
4. `INSERT` z `status = 'pending'`, następnie `commit()`.
5. W razie wyjątku `rollBack()` (jeśli transakcja jest aktywna) i komunikat błędu.

Blokady mają serializować równoległe próby rezerwacji dla tego samego klienta lub pracownika. Nie są dowodem pełnej odporności na wszystkie równoczesne modyfikacje administracyjne — testy współbieżne należy wykonać osobno. Po sukcesie i błędzie JS odświeża kalendarz.

## 12. Zabezpieczenia

| Mechanizm | Realizacja |
|---|---|
| Hasła | `password_hash`, `password_verify`; brak zapisu jawnego hasła w bazie |
| Sesja | `session_start`, regeneracja identyfikatora po logowaniu |
| Autoryzacja | `requireLogin`, `requireRole`, `refreshUserSession` |
| SQL injection | PDO i parametry zapytań przygotowanych |
| XSS | Kodowanie danych wyświetlanych w HTML, m.in. `htmlspecialchars` |
| CSRF | Token sesji w operacjach chronionych, m.in. rezerwacja, anulowanie, profil i wylogowanie |
| Własność danych | Identyfikator z sesji i warunki `user_id` / `employee_id` |
| Integralność | FK, UNIQUE, CHECK, transakcje i reguły biznesowe |

Nie należy utożsamiać obecności mechanizmów z zakończonym audytem bezpieczeństwa. Formularze logowania i rejestracji w dostarczonej wersji nie mają tokenu CSRF; nie stwierdzono osobnego mechanizmu limitowania prób logowania. Przed publicznym wdrożeniem warto je uzupełnić, skonfigurować bezpieczne cookies sesji i HTTPS oraz przeprowadzić testy.

## 13. Warstwa wizualna

Identyfikacja Sharp Society Barber łączy czarno-białą estetykę rockową z turkusowymi i złotymi akcentami, jasnymi powierzchniami i srebrnymi detalami. Strona klienta wykorzystuje bardziej ekspresyjną stylistykę; panele robocze pozostają czytelne i funkcjonalne.

| Plik wspólny | Funkcja |
|---|---|
| `style-variables.css` | Zmienne kolorów i parametrów wizualnych |
| `style-base.css` | Podstawy wyglądu i typografii |
| `style-components.css` | Wspólne komponenty |
| `style-layout.css` | Układ strony |
| `style-workspace.css` | Wspólna warstwa paneli roboczych |
| `style-*-common.css` | Style wspólne danej roli |
| `style-public-auth.css` | Wspólne style ekranów konta |

Nazwy plików CSS: `style-moduł-strona.css`; JavaScript: `script-moduł-strona.js`. Skrypty klienta obsługują kalendarz, formularze i podsumowanie; pozostałe skrypty wspierają formularze konta oraz administracji. Walidacja w JS poprawia wygodę, lecz nie zastępuje PHP. Zasoby lokalne znajdują się w `public/assets/` (ikony SVG, mural i tekstura WebP).

## 14. Testowanie

Szczegółowy [raport i lista scenariuszy](docs/test-report.md) zawiera wyniki rzeczywiście wykonanych kontroli oraz testy wymagające uruchomienia XAMPP. Do testów używaj odrębnej bazy i kont demonstracyjnych. Testy rezerwacji przeprowadzaj na przyszłych dniach z grafikiem.

## 15. Wdrożenie na InfinityFree

Poniższy opis jest planem wdrożenia, a nie potwierdzeniem opublikowania aktualnej wersji. Dane dostępowe i ustawienia panelu hostingu należy pobrać z własnego konta.

1. Utwórz stronę i bazę MySQL w panelu hostingu. Zapisz nazwę hosta, bazy i użytkownika oraz hasło poza repozytorium.
2. Wykonaj kopię SQL lokalnej bazy. Dla świeżej bazy hostingowej przygotuj osobną kopię `database.sql`, usuwając `DROP DATABASE`, `CREATE DATABASE` (wraz z jego opcjami) oraz `USE`. W phpMyAdmin wybierz bazę przydzieloną przez hosting i dopiero wtedy zaimportuj kopię.
3. Zachowaj strukturę względnych ścieżek `public/`, `includes/`, `config/`. Jeżeli hosting pozwala ustawić document root na `public/`, wybierz to rozwiązanie. W przeciwnym razie można umieścić trzy katalogi w `htdocs` i korzystać z adresu `/public/`, ale należy zablokować bezpośredni dostęp HTTP do `config/` i `includes/` (np. przez `.htaccess` z `Require all denied`, jeśli hosting to obsługuje). Sprawdź działanie blokady z przeglądarki; jeśli nie działa, nie publikuj konfiguracji w dostępnym katalogu.
4. Prześlij pliki aplikacji przez FTP lub menedżer plików. Nie przesyłaj `.git`, `database/`, `docs/` ani lokalnych kopii zapasowych do publicznego katalogu.
5. W kopii hostingowej `config/database.php` wpisz rzeczywiste dane MySQL. Nie commituj tej kopii do GitHuba. Ustaw unikalne hasła kont; usuń lub dezaktywuj niepotrzebne konta demonstracyjne.
6. Skonfiguruj HTTPS i sprawdź, czy wszystkie strony, CSS, JS i obrazy ładują się bez błędów. Zweryfikuj logowanie, uprawnienia, AJAX, zapis i anulowanie wizyty na hostingu.
7. Dopiero po pozytywnych testach wpisz działający adres produkcyjny do README. Nie zastępuj istniejącej bazy bez kopii zapasowej.

## 16. Rozwiązywanie problemów

| Objaw | Co sprawdzić |
|---|---|
| 404 | Ścieżka katalogu, adres `/public/`, wielkość liter nazw na hostingu |
| Błąd połączenia z bazą | MySQL uruchomiony, host, nazwa bazy, użytkownik, hasło, `pdo_mysql` |
| Biała strona / 500 | Log Apache/PHP, wersja PHP, `mbstring`, składnia i ścieżki `require_once` |
| Nie można zalogować konta z SQL | Ustaw znany hash wg rozdziału 4, sprawdź `active` |
| Brak barbera | Konto i profil aktywne, rola employee, przypisana aktywna usługa |
| Brak terminów | Grafik, długość usługi, zajęte wizyty, limit klienta, zakres dat |
| Błąd 403 | Rola, sesja, token CSRF; odśwież stronę i zaloguj się ponownie |
| Błąd 409 | Konflikt, limit, zmiana dostępności lub błąd zapisu; odśwież kalendarz |
| Brak CSS / JS | DevTools → Network, błędne ścieżki lub cache przeglądarki |
| Nie działa wylogowanie przez URL | To celowe: endpoint wymaga POST i CSRF |

Do sprawdzenia składni wszystkich plików PHP w PowerShell (z katalogu projektu):

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object {
    & 'C:\xampp\php\php.exe' -l $_.FullName
}
```

## 17. Utrzymanie i ograniczenia

Przed zmianami wykonaj kopię bazy i utwórz gałąź Git. Po zmianie sprawdź `git status`, `git diff --check`, testy i zawartość indeksu. Commit opisuj po polsku, np. `Dodano dokumentację techniczną i diagramy systemu`. Nie dodawaj danych produkcyjnych ani haseł.

Obecny zakres nie obejmuje wielu salonów, płatności online, powiadomień SMS/e-mail, osobnego modułu urlopów ani bezpośredniego przekładania wizyt. Dane kontaktowe wymagają uzupełnienia. Przed wdrożeniem produkcyjnym potrzebne są testy integracyjne, współbieżności, konfiguracji hostingu i bezpieczeństwa. Dokumentację aktualizuj równocześnie ze zmianami kodu, w szczególności schematu SQL, API, reguł rezerwacji i nazw plików.

---

**Sharp Society Barber · Dokumentacja techniczna · SSB / 01–03**
