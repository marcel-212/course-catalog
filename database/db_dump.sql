-- --------------------------------------------------------
-- Docelowy silnik:               MySQL / MariaDB
-- System operacyjny serwera:    
-- HeidiSQL Wersja:              12.21.0.7344
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Zrzut struktury bazy danych database
CREATE DATABASE IF NOT EXISTS `database`;
USE `database`;
;

-- Zrzut struktury tabela database.cache
CREATE TABLE IF NOT EXISTS `cache` (`key` varchar(255) not null, `value` text not null, `expiration` BIGINT UNSIGNED not null, primary key (`key`));
;
CREATE INDEX `cache_expiration_index` on `cache` (`expiration`);

-- Zrzucanie danych dla tabeli database.cache: 2 rows
REPLACE INTO `cache` (`key`, `value`, `expiration`) VALUES
	('laravel-cache-testowy@test.test|127.0.0.1', 'i:1;', 1797025834),
	('laravel-cache-testowy@test.test|127.0.0.1:timer', 'i:1797025834;', 1797025834);

-- Zrzut struktury tabela database.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (`key` varchar(255) not null, `owner` varchar(255) not null, `expiration` BIGINT UNSIGNED not null, primary key (`key`));
;
CREATE INDEX `cache_locks_expiration_index` on `cache_locks` (`expiration`);

-- Zrzucanie danych dla tabeli database.cache_locks: 0 rows

-- Zrzut struktury tabela database.categories
CREATE TABLE IF NOT EXISTS `categories` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `name` varchar(255) not null, `description` varchar(255), `created_at` datetime, `updated_at` datetime);
CREATE UNIQUE INDEX `categories_name_unique` on `categories` (`name`);

-- Zrzucanie danych dla tabeli database.categories: 5 rows
REPLACE INTO `categories` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
	(1, 'Języki obce', 'Kategoria kursów: języki obce.', '2026-12-11 21:49:12', '2026-12-11 21:49:12'),
	(2, 'Informatyka', 'Kategoria kursów: informatyka.', '2026-12-11 21:49:12', '2026-12-11 21:49:12'),
	(3, 'Nauki ścisłe', 'Kategoria kursów: nauki ścisłe.', '2026-12-11 21:49:12', '2026-12-11 21:49:12'),
	(4, 'Historia', 'Kategoria kursów: historia.', '2026-12-11 21:49:12', '2026-12-11 21:49:12'),
	(5, 'Biznes i ekonomia', 'Kategoria kursów: biznes i ekonomia.', '2026-12-11 21:49:12', '2026-12-11 21:49:12');

-- Zrzut struktury tabela database.course_required_exams
CREATE TABLE IF NOT EXISTS `course_required_exams` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `course_id` BIGINT UNSIGNED not null, `exam_id` BIGINT UNSIGNED not null, `created_at` datetime, `updated_at` datetime, foreign key(`course_id`) references `courses`(`id`) on delete cascade, foreign key(`exam_id`) references `exams`(`id`) on delete cascade);
CREATE UNIQUE INDEX `course_required_exams_course_id_exam_id_unique` on `course_required_exams` (`course_id`, `exam_id`);

-- Zrzucanie danych dla tabeli database.course_required_exams: 10 rows
REPLACE INTO `course_required_exams` (`id`, `course_id`, `exam_id`, `created_at`, `updated_at`) VALUES
	(1, 3, 3, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(2, 5, 5, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(3, 4, 4, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(4, 1, 1, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(5, 8, 8, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(6, 6, 6, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(7, 10, 10, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(8, 7, 7, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(9, 2, 2, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(10, 9, 9, '2026-12-11 22:31:52', '2026-12-11 22:31:52');

-- Zrzut struktury tabela database.course_required_lessons
CREATE TABLE IF NOT EXISTS `course_required_lessons` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `course_id` BIGINT UNSIGNED not null, `lesson_id` BIGINT UNSIGNED not null, `created_at` datetime, `updated_at` datetime, foreign key(`course_id`) references `courses`(`id`) on delete cascade, foreign key(`lesson_id`) references `lessons`(`id`) on delete cascade);
CREATE UNIQUE INDEX `course_required_lessons_course_id_lesson_id_unique` on `course_required_lessons` (`course_id`, `lesson_id`);

-- Zrzucanie danych dla tabeli database.course_required_lessons: 30 rows
REPLACE INTO `course_required_lessons` (`id`, `course_id`, `lesson_id`, `created_at`, `updated_at`) VALUES
	(1, 3, 7, '2026-12-11 21:57:27', '2026-12-11 21:57:27'),
	(2, 3, 8, '2026-12-11 21:57:31', '2026-12-11 21:57:31'),
	(3, 3, 9, '2026-12-11 21:57:34', '2026-12-11 21:57:34'),
	(4, 5, 14, '2026-12-11 22:15:04', '2026-12-11 22:15:04'),
	(5, 5, 13, '2026-12-11 22:15:08', '2026-12-11 22:15:08'),
	(6, 5, 15, '2026-12-11 22:15:11', '2026-12-11 22:15:11'),
	(7, 4, 12, '2026-12-11 22:15:36', '2026-12-11 22:15:36'),
	(8, 4, 11, '2026-12-11 22:15:38', '2026-12-11 22:15:38'),
	(9, 4, 10, '2026-12-11 22:15:42', '2026-12-11 22:15:42'),
	(10, 1, 2, '2026-12-11 22:15:51', '2026-12-11 22:15:51'),
	(11, 1, 3, '2026-12-11 22:16:04', '2026-12-11 22:16:04'),
	(12, 1, 1, '2026-12-11 22:16:08', '2026-12-11 22:16:08'),
	(13, 8, 23, '2026-12-11 22:16:18', '2026-12-11 22:16:18'),
	(14, 8, 24, '2026-12-11 22:16:22', '2026-12-11 22:16:22'),
	(15, 8, 22, '2026-12-11 22:16:25', '2026-12-11 22:16:25'),
	(16, 6, 18, '2026-12-11 22:27:05', '2026-12-11 22:27:05'),
	(17, 6, 17, '2026-12-11 22:27:08', '2026-12-11 22:27:08'),
	(18, 6, 16, '2026-12-11 22:27:11', '2026-12-11 22:27:11'),
	(19, 10, 30, '2026-12-11 22:30:32', '2026-12-11 22:30:32'),
	(20, 10, 29, '2026-12-11 22:30:35', '2026-12-11 22:30:35'),
	(21, 10, 28, '2026-12-11 22:30:38', '2026-12-11 22:30:38'),
	(22, 7, 21, '2026-12-11 22:30:54', '2026-12-11 22:30:54'),
	(23, 7, 20, '2026-12-11 22:30:57', '2026-12-11 22:30:57'),
	(24, 7, 19, '2026-12-11 22:31:00', '2026-12-11 22:31:00'),
	(25, 2, 6, '2026-12-11 22:31:16', '2026-12-11 22:31:16'),
	(26, 2, 5, '2026-12-11 22:31:19', '2026-12-11 22:31:19'),
	(27, 2, 4, '2026-12-11 22:31:22', '2026-12-11 22:31:22'),
	(28, 9, 27, '2026-12-11 22:31:39', '2026-12-11 22:31:39'),
	(29, 9, 26, '2026-12-11 22:31:42', '2026-12-11 22:31:42'),
	(30, 9, 25, '2026-12-11 22:31:46', '2026-12-11 22:31:46');

-- Zrzut struktury tabela database.courses
CREATE TABLE IF NOT EXISTS `courses` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `title` varchar(255) not null, `description` text not null, `category_id` BIGINT UNSIGNED not null, `difficulty` varchar(255) NOT NULL CHECK (`difficulty` in ('beginner', 'easy', 'intermediate', 'advanced', 'expert')), `created_at` datetime, `updated_at` datetime, `deleted_at` datetime, foreign key(`category_id`) references `categories`(`id`) on delete restrict);

-- Zrzucanie danych dla tabeli database.courses: 10 rows
REPLACE INTO `courses` (`id`, `title`, `description`, `category_id`, `difficulty`, `created_at`, `updated_at`, `deleted_at`) VALUES
	(1, 'Podstawy języka japońskiego', 'Wprowadzenie do języka japońskiego: systemy pisma, podstawowe zwroty, wymowa i budowanie prostych zdań.', 1, 'beginner', '2026-12-11 21:49:12', '2026-12-11 21:49:12', NULL),
	(2, 'Język japoński – poziom podstawowy II', 'Rozwijanie podstaw: czas teraźniejszy i przeszły, przeczenia, liczebniki oraz codzienne sytuacje komunikacyjne.', 1, 'easy', '2026-12-11 21:49:12', '2026-12-11 21:49:12', NULL),
	(3, 'Japoński w biznesie', 'Praktyczny język japoński w środowisku zawodowym: powitania, korespondencja, spotkania i etykieta biznesowa.', 1, 'intermediate', '2026-12-11 21:49:12', '2026-12-11 21:49:12', NULL),
	(4, 'Podstawy programowania', 'Wprowadzenie do myślenia algorytmicznego, zmiennych, typów danych, instrukcji warunkowych i pętli.', 2, 'beginner', '2026-12-11 21:49:13', '2026-12-11 21:49:13', NULL),
	(5, 'Programowanie obiektowe', 'Poznaj klasy, obiekty, właściwości, metody, enkapsulację, dziedziczenie i polimorfizm.', 2, 'intermediate', '2026-12-11 21:49:13', '2026-12-11 21:49:13', NULL),
	(6, 'Podstawy chemii', 'Podstawowe pojęcia chemii: atomy, pierwiastki, układ okresowy, wiązania chemiczne i reakcje.', 3, 'beginner', '2026-12-11 21:49:14', '2026-12-11 21:49:14', NULL),
	(7, 'Matematyka – podstawy', 'Powtórzenie działań arytmetycznych, ułamków, procentów, równań i podstaw geometrii.', 3, 'beginner', '2026-12-11 21:49:14', '2026-12-11 21:49:14', NULL),
	(8, 'Podstawy fizyki', 'Wprowadzenie do wielkości fizycznych, ruchu, sił, energii i podstawowych zasad mechaniki.', 3, 'beginner', '2026-12-11 21:49:14', '2026-12-11 21:49:14', NULL),
	(9, 'Historia świata', 'Przegląd kluczowych epok i procesów historycznych od starożytności po czasy nowożytne.', 4, 'beginner', '2026-12-11 21:49:15', '2026-12-11 22:31:59', NULL),
	(10, 'Podstawy cyberbezpieczeństwa', 'Bezpieczne korzystanie z internetu: hasła, uwierzytelnianie, phishing, aktualizacje i kopie zapasowe.', 2, 'beginner', '2026-12-11 21:49:15', '2026-12-11 21:49:15', NULL);

-- Zrzut struktury tabela database.exam_answers
CREATE TABLE IF NOT EXISTS `exam_answers` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `exam_question_id` BIGINT UNSIGNED not null, `content` text not null, `is_correct` tinyint(1) not null default '0', `created_at` datetime, `updated_at` datetime, foreign key(`exam_question_id`) references `exam_questions`(`id`) on delete cascade);

-- Zrzucanie danych dla tabeli database.exam_answers: 200 rows
REPLACE INTO `exam_answers` (`id`, `exam_question_id`, `content`, `is_correct`, `created_at`, `updated_at`) VALUES
	(201, 51, 'Hajimemashite', 1, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(202, 51, 'Ja ne', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(203, 51, 'Oyasumi', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(204, 51, 'Itadakimasu', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(205, 52, 'Uprzejmą prośbę o dobrą współpracę', 1, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(206, 52, 'Odmowę spotkania', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(207, 52, 'Podziękowanie za posiłek', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(208, 52, 'Pożegnanie na zawsze', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(209, 53, 'Obiema rękami', 1, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(210, 53, 'Jedną ręką, bez patrzenia', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(211, 53, 'Rzucając na stół', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(212, 53, 'Wsunąć do kieszeni rozmówcy', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(213, 54, 'Punktualność i przygotowanie', 1, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(214, 54, 'Spóźnienie jako oznaka statusu', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(215, 54, 'Przerywanie rozmówcy', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(216, 54, 'Brak agendy', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(217, 55, 'Zwięzły, uprzejmy i uporządkowany', 1, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(218, 55, 'Potoczny i pełen skrótów', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(219, 55, 'Bez tematu', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(220, 55, 'Napisany wyłącznie wielkimi literami', 0, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(221, 56, 'Definicją opisującą cechy i zachowania obiektów', 1, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(222, 56, 'Konkretną wartością liczbową', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(223, 56, 'Instrukcją pętli', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(224, 56, 'Typem pliku graficznego', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(225, 57, 'Instancją klasy', 1, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(226, 57, 'Zawsze funkcją globalną', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(227, 57, 'Komentarzem w kodzie', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(228, 57, 'Błędem kompilatora', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(229, 58, 'Ukrywaniu szczegółów i kontrolowaniu dostępu do stanu', 1, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(230, 58, 'Kopiowaniu całego programu', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(231, 58, 'Usuwaniu metod', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(232, 58, 'Zamianie kodu na obraz', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(233, 59, 'Tworzenie klasy na podstawie innej klasy', 1, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(234, 59, 'Automatyczne szyfrowanie bazy', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(235, 59, 'Zwiększanie rozdzielczości', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(236, 59, 'Usuwanie wszystkich właściwości', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(237, 60, 'Wspólny interfejs i różne implementacje zachowania', 1, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(238, 60, 'Przechowywanie wyłącznie tekstu', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(239, 60, 'Zakaz używania metod', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(240, 60, 'Kolejność tworzenia plików', 0, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(241, 61, 'Uporządkowany zestaw kroków rozwiązujących problem', 1, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(242, 61, 'Dowolny plik tekstowy', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(243, 61, 'Nazwa języka programowania', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(244, 61, 'Urządzenie komputerowe', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(245, 62, 'Do przechowywania wartości', 1, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(246, 62, 'Do wyłączania komputera', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(247, 62, 'Wyłącznie do komentowania kodu', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(248, 62, 'Do formatowania monitora', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(249, 63, 'Logiczny', 1, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(250, 63, 'Tekstowy', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(251, 63, 'Znakowy', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(252, 63, 'Obrazowy', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(253, 64, 'Do wyboru działania na podstawie warunku', 1, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(254, 64, 'Do zapisywania pliku', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(255, 64, 'Do tworzenia kopii zapasowej', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(256, 64, 'Do kompilowania sprzętu', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(257, 65, 'Gdy warunek zakończenia nigdy nie zostaje spełniony', 1, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(258, 65, 'Gdy pętla ma tylko jedno powtórzenie', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(259, 65, 'Gdy zmienna jest tekstem', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(260, 65, 'Gdy program ma komentarze', 0, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(261, 66, 'Hiragana', 1, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(262, 66, 'Katakana', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(263, 66, 'Łacinka', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(264, 66, 'Cyrylica', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(265, 67, 'Do zapisu wyrazów obcego pochodzenia', 1, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(266, 67, 'Wyłącznie do zapisu liczb', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(267, 67, 'Do zapisu wszystkich czasowników', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(268, 67, 'Do zapisu interpunkcji', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(269, 68, 'Dziękuję', 1, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(270, 68, 'Do widzenia', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(271, 68, 'Przepraszam', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(272, 68, 'Dobranoc', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(273, 69, 'Na końcu zdania', 1, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(274, 69, 'Zawsze na początku', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(275, 69, 'Zawsze po podmiocie', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(276, 69, 'Nie ma stałego miejsca', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(277, 70, 'Tworzy pytanie', 1, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(278, 70, 'Oznacza przeszłość', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(279, 70, 'Oznacza liczbę mnogą', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(280, 70, 'Wskazuje miejsce', 0, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(281, 71, 'Sekunda', 1, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(282, 71, 'Minuta', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(283, 71, 'Godzina', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(284, 71, 'Doba', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(285, 72, 'Dzieląc drogę przez czas', 1, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(286, 72, 'Mnożąc drogę przez czas', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(287, 72, 'Dzieląc czas przez masę', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(288, 72, 'Dodając drogę i czas', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(289, 73, 'Niuton', 1, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(290, 73, 'Dżul', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(291, 73, 'Wat', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(292, 73, 'Paskal', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(293, 74, 'Siła', 1, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(294, 74, 'Masa', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(295, 74, 'Czas', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(296, 74, 'Temperatura', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(297, 75, 'Z ruchem ciała', 1, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(298, 75, 'Wyłącznie z temperaturą', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(299, 75, 'Z kolorem obiektu', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(300, 75, 'Z objętością naczynia', 0, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(301, 76, 'Elektron', 1, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(302, 76, 'Proton', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(303, 76, 'Neutron', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(304, 76, 'Jądro atomowe', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(305, 77, 'Liczba protonów', 1, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(306, 77, 'Liczba neutronów', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(307, 77, 'Suma protonów i neutronów', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(308, 77, 'Liczba powłok elektronowych', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(309, 78, 'Grupy', 1, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(310, 78, 'Okresy', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(311, 78, 'Izotopy', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(312, 78, 'Orbitale', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(313, 79, 'Na współdzieleniu par elektronowych', 1, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(314, 79, 'Na całkowitym zaniku elektronów', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(315, 79, 'Na połączeniu samych neutronów', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(316, 79, 'Na rozpadzie jądra', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(317, 80, 'Liczba atomów każdego pierwiastka', 1, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(318, 80, 'Liczba cząsteczek po obu stronach zawsze taka sama', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(319, 80, 'Kolor substancji', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(320, 80, 'Stan skupienia wszystkich reagentów', 0, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(321, 81, 'Wyciek w jednym serwisie może zagrozić pozostałym kontom', 1, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(322, 81, 'Hasła wtedy automatycznie wygasają', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(323, 81, 'Przeglądarka przestaje działać', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(324, 81, 'To zwiększa szybkość logowania', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(325, 82, 'Uwierzytelnianie wieloskładnikowe', 1, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(326, 82, 'Formatowanie dysku', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(327, 82, 'Automatyczne usuwanie plików', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(328, 82, 'Szyfrowanie poczty', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(329, 83, 'Podszywaniem się w celu wyłudzenia danych lub nakłonienia do działania', 1, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(330, 83, 'Legalną aktualizacją systemu', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(331, 83, 'Rodzajem kopii zapasowej', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(332, 83, 'Metodą kompresji plików', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(333, 84, 'Nie klikać i zweryfikować nadawcę innym kanałem', 1, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(334, 84, 'Otworzyć go na telefonie', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(335, 84, 'Przesłać wszystkim znajomym', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(336, 84, 'Wpisać na stronie swoje hasło', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(337, 85, 'Aby móc odzyskać dane po awarii lub ataku', 1, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(338, 85, 'Aby zwiększyć jasność ekranu', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(339, 85, 'Aby zastąpić aktualizacje', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(340, 85, 'Aby udostępnić hasła', 0, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(341, 86, 'Mnożenie', 1, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(342, 86, 'Dodawanie', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(343, 86, 'Odejmowanie', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(344, 86, 'Dzielenie', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(345, 87, '30', 1, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(346, 87, '20', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(347, 87, '15', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(348, 87, '45', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(349, 88, '6', 1, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(350, 88, '5', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(351, 88, '3', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(352, 88, '2', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(353, 89, '7', 1, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(354, 89, '17', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(355, 89, '6', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(356, 89, '5', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(357, 90, 'Mnożąc długości sąsiednich boków', 1, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(358, 90, 'Dodając wszystkie boki', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(359, 90, 'Mnożąc obwód przez dwa', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(360, 90, 'Dzieląc jeden bok przez drugi', 0, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(361, 91, '-mashita', 1, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(362, 91, '-masen', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(363, 91, '-desu', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(364, 91, '-ka', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(365, 92, 'Nie jem', 1, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(366, 92, 'Jadłem', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(367, 92, 'Jem', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(368, 92, 'Będę jadł na pewno', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(369, 93, 'San', 1, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(370, 93, 'Ni', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(371, 93, 'Yon', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(372, 93, 'Go', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(373, 94, 'Ile to kosztuje?', 1, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(374, 94, 'Gdzie jest dworzec?', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(375, 94, 'Jak masz na imię?', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(376, 94, 'Która jest godzina?', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(377, 95, 'Dodając „ka” na końcu', 1, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(378, 95, 'Dodając „wa” na początku', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(379, 95, 'Usuwając czasownik', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(380, 95, 'Powtarzając rzeczownik', 0, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(381, 96, 'W dolinie Nilu', 1, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(382, 96, 'W dolinie Renu', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(383, 96, 'Na Półwyspie Skandynawskim', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(384, 96, 'W Andach', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(385, 97, 'Rozwojem demokracji', 1, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(386, 97, 'Budową Wielkiego Muru', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(387, 97, 'Wynalezieniem druku', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(388, 97, 'Początkiem rewolucji przemysłowej', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(389, 98, 'Niezależnymi miastami-państwami', 1, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(390, 98, 'Rodzajem rzymskiego legionu', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(391, 98, 'Średniowiecznymi klasztorami', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(392, 98, 'Monetami egipskimi', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(393, 99, 'Prawo i sieć dróg', 1, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(394, 99, 'Pismo klinowe', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(395, 99, 'Papirusowe piramidy', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(396, 99, 'Demokracja ateńska', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(397, 100, 'Odnowieniem zainteresowania kulturą antyczną', 1, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(398, 100, 'Upadkiem pierwszych miast', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(399, 100, 'Początkiem epoki kamienia', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(400, 100, 'Wynalezieniem pisma klinowego', 0, '2026-12-11 22:31:52', '2026-12-11 22:31:52');

-- Zrzut struktury tabela database.exam_attempt_answers
CREATE TABLE IF NOT EXISTS `exam_attempt_answers` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `exam_attempt_id` BIGINT UNSIGNED not null, `exam_question_id` BIGINT UNSIGNED, `exam_answer_id` BIGINT UNSIGNED, `question_content` text not null, `answer_content` text, `is_correct` tinyint(1) not null default '0', `created_at` datetime, `updated_at` datetime, `answers_snapshot` text, foreign key(`exam_attempt_id`) references `exam_attempts`(`id`) on delete cascade, foreign key(`exam_question_id`) references `exam_questions`(`id`) on delete set null, foreign key(`exam_answer_id`) references `exam_answers`(`id`) on delete set null);
CREATE UNIQUE INDEX `exam_attempt_answers_exam_attempt_id_exam_question_id_unique` on `exam_attempt_answers` (`exam_attempt_id`, `exam_question_id`);

-- Zrzucanie danych dla tabeli database.exam_attempt_answers: 5 rows
REPLACE INTO `exam_attempt_answers` (`id`, `exam_attempt_id`, `exam_question_id`, `exam_answer_id`, `question_content`, `answer_content`, `is_correct`, `created_at`, `updated_at`, `answers_snapshot`) VALUES
	(1, 1, NULL, NULL, 'Który zwrot jest typowy przy formalnym przedstawianiu się?', 'Hajimemashite', 1, '2026-12-11 21:55:11', '2026-12-11 21:55:11', '[{`id`:41,`content`:`Hajimemashite`,`is_correct`:true},{`id`:42,`content`:`Ja ne`,`is_correct`:false},{`id`:43,`content`:`Oyasumi`,`is_correct`:false},{`id`:44,`content`:`Itadakimasu`,`is_correct`:false}]'),
	(2, 1, NULL, NULL, 'Co wyraża „Yoroshiku onegaishimasu” w kontekście zawodowym?', 'Uprzejmą prośbę o dobrą współpracę', 1, '2026-12-11 21:55:11', '2026-12-11 21:55:11', '[{`id`:45,`content`:`Uprzejm\u0105 pro\u015bb\u0119 o dobr\u0105 wsp\u00f3\u0142prac\u0119`,`is_correct`:true},{`id`:46,`content`:`Odmow\u0119 spotkania`,`is_correct`:false},{`id`:47,`content`:`Podzi\u0119kowanie za posi\u0142ek`,`is_correct`:false},{`id`:48,`content`:`Po\u017cegnanie na zawsze`,`is_correct`:false}]'),
	(3, 1, NULL, NULL, 'Jak najlepiej wręczać wizytówkę w formalnej sytuacji?', 'Obiema rękami', 1, '2026-12-11 21:55:11', '2026-12-11 21:55:11', '[{`id`:49,`content`:`Obiema r\u0119kami`,`is_correct`:true},{`id`:50,`content`:`Jedn\u0105 r\u0119k\u0105, bez patrzenia`,`is_correct`:false},{`id`:51,`content`:`Rzucaj\u0105c na st\u00f3\u0142`,`is_correct`:false},{`id`:52,`content`:`Wsun\u0105\u0107 do kieszeni rozm\u00f3wcy`,`is_correct`:false}]'),
	(4, 1, NULL, NULL, 'Co jest ważne podczas spotkania biznesowego?', 'Punktualność i przygotowanie', 1, '2026-12-11 21:55:11', '2026-12-11 21:55:11', '[{`id`:53,`content`:`Punktualno\u015b\u0107 i przygotowanie`,`is_correct`:true},{`id`:54,`content`:`Sp\u00f3\u017anienie jako oznaka statusu`,`is_correct`:false},{`id`:55,`content`:`Przerywanie rozm\u00f3wcy`,`is_correct`:false},{`id`:56,`content`:`Brak agendy`,`is_correct`:false}]'),
	(5, 1, NULL, NULL, 'Jaki powinien być formalny e-mail?', 'Zwięzły, uprzejmy i uporządkowany', 1, '2026-12-11 21:55:11', '2026-12-11 21:55:11', '[{`id`:57,`content`:`Zwi\u0119z\u0142y, uprzejmy i uporz\u0105dkowany`,`is_correct`:true},{`id`:58,`content`:`Potoczny i pe\u0142en skr\u00f3t\u00f3w`,`is_correct`:false},{`id`:59,`content`:`Bez tematu`,`is_correct`:false},{`id`:60,`content`:`Napisany wy\u0142\u0105cznie wielkimi literami`,`is_correct`:false}]');

-- Zrzut struktury tabela database.exam_attempts
CREATE TABLE IF NOT EXISTS `exam_attempts` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `exam_id` BIGINT UNSIGNED not null, `user_id` BIGINT UNSIGNED not null, `correct_answers` BIGINT UNSIGNED not null default '0', `total_questions` BIGINT UNSIGNED not null default '0', `percentage` DECIMAL(8,2) not null default '0', `passed` tinyint(1) not null default '0', `started_at` datetime, `completed_at` datetime, `created_at` datetime, `updated_at` datetime, `duration_minutes` BIGINT UNSIGNED, `cooldown_until` datetime, `answers_draft` text, foreign key(`exam_id`) references `exams`(`id`) on delete cascade, foreign key(`user_id`) references `users`(`id`) on delete cascade);

-- Zrzucanie danych dla tabeli database.exam_attempts: 1 rows
REPLACE INTO `exam_attempts` (`id`, `exam_id`, `user_id`, `correct_answers`, `total_questions`, `percentage`, `passed`, `started_at`, `completed_at`, `created_at`, `updated_at`, `duration_minutes`, `cooldown_until`, `answers_draft`) VALUES
	(1, 3, 1, 5, 5, 100, 1, '2026-12-11 21:54:43', '2026-12-11 21:55:11', '2026-12-11 21:54:43', '2026-12-11 21:55:11', 20, NULL, '{`11`:41,`12`:45,`13`:49,`14`:53,`15`:57}');

-- Zrzut struktury tabela database.exam_questions
CREATE TABLE IF NOT EXISTS `exam_questions` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `exam_id` BIGINT UNSIGNED not null, `content` text not null, `position` BIGINT UNSIGNED not null, `created_at` datetime, `updated_at` datetime, foreign key(`exam_id`) references `exams`(`id`) on delete cascade);
CREATE UNIQUE INDEX `exam_questions_exam_id_position_unique` on `exam_questions` (`exam_id`, `position`);

-- Zrzucanie danych dla tabeli database.exam_questions: 50 rows
REPLACE INTO `exam_questions` (`id`, `exam_id`, `content`, `position`, `created_at`, `updated_at`) VALUES
	(51, 3, 'Który zwrot jest typowy przy formalnym przedstawianiu się?', 1, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(52, 3, 'Co wyraża „Yoroshiku onegaishimasu” w kontekście zawodowym?', 2, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(53, 3, 'Jak najlepiej wręczać wizytówkę w formalnej sytuacji?', 3, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(54, 3, 'Co jest ważne podczas spotkania biznesowego?', 4, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(55, 3, 'Jaki powinien być formalny e-mail?', 5, '2026-12-11 21:57:10', '2026-12-11 21:57:10'),
	(56, 5, 'Czym jest klasa?', 1, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(57, 5, 'Czym jest obiekt?', 2, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(58, 5, 'Na czym polega enkapsulacja?', 3, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(59, 5, 'Co umożliwia dziedziczenie?', 4, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(60, 5, 'Co opisuje polimorfizm?', 5, '2026-12-11 22:14:47', '2026-12-11 22:14:47'),
	(61, 4, 'Czym jest algorytm?', 1, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(62, 4, 'Do czego służy zmienna?', 2, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(63, 4, 'Który typ najlepiej nadaje się do przechowywania wartości prawda/fałsz?', 3, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(64, 4, 'Do czego służy instrukcja warunkowa?', 4, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(65, 4, 'Kiedy może powstać nieskończona pętla?', 5, '2026-12-11 22:15:32', '2026-12-11 22:15:32'),
	(66, 1, 'Który system pisma jest najczęściej używany do zapisu rodzimych końcówek gramatycznych?', 1, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(67, 1, 'Do czego często służy katakana?', 2, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(68, 1, 'Co oznacza zwrot „Arigatō gozaimasu”?', 3, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(69, 1, 'Gdzie najczęściej znajduje się czasownik w zdaniu japońskim?', 4, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(70, 1, 'Jaką funkcję pełni partykuła „ka” na końcu zdania?', 5, '2026-12-11 22:16:00', '2026-12-11 22:16:00'),
	(71, 8, 'Jaka jest podstawowa jednostka czasu w układzie SI?', 1, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(72, 8, 'Jak obliczamy średnią prędkość?', 2, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(73, 8, 'Jaka jest jednostka siły?', 3, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(74, 8, 'Która wielkość jest wektorowa?', 4, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(75, 8, 'Z czym związana jest energia kinetyczna?', 5, '2026-12-11 22:16:31', '2026-12-11 22:16:31'),
	(76, 6, 'Która cząstka ma ładunek ujemny?', 1, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(77, 6, 'Co określa liczbę atomową pierwiastka?', 2, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(78, 6, 'Jak nazywamy kolumny układu okresowego?', 3, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(79, 6, 'Na czym polega wiązanie kowalencyjne?', 4, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(80, 6, 'Co musi być zachowane podczas bilansowania równania reakcji?', 5, '2026-12-11 22:27:19', '2026-12-11 22:27:19'),
	(81, 10, 'Dlaczego nie należy używać jednego hasła w wielu serwisach?', 1, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(82, 10, 'Co oznacza MFA?', 2, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(83, 10, 'Czym jest phishing?', 3, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(84, 10, 'Co zrobić z podejrzanym linkiem w nieoczekiwanej wiadomości?', 4, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(85, 10, 'Po co wykonywać kopie zapasowe?', 5, '2026-12-11 22:30:46', '2026-12-11 22:30:46'),
	(86, 7, 'Które działanie wykonujemy najpierw w wyrażeniu 2 + 3 × 4?', 1, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(87, 7, 'Ile wynosi 20% z 150?', 2, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(88, 7, 'Jaki jest wspólny mianownik ułamków 1/2 i 1/3?', 3, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(89, 7, 'Rozwiąż równanie x + 5 = 12.', 4, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(90, 7, 'Jak obliczamy pole prostokąta?', 5, '2026-12-11 22:31:10', '2026-12-11 22:31:10'),
	(91, 2, 'Która końcówka oznacza uprzejmą formę przeszłą?', 1, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(92, 2, 'Co oznacza „tabemasen”?', 2, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(93, 2, 'Jak po japońsku jest liczba trzy?', 3, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(94, 2, 'Co oznacza „Kore wa ikura desu ka?”', 4, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(95, 2, 'Jak zwykle tworzy się uprzejme pytanie?', 5, '2026-12-11 22:31:34', '2026-12-11 22:31:34'),
	(96, 9, 'Gdzie rozwinęła się cywilizacja starożytnego Egiptu?', 1, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(97, 9, 'Z czym kojarzone są starożytne Ateny?', 2, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(98, 9, 'Czym były polis?', 3, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(99, 9, 'Które dziedzictwo jest szczególnie związane z Rzymem?', 4, '2026-12-11 22:31:52', '2026-12-11 22:31:52'),
	(100, 9, 'Z czym wiąże się renesans?', 5, '2026-12-11 22:31:52', '2026-12-11 22:31:52');

-- Zrzut struktury tabela database.exam_required_exams
CREATE TABLE IF NOT EXISTS `exam_required_exams` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `exam_id` BIGINT UNSIGNED not null, `required_exam_id` BIGINT UNSIGNED not null, `created_at` datetime, `updated_at` datetime, foreign key(`exam_id`) references `exams`(`id`) on delete cascade, foreign key(`required_exam_id`) references `exams`(`id`) on delete cascade);
CREATE UNIQUE INDEX `exam_required_exams_exam_id_required_exam_id_unique` on `exam_required_exams` (`exam_id`, `required_exam_id`);

-- Zrzucanie danych dla tabeli database.exam_required_exams: 0 rows

-- Zrzut struktury tabela database.exam_required_lessons
CREATE TABLE IF NOT EXISTS `exam_required_lessons` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `exam_id` BIGINT UNSIGNED not null, `lesson_id` BIGINT UNSIGNED not null, `created_at` datetime, `updated_at` datetime, foreign key(`exam_id`) references `exams`(`id`) on delete cascade, foreign key(`lesson_id`) references `lessons`(`id`) on delete cascade);
CREATE UNIQUE INDEX `exam_required_lessons_exam_id_lesson_id_unique` on `exam_required_lessons` (`exam_id`, `lesson_id`);

-- Zrzucanie danych dla tabeli database.exam_required_lessons: 30 rows
REPLACE INTO `exam_required_lessons` (`id`, `exam_id`, `lesson_id`, `created_at`, `updated_at`) VALUES
	(1, 3, 7, NULL, NULL),
	(2, 3, 8, NULL, NULL),
	(3, 3, 9, NULL, NULL),
	(4, 5, 13, NULL, NULL),
	(5, 5, 14, NULL, NULL),
	(6, 5, 15, NULL, NULL),
	(7, 4, 10, NULL, NULL),
	(8, 4, 11, NULL, NULL),
	(9, 4, 12, NULL, NULL),
	(10, 1, 1, NULL, NULL),
	(11, 1, 2, NULL, NULL),
	(12, 1, 3, NULL, NULL),
	(13, 8, 22, NULL, NULL),
	(14, 8, 23, NULL, NULL),
	(15, 8, 24, NULL, NULL),
	(16, 6, 16, NULL, NULL),
	(17, 6, 17, NULL, NULL),
	(18, 6, 18, NULL, NULL),
	(19, 10, 28, NULL, NULL),
	(20, 10, 29, NULL, NULL),
	(21, 10, 30, NULL, NULL),
	(22, 7, 19, NULL, NULL),
	(23, 7, 20, NULL, NULL),
	(24, 7, 21, NULL, NULL),
	(25, 2, 4, NULL, NULL),
	(26, 2, 5, NULL, NULL),
	(27, 2, 6, NULL, NULL),
	(28, 9, 25, NULL, NULL),
	(29, 9, 26, NULL, NULL),
	(30, 9, 27, NULL, NULL);

-- Zrzut struktury tabela database.exams
CREATE TABLE IF NOT EXISTS `exams` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `course_id` BIGINT UNSIGNED not null, `title` varchar(255) not null, `description` text, `passing_percentage` BIGINT UNSIGNED not null default '60', `position` BIGINT UNSIGNED not null, `created_at` datetime, `updated_at` datetime, `deleted_at` datetime, `duration_minutes` BIGINT UNSIGNED not null default '30', `max_attempts` BIGINT UNSIGNED not null default '3', foreign key(`course_id`) references `courses`(`id`) on delete cascade);

-- Zrzucanie danych dla tabeli database.exams: 10 rows
REPLACE INTO `exams` (`id`, `course_id`, `title`, `description`, `passing_percentage`, `position`, `created_at`, `updated_at`, `deleted_at`, `duration_minutes`, `max_attempts`) VALUES
	(1, 1, 'Sprawdzian: podstawy japońskiego', 'Sprawdź znajomość alfabetów, zwrotów i prostych zdań.', 60, 1, '2026-12-11 21:49:12', '2026-12-11 21:49:12', NULL, 20, 3),
	(2, 2, 'Sprawdzian: japoński II', 'Pytania dotyczą odmiany czasowników, przeczeń i liczb.', 60, 1, '2026-12-11 21:49:12', '2026-12-11 21:49:12', NULL, 20, 3),
	(3, 3, 'Egzamin: japoński w biznesie', 'Sprawdź znajomość formalnych zwrotów i etykiety zawodowej.', 60, 1, '2026-12-11 21:49:13', '2026-12-11 21:49:13', NULL, 20, 3),
	(4, 4, 'Egzamin: podstawy programowania', 'Pytania o algorytmy, zmienne, typy danych i sterowanie przepływem.', 60, 1, '2026-12-11 21:49:13', '2026-12-11 21:49:13', NULL, 20, 3),
	(5, 5, 'Egzamin: programowanie obiektowe', 'Sprawdź rozumienie podstawowych pojęć OOP.', 60, 1, '2026-12-11 21:49:13', '2026-12-11 21:49:13', NULL, 20, 3),
	(6, 6, 'Egzamin: podstawy chemii', 'Pytania dotyczą budowy atomu, układu okresowego i wiązań.', 60, 1, '2026-12-11 21:49:14', '2026-12-11 21:49:14', NULL, 20, 3),
	(7, 7, 'Egzamin: matematyka – podstawy', 'Sprawdź kolejność działań, procenty, równania i geometrię.', 60, 1, '2026-12-11 21:49:14', '2026-12-11 21:49:14', NULL, 20, 3),
	(8, 8, 'Egzamin: podstawy fizyki', 'Pytania dotyczą jednostek, ruchu, sił i energii.', 60, 1, '2026-12-11 21:49:14', '2026-12-11 21:49:14', NULL, 20, 3),
	(9, 9, 'Egzamin: historia świata', 'Sprawdź podstawową wiedzę o starożytności i późniejszych epokach.', 60, 1, '2026-12-11 21:49:15', '2026-12-11 21:49:15', NULL, 20, 3),
	(10, 10, 'Egzamin: podstawy cyberbezpieczeństwa', 'Pytania o hasła, phishing i ochronę danych.', 60, 1, '2026-12-11 21:49:15', '2026-12-11 21:49:15', NULL, 20, 3);

-- Zrzut struktury tabela database.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `uuid` varchar(255) not null, `connection` varchar(255) not null, `queue` varchar(255) not null, `payload` text not null, `exception` text not null, `failed_at` datetime not null default CURRENT_TIMESTAMP);
CREATE INDEX `failed_jobs_connection_queue_failed_at_index` on `failed_jobs` (`connection`, `queue`, `failed_at`);
CREATE UNIQUE INDEX `failed_jobs_uuid_unique` on `failed_jobs` (`uuid`);

-- Zrzucanie danych dla tabeli database.failed_jobs: 0 rows

-- Zrzut struktury tabela database.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (`id` varchar(255) not null, `name` varchar(255) not null, `total_jobs` BIGINT UNSIGNED not null, `pending_jobs` BIGINT UNSIGNED not null, `failed_jobs` BIGINT UNSIGNED not null, `failed_job_ids` text not null, `options` text, `cancelled_at` BIGINT UNSIGNED, `created_at` BIGINT UNSIGNED not null, `finished_at` BIGINT UNSIGNED, primary key (`id`));
;

-- Zrzucanie danych dla tabeli database.job_batches: 0 rows

-- Zrzut struktury tabela database.jobs
CREATE TABLE IF NOT EXISTS `jobs` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `queue` varchar(255) not null, `payload` text not null, `attempts` BIGINT UNSIGNED not null, `reserved_at` BIGINT UNSIGNED, `available_at` BIGINT UNSIGNED not null, `created_at` BIGINT UNSIGNED not null);
CREATE INDEX `jobs_queue_index` on `jobs` (`queue`);

-- Zrzucanie danych dla tabeli database.jobs: 0 rows

-- Zrzut struktury tabela database.lessons
CREATE TABLE IF NOT EXISTS `lessons` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `course_id` BIGINT UNSIGNED not null, `title` varchar(255) not null, `content` text not null, `position` BIGINT UNSIGNED not null, `created_at` datetime, `updated_at` datetime, `estimated_time` BIGINT UNSIGNED not null default '0', `deleted_at` datetime, foreign key(`course_id`) references `courses`(`id`) on delete restrict);

-- Zrzucanie danych dla tabeli database.lessons: 30 rows
REPLACE INTO `lessons` (`id`, `course_id`, `title`, `content`, `position`, `created_at`, `updated_at`, `estimated_time`, `deleted_at`) VALUES
	(1, 1, 'Poznajemy język japoński', '<h2>Trzy systemy pisma</h2><p>W języku japońskim używa się trzech podstawowych systemów pisma: <strong>hiragany</strong>, <strong>katakany</strong> i <strong>kanji</strong>. Hiragana służy między innymi do zapisu rodzimych końcówek gramatycznych i wielu japońskich słów. Katakana jest często używana do zapisywania wyrazów obcego pochodzenia, nazw i zapożyczeń. Kanji to znaki pochodzenia chińskiego, które niosą znaczenie.</p><h3>Od czego zacząć?</h3><p>Na początku najlepiej opanować hiraganę, a następnie katakanę. Nie próbuj zapamiętać wszystkich znaków jednego dnia. Ucz się małych grup, zapisuj je ręcznie i czytaj krótkie przykłady.</p><p>W języku japońskim ważna jest regularność. Kilkanaście minut ćwiczeń każdego dnia daje lepsze rezultaty niż długa, rzadka sesja.</p>', 1, '2026-12-11 21:49:12', '2026-12-11 22:16:08', 25, NULL),
	(2, 1, 'Wymowa i podstawowe zwroty', '<h2>Wymowa</h2><p>Japońska wymowa jest dość regularna. Samogłoski <strong>a, i, u, e, o</strong> wymawia się krótko i wyraźnie. Wiele sylab składa się ze spółgłoski i samogłoski, na przykład ka, ki, ku, ke, ko.</p><h3>Przydatne zwroty</h3><ul><li><strong>Konnichiwa</strong> – dzień dobry.</li><li><strong>Ohayō gozaimasu</strong> – dzień dobry (rano, grzecznie).</li><li><strong>Konbanwa</strong> – dobry wieczór.</li><li><strong>Arigatō gozaimasu</strong> – dziękuję.</li><li><strong>Sumimasen</strong> – przepraszam / proszę o uwagę.</li></ul><p>Dobieraj zwrot do sytuacji. W kontaktach formalnych bezpieczniej używać uprzejmych form zakończonych na <em>gozaimasu</em>.</p>', 2, '2026-12-11 21:49:12', '2026-12-11 22:15:51', 30, NULL),
	(3, 1, 'Pierwsze zdania', '<h2>Prosty szyk zdania</h2><p>Typowy szyk japońskiego zdania to temat lub podmiot, dopełnienie, a następnie orzeczenie. Czasownik najczęściej znajduje się na końcu zdania.</p><p>Przykład: <strong>Watashi wa gakusei desu.</strong> – Jestem uczniem/studentem. Partykuła <em>wa</em> wskazuje temat wypowiedzi, a <em>desu</em> pełni funkcję grzecznego łącznika.</p><h3>Pytania</h3><p>Pytanie można utworzyć, dodając na końcu zdania partykułę <strong>ka</strong>. „Anata wa gakusei desu ka?” oznacza „Czy jesteś uczniem/studentem?”.</p><p>Zapamiętaj, że partykuły określają funkcję wyrazów w zdaniu. Nie tłumaczy się ich zwykle jako osobnych słów.</p>', 3, '2026-12-11 21:49:12', '2026-12-11 22:16:04', 30, NULL),
	(4, 2, 'Czas teraźniejszy i przeszły', '<h2>Formy grzeczne czasownika</h2><p>W języku japońskim forma <strong>-masu</strong> jest często używana w neutralnej, uprzejmej rozmowie. Forma przeszła powstaje przez zmianę końcówki na <strong>-mashita</strong>.</p><p>Przykładowo <em>tabemasu</em> oznacza „jem / będę jeść”, a <em>tabemashita</em> – „jadłem/jadłam”. Kontekst pomaga ustalić dokładny czas.</p><h3>Ćwiczenie</h3><p>Porównuj pary zdań i zwracaj uwagę na końcówkę. Nie próbuj na początku uczyć się wszystkich wyjątków naraz.</p>', 1, '2026-12-11 21:49:12', '2026-12-11 22:31:22', 30, NULL),
	(5, 2, 'Przeczenia i pytania', '<h2>Przeczenie</h2><p>Uprzejmą formę przeczącą wielu czasowników tworzy się przez zmianę <strong>-masu</strong> na <strong>-masen</strong>. „Tabemasen” oznacza „nie jem”. Forma przeszła przecząca to często <em>-masen deshita</em>.</p><h3>Przykłady</h3><ul><li>Ikimasu – idę / pójdę.</li><li>Ikimasen – nie idę / nie pójdę.</li><li>Ikimashita – poszedłem/poszłam.</li></ul><p>Partykuła <em>ka</em> nadal może występować na końcu zdania pytającego.</p>', 2, '2026-12-11 21:49:12', '2026-12-11 22:31:19', 25, NULL),
	(6, 2, 'Liczebniki i zakupy', '<h2>Liczby</h2><p>Podstawowe liczebniki to: ichi (1), ni (2), san (3), yon (4), go (5), roku (6), nana (7), hachi (8), kyū (9), jū (10). Przy liczeniu przedmiotów używa się liczebników z klasyfikatorami, których dobór zależy od rodzaju rzeczy.</p><h3>W sklepie</h3><p>Zwrot <strong>Kore wa ikura desu ka?</strong> oznacza „Ile to kosztuje?”. „Kore” znaczy „to”, a „ikura” – „ile kosztuje”. Warto ćwiczyć liczby w kontekście cen i ilości.</p>', 3, '2026-12-11 21:49:12', '2026-12-11 22:31:16', 35, NULL),
	(7, 3, 'Formalne powitania i przedstawianie się', '<h2>Pierwszy kontakt</h2><p>W japońskim środowisku zawodowym ważne są uprzejmość, kolejność przedstawiania osób i szacunek wobec rozmówcy. Przy przedstawianiu się można użyć zwrotu <strong>Hajimemashite</strong> („miło mi”) oraz <strong>Yoroshiku onegaishimasu</strong>, który wyraża uprzejmą prośbę o dobrą współpracę.</p><p>Warto podać nazwisko, firmę i stanowisko. W formalnych sytuacjach należy unikać zbyt swobodnych skrótów i poufałego języka.</p>', 1, '2026-12-11 21:49:12', '2026-12-11 21:57:27', 30, NULL),
	(8, 3, 'Korespondencja służbowa', '<h2>Struktura wiadomości</h2><p>Formalny e-mail zwykle rozpoczyna się od zwrotu grzecznościowego, po którym następuje przedstawienie celu wiadomości. Treść powinna być zwięzła, uporządkowana i uprzejma.</p><p>Zwrot <strong>Osewa ni natte orimasu</strong> jest często używany w korespondencji jako wyraz uznania dotychczasowej relacji. Na zakończenie można zastosować <em>Yoroshiku onegaishimasu</em>.</p><h3>Dobra praktyka</h3><ul><li>Używaj jasnego tematu wiadomości.</li><li>Oddzielaj poszczególne kwestie w akapitach.</li><li>Sprawdź nazwisko i stanowisko adresata.</li><li>Unikaj niepotrzebnie bezpośrednich sformułowań.</li></ul>', 2, '2026-12-11 21:49:12', '2026-12-11 21:57:31', 35, NULL),
	(9, 3, 'Spotkania i etykieta', '<h2>Przebieg spotkania</h2><p>Spotkania biznesowe w Japonii często mają ustaloną strukturę. Punktualność jest bardzo istotna, a materiały warto przygotować wcześniej. Wizytówkę (meishi) podaje się i odbiera obiema rękami, poświęcając chwilę na zapoznanie się z jej treścią.</p><p>Podczas rozmowy nie należy chować wizytówki od razu do kieszeni ani pisać po niej. Warto zachować spokojny ton, słuchać uważnie i nie przerywać rozmówcy.</p>', 3, '2026-12-11 21:49:13', '2026-12-11 21:57:34', 30, NULL),
	(10, 4, 'Czym jest programowanie?', '<h2>Program jako zestaw instrukcji</h2><p>Programowanie polega na opisywaniu kroków, które komputer ma wykonać. Zestaw uporządkowanych kroków rozwiązujących problem nazywamy <strong>algorytmem</strong>.</p><p>Dobry algorytm jest jednoznaczny, skończony i prowadzi do oczekiwanego wyniku. Zanim napiszesz kod, spróbuj opisać rozwiązanie prostymi zdaniami lub schematem.</p><h3>Przykład</h3><ol><li>Odczytaj dwie liczby.</li><li>Dodaj je do siebie.</li><li>Wyświetl wynik.</li></ol><p>To prosty algorytm dodawania dwóch wartości.</p>', 1, '2026-12-11 21:49:13', '2026-12-11 22:15:42', 25, NULL),
	(11, 4, 'Zmienne i typy danych', '<h2>Przechowywanie informacji</h2><p><strong>Zmienna</strong> to nazwana przestrzeń przechowująca wartość, z której program może korzystać. Typ danych określa, jakiego rodzaju informację przechowujemy i jakie operacje są na niej sensowne.</p><ul><li>Liczby całkowite – np. 12.</li><li>Liczby zmiennoprzecinkowe – np. 3,14.</li><li>Tekst – np. „Ala”.</li><li>Wartości logiczne – prawda lub fałsz.</li></ul><p>Nazwy zmiennych powinny opisywać ich znaczenie, np. <em>liczba_uczniow</em> zamiast <em>x</em>.</p>', 2, '2026-12-11 21:49:13', '2026-12-11 22:15:38', 35, NULL),
	(12, 4, 'Warunki i pętle', '<h2>Podejmowanie decyzji</h2><p>Instrukcja warunkowa pozwala wykonać różne działania zależnie od spełnienia warunku. Przykładowo program może sprawdzić, czy wynik jest większy lub równy 50, i na tej podstawie wyświetlić komunikat.</p><h3>Powtarzanie operacji</h3><p>Pętla wykonuje fragment kodu wielokrotnie. Pętla <em>for</em> jest przydatna, gdy znamy liczbę powtórzeń, a <em>while</em> – gdy powtarzanie zależy od warunku.</p><p>Uważaj na warunek zakończenia pętli. Jeśli nigdy nie stanie się fałszywy, program może wykonywać ją bez końca.</p>', 3, '2026-12-11 21:49:13', '2026-12-11 22:15:36', 40, NULL),
	(13, 5, 'Klasy i obiekty', '<h2>Modelowanie rzeczywistości</h2><p><strong>Klasa</strong> jest definicją opisującą wspólne cechy i zachowania pewnego rodzaju obiektów. <strong>Obiekt</strong> to konkretna instancja klasy.</p><p>Klasa „Samochod” może definiować właściwości takie jak marka i kolor oraz metody takie jak „uruchom” czy „zatrzymaj”. Konkretny czerwony samochód marki X jest obiektem tej klasy.</p><h3>Właściwości i metody</h3><p>Właściwości przechowują stan obiektu, a metody opisują operacje, które obiekt może wykonywać.</p>', 1, '2026-12-11 21:49:13', '2026-12-11 22:15:08', 35, NULL),
	(14, 5, 'Enkapsulacja i dziedziczenie', '<h2>Enkapsulacja</h2><p>Enkapsulacja polega na ukrywaniu wewnętrznych szczegółów implementacji i udostępnianiu kontrolowanego interfejsu. Dzięki temu obiekt może chronić swój stan przed nieprawidłową modyfikacją.</p><h3>Dziedziczenie</h3><p>Dziedziczenie pozwala utworzyć klasę na podstawie innej klasy. Klasa pochodna może przejąć dostępne cechy klasy bazowej i rozszerzyć jej zachowanie. Należy jednak stosować dziedziczenie wtedy, gdy rzeczywiście istnieje relacja „jest rodzajem”.</p>', 2, '2026-12-11 21:49:13', '2026-12-11 22:15:04', 40, NULL),
	(15, 5, 'Polimorfizm i kompozycja', '<h2>Polimorfizm</h2><p>Polimorfizm pozwala używać wspólnego interfejsu dla obiektów różnych klas. Różne klasy mogą implementować tę samą metodę na swój sposób, a kod korzystający z interfejsu nie musi znać szczegółów każdej implementacji.</p><h3>Kompozycja</h3><p>Kompozycja polega na budowaniu obiektu z innych obiektów. Często jest elastyczną alternatywą dla głębokich hierarchii dziedziczenia. Projektuj klasy tak, aby miały jasną odpowiedzialność.</p>', 3, '2026-12-11 21:49:13', '2026-12-11 22:15:11', 35, NULL),
	(16, 6, 'Atom i pierwiastki chemiczne', '<h2>Budowa atomu</h2><p>Atom składa się z jądra zawierającego protony i neutrony oraz elektronów znajdujących się wokół jądra. Proton ma ładunek dodatni, elektron ujemny, a neutron jest elektrycznie obojętny.</p><p>Liczba protonów w jądrze określa <strong>liczbę atomową</strong>, a tym samym rodzaj pierwiastka. Atomy tego samego pierwiastka mają taką samą liczbę protonów.</p><h3>Izotopy</h3><p>Izotopy tego samego pierwiastka różnią się liczbą neutronów. Mogą mieć różną masę, ale zachowują tę samą liczbę atomową.</p>', 1, '2026-12-11 21:49:14', '2026-12-11 22:27:11', 35, NULL),
	(17, 6, 'Układ okresowy pierwiastków', '<h2>Jak czytać układ okresowy?</h2><p>Układ okresowy porządkuje pierwiastki według rosnącej liczby atomowej. Wiersze nazywamy <strong>okresami</strong>, a kolumny – <strong>grupami</strong>.</p><p>Pierwiastki w tej samej grupie często wykazują podobne właściwości chemiczne, ponieważ mają zbliżoną konfigurację elektronów walencyjnych. Metale znajdują się głównie po lewej i w środku układu, a niemetale po prawej stronie.</p>', 2, '2026-12-11 21:49:14', '2026-12-11 22:27:08', 30, NULL),
	(18, 6, 'Wiązania i reakcje chemiczne', '<h2>Wiązania chemiczne</h2><p>Atomy łączą się, tworząc cząsteczki i związki. W wiązaniu jonowym dochodzi do przeniesienia elektronów i przyciągania jonów o przeciwnych ładunkach. W wiązaniu kowalencyjnym atomy współdzielą pary elektronowe.</p><h3>Reakcje chemiczne</h3><p>Reakcja chemiczna prowadzi do powstania nowych substancji. W równaniu reakcji liczba atomów każdego pierwiastka musi być taka sama po obu stronach – wynika to z zasady zachowania masy.</p><p>Współczynniki przed wzorami służą do bilansowania równania; nie zmieniają składu pojedynczej cząsteczki.</p>', 3, '2026-12-11 21:49:14', '2026-12-11 22:27:05', 40, NULL),
	(19, 7, 'Liczby i działania', '<h2>Kolejność wykonywania działań</h2><p>W wyrażeniach matematycznych obowiązuje ustalona kolejność: najpierw nawiasy, następnie potęgowanie i pierwiastkowanie, potem mnożenie i dzielenie, a na końcu dodawanie i odejmowanie.</p><p>Działania o tym samym priorytecie wykonuje się od lewej do prawej. Nawiasy pomagają jednoznacznie zapisać zamierzoną kolejność.</p><h3>Wskazówka</h3><p>Przed obliczeniem długiego wyrażenia zaznacz działania, które należy wykonać jako pierwsze.</p>', 1, '2026-12-11 21:49:14', '2026-12-11 22:31:00', 25, NULL),
	(20, 7, 'Ułamki i procenty', '<h2>Ułamki</h2><p>Ułamek zwykły opisuje część całości. Licznik wskazuje liczbę rozważanych części, a mianownik – na ile równych części podzielono całość. Przy dodawaniu ułamków należy sprowadzić je do wspólnego mianownika.</p><h3>Procenty</h3><p>Procent oznacza setną część całości. Aby obliczyć 20% z 150, zamień 20% na 0,2 i pomnóż: 0,2 × 150 = 30.</p><p>Procenty są przydatne przy obliczaniu rabatów, podatków, udziałów i zmian wartości.</p>', 2, '2026-12-11 21:49:14', '2026-12-11 22:30:57', 30, NULL),
	(21, 7, 'Równania i geometria', '<h2>Proste równania</h2><p>Równanie to zapis dwóch wyrażeń połączonych znakiem równości. Rozwiązując równanie, wykonujemy takie same działania po obu stronach, aby wyznaczyć niewiadomą.</p><p>Przykład: x + 5 = 12. Odejmujemy 5 po obu stronach, więc x = 7.</p><h3>Podstawy geometrii</h3><p>Pole prostokąta obliczamy jako iloczyn długości boków. Obwód to suma długości wszystkich boków. Zawsze zapisuj jednostki i sprawdzaj, czy wynik ma sens.</p>', 3, '2026-12-11 21:49:14', '2026-12-11 22:30:54', 35, NULL),
	(22, 8, 'Wielkości i jednostki fizyczne', '<h2>Pomiar w fizyce</h2><p>Fizyka opisuje zjawiska przyrodnicze za pomocą wielkości, które można mierzyć. Każdy wynik pomiaru powinien zawierać wartość liczbową i jednostkę.</p><p>W układzie SI podstawową jednostką długości jest metr, czasu – sekunda, a masy – kilogram. Jednostki pozwalają porównywać wyniki pomiarów i wykonywać obliczenia.</p><h3>Dokładność</h3><p>Każdy pomiar jest obarczony niepewnością. Zapis wyniku powinien odzwierciedlać dokładność użytego przyrządu.</p>', 1, '2026-12-11 21:49:14', '2026-12-11 22:16:25', 25, NULL),
	(23, 8, 'Ruch i prędkość', '<h2>Opis ruchu</h2><p>Ruch opisujemy względem wybranego układu odniesienia. Średnia prędkość to stosunek przebytej drogi do czasu jej pokonania.</p><p>Jeśli ciało pokonało 100 metrów w 20 sekund, jego średnia prędkość wynosi 5 metrów na sekundę. Zwracaj uwagę na jednostki i zamianę kilometrów na metry oraz godzin na sekundy.</p><h3>Ruch jednostajny</h3><p>W ruchu jednostajnym prostoliniowym prędkość ma stałą wartość, a ciało pokonuje równe drogi w równych odstępach czasu.</p>', 2, '2026-12-11 21:49:14', '2026-12-11 22:16:18', 35, NULL),
	(24, 8, 'Siła i energia', '<h2>Siła</h2><p>Siła jest wielkością wektorową: ma wartość, kierunek i zwrot. Jednostką siły jest niuton. Zgodnie z drugą zasadą dynamiki przyspieszenie ciała zależy od wypadkowej siły i masy.</p><h3>Energia</h3><p>Energia opisuje zdolność do wykonania pracy. Energia kinetyczna jest związana z ruchem, a potencjalna może wynikać na przykład z położenia ciała w polu grawitacyjnym.</p><p>W układzie izolowanym całkowita energia jest zachowana, choć może zmieniać formę.</p>', 3, '2026-12-11 21:49:14', '2026-12-11 22:16:22', 40, NULL),
	(25, 9, 'Cywilizacje starożytne', '<h2>Początki wielkich cywilizacji</h2><p>W dolinach wielkich rzek rozwijały się jedne z najstarszych cywilizacji. Żyzne gleby i dostęp do wody sprzyjały rolnictwu, wzrostowi osad i powstawaniu miast.</p><p>W Mezopotamii rozwijały się miasta-państwa i pismo klinowe. W starożytnym Egipcie Nil wspierał gospodarkę, a władza faraona łączyła funkcje polityczne i religijne.</p><h3>Dziedzictwo</h3><p>Starożytne społeczeństwa pozostawiły osiągnięcia w matematyce, architekturze, administracji i prawie.</p>', 1, '2026-12-11 21:49:15', '2026-12-11 22:31:46', 35, NULL),
	(26, 9, 'Grecja i Rzym', '<h2>Świat grecki</h2><p>Starożytna Grecja składała się z wielu polis, czyli niezależnych miast-państw. Ateny kojarzone są z rozwojem demokracji, filozofii i teatru, a Sparta z silną organizacją wojskową.</p><h3>Imperium rzymskie</h3><p>Rzym rozwinął rozbudowany system prawny, sieć dróg i administrację obejmującą rozległe terytoria. Dziedzictwo rzymskie wpłynęło na języki, prawo i instytucje wielu późniejszych państw Europy.</p>', 2, '2026-12-11 21:49:15', '2026-12-11 22:31:42', 35, NULL),
	(27, 9, 'Średniowiecze i nowożytność', '<h2>Średniowiecze</h2><p>W średniowiecznej Europie ważną rolę odgrywały monarchie, Kościół, miasta i system feudalny. Rozwijały się uniwersytety, handel dalekosiężny i rzemiosło.</p><h3>Przemiany nowożytne</h3><p>Renesans przyniósł odnowione zainteresowanie kulturą antyczną i rozwojem nauki. Wielkie wyprawy geograficzne połączyły odległe regiony świata intensywniejszymi kontaktami, ale wiązały się również z podbojami i kolonizacją.</p><p>Reformacja i rozwój druku zmieniły życie religijne i obieg informacji w Europie.</p>', 3, '2026-12-11 21:49:15', '2026-12-11 22:31:39', 40, NULL),
	(28, 10, 'Silne hasła i uwierzytelnianie', '<h2>Bezpieczne hasło</h2><p>Dobre hasło powinno być długie i unikalne dla każdego serwisu. Ponowne używanie tego samego hasła zwiększa ryzyko, że wyciek z jednej usługi umożliwi dostęp do innych kont.</p><p>Menedżer haseł pomaga tworzyć i przechowywać silne hasła. Warto również włączyć <strong>uwierzytelnianie wieloskładnikowe (MFA)</strong>, które wymaga dodatkowego potwierdzenia tożsamości.</p><h3>Kody odzyskiwania</h3><p>Kody zapasowe przechowuj w bezpiecznym miejscu, oddzielnie od urządzenia, którego używasz do logowania.</p>', 1, '2026-12-11 21:49:15', '2026-12-11 22:30:38', 30, NULL),
	(29, 10, 'Phishing i socjotechnika', '<h2>Rozpoznawanie oszustw</h2><p>Phishing polega na podszywaniu się pod zaufaną osobę lub instytucję w celu wyłudzenia danych, pieniędzy albo skłonienia odbiorcy do wykonania niebezpiecznej czynności.</p><p>Zwracaj uwagę na nietypowego nadawcę, presję czasu, błędy w adresie strony i prośby o podanie hasła lub kodu. Nie otwieraj pochopnie załączników i linków z nieoczekiwanych wiadomości.</p><h3>Weryfikacja</h3><p>W razie wątpliwości skontaktuj się z instytucją przez oficjalny numer lub stronę, wpisaną samodzielnie w przeglądarce.</p>', 2, '2026-12-11 21:49:15', '2026-12-11 22:30:35', 35, NULL),
	(30, 10, 'Aktualizacje i kopie zapasowe', '<h2>Aktualizacje</h2><p>Aktualizacje systemu i aplikacji często usuwają znane luki bezpieczeństwa. Włącz automatyczne aktualizacje tam, gdzie to możliwe, i instaluj je z oficjalnych źródeł.</p><h3>Kopie zapasowe</h3><p>Regularna kopia zapasowa pomaga odzyskać dane po awarii, kradzieży urządzenia lub ataku ransomware. Przechowuj kopie oddzielnie od głównego urządzenia i okresowo sprawdzaj, czy można je odtworzyć.</p><p>Bezpieczeństwo to proces: łącz aktualizacje, kopie zapasowe, ostrożność i silne uwierzytelnianie.</p>', 3, '2026-12-11 21:49:15', '2026-12-11 22:30:32', 30, NULL);

-- Zrzut struktury tabela database.migrations
CREATE TABLE IF NOT EXISTS `migrations` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `migration` varchar(255) not null, `batch` BIGINT UNSIGNED not null);

-- Zrzucanie danych dla tabeli database.migrations: 23 rows
REPLACE INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_11_29_170907_create_categories_table', 1),
	(5, '2026_11_29_175031_create_courses_table', 1),
	(6, '2026_11_29_181105_create_lessons_table', 1),
	(7, '2026_11_29_225903_add_estimated_time_to_lessons_table', 1),
	(8, '2026_11_30_112424_add_soft_deletes_to_courses_and_lessons_tables', 1),
	(9, '2026_12_01_131631_create_roles_table', 1),
	(10, '2026_12_01_165744_create_user_courses_table', 1),
	(11, '2026_12_02_121428_create_user_lessons_table', 1),
	(12, '2026_12_06_094048_create_exams_table', 1),
	(13, '2026_12_06_102517_create_exam_questions_table', 1),
	(14, '2026_12_06_102526_create_exam_answers_table', 1),
	(15, '2026_12_06_102527_create_exam_attempts_table', 1),
	(16, '2026_12_06_102528_create_exam_attempt_answers_table', 1),
	(17, '2026_12_06_102529_create_exam_required_lessons_table', 1),
	(18, '2026_12_06_102530_create_exam_required_exams_table', 1),
	(19, '2026_12_06_125526_add_answers_snapshot_to_exam_attempt_answers_table', 1),
	(20, '2026_12_07_162544_add_limits_to_exams_and_attempts_tables', 1),
	(21, '2026_12_07_164530_add_answers_draft_to_exam_attempts_table', 1),
	(22, '2026_12_07_212144_create_course_required_exams_table', 1),
	(23, '2026_12_07_212304_create_course_required_lessons_table', 1);

-- Zrzut struktury tabela database.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (`email` varchar(255) not null, `token` varchar(255) not null, `created_at` datetime, primary key (`email`));
;

-- Zrzucanie danych dla tabeli database.password_reset_tokens: 0 rows

-- Zrzut struktury tabela database.roles
CREATE TABLE IF NOT EXISTS `roles` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `name` varchar(255) not null, `created_at` datetime, `updated_at` datetime);
CREATE UNIQUE INDEX `roles_name_unique` on `roles` (`name`);

-- Zrzut struktury tabela database.sessions
CREATE TABLE IF NOT EXISTS `sessions` (`id` varchar(255) not null, `user_id` BIGINT UNSIGNED, `ip_address` varchar(255), `user_agent` text, `payload` text not null, `last_activity` BIGINT UNSIGNED not null, primary key (`id`));
;
CREATE INDEX `sessions_user_id_index` on `sessions` (`user_id`);
CREATE INDEX `sessions_last_activity_index` on `sessions` (`last_activity`);

-- Zrzucanie danych dla tabeli database.sessions: 1 rows
REPLACE INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('7CLOFethMkwQDyrTmrd5hWeSP4RejFpaigEQ8uAQ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ6MUV0UkJuWTBJZ3B2aUFWQmpEOWltRmRNQWY4N0pOOG12QndMMlBuIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2Rhc2hib2FyZCJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2NvdXJzZXNcLzYiLCJyb3V0ZSI6ImNvdXJzZXMuc2hvdyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImYzNDc4ODFjODNmMDllYjQwOWE3ZDZhNjA4ZDUxZGYwNzZjZGExNGMxOWU5ZDc1ZmY3NGFkYmM5ZDkyNzI5NDIifQ==', 1797028988);

-- Zrzut struktury tabela database.user_courses
CREATE TABLE IF NOT EXISTS `user_courses` (`user_id` BIGINT UNSIGNED not null, `course_id` BIGINT UNSIGNED not null, `completed` tinyint(1) not null default '0', `completed_at` time, `created_at` datetime, `updated_at` datetime, foreign key(`user_id`) references `users`(`id`) on delete cascade, foreign key(`course_id`) references `courses`(`id`) on delete cascade);
CREATE UNIQUE INDEX `user_courses_user_id_course_id_unique` on `user_courses` (`user_id`, `course_id`);

-- Zrzucanie danych dla tabeli database.user_courses: 3 rows
REPLACE INTO `user_courses` (`user_id`, `course_id`, `completed`, `completed_at`, `created_at`, `updated_at`) VALUES
	(1, 2, 0, NULL, '2026-12-11 22:42:50', '2026-12-11 22:42:50'),
	(1, 3, 1, '2026-12-11 21:57:27', '2026-12-11 21:52:09', '2026-12-11 21:57:34'),
	(1, 6, 0, NULL, '2026-12-11 21:56:05', '2026-12-11 22:27:11');

-- Zrzut struktury tabela database.user_lessons
CREATE TABLE IF NOT EXISTS `user_lessons` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `user_id` BIGINT UNSIGNED not null, `lesson_id` BIGINT UNSIGNED not null, `completed` tinyint(1) not null default '0', `completed_at` time, `created_at` datetime, `updated_at` datetime, foreign key(`user_id`) references `users`(`id`) on delete cascade, foreign key(`lesson_id`) references `lessons`(`id`) on delete cascade);
CREATE UNIQUE INDEX `user_lessons_user_id_lesson_id_unique` on `user_lessons` (`user_id`, `lesson_id`);

-- Zrzucanie danych dla tabeli database.user_lessons: 3 rows
REPLACE INTO `user_lessons` (`id`, `user_id`, `lesson_id`, `completed`, `completed_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 7, 1, '2026-12-11 21:52:35', '2026-12-11 21:52:35', '2026-12-11 21:52:35'),
	(2, 1, 8, 1, '2026-12-11 21:55:26', '2026-12-11 21:55:26', '2026-12-11 21:55:26'),
	(3, 1, 9, 1, '2026-12-11 21:55:27', '2026-12-11 21:55:27', '2026-12-11 21:55:27');

-- Zrzut struktury tabela database.users
CREATE TABLE IF NOT EXISTS `users` (`id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY, `name` varchar(255) not null, `email` varchar(255) not null, `email_verified_at` datetime, `password` varchar(255) not null, `remember_token` varchar(255), `created_at` datetime, `updated_at` datetime, `role_id` BIGINT UNSIGNED not null, foreign key(`role_id`) references `roles`(`id`) on delete restrict);
CREATE UNIQUE INDEX `users_email_unique` on `users` (`email`);

-- Zrzucanie danych dla tabeli database.users: 1 rows
REPLACE INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`) VALUES
	(1, 'Testowy Test', 'testowy@test.test', NULL, '$2y$12$waDhxzs6oCFrFmU2U4j18.ECZTviVWpXTQfbRzuB549uIMMOBun5K', NULL, '2026-12-11 21:51:01', '2026-12-11 21:51:01', 1);

-- Konta preview (hasla bcrypt: Admin123!@ oraz Testowy123!).
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`)
SELECT 2, 'Administrator Preview', 'admin@preview.test', NULL, '$2y$12$bjPb29VWd8h0O4OlKzO.qeXkzFKU9TCuSH1MLdbW6hOmdXxWVI7ay', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 1
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email` = 'admin@preview.test');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`)
SELECT 3, 'Testowy Kursant', 'testowy@preview.test', NULL, '$2y$12$qI2AAABiYLTm5DY6zjBK3.eteY6F9UWsLFTCXYTHOV.CpolD4ZAlK', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 2
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `email` = 'testowy@preview.test');

-- Kursy, lekcje i egzaminy preview.
INSERT IGNORE INTO `courses` (`id`, `title`, `description`, `category_id`, `difficulty`, `created_at`, `updated_at`, `deleted_at`) VALUES
(11, 'Podstawy SQL i baz danych', 'Relacyjne bazy danych, zapytania SQL i praca z danymi.', 2, 'beginner', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, NULL),
(12, 'Komunikacja i praca zespolowa', 'Jasna komunikacja, wspolpraca i rozwiazywanie problemow.', 5, 'beginner', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, NULL);
INSERT IGNORE INTO `lessons` (`id`, `course_id`, `title`, `content`, `position`, `created_at`, `updated_at`, `estimated_time`, `deleted_at`) VALUES
(31,11,'Relacyjne bazy danych','<h2>Tabele i relacje</h2><p>Klucz glowny identyfikuje rekord, a klucz obcy laczy go z rekordem innej tabeli.</p>',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,20,NULL),
(32,11,'Podstawowe zapytania SELECT','<h2>Pobieranie danych</h2><p>SELECT wybiera kolumny, FROM tabele, WHERE filtruje, a ORDER BY sortuje wyniki.</p>',2,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,25,NULL),
(33,11,'Laczenie tabel i agregacje','<h2>JOIN i GROUP BY</h2><p>JOIN laczy dane, COUNT je zlicza, a GROUP BY grupuje rekordy.</p>',3,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,30,NULL),
(34,12,'Jasne przekazywanie informacji','<h2>Komunikat i kontekst</h2><p>Dobry komunikat okresla cel, kontekst i oczekiwane dzialanie.</p>',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,20,NULL),
(35,12,'Wspolpraca i podzial zadan','<h2>Wspolny cel</h2><p>Ustal wlasciciela zadania, termin i sposob zglaszania przeszkod.</p>',2,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,25,NULL),
(36,12,'Informacja zwrotna','<h2>Rozmowa o pracy</h2><p>Konkretna informacja zwrotna opisuje zachowanie, wplyw i kolejny krok.</p>',3,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,25,NULL);
INSERT IGNORE INTO `exams` (`id`, `course_id`, `title`, `description`, `passing_percentage`, `position`, `created_at`, `updated_at`, `deleted_at`, `duration_minutes`, `max_attempts`) VALUES
(11,11,'Egzamin: podstawy SQL','Podstawy relacyjnych baz danych i SQL.',60,1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,NULL,20,3),
(12,12,'Egzamin: praca zespolowa','Zasady komunikacji i wspolpracy.',60,1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,NULL,20,3);
INSERT IGNORE INTO `course_required_lessons` (`id`,`course_id`,`lesson_id`,`created_at`,`updated_at`) VALUES
(31,11,31,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(32,11,32,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(33,11,33,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(34,12,34,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(35,12,35,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(36,12,36,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP);
INSERT IGNORE INTO `course_required_exams` (`id`,`course_id`,`exam_id`,`created_at`,`updated_at`) VALUES (11,11,11,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(12,12,12,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP);
INSERT IGNORE INTO `exam_required_lessons` (`id`,`exam_id`,`lesson_id`,`created_at`,`updated_at`) VALUES
(31,11,31,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(32,11,32,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(33,11,33,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(34,12,34,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(35,12,35,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(36,12,36,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP);
INSERT IGNORE INTO `exam_questions` (`id`,`exam_id`,`content`,`position`,`created_at`,`updated_at`) VALUES
(101,11,'Ktory element jednoznacznie identyfikuje rekord?',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(102,11,'Ktora klauzula filtruje rekordy?',2,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(103,11,'Do czego sluzy JOIN?',3,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(104,11,'Ktora funkcja zlicza rekordy?',4,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(105,11,'Co robi klucz obcy?',5,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(106,12,'Co powinien zawierac jasny komunikat?',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(107,12,'Co ustala odpowiedzialnosc za zadanie?',2,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(108,12,'Jak przekazac informacje zwrotna?',3,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(109,12,'Co zrobic, gdy ustalenia sa niejasne?',4,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(110,12,'Co wspiera skuteczna wspolprace?',5,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP);
INSERT IGNORE INTO `exam_answers` (`id`,`exam_question_id`,`content`,`is_correct`,`created_at`,`updated_at`) VALUES
(401,101,'Klucz glowny',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(402,101,'Klucz obcy',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(403,101,'Indeks',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(404,101,'Nazwa bazy',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(405,102,'WHERE',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(406,102,'ORDER BY',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(407,102,'GROUP BY',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(408,102,'INSERT',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(409,103,'Laczy rekordy z tabel',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(410,103,'Usuwa tabele',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(411,103,'Zmienia typ kolumny',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(412,103,'Sortuje baze',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(413,104,'COUNT',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(414,104,'RENAME',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(415,104,'UPDATE',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(416,104,'ORDER',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(417,105,'Wskazuje relacje z inna tabela',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(418,105,'Nadaje role',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(419,105,'Kopiuje baze',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(420,105,'Ukrywa kolumne',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(421,106,'Cel, kontekst i oczekiwane dzialanie',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(422,106,'Same skroty',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(423,106,'Sprzeczne polecenia',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(424,106,'Sam termin',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(425,107,'Wlasciciel zadania i termin',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(426,107,'Brak ustalen',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(427,107,'Losowy wybor',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(428,107,'Brak podzialu',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(429,108,'Opisac zachowanie i jego wplyw',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(430,108,'Oceniac osobe bez przykladu',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(431,108,'Czekac do konca projektu',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(432,108,'Przekazac niejasna uwage',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(433,109,'Dopytac i potwierdzic rozumienie',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(434,109,'Zrobic wlasne zalozenie',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(435,109,'Pominac zadanie',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(436,109,'Zmienic temat',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(437,110,'Jasna komunikacja i podzial odpowiedzialnosci',1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(438,110,'Brak informacji',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(439,110,'Nieustalone cele',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(440,110,'Unikanie pytan',0,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP);

-- Kursant ukonczyl wszystkie lekcje i egzaminy z wynikiem 100%.
INSERT IGNORE INTO `user_courses` (`user_id`,`course_id`,`completed`,`completed_at`,`created_at`,`updated_at`) VALUES (3,11,1,CURRENT_TIME,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(3,12,1,CURRENT_TIME,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP);
INSERT IGNORE INTO `user_lessons` (`id`,`user_id`,`lesson_id`,`completed`,`completed_at`,`created_at`,`updated_at`) VALUES
(4,3,31,1,CURRENT_TIME,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(5,3,32,1,CURRENT_TIME,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(6,3,33,1,CURRENT_TIME,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(7,3,34,1,CURRENT_TIME,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(8,3,35,1,CURRENT_TIME,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),(9,3,36,1,CURRENT_TIME,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP);
INSERT IGNORE INTO `exam_attempts` (`id`,`exam_id`,`user_id`,`correct_answers`,`total_questions`,`percentage`,`passed`,`started_at`,`completed_at`,`created_at`,`updated_at`,`duration_minutes`,`cooldown_until`,`answers_draft`) VALUES
(2,11,3,5,5,100,1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,20,NULL,NULL),(3,12,3,5,5,100,1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP,20,NULL,NULL);
INSERT IGNORE INTO `exam_attempt_answers` (`exam_attempt_id`,`exam_question_id`,`exam_answer_id`,`question_content`,`answer_content`,`is_correct`,`created_at`,`updated_at`)
SELECT 2,q.`id`,a.`id`,q.`content`,a.`content`,1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP FROM `exam_questions` q JOIN `exam_answers` a ON a.`exam_question_id`=q.`id` AND a.`is_correct`=1 WHERE q.`exam_id`=11;
INSERT IGNORE INTO `exam_attempt_answers` (`exam_attempt_id`,`exam_question_id`,`exam_answer_id`,`question_content`,`answer_content`,`is_correct`,`created_at`,`updated_at`)
SELECT 3,q.`id`,a.`id`,q.`content`,a.`content`,1,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP FROM `exam_questions` q JOIN `exam_answers` a ON a.`exam_question_id`=q.`id` AND a.`is_correct`=1 WHERE q.`exam_id`=12;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
