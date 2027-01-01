<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'qtype_cyberlab', language 'pl'.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addstep'] = 'Dodaj krok';
$string['aihints'] = 'Wskazówki Lab Tutor';
$string['aihints_desc'] = 'Pozwól studentom prosić Lab Tutor o stopniowe wskazówki w tym pytaniu';
$string['aihints_help'] = 'Po włączeniu i gdy opcjonalna wtyczka Lab Tutor (local_labtutor) jest aktywna w witrynie, studenci mogą prosić o stopniowe wskazówki bez oglądania rozwiązania.';
$string['answer'] = 'Odpowiedź';
$string['casesensitive'] = 'Uwzględniaj wielkość liter';
$string['crackedpasswords'] = 'Złamane hasła (rozdzielone przecinkami lub nowymi liniami)';
$string['cyberlabheader'] = 'CyberLab';
$string['encoding_base64'] = 'Base64';
$string['encoding_caesar'] = 'Szyfr Cezara (przesunięcie jest indywidualne)';
$string['encoding_hex'] = 'Szesnastkowo';
$string['encoding_png'] = 'Obraz (flaga ukryta w pikselach)';
$string['encoding_vigenere'] = 'Skojarzona wiadomość Vigenère\'a (indywidualny klucz i szyfrogram)';
$string['error_fields'] = 'Każdy wiersz obliczeń musi mieć postać id=wartość, z różnymi identyfikatorami z małych liter i cyfr.';
$string['error_formula'] = 'Formuła po calc: jest niepoprawna: użyj liczb, \'tekstu\', nazw parametrów, + - * / % oraz funkcji modpow, modinv, gcd, mod, ecmul, ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4, aesround, aesecb, aescbc, caesar, upper, lower, len z właściwą liczbą argumentów.';
$string['error_nosteps'] = 'Dodaj co najmniej jeden krok.';
$string['error_pattern'] = 'Wyrażenie regularne jest nieprawidłowe.';
$string['error_stepempty'] = 'Krok tego typu wymaga co najmniej jednego wpisu w wartościach oczekiwanych.';
$string['error_stepid'] = 'Każdy krok wymaga unikalnego identyfikatora z małych liter i cyfr, zaczynającego się od litery (maksymalnie 16 znaków).';
$string['error_steptype'] = 'Nieznany typ kroku.';
$string['error_stepweight'] = 'Waga kroku musi być dodatnią liczbą całkowitą.';
$string['error_weightssum'] = 'Wagi wszystkich kroków muszą sumować się do 100.';
$string['fixedcode'] = 'Twój poprawiony kod';
$string['hashtype_md5'] = 'Lista skrótów MD5 (bez soli)';
$string['hashtype_sha256salt'] = 'Lista solonych skrótów SHA-256';
$string['insertexample'] = 'Wstaw przykład składni';
$string['matrixanswer'] = 'Macierz kontroli dostępu (użytkownik: zasób=uprawnienie, po jednym w wierszu)';
$string['mod_appsec_cookies'] = 'Bezpieczeństwo web — Pliki cookie';
$string['mod_appsec_idor'] = 'Bezpieczeństwo web — IDOR';
$string['mod_appsec_jwt'] = 'Bezpieczeństwo web — JWT';
$string['mod_appsec_sqli'] = 'Bezpieczeństwo web — SQL injection';
$string['mod_appsec_xss'] = 'Bezpieczeństwo web — XSS';
$string['mod_crypto_classic'] = 'Kryptografia klasyczna';
$string['mod_crypto_modern'] = 'Współczesna kryptografia i PKI';
$string['mod_forensics_headers'] = 'Informatyka śledcza — Nagłówki HTTP';
$string['mod_forensics_logs'] = 'Informatyka śledcza — Logi, OS i steganografia';
$string['mod_password_lab'] = 'Hasła i kontrola dostępu';
$string['mod_phishing_lab'] = 'Phishing i uwierzytelnianie';
$string['module'] = 'Moduł zadania';
$string['module_help'] = 'Moduł zadania wstawionego do treści pytania przyciskiem CyberLab w edytorze. Służy wyłącznie do opisu pytania; o ocenie decydują kroki poniżej.';
$string['optionnone'] = 'Brak';
$string['orderitems'] = 'Elementy w kolejności (rozdzielone przecinkami, strzałkami -> lub nowymi liniami)';
$string['pair_challenge'] = 'Klucz: {$a->key} | Wiadomość: {$a->ciphertext}';
$string['pleaseenteranswer'] = 'Wpisz odpowiedź.';
$string['pluginname'] = 'CyberLab';
$string['pluginname_help'] = 'Student rozwiązuje zadanie z cyberbezpieczeństwa (szyfr, log, podatny fragment kodu) wstawione w treści pytania. Pytanie zawiera oceniane kroki: flagę, flagę indywidualną, listę elementów, poprawkę kodu, obliczenia lub politykę haseł. Każdy krok jest sprawdzany na serwerze, a wartości oczekiwane nigdy nie trafiają do przeglądarki.';
$string['pluginname_link'] = 'question/type/cyberlab';
$string['pluginnameadding'] = 'Dodawanie pytania CyberLab';
$string['pluginnameediting'] = 'Edycja pytania CyberLab';
$string['pluginnamesummary'] = 'Zadania z cyberbezpieczeństwa z indywidualną flagą dla każdego studenta, sprawdzane na serwerze.';
$string['privacy:metadata'] = 'Typ pytania CyberLab nie przechowuje żadnych danych osobowych poza silnikiem pytań.';
$string['selectitems'] = 'Znalezione elementy (rozdzielone przecinkami lub nowymi liniami)';
$string['stegoalt'] = 'Obraz z ukrytą wiadomością';
$string['step_code_fix_pattern'] = 'Poprawka kodu';
$string['step_crypto_calc'] = 'Obliczenia';
$string['step_dynamic_flag'] = 'Flaga indywidualna';
$string['step_flag'] = 'Flaga lub odpowiedź';
$string['step_forensics_select'] = 'Wybierz elementy';
$string['step_hash_crack'] = 'Indywidualna lista skrótów';
$string['step_matrix'] = 'Macierz kontroli dostępu';
$string['step_order'] = 'Uporządkowana sekwencja';
$string['step_password_policy'] = 'Polityka haseł';
$string['stepcorrect'] = 'Ten krok jest poprawny.';
$string['stepid'] = 'ID kroku';
$string['stepoption'] = 'Opcja';
$string['steptext'] = 'Wartości oczekiwane';
$string['steptext_help'] = 'Jeden wpis w wierszu.

Flaga lub odpowiedź: każdy wiersz to akceptowana odpowiedź.
Flaga indywidualna: pozostaw puste; opcja określa sposób wyświetlenia flagi. Wstaw {challenge:id} (id kroku) w treści zadania, np. w zadaniu z szyfrem Cezara, a każdy student otrzyma inny szyfrogram; flaga nigdy nie jest wysyłana otwartym tekstem.
Wybierz elementy: poprawne elementy; student podaje je w dowolnej kolejności.
Poprawka kodu: +wyrażenie regularne musi pasować do kodu studenta, -wyrażenie regularne nie może pasować.
Obliczenia: id=wartość oczekiwana lub id=wartość oczekiwana~tolerancja; student otrzymuje pole dla każdego id. Indywidualne liczby: wstaw {num:a} (liczba 2–99 lub {num:a:10:50}), {prime:p} (lub {prime:p:50:250}), {hex:k} (32 cyfry hex lub {hex:k:16}) albo {word:w} w treści pytania, a następnie wpisz oczekiwaną wartość jako id=calc:formuła, np. y=calc:modpow(g, a, p). Funkcje: modpow, modinv, gcd, mod, ecmul(k, x, y, a, p), ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4(key, data), aesround(n, key, block), aesecb(key, data), aescbc(key, iv, data), caesar, upper, lower, len.
Polityka haseł: minlength=, minentropy= (bity) oraz classes= (spośród małych liter, wielkich liter, cyfr i symboli).

Wartości pozostają na serwerze. {ip:name} w treści pytania staje się indywidualnym adresem z puli dokumentacyjnej.';
$string['steptype'] = 'Typ kroku';
$string['stepweight'] = 'Waga (wszystkie kroki sumują się do 100)';
$string['stepwrong'] = 'Ten krok nie jest jeszcze poprawny.';
$string['yourpassword'] = 'Hasło spełniające politykę (hasło ćwiczebne, nie takie, którego używasz gdziekolwiek)';
