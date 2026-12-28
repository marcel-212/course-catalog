<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PreviewDataSeeder extends Seeder
{
    /**
     * Seed preview accounts and courses.
     */
    public function run(): void
    {
        $now = now();

        DB::table('roles')->insertOrIgnore([
            [
                'id' => 1,
                'name' => 'Administrator',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => 'Kursant',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'name' => 'Prowadzący',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        $roles = DB::table('roles')->pluck('id', 'name');

        User::updateOrCreate(
            ['email' => 'admin@preview.test'],
            [
                'name' => 'Administrator Preview',
                'password' => 'Admin123!@',
                'role_id' => $roles['Administrator'],
            ],
        );

        $student = User::updateOrCreate(
            ['email' => 'testowy@preview.test'],
            [
                'name' => 'Testowy Kursant',
                'password' => 'Testowy123!',
                'role_id' => $roles['Kursant'],
            ],
        );

        $instructors = collect([
            ['email' => 'prowadzacy@preview.test', 'name' => 'Anna Kowalska', 'password' => 'Prowadzacy123!'],
            ['email' => 'prowadzacy2@preview.test', 'name' => 'Jan Nowak', 'password' => 'Prowadzacy123!'],
            ['email' => 'prowadzacy3@preview.test', 'name' => 'Marta Wiśniewska', 'password' => 'Prowadzacy123!'],
        ])->map(fn (array $instructorData) => User::updateOrCreate(
            ['email' => $instructorData['email']],
            [
                'name' => $instructorData['name'],
                'password' => $instructorData['password'],
                'role_id' => 3,
            ],
        ));

        $courseData = [
            [
                'category' => 'Informatyka',
                'title' => 'Podstawy SQL i baz danych',
                'description' => 'Wprowadzenie do relacyjnych baz danych, zapytan SQL i pracy z danymi.',
                'preview_completed' => true,
                'lessons' => [
                    ['Relacyjne bazy danych', '<h2>Tabele i relacje</h2><p>Relacyjna baza przechowuje informacje w tabelach złożonych z wierszy i kolumn. Każdy wiersz opisuje jeden rekord, a kolumny określają jego cechy. Przykładowa tabela <strong>students</strong> może zawierać identyfikator, imię i adres e-mail.</p><h3>Klucze i powiązania</h3><ul><li><strong>Klucz główny</strong> jednoznacznie wskazuje rekord, na przykład <code>student_id</code>.</li><li><strong>Klucz obcy</strong> przechowuje identyfikator rekordu z innej tabeli.</li><li>Relacja jeden do wielu pozwala przypisać jednemu kursowi wiele lekcji.</li></ul><p>Rozdzielenie danych na powiązane tabele ogranicza powtórzenia i ułatwia ich aktualizację.</p>', 20],
                    ['Podstawowe zapytania SELECT', '<h2>Pobieranie danych</h2><p>Zapytanie <strong>SELECT</strong> odczytuje dane z tabeli. Wybieraj potrzebne kolumny zamiast pobierać wszystko przez gwiazdkę, szczególnie gdy tabela zawiera dużo pól.</p><h3>Budowa zapytania</h3><ol><li><code>SELECT name, email</code> wskazuje kolumny.</li><li><code>FROM students</code> wskazuje źródło danych.</li><li><code>WHERE active = 1</code> ogranicza wynik do pasujących rekordów.</li><li><code>ORDER BY name</code> ustala kolejność.</li></ol><p>Warunki można łączyć przez <code>AND</code> i <code>OR</code>. Warto sprawdzić, czy wynik zawiera dokładnie te rekordy, których potrzebuje dalsza część programu.</p>', 25],
                    ['Laczenie tabel i agregacje', '<h2>JOIN i GROUP BY</h2><p>Dane opisujące jeden proces często znajdują się w kilku tabelach. <strong>JOIN</strong> łączy rekordy na podstawie wspólnej kolumny, zwykle klucza głównego i obcego.</p><h3>Agregowanie wyników</h3><ul><li><code>COUNT(*)</code> liczy rekordy.</li><li><code>SUM(amount)</code> sumuje wartości.</li><li><code>AVG(score)</code> oblicza średnią.</li></ul><p><strong>GROUP BY</strong> tworzy grupy, dla których liczone są agregaty. Przykład: liczba lekcji w każdym kursie.</p><blockquote>Warunki w WHERE filtrują wiersze przed grupowaniem; HAVING filtruje gotowe grupy.</blockquote>', 30],
                ],
                'questions' => [
                    ['Ktory element jednoznacznie identyfikuje rekord tabeli?', 'Klucz glowny'],
                    ['Ktora klauzula filtruje rekordy?', 'WHERE'],
                    ['Do czego sluzy JOIN?', 'Laczy powiazane rekordy z tabel'],
                    ['Ktora funkcja zlicza rekordy?', 'COUNT'],
                    ['Co robi klucz obcy?', 'Wskazuje relacje z rekordem innej tabeli'],
                ],
            ],
            [
                'category' => 'Biznes i ekonomia',
                'title' => 'Komunikacja i praca zespolowa',
                'description' => 'Jasna komunikacja, wspolpraca i rozwiazywanie problemow w zespole.',
                'preview_completed' => true,
                'lessons' => [
                    ['Jasne przekazywanie informacji', '<h2>Komunikat i kontekst</h2><p>Skuteczny komunikat pomaga odbiorcy zrozumieć sytuację i podjąć właściwe działanie. Zacznij od celu, dodaj niezbędny kontekst i jasno nazwij oczekiwany rezultat.</p><h3>Prosty schemat</h3><ol><li><strong>Cel:</strong> po co przekazujesz informację?</li><li><strong>Kontekst:</strong> co odbiorca powinien wiedzieć?</li><li><strong>Działanie:</strong> co ma zrobić i do kiedy?</li></ol><p>Unikaj niejasnych określeń, takich jak „niedługo” lub „zrób to dobrze”. Zastąp je konkretnym terminem i kryterium.</p>', 20],
                    ['Wspolpraca i podzial zadan', '<h2>Wspólny cel i odpowiedzialność</h2><p>Zespół pracuje sprawniej, gdy wszyscy rozumieją cel i wiedzą, kto odpowiada za poszczególne zadania. Podział pracy powinien uwzględniać zależności oraz możliwości członków zespołu.</p><h3>Ustalając zadanie, określ</h3><ul><li>osobę odpowiedzialną za wykonanie;</li><li>oczekiwany rezultat i kryterium ukończenia;</li><li>termin oraz sposób zgłaszania przeszkód.</li></ul><p>Krótki przegląd postępu pomaga wcześniej zauważyć opóźnienie. Gdy pojawia się blokada, zgłoś ją z propozycją kolejnego kroku.</p>', 25],
                    ['Informacja zwrotna', '<h2>Rozmowa o pracy</h2><p>Informacja zwrotna ma pomagać w nauce i poprawie współpracy. Odnoś ją do konkretnego zachowania, a nie do cech osoby. Opisz też wpływ tego zachowania na pracę lub zespół.</p><h3>Model rozmowy</h3><ol><li>Opisz sytuację i zaobserwowane zachowanie.</li><li>Wyjaśnij jego skutek.</li><li>Zapytaj o perspektywę drugiej osoby.</li><li>Ustalcie możliwy kolejny krok.</li></ol><blockquote>Przykład: „Raport dotarł po terminie, więc zabrakło czasu na weryfikację. Co pomoże dostarczyć go wcześniej następnym razem?”</blockquote>', 25],
                ],
                'questions' => [
                    ['Co powinien zawierac jasny komunikat?', 'Cel, kontekst i oczekiwane dzialanie'],
                    ['Co pomaga ustalic odpowiedzialnosc za zadanie?', 'Wlasciciel zadania i ustalony termin'],
                    ['Jak przekazac informacje zwrotna?', 'Opisac zachowanie i jego wplyw'],
                    ['Co zrobic, gdy ustalenia sa niejasne?', 'Dopytac i potwierdzic wspolne rozumienie'],
                    ['Co wspiera skuteczna wspolprace?', 'Jasna komunikacja i podzial odpowiedzialnosci'],
                ],
            ],
            [
                'category' => "J\u{0119}zyki obce",
                'title' => "Podstawy j\u{0119}zyka japo\u{0144}skiego",
                'description' => 'Wprowadzenie do japonskich systemow pisma, podstawowych zwrotow i prostych zdan.',
                'difficulty' => 'beginner',
                'exam_title' => 'Sprawdzian: podstawy japonskiego',
                'lessons' => [
                    ['Poznajemy jezyk japonski', '<h2>Trzy systemy pisma</h2><p>W języku japońskim używa się <strong>hiragany</strong>, <strong>katakany</strong> i <strong>kanji</strong>. Hiragana zapisuje między innymi końcówki gramatyczne, katakana często zapisuje zapożyczenia, a kanji przekazuje znaczenie wyrazów.</p><h3>Jak zacząć naukę?</h3><ol><li>Opanuj znaki hiragany w małych grupach.</li><li>Ćwicz czytanie krótkich słów i zapis ręczny.</li><li>Następnie poznaj katakanę i najczęstsze kanji.</li></ol><p>Regularne, krótkie powtórki pomagają utrwalać znaki lepiej niż jednorazowa długa sesja.</p>', 25],
                    ['Wymowa i podstawowe zwroty', '<h2>Samogłoski i rytm</h2><p>Pięć podstawowych samogłosek to <strong>a, i, u, e, o</strong>. Wymawiaj je krótko i wyraźnie. Wiele sylab łączy spółgłoskę z samogłoską, na przykład ka, ki, ku, ke, ko.</p><h3>Przydatne zwroty</h3><table><tbody><tr><th>Zwrot</th><th>Znaczenie</th></tr><tr><td>Ohayō gozaimasu</td><td>Dzień dobry rano</td></tr><tr><td>Konnichiwa</td><td>Dzień dobry</td></tr><tr><td>Konbanwa</td><td>Dobry wieczór</td></tr><tr><td>Arigatō gozaimasu</td><td>Dziękuję</td></tr><tr><td>Sumimasen</td><td>Przepraszam lub proszę o uwagę</td></tr></tbody></table><p>Dobieraj powitanie do pory dnia. W sytuacji formalnej używaj uprzejmych form, takich jak <em>gozaimasu</em>.</p>', 30],
                    ['Pierwsze zdania', '<h2>Typowy szyk zdania</h2><p>Japońskie zdanie często kończy się czasownikiem lub łącznikiem. Partykuły pokazują, jaką rolę pełnią wyrazy, dlatego ich pozycja jest ważniejsza niż kolejność znana z polskiego.</p><h3>Przykład</h3><p><strong>Watashi wa gakusei desu.</strong> — Jestem uczniem lub uczennicą. Partykuła <em>wa</em> wskazuje temat wypowiedzi, a <em>desu</em> tworzy uprzejme zdanie oznajmujące.</p><p>Aby utworzyć pytanie, często dodaje się <strong>ka</strong> na końcu: <em>Anata wa gakusei desu ka?</em> — Czy jesteś uczniem lub uczennicą?</p><blockquote>Ucz się całych krótkich zdań i zaznaczaj w nich partykuły.</blockquote>', 30],
                ],
                'questions' => [
                    ['Jakie trzy systemy pisma stosuje jezyk japonski?', 'Hiragana, katakana i kanji'],
                    ['Gdzie zwykle znajduje sie czasownik w zdaniu japonskim?', 'Na koncu zdania'],
                    ['Co oznacza zwrot arigatou gozaimasu?', 'Dziekuje'],
                ],
            ],
            [
                'category' => "J\u{0119}zyki obce",
                'title' => "J\u{0119}zyk japo\u{0144}ski \u{2013} poziom podstawowy II",
                'description' => 'Rozwijanie podstaw gramatyki, liczebnikow i komunikacji w codziennych sytuacjach.',
                'difficulty' => 'easy',
                'exam_title' => 'Sprawdzian: japonski II',
                'lessons' => [
                    ['Czas terazniejszy i przeszly', '<h2>Uprzejme formy czasownika</h2><p>Końcówka <strong>-masu</strong> tworzy uprzejmą formę używaną w rozmowie. W zależności od kontekstu opisuje teraźniejszość albo przyszłość. Formę przeszłą tworzy się przez zmianę końcówki na <strong>-mashita</strong>.</p><table><tbody><tr><th>Forma</th><th>Przykład</th><th>Znaczenie</th></tr><tr><td>Teraźniejsza / przyszła</td><td>tabemasu</td><td>jem / będę jeść</td></tr><tr><td>Przeszła</td><td>tabemashita</td><td>jadłem / jadłam</td></tr></tbody></table><p>Określenia czasu, takie jak „wczoraj” lub „jutro”, pomagają ustalić znaczenie zdania.</p>', 30],
                    ['Przeczenia i liczebniki', '<h2>Przeczenie w formie uprzejmej</h2><p>W wielu czasownikach przeczenie teraźniejsze powstaje przez zmianę <strong>-masu</strong> na <strong>-masen</strong>. Forma przeszła przecząca często kończy się na <em>-masen deshita</em>.</p><h3>Przykład</h3><ul><li><em>ikimasu</em> — idę lub pójdę;</li><li><em>ikimasen</em> — nie idę lub nie pójdę;</li><li><em>ikimashita</em> — poszedłem lub poszłam.</li></ul><p>Podstawowe liczebniki warto ćwiczyć razem z rzeczownikami. Japoński używa liczników zależnych od rodzaju rzeczy, które zliczamy.</p>', 30],
                    ['Zakupy i codzienne sytuacje', '<h2>Uprzejme pytania w sklepie</h2><p><strong>Kore wa ikura desu ka?</strong> znaczy „Ile to kosztuje?”. <em>Kore</em> wskazuje rzecz znajdującą się blisko mówiącego, a <em>ikura</em> pyta o cenę. Zwrot <em>sumimasen</em> pomaga uprzejmie zwrócić uwagę sprzedawcy.</p><h3>Krótki dialog</h3><p>— Sumimasen, kore wa ikura desu ka?<br>— Sen-en desu.<br>— Arigatō gozaimasu.</p><p>Ćwicz pytanie, zmieniając wskazywany przedmiot i cenę. Zwróć uwagę, że pytanie kończy się partykułą <strong>ka</strong>.</p>', 35],
                ],
                'questions' => [
                    ['Jaka koncowka czesto oznacza czas przeszly?', '-mashita'],
                    ['Jak utworzyc uprzejme przeczenie czasownika?', 'Uzyc formy -masen'],
                    ['Co oznacza pytanie kore wa ikura desu ka?', 'Ile to kosztuje?'],
                ],
            ],
            [
                'category' => "J\u{0119}zyki obce",
                'title' => "Japo\u{0144}ski w biznesie",
                'description' => 'Formalne zwroty, korespondencja, spotkania i etykieta w japonskim srodowisku zawodowym.',
                'difficulty' => 'intermediate',
                'exam_title' => 'Egzamin: japonski w biznesie',
                'lessons' => [
                    ['Formalne powitania i przedstawianie sie', '<h2>Pierwszy kontakt</h2><p>W zawodowej rozmowie przedstaw imię i nazwisko, firmę oraz stanowisko. <strong>Hajimemashite</strong> używa się przy pierwszym spotkaniu, a <strong>Yoroshiku onegaishimasu</strong> wyraża uprzejmą prośbę o dobrą współpracę.</p><h3>Przebieg przedstawienia</h3><ol><li>Przywitaj rozmówcę spokojnym, uprzejmym tonem.</li><li>Podaj nazwisko i rolę w firmie.</li><li>Zakończ formułą wyrażającą chęć współpracy.</li></ol><p>W relacji formalnej unikaj skrótów i poufałych zwrotów, dopóki rozmówca sam nie zaproponuje mniej oficjalnego tonu.</p>', 30],
                    ['Korespondencja sluzbowa', '<h2>Budowa formalnej wiadomości</h2><p>Profesjonalny e-mail ma jasny temat, uprzejmy początek, konkretny cel i czytelne zakończenie. Jedna wiadomość powinna prowadzić odbiorcę do zrozumienia sprawy lub wykonania ustalonego działania.</p><h3>Przed wysłaniem sprawdź</h3><ul><li>czy temat opisuje sprawę wiadomości;</li><li>czy najważniejsza informacja znajduje się na początku;</li><li>czy prośba zawiera termin lub oczekiwany rezultat;</li><li>czy nazwisko adresata i załączniki są poprawne.</li></ul><p>Zwrot <em>Osewa ni natte orimasu</em> podkreśla dotychczasową relację. Na zakończenie można użyć <em>Yoroshiku onegaishimasu</em>.</p>', 35],
                    ['Spotkania i etykieta', '<h2>Przygotowanie spotkania</h2><p>Przed spotkaniem potwierdź godzinę, miejsce i cel rozmowy. Przygotuj materiały oraz krótką listę punktów do omówienia. Punktualność jest ważnym sygnałem szacunku dla czasu uczestników.</p><h3>Wizytówki i rozmowa</h3><p>Wizytówkę, czyli <em>meishi</em>, podaje się i odbiera obiema rękami. Poświęć chwilę na przeczytanie informacji i nie chowaj jej od razu do kieszeni. Podczas rozmowy słuchaj uważnie, nie przerywaj i zapisuj ustalenia.</p><blockquote>Po spotkaniu podsumuj decyzje, osoby odpowiedzialne i terminy.</blockquote>', 30],
                ],
                'questions' => [
                    ['Jaki zwrot pasuje do formalnego przedstawienia sie?', 'Hajimemashite'],
                    ['Jak najlepiej wreczyc wizytowke?', 'Obiema rekami'],
                    ['Co jest wazne podczas spotkania biznesowego?', 'Punktualnosc i przygotowanie'],
                ],
            ],
            [
                'category' => 'Informatyka',
                'title' => 'Podstawy programowania',
                'description' => 'Algorytmy, zmienne, typy danych, instrukcje warunkowe i petle.',
                'difficulty' => 'beginner',
                'exam_title' => 'Egzamin: podstawy programowania',
                'lessons' => [
                    ['Czym jest programowanie?', '<h2>Od problemu do algorytmu</h2><p>Programowanie polega na zapisywaniu instrukcji, które komputer wykonuje, aby rozwiązać określony problem. Zanim powstanie kod, warto opisać dane wejściowe, oczekiwany wynik i kolejne kroki.</p><h3>Przykład: suma dwóch liczb</h3><ol><li>Odczytaj pierwszą liczbę.</li><li>Odczytaj drugą liczbę.</li><li>Dodaj wartości i wyświetl wynik.</li></ol><p>Algorytm powinien być jednoznaczny, mieć określony koniec i prowadzić do wyniku dla poprawnych danych.</p>', 25],
                    ['Zmienne i typy danych', '<h2>Przechowywanie informacji</h2><p>Zmienna ma nazwę i przechowuje wartość używaną przez program. Typ określa, jakiego rodzaju są dane oraz jakie działania można na nich wykonywać.</p><table><tbody><tr><th>Typ</th><th>Przykład</th><th>Zastosowanie</th></tr><tr><td>Liczba całkowita</td><td>12</td><td>Licznik elementów</td></tr><tr><td>Liczba dziesiętna</td><td>3.14</td><td>Pomiar lub cena</td></tr><tr><td>Tekst</td><td>Ala</td><td>Imię użytkownika</td></tr><tr><td>Wartość logiczna</td><td>true / false</td><td>Odpowiedź na warunek</td></tr></tbody></table><p>Nazywaj zmienne zgodnie z ich przeznaczeniem, na przykład <code>studentCount</code> zamiast <code>x</code>.</p>', 35],
                    ['Warunki i petle', '<h2>Warunki wybierają działanie</h2><p>Instrukcja warunkowa sprawdza wyrażenie logiczne i wybiera jedną z dróg programu. Możesz na przykład sprawdzić, czy wynik osiąga próg zaliczenia, a następnie wyświetlić odpowiedni komunikat.</p><h3>Pętle powtarzają pracę</h3><ul><li><code>for</code> sprawdza się, gdy znasz liczbę powtórzeń;</li><li><code>while</code> powtarza działanie, dopóki warunek jest prawdziwy.</li></ul><p>Każda pętla powinna mieć warunek, który w końcu pozwoli ją zakończyć. W przeciwnym razie program może działać bez końca.</p>', 40],
                ],
                'questions' => [
                    ['Czym jest algorytm?', 'Uporzadkowanym zestawem krokow rozwiazujacych problem'],
                    ['Do czego sluzy zmienna?', 'Do przechowywania wartosci'],
                    ['Do czego sluzy instrukcja warunkowa?', 'Do wyboru dzialania na podstawie warunku'],
                ],
            ],
            [
                'category' => 'Informatyka',
                'title' => 'Programowanie obiektowe',
                'description' => 'Klasy, obiekty, wlasciwosci, metody, enkapsulacja, dziedziczenie i polimorfizm.',
                'difficulty' => 'intermediate',
                'exam_title' => 'Egzamin: programowanie obiektowe',
                'lessons' => [
                    ['Klasy i obiekty', '<h2>Opis i konkretna instancja</h2><p><strong>Klasa</strong> definiuje wspólne właściwości i zachowania obiektów. <strong>Obiekt</strong> jest konkretną instancją tej klasy i może mieć własne wartości pól.</p><h3>Przykład: książka</h3><ul><li>klasa <code>Book</code> opisuje tytuł, autora i metodę wyświetlania danych;</li><li>obiekt może reprezentować konkretną książkę z tytułem „Lalka”;</li><li>właściwości przechowują stan, a metody opisują dostępne działania.</li></ul><p>Twórz klasę wtedy, gdy chcesz wspólnie opisać dane i operacje dotyczące danego pojęcia.</p>', 35],
                    ['Enkapsulacja i dziedziczenie', '<h2>Kontrola dostępu do stanu</h2><p>Enkapsulacja ukrywa szczegóły wewnętrzne i pozwala zmieniać stan przez jasno określone metody. Dzięki walidacji obiekt może odrzucić niepoprawne wartości i chronić swoje reguły.</p><h3>Dziedziczenie</h3><p>Klasa pochodna może przejąć zachowanie klasy bazowej i dodać własne elementy. Używaj tej relacji, gdy rzeczywiście zachodzi zależność „jest rodzajem”, na przykład <em>Rower jest pojazdem</em>.</p><blockquote>Jeżeli klasy jedynie współdzielą kilka funkcji, rozważ kompozycję zamiast tworzenia rozbudowanej hierarchii.</blockquote>', 40],
                    ['Metody i polimorfizm', '<h2>Metody opisują zachowanie</h2><p>Metoda jest operacją dostępną dla obiektu. Może korzystać z jego właściwości i pilnować reguł związanych ze zmianą stanu.</p><h3>Wiele zachowań, wspólny interfejs</h3><p>Polimorfizm pozwala użyć tej samej operacji na różnych obiektach, mimo że każdy z nich wykonuje ją inaczej. Na przykład różne typy powiadomień mogą udostępniać metodę <code>send()</code>, która wysyła wiadomość e-mailem albo SMS-em.</p><p>Kod wywołujący wspólny interfejs nie musi znać szczegółów każdej implementacji.</p>', 35],
                ],
                'questions' => [
                    ['Czym jest obiekt?', 'Instancja klasy'],
                    ['Na czym polega enkapsulacja?', 'Na kontrolowaniu dostepu do stanu obiektu'],
                    ['Co umozliwia polimorfizm?', 'Rozne implementacje wspolnego interfejsu'],
                ],
            ],
            [
                'category' => "Nauki \u{015B}cis\u{0142}e",
                'title' => 'Podstawy chemii',
                'description' => 'Atomy, pierwiastki, uklad okresowy, wiazania chemiczne i reakcje.',
                'difficulty' => 'beginner',
                'exam_title' => 'Egzamin: podstawy chemii',
                'lessons' => [
                    ['Atomy i pierwiastki', '<h2>Budowa atomu</h2><p>Atom składa się z jądra oraz elektronów znajdujących się wokół niego. W jądrze są dodatnio naładowane protony i obojętne neutrony; elektron ma ładunek ujemny.</p><table><tbody><tr><th>Cząstka</th><th>Ładunek</th><th>Miejsce</th></tr><tr><td>Proton</td><td>Dodatni</td><td>Jądro</td></tr><tr><td>Neutron</td><td>Obojętny</td><td>Jądro</td></tr><tr><td>Elektron</td><td>Ujemny</td><td>Wokół jądra</td></tr></tbody></table><p>Liczba protonów określa <strong>liczbę atomową</strong>, a więc rodzaj pierwiastka. Izotopy tego samego pierwiastka mają inną liczbę neutronów.</p>', 25],
                    ['Uklad okresowy', '<h2>Jak czytać układ okresowy?</h2><p>Pierwiastki są uporządkowane według rosnącej liczby atomowej. Wiersze nazywamy <strong>okresami</strong>, a kolumny <strong>grupami</strong>.</p><h3>Co można odczytać z położenia?</h3><ul><li>numer okresu wskazuje liczbę zajętych powłok elektronowych w uproszczonym modelu;</li><li>pierwiastki w jednej grupie często mają podobne właściwości;</li><li>metale znajdują się głównie po lewej i w środku, a niemetale po prawej stronie.</li></ul><p>Porównując położenie dwóch pierwiastków, szukaj podobieństw w ich budowie i reaktywności.</p>', 30],
                    ['Wiazania i reakcje', '<h2>Jak atomy łączą się ze sobą?</h2><p>W wiązaniu <strong>jonowym</strong> elektrony są przenoszone między atomami, a przeciwnie naładowane jony przyciągają się. W wiązaniu <strong>kowalencyjnym</strong> atomy współdzielą pary elektronowe.</p><h3>Równanie reakcji</h3><p>Reakcja chemiczna zamienia substraty w produkty. Liczba atomów każdego pierwiastka musi być taka sama po obu stronach równania, zgodnie z zasadą zachowania masy.</p><p>Przykład: <strong>2H₂ + O₂ → 2H₂O</strong>. Współczynniki bilansują liczbę atomów; indeksów we wzorach substancji nie zmieniamy.</p>', 35],
                ],
                'questions' => [
                    ['Co okresla liczba atomowa?', 'Liczbe protonow w atomie'],
                    ['Gdzie znajduja sie protony?', 'W jadrze atomu'],
                    ['Co przedstawia rownanie reakcji?', 'Substraty i produkty przemiany'],
                ],
            ],
            [
                'category' => "Nauki \u{015B}cis\u{0142}e",
                'title' => "Matematyka \u{2013} podstawy",
                'description' => 'Dzialania arytmetyczne, ulamek, procenty, rownania i podstawy geometrii.',
                'difficulty' => 'beginner',
                'exam_title' => 'Egzamin: matematyka - podstawy',
                'lessons' => [
                    ['Dzialania arytmetyczne', '<h2>Kolejność wykonywania działań</h2><p>W wyrażeniu najpierw obliczamy nawiasy, następnie potęgi i pierwiastki, później mnożenie i dzielenie, a na końcu dodawanie i odejmowanie. Działania o tym samym priorytecie wykonujemy od lewej do prawej.</p><h3>Przykład</h3><p><strong>3 + 2 × 5 = 13</strong>, ponieważ najpierw mnożymy 2 × 5. Zapis <strong>(3 + 2) × 5 = 25</strong> zmienia kolejność przez nawias.</p><p>Przed obliczaniem długiego wyrażenia zaznacz działania, które trzeba wykonać jako pierwsze.</p>', 25],
                    ['Ulamki i procenty', '<h2>Ułamek jako część całości</h2><p>W ułamku <strong>3/4</strong> licznik 3 mówi, ile części bierzemy, a mianownik 4 — na ile równych części podzielono całość. Przy dodawaniu ułamków sprowadź je do wspólnego mianownika.</p><h3>Procent</h3><p>Procent to setna część całości: <strong>20% = 0,2</strong>. Aby obliczyć 20% z 150, wykonaj działanie <strong>0,2 × 150 = 30</strong>.</p><ul><li>10% z liczby to jedna dziesiąta tej liczby;</li><li>50% to połowa;</li><li>100% to całość.</li></ul>', 30],
                    ['Rownania i geometria', '<h2>Równanie jako równowaga</h2><p>Rozwiązując równanie, wykonujemy tę samą operację po obu stronach znaku równości. Dzięki temu zachowujemy równowagę i możemy stopniowo wyznaczyć niewiadomą.</p><h3>Przykład: x + 5 = 12</h3><ol><li>Odejmij 5 po obu stronach.</li><li>Otrzymasz x = 7.</li><li>Sprawdź: 7 + 5 = 12.</li></ol><p>Pole prostokąta obliczamy ze wzoru <strong>P = a × b</strong>, a obwód jako sumę długości jego boków. Zapisuj jednostki i sprawdzaj, czy wynik ma sens.</p>', 35],
                ],
                'questions' => [
                    ['Jaka jest wartosc 25 procent z 200?', '50'],
                    ['Co nalezy zachowac przy przeksztalcaniu rownania?', 'Rownowage obu stron'],
                    ['Co wykonuje sie przed dodawaniem?', 'Mnozenie i dzielenie'],
                ],
            ],
            [
                'category' => "Nauki \u{015B}cis\u{0142}e",
                'title' => 'Podstawy fizyki',
                'description' => 'Wielkosci fizyczne, ruch, sily, energia i podstawy mechaniki.',
                'difficulty' => 'beginner',
                'exam_title' => 'Egzamin: podstawy fizyki',
                'lessons' => [
                    ['Wielkosci i jednostki', '<h2>Jak opisać pomiar?</h2><p>Wynik pomiaru składa się z wartości liczbowej i jednostki. Sama liczba nie wystarcza: zapis „5” nie mówi, czy chodzi o metry, sekundy czy kilogramy.</p><table><tbody><tr><th>Wielkość</th><th>Jednostka SI</th><th>Symbol</th></tr><tr><td>Długość</td><td>metr</td><td>m</td></tr><tr><td>Czas</td><td>sekunda</td><td>s</td></tr><tr><td>Masa</td><td>kilogram</td><td>kg</td></tr><tr><td>Temperatura</td><td>kelwin</td><td>K</td></tr></tbody></table><p>Przed pomiarem sprawdź zakres przyrządu i zapisuj wynik z właściwą jednostką.</p>', 25],
                    ['Ruch i predkosc', '<h2>Droga, czas i prędkość</h2><p>Ruch opisujemy między innymi przez drogę i czas. Średnia prędkość informuje, jaką drogę ciało pokonuje przeciętnie w jednostce czasu.</p><p><strong>v = s / t</strong>, gdzie <em>v</em> oznacza prędkość, <em>s</em> drogę, a <em>t</em> czas. Jeśli rowerzysta pokona 12 km w 1 godzinę, jego średnia prędkość wynosi 12 km/h.</p><h3>Sprawdź jednostki</h3><p>Droga w metrach i czas w sekundach dają prędkość w m/s. Przed obliczeniem upewnij się, że jednostki są zgodne.</p>', 35],
                    ['Sila i energia', '<h2>Siła zmienia ruch</h2><p>Siła opisuje oddziaływanie między ciałami. Ma wartość, kierunek i zwrot, a jej jednostką w układzie SI jest niuton (<strong>N</strong>). Siła może zmienić prędkość lub kierunek ruchu.</p><h3>Energia</h3><p>Energia opisuje zdolność do wykonania pracy. Występuje między innymi jako energia kinetyczna związana z ruchem i potencjalna związana z położeniem.</p><blockquote>Energia może zmieniać postać, na przykład energia potencjalna spadającego przedmiotu przechodzi w kinetyczną.</blockquote>', 40],
                ],
                'questions' => [
                    ['Jaka jest podstawowa jednostka dlugosci w SI?', 'Metr'],
                    ['Jak obliczyc srednia predkosc?', 'Podzielic droge przez czas'],
                    ['Jaka jednostka opisuje sile?', 'Newton'],
                ],
            ],
            [
                'category' => 'Historia',
                'title' => "Historia \u{015B}wiata",
                'description' => 'Kluczowe epoki i procesy historyczne od starozytnosci do czasow nowozytnych.',
                'difficulty' => 'beginner',
                'exam_title' => 'Egzamin: historia swiata',
                'lessons' => [
                    ['Cywilizacje starozytne', '<h2>Rolnictwo i miasta</h2><p>W dolinach wielkich rzek regularny dostęp do wody sprzyjał rolnictwu i powstawaniu osad. Nad Nilem, Tygrysem i Eufratem rozwijały się miasta, administracja oraz pismo.</p><h3>Dlaczego rzeki były ważne?</h3><ul><li>umożliwiały nawadnianie pól;</li><li>ułatwiały transport ludzi i towarów;</li><li>tworzyły żyzne tereny do uprawy.</li></ul><p>Większe społeczności potrzebowały sposobów gromadzenia zapasów, ustalania podatków i zapisywania decyzji. Jedną z odpowiedzi stał się rozwój administracji i pisma.</p>', 35],
                    ['Grecja i Rzym', '<h2>Dwa ośrodki antycznego świata</h2><p>Starożytna Grecja składała się z wielu polis. Ateny kojarzymy z rozwojem demokracji obywatelskiej, filozofii i teatru, choć prawa polityczne nie obejmowały wszystkich mieszkańców.</p><h3>Dziedzictwo Rzymu</h3><p>Rzym rozbudował sieć dróg, akweduktów i miast. Rzymskie prawo oraz administracja wpłynęły na późniejsze państwa europejskie.</p><table><tbody><tr><th>Grecja</th><th>Rzym</th></tr><tr><td>Polis i filozofia</td><td>Prawo i administracja</td></tr><tr><td>Teatr i igrzyska</td><td>Drogi i akwedukty</td></tr></tbody></table>', 35],
                    ['Sredniowiecze i nowozytnosc', '<h2>Zmiana epok i obieg wiedzy</h2><p>Średniowieczna Europa była kształtowana przez lokalne monarchie, Kościół, miasta i rozwój handlu. W późnym średniowieczu rosło znaczenie ośrodków miejskich i edukacji.</p><h3>Renesans i druk</h3><p>Renesans na nowo zainteresował twórców kulturą antyczną i obserwacją świata. Rozpowszechnienie druku ułatwiło kopiowanie książek, dzięki czemu idee mogły docierać do większej liczby odbiorców.</p><blockquote>Przy analizie wydarzenia uwzględnij jego przyczyny, przebieg i skutki.</blockquote>', 40],
                ],
                'questions' => [
                    ['Gdzie rozwijala sie cywilizacja starozytnego Egiptu?', 'W dolinie Nilu'],
                    ['Z czym kojarzone sa starozytne Ateny?', 'Z demokracja i filozofia'],
                    ['Z czym wiaze sie renesans?', 'Z odnowieniem zainteresowania kultura antyczna'],
                ],
            ],
            [
                'category' => 'Informatyka',
                'title' => "Podstawy cyberbezpiecze\u{0144}stwa",
                'description' => 'Hasla, uwierzytelnianie, phishing, aktualizacje i kopie zapasowe.',
                'difficulty' => 'beginner',
                'exam_title' => 'Egzamin: podstawy cyberbezpieczenstwa',
                'lessons' => [
                    ['Silne hasla i uwierzytelnianie', '<h2>Ochrona dostępu do konta</h2><p>Używaj długiego i unikalnego hasła do każdego serwisu. Powtórzenie hasła sprawia, że wyciek z jednej strony może zagrozić pozostałym kontom.</p><h3>Dodatkowe zabezpieczenia</h3><ul><li>menedżer haseł pomaga tworzyć i przechowywać różne hasła;</li><li>uwierzytelnianie wieloskładnikowe dodaje drugi etap logowania;</li><li>kody odzyskiwania przechowuj w bezpiecznym miejscu.</li></ul><p>Nie przekazuj kodu logowania osobie, która kontaktuje się z tobą przez telefon lub wiadomość.</p>', 30],
                    ['Phishing i socjotechnika', '<h2>Jak działa phishing?</h2><p>Phishing to próba wyłudzenia danych lub pieniędzy przez podszywanie się pod zaufaną osobę albo instytucję. Wiadomość może wywoływać presję czasu i zachęcać do kliknięcia linku lub otwarcia załącznika.</p><h3>Przed reakcją sprawdź</h3><ol><li>dokładny adres nadawcy, nie tylko wyświetlaną nazwę;</li><li>adres strony po najechaniu na link;</li><li>czy prośba o hasło lub płatność jest spodziewana;</li><li>wiadomość innym, znanym kanałem.</li></ol><blockquote>Nie otwieraj podejrzanego załącznika i nie wpisuj danych po przejściu z nieoczekiwanej wiadomości.</blockquote>', 35],
                    ['Aktualizacje i kopie zapasowe', '<h2>Ograniczanie skutków awarii</h2><p>Aktualizacje systemu i aplikacji często naprawiają znane luki bezpieczeństwa. Instaluj je z oficjalnych źródeł i nie odkładaj ich bez potrzeby.</p><h3>Kopie zapasowe</h3><p>Kopia zapasowa pozwala odtworzyć dane po awarii, przypadkowym usunięciu lub ataku. Przy ważnych plikach stosuj więcej niż jedną kopię, w tym kopię odłączoną od komputera.</p><ul><li>ustal, które dane wymagają ochrony;</li><li>wykonuj kopie regularnie;</li><li>okresowo sprawdzaj, czy można je odtworzyć.</li></ul>', 30],
                ],
                'questions' => [
                    ['Jakie powinno byc bezpieczne haslo?', 'Dlugie i unikalne dla kazdego serwisu'],
                    ['Na czym polega phishing?', 'Na podszywaniu sie w celu wyludzenia danych'],
                    ['Po co tworzy sie kopie zapasowe?', 'Aby odzyskac dane po awarii lub ataku'],
                ],
            ],
            [
                'category' => 'Biznes i ekonomia',
                'title' => 'Podstawy zarzadzania projektami',
                'description' => 'Planowanie zakresu, harmonogramu, ryzyka i komunikacji w projekcie.',
                'difficulty' => 'beginner',
                'exam_title' => 'Egzamin: zarzadzanie projektami',
                'lessons' => [
                    ['Cele i zakres projektu', '<h2>Po co określać zakres?</h2><p>Zakres opisuje, co projekt ma dostarczyć i jakie prace są potrzebne. Jasny cel pomaga zespołowi podejmować decyzje, a kryteria sukcesu pozwalają sprawdzić, czy rezultat spełnia potrzeby odbiorców.</p><h3>Ustal na początku</h3><ul><li>problem i grupę odbiorców;</li><li>rezultat, który ma powstać;</li><li>elementy poza zakresem;</li><li>warunki akceptacji wyniku.</li></ul><p>Zmiany zakresu zapisuj i oceniaj pod kątem czasu, kosztu oraz wpływu na pozostałe zadania.</p>', 25],
                    ['Harmonogram i zadania', '<h2>Od celu do planu pracy</h2><p>Podziel rezultat projektu na mniejsze, możliwe do sprawdzenia zadania. Każde zadanie powinno mieć osobę odpowiedzialną, szacowany czas i konkretny rezultat.</p><h3>Zależności i terminy</h3><p>Niektóre prace można wykonywać równolegle, inne dopiero po zakończeniu wcześniejszego etapu. Zaznacz te zależności w harmonogramie i uwzględnij czas na przegląd oraz poprawki.</p><ol><li>Wypisz zadania.</li><li>Ustal ich kolejność.</li><li>Oszacuj czas i przypisz właścicieli.</li><li>Regularnie aktualizuj postęp.</li></ol>', 30],
                    ['Ryzyko i komunikacja', '<h2>Przewidywanie ryzyka</h2><p>Ryzyko to niepewne zdarzenie, które może wpłynąć na cel projektu. Dla każdego istotnego ryzyka opisz prawdopodobieństwo, możliwy skutek i plan reakcji.</p><h3>Prosty rejestr ryzyk</h3><table><tbody><tr><th>Ryzyko</th><th>Wpływ</th><th>Reakcja</th></tr><tr><td>Opóźnienie dostawy</td><td>Przesunięcie terminu</td><td>Wskazać dostawcę zapasowego</td></tr><tr><td>Brak dostępności osoby</td><td>Blokada zadania</td><td>Przekazać wiedzę zastępcy</td></tr></tbody></table><p>Ustal rytm krótkich aktualizacji. Komunikuj zmianę, jej wpływ i potrzebną decyzję, zanim problem zatrzyma dalsze prace.</p>', 30],
                ],
                'questions' => [
                    ['Co okresla zakres projektu?', 'Cele, rezultaty i granice prac'],
                    ['Po co dzieli sie projekt na zadania?', 'Aby zaplanowac prace i przypisac odpowiedzialnosci'],
                    ['Co pomaga ograniczac ryzyko projektu?', 'Identyfikacja ryzyk i planowanie reakcji'],
                ],
            ],
            [
                'category' => 'Biznes i ekonomia',
                'title' => 'Podstawy finansow osobistych',
                'description' => 'Budzet domowy, oszczedzanie, koszty kredytu i planowanie finansowe.',
                'difficulty' => 'beginner',
                'exam_title' => 'Egzamin: finanse osobiste',
                'lessons' => [
                    ['Budzet i przeplywy pieniezne', '<h2>Dochody i wydatki</h2><p>Budżet domowy pokazuje, ile pieniędzy wpływa i na co są wydawane w określonym czasie. Zapisuj również nieregularne opłaty, aby uniknąć zaskoczenia w miesiącu ich płatności.</p><h3>Podział wydatków</h3><ul><li><strong>Stałe:</strong> czynsz, abonamenty, raty.</li><li><strong>Zmienne:</strong> jedzenie, transport, rozrywka.</li><li><strong>Okresowe:</strong> ubezpieczenie, naprawy, wyjazdy.</li></ul><p>Porównuj plan z rzeczywistymi wydatkami. Różnica pokazuje, gdzie warto skorygować założenia.</p>', 25],
                    ['Oszczedzanie i poduszka finansowa', '<h2>Rezerwa na nieprzewidziane wydatki</h2><p>Poduszka finansowa pomaga pokryć nagłe koszty, takie jak naprawa sprzętu lub przerwa w dochodach. Buduj ją stopniowo i przechowuj osobno od pieniędzy na bieżące zakupy.</p><h3>Jak zacząć?</h3><ol><li>Ustal kwotę, która jest dla ciebie osiągalna.</li><li>Wybierz stałą kwotę odkładaną po otrzymaniu dochodu.</li><li>Przechowuj rezerwę w miejscu, do którego masz dostęp w nagłej sytuacji.</li><li>Używaj jej na potrzeby awaryjne i uzupełniaj po wykorzystaniu.</li></ol><p>Wysokość celu dopasuj do własnych kosztów, źródeł dochodu i sytuacji życiowej.</p>', 30],
                    ['Kredyt i koszt pozyczania', '<h2>Rata to nie cały koszt</h2><p>Przed podpisaniem umowy sprawdź oprocentowanie, prowizje, dodatkowe opłaty i całkowitą kwotę do spłaty. Porównuj oferty dla tej samej kwoty i okresu, bo niższa rata może wynikać z dłuższego czasu spłaty.</p><h3>Przed decyzją sprawdź</h3><ul><li>całkowity koszt zobowiązania;</li><li>wysokość i liczbę rat;</li><li>warunki wcześniejszej spłaty;</li><li>wpływ raty na miesięczny budżet.</li></ul><blockquote>Przed przyjęciem zobowiązania upewnij się, że budżet uwzględnia też podstawowe wydatki i rezerwę.</blockquote>', 30],
                ],
                'questions' => [
                    ['Co pokazuje budzet domowy?', 'Dochody i wydatki w okreslonym czasie'],
                    ['Czemu sluzy poduszka finansowa?', 'Pokryciu nieprzewidzianych wydatkow'],
                    ['Co warto porownac przed zaciagnieciem kredytu?', 'Calkowity koszt, oprocentowanie i oplaty'],
                ],
            ],
            [
                'category' => 'Informatyka',
                'title' => 'Podstawy tworzenia stron internetowych',
                'description' => 'Struktura HTML, style CSS i podstawy interakcji w JavaScript.',
                'difficulty' => 'beginner',
                'exam_title' => 'Egzamin: tworzenie stron internetowych',
                'lessons' => [
                    ['Struktura dokumentu HTML', '<h2>HTML opisuje treść</h2><p>HTML nadaje treści strony strukturę i znaczenie. Nagłówki porządkują temat, akapity grupują myśli, a listy przedstawiają elementy lub kroki.</p><h3>Semantyczne elementy</h3><ul><li><code>&lt;main&gt;</code> oznacza główną zawartość;</li><li><code>&lt;nav&gt;</code> grupuje nawigację;</li><li><code>&lt;button&gt;</code> opisuje działanie, a <code>&lt;a&gt;</code> prowadzi do zasobu.</li></ul><p>Dobieraj element na podstawie jego roli, nie tylko wyglądu. Dzięki temu strona jest czytelniejsza dla przeglądarek i technologii asystujących.</p>', 30],
                    ['Style i uklad CSS', '<h2>Reguły stylów</h2><p>CSS określa wygląd elementów HTML. Selektor wskazuje elementy, a deklaracje ustawiają ich właściwości, na przykład kolor lub odstęp.</p><p>Przykład: <code>.card { padding: 1rem; }</code> dodaje odstęp wewnętrzny elementom z klasą <code>card</code>.</p><h3>Układ i responsywność</h3><ul><li>Flexbox układa elementy w jednym wymiarze.</li><li>Grid pozwala tworzyć układ w wierszach i kolumnach.</li><li>Media queries dopasowują reguły do szerokości ekranu.</li></ul><p>Najpierw zadbaj o czytelny układ na małym ekranie, a potem rozszerz go dla większych widoków.</p>', 35],
                    ['Interakcje w JavaScript', '<h2>Zdarzenia i stan strony</h2><p>JavaScript może reagować na działania użytkownika, takie jak kliknięcie, wpisanie tekstu lub wysłanie formularza. Zdarzenie uruchamia funkcję obsługi, która może sprawdzić dane i zaktualizować widok.</p><h3>Przykładowy przebieg</h3><ol><li>Użytkownik wybiera przycisk.</li><li>Kod odczytuje potrzebne dane.</li><li>Program zmienia stan lub pokazuje wynik.</li></ol><p>Wydzielaj powtarzalne działania do małych funkcji i nazywaj je zgodnie z efektem, jaki wykonują. Sprawdzaj też, co ma się stać przy pustych lub błędnych danych.</p>', 35],
                ],
                'questions' => [
                    ['Do czego sluzy HTML?', 'Do opisu struktury i znaczenia tresci'],
                    ['Co okresla CSS?', 'Wyglad i uklad elementow strony'],
                    ['Na co moze reagowac JavaScript?', 'Na zdarzenia i dzialania uzytkownika'],
                ],
            ],
            [
                'category' => 'Historia',
                'title' => 'Historia Polski w XX wieku',
                'description' => 'Najwazniejsze przemiany polityczne i spoleczne Polski w XX wieku.',
                'difficulty' => 'intermediate',
                'exam_title' => 'Egzamin: historia Polski w XX wieku',
                'lessons' => [
                    ['Droga do niepodleglosci', '<h2>Koniec zaborów</h2><p>Pod koniec I wojny światowej osłabły państwa zaborcze, a układ sił w Europie szybko się zmieniał. Polacy podejmowali działania polityczne i wojskowe, by odbudować własne państwo.</p><h3>Odbudowa instytucji</h3><p>Po odzyskaniu niepodległości trzeba było połączyć ziemie, które przez lata funkcjonowały w różnych systemach prawnych i gospodarczych. Tworzono administrację, wojsko, szkoły i wspólną walutę.</p><ul><li>integracja regionów po zaborach;</li><li>organizacja władz państwowych;</li><li>budowa wspólnego systemu prawa.</li></ul>', 30],
                    ['II wojna swiatowa i okupacja', '<h2>Wrzesień 1939 roku</h2><p>1 września 1939 roku III Rzesza zaatakowała Polskę, a 17 września wkroczył Związek Radziecki. Państwo znalazło się pod okupacją dwóch mocarstw.</p><h3>Życie pod okupacją</h3><p>Okupanci stosowali represje, prowadzili deportacje i niszczyli polskie instytucje. Mimo terroru działało podziemie, tajne nauczanie i struktury Polskiego Państwa Podziemnego.</p><blockquote>Przy analizie okupacji odróżniaj działania okupantów, sytuację ludności cywilnej i formy oporu.</blockquote>', 35],
                    ['Powojenna Polska i przemiany', '<h2>Państwo po wojnie</h2><p>Po II wojnie światowej Polska znalazła się w strefie wpływów Związku Radzieckiego. Wprowadzono system komunistyczny, ograniczano pluralizm polityczny i podporządkowano państwo władzom partii.</p><h3>Droga do przemian</h3><ul><li>protesty robotnicze ujawniały społeczne napięcia;</li><li>opozycja i związki zawodowe organizowały działania na rzecz zmian;</li><li>rozmowy Okrągłego Stołu i wybory z 1989 roku rozpoczęły zmianę ustroju.</li></ul><p>Rok 1989 jest ważną cezurą przejścia od systemu komunistycznego do demokratycznych przemian.</p>', 35],
                ],
                'questions' => [
                    ['Kiedy Polska odzyskala niepodleglosc po zaborach?', 'Po zakonczeniu I wojny swiatowej'],
                    ['Kiedy rozpoczela sie agresja na Polske w II wojnie swiatowej?', 'We wrzesniu 1939 roku'],
                    ['Z jakim rokiem wiaza sie przemiany ustrojowe w Polsce?', 'Z rokiem 1989'],
                ],
            ],
            [
                'category' => "Nauki \u{015B}cis\u{0142}e",
                'title' => 'Ekologia i ochrona srodowiska',
                'description' => 'Ekosystemy, obieg materii, bioroznorodnosc i zrownowazone gospodarowanie zasobami.',
                'difficulty' => 'beginner',
                'exam_title' => 'Egzamin: ekologia i ochrona srodowiska',
                'lessons' => [
                    ['Ekosystem i zaleznosci', '<h2>Żywe organizmy i środowisko</h2><p>Ekosystem tworzą organizmy oraz warunki, w których żyją. W lesie należą do niego rośliny, zwierzęta, grzyby, gleba, woda i światło.</p><h3>Role w łańcuchu pokarmowym</h3><ul><li><strong>Producenci</strong>, na przykład rośliny, wytwarzają materię organiczną.</li><li><strong>Konsumenci</strong> pobierają ją, zjadając rośliny lub inne organizmy.</li><li><strong>Destruenci</strong> rozkładają szczątki i zwracają składniki do środowiska.</li></ul><p>Łańcuchy pokarmowe łączą się w sieci. Zmiana liczebności jednego gatunku może wpłynąć na pozostałe elementy ekosystemu.</p>', 25],
                    ['Bioroznorodnosc i ochrona przyrody', '<h2>Różnorodność życia</h2><p>Bioróżnorodność obejmuje różnice między organizmami na poziomie genów, gatunków i ekosystemów. Zapewnia między innymi zapylanie roślin, żyzne gleby i odporność ekosystemów na zmiany.</p><h3>Co jej zagraża?</h3><ul><li>utrata i fragmentacja siedlisk;</li><li>zanieczyszczenie oraz nadmierna eksploatacja;</li><li>gatunki inwazyjne i zmiany klimatu.</li></ul><p>Ochrona siedlisk, odtwarzanie terenów przyrodniczych i odpowiedzialne korzystanie z zasobów pomagają ograniczać te zagrożenia.</p>', 30],
                    ['Zasoby i zrownowazony rozwoj', '<h2>Korzystanie z zasobów</h2><p>Zrównoważony rozwój łączy potrzeby ludzi z ochroną środowiska i odpowiedzialnym gospodarowaniem zasobami. Woda, gleba, lasy i surowce mają ograniczoną dostępność albo potrzebują czasu na odnowienie.</p><h3>Codzienne działania</h3><ol><li>Ograniczaj marnowanie żywności i wody.</li><li>Naprawiaj i używaj rzeczy ponownie, zanim kupisz nowe.</li><li>Segreguj odpady zgodnie z lokalnymi zasadami.</li><li>Oszczędzaj energię i wybieraj trwałe produkty.</li></ol><p>Małe decyzje mają większy efekt, gdy są podejmowane regularnie przez wiele osób.</p>', 30],
                ],
                'questions' => [
                    ['Co obejmuje ekosystem?', 'Organizmy i ich srodowisko'],
                    ['Co wspiera zachowanie bioroznorodnosci?', 'Ochrona siedlisk'],
                    ['Jaki skutek ma ponowne wykorzystanie materialow?', 'Zmniejsza ilosc odpadow'],
                ],
            ],
        ];

        foreach ($courseData as $courseIndex => $data) {
            $category = Category::firstOrCreate(
                ['name' => $data['category']],
                ['description' => 'Kategoria kursow: '.$data['category'].'.'],
            );

            $course = Course::updateOrCreate(
                ['title' => $data['title']],
                [
                    'description' => $data['description'],
                    'category_id' => $category->id,
                    'instructor_id' => $instructors[$courseIndex % $instructors->count()]->id,
                    'difficulty' => $data['difficulty'] ?? 'beginner',
                ],
            );

            $lessons = [];

            foreach ($data['lessons'] as $position => [$title, $content, $estimatedTime]) {
                $lessons[] = $course->lessons()->updateOrCreate(
                    ['position' => $position + 1],
                    [
                        'title' => $title,
                        'content' => $content,
                        'position' => $position + 1,
                        'estimated_time' => $estimatedTime,
                    ],
                );
            }

            $exam = Exam::updateOrCreate(
                ['course_id' => $course->id, 'position' => 1],
                [
                    'title' => $data['exam_title'] ?? 'Egzamin: '.$data['title'],
                    'description' => 'Sprawdzenie wiedzy z kursu '.$data['title'].'.',
                    'passing_percentage' => 60,
                    'position' => 1,
                    'duration_minutes' => 20,
                    'max_attempts' => 3,
                ],
            );

            $lessonIds = collect($lessons)->pluck('id')->all();
            $course->requiredLessons()->sync($lessonIds);
            $course->requiredExams()->sync([$exam->id]);
            $exam->requiredLessons()->sync($lessonIds);

            foreach ($data['questions'] as $position => [$questionContent, $correctAnswer]) {
                $question = $exam->questions()->updateOrCreate(
                    ['position' => $position + 1],
                    ['content' => $questionContent],
                );

                $answers = [$correctAnswer, 'Brak znaczenia w tym kontekscie', 'Niepoprawna definicja', 'Zadna z powyzszych odpowiedzi'];

                foreach ($answers as $answerPosition => $answerContent) {
                    $question->answers()->updateOrCreate(
                        ['content' => $answerContent],
                        ['is_correct' => $answerPosition === 0],
                    );
                }
            }

            if ($data['preview_completed'] ?? false) {
                $now = now();
                $student->courses()->syncWithoutDetaching([$course->id]);
                $student->courses()->updateExistingPivot($course->id, [
                    'completed' => true,
                    'completed_at' => $now->format('H:i:s'),
                ]);

                foreach ($lessons as $lesson) {
                    $student->lessons()->syncWithoutDetaching([$lesson->id]);
                    $student->lessons()->updateExistingPivot($lesson->id, [
                        'completed' => true,
                        'completed_at' => $now->format('H:i:s'),
                    ]);
                }

                $attempt = ExamAttempt::updateOrCreate(
                    ['exam_id' => $exam->id, 'user_id' => $student->id],
                    [
                        'correct_answers' => count($data['questions']),
                        'total_questions' => count($data['questions']),
                        'percentage' => 100,
                        'passed' => true,
                        'started_at' => $now,
                        'completed_at' => $now,
                        'duration_minutes' => 20,
                    ],
                );

                foreach ($exam->questions()->with('answers')->get() as $question) {
                    $correctAnswer = $question->answers->firstWhere('is_correct', true);

                    $attempt->answers()->updateOrCreate(
                        ['exam_question_id' => $question->id],
                        [
                            'exam_answer_id' => $correctAnswer->id,
                            'question_content' => $question->content,
                            'answer_content' => $correctAnswer->content,
                            'is_correct' => true,
                        ],
                    );
                }
            }
        }
    }
}
