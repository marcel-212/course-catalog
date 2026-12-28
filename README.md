# Course Catalog

Aplikacja do katalogowania kursów online. Użytkownicy mogą zapisywać się na kursy, realizować lekcje i egzaminy oraz pobierać certyfikaty. Administrator zarządza kursami, lekcjami i egzaminami.

## Wymagania

- PHP 8.3 lub nowszy i Composer
- Node.js oraz npm
- XAMPP z MySQL/MariaDB; Apache można wykorzystać jako serwer WWW
- Laravel 13

## Instalacja i uruchomienie

1. Uruchom MySQL w XAMPP i utwórz bazę `database` w phpMyAdmin. Laravel nie utworzy bazy MySQL automatycznie.
2. Zainstaluj zależności:

   ```powershell
   composer install
   npm install
   ```


3. Ustaw w `.env` połączenie MySQL zgodne z konfiguracją XAMPP:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=database
   DB_USERNAME=root
   DB_PASSWORD=
   ```


4. Utwórz tabele i załaduj przykładowe dane:

   ```powershell
   php artisan migrate
   php artisan db:seed
   ```

   `db:seed` uruchamia `PreviewDataSeeder`, który dodaje przykładowe kursy z lekcjami i egzaminami oraz konta testowe.

5. Zbuduj frontend i uruchom aplikację:

   ```powershell
   npm run build
   php artisan serve
   ```

   Aplikacja będzie dostępna pod adresem `http://localhost:8000`. W trybie developerskim zamiast `npm run build` można uruchomić `npm run dev`.

## Konta testowe

| Rola | E-mail | Hasło |
| --- | --- | --- |
| Administrator | `admin@preview.test` | `Admin123!@` |
| Kursant | `testowy@preview.test` | `Testowy123!` |

Rejestracja przez formularz tworzy konto kursanta. Nie ma formularza rejestracji administratora — rolę administratora (`role_id = 1`, `Administrator`) przypisuje się w bazie danych. Seeder tworzy podane wyżej konto demonstracyjne administratora.

Konta i hasła z seedu służą wyłącznie do lokalnego podglądu projektu.
