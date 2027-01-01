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
 * Strings for component 'qtype_cyberlab', language 'de'.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addstep'] = 'Schritt hinzufügen';
$string['aihints'] = 'Lab-Tutor-Hinweise';
$string['aihints_desc'] = 'Lernenden erlauben, bei dieser Frage schrittweise Hinweise vom Lab Tutor anzufordern';
$string['aihints_help'] = 'Wenn aktiviert und das optionale Plugin Lab Tutor (local_labtutor) auf der Website aktiv ist, können Lernende schrittweise Hinweise anfordern, ohne die Lösung zu sehen.';
$string['answer'] = 'Antwort';
$string['casesensitive'] = 'Groß-/Kleinschreibung beachten';
$string['crackedpasswords'] = 'Geknackte Passwörter (durch Kommas oder Zeilen getrennt)';
$string['cyberlabheader'] = 'CyberLab';
$string['encoding_base64'] = 'Base64';
$string['encoding_caesar'] = 'Caesar-Chiffre (die Verschiebung ist persönlich)';
$string['encoding_hex'] = 'Hexadezimal';
$string['encoding_png'] = 'Bild (das Flag ist in den Pixeln versteckt)';
$string['encoding_vigenere'] = 'Partner-Vigenère-Nachricht (persönlicher Schlüssel und Geheimtext)';
$string['error_fields'] = 'Jede Berechnungszeile muss id=Wert lauten, mit unterschiedlichen IDs aus Kleinbuchstaben und Ziffern.';
$string['error_formula'] = 'Die Formel nach calc: ist fehlerhaft: Verwenden Sie Zahlen, \'Text\', Parameternamen, + - * / % und die Funktionen modpow, modinv, gcd, mod, ecmul, ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4, aesround, aesecb, aescbc, caesar, upper, lower, len mit der richtigen Argumentanzahl.';
$string['error_nosteps'] = 'Fügen Sie mindestens einen Schritt hinzu.';
$string['error_pattern'] = 'Ein regulärer Ausdruck ist ungültig.';
$string['error_stepempty'] = 'Ein Schritt dieses Typs benötigt mindestens einen Eintrag bei den erwarteten Werten.';
$string['error_stepid'] = 'Jeder Schritt benötigt eine eindeutige ID aus Kleinbuchstaben und Ziffern, beginnend mit einem Buchstaben (höchstens 16 Zeichen).';
$string['error_steptype'] = 'Unbekannter Schritttyp.';
$string['error_stepweight'] = 'Die Gewichtung eines Schritts muss eine positive ganze Zahl sein.';
$string['error_weightssum'] = 'Die Gewichtungen aller Schritte müssen zusammen 100 ergeben.';
$string['fixedcode'] = 'Ihr korrigierter Code';
$string['hashtype_md5'] = 'MD5-Hashliste (ungesalzen)';
$string['hashtype_sha256salt'] = 'Gesalzene SHA-256-Hashliste';
$string['insertexample'] = 'Syntaxbeispiel einfügen';
$string['matrixanswer'] = 'Zugriffskontrollmatrix (Benutzer: Ressource=Recht, eine pro Zeile)';
$string['mod_appsec_cookies'] = 'Websicherheit — Cookies';
$string['mod_appsec_idor'] = 'Websicherheit — IDOR';
$string['mod_appsec_jwt'] = 'Websicherheit — JWT';
$string['mod_appsec_sqli'] = 'Websicherheit — SQL-Injection';
$string['mod_appsec_xss'] = 'Websicherheit — XSS';
$string['mod_crypto_classic'] = 'Klassische Kryptografie';
$string['mod_crypto_modern'] = 'Moderne Kryptografie und PKI';
$string['mod_forensics_headers'] = 'Forensik — HTTP-Header';
$string['mod_forensics_logs'] = 'Forensik — Protokolle, Betriebssystem und Steganografie';
$string['mod_password_lab'] = 'Passwörter und Zugriffskontrolle';
$string['mod_phishing_lab'] = 'Phishing und Authentifizierung';
$string['module'] = 'Übungsmodul';
$string['module_help'] = 'Das Modul der Aufgabe, die Sie über die CyberLab-Schaltfläche des Editors in den Fragetext einfügen. Es dient nur zur Beschreibung der Frage; die Schritte unten bestimmen die Bewertung.';
$string['optionnone'] = 'Keine';
$string['orderitems'] = 'Elemente in Reihenfolge (durch Kommas, Pfeile -> oder Zeilen getrennt)';
$string['pair_challenge'] = 'Schlüssel: {$a->key} | Nachricht: {$a->ciphertext}';
$string['pleaseenteranswer'] = 'Bitte geben Sie eine Antwort ein.';
$string['pluginname'] = 'CyberLab';
$string['pluginname_help'] = 'Lernende lösen eine Sicherheitsaufgabe (eine Chiffre, ein Protokoll, ein verwundbares Codebeispiel), die Sie in den Fragetext einfügen. Die Frage hat bewertete Schritte: ein Flag, ein persönliches Flag, eine Elementliste, eine Codekorrektur, eine Berechnung oder eine Passwortrichtlinie. Jeder Schritt wird auf dem Server geprüft und die erwarteten Werte gelangen nie in den Browser.';
$string['pluginname_link'] = 'question/type/cyberlab';
$string['pluginnameadding'] = 'CyberLab-Frage hinzufügen';
$string['pluginnameediting'] = 'CyberLab-Frage bearbeiten';
$string['pluginnamesummary'] = 'Cybersicherheitsaufgaben mit einem persönlichen Flag für jede und jeden Lernenden, serverseitig geprüft.';
$string['privacy:metadata'] = 'Der Fragetyp CyberLab speichert über die Frage-Engine hinaus keine personenbezogenen Daten.';
$string['selectitems'] = 'Die gefundenen Elemente (durch Kommas oder Zeilen getrennt)';
$string['stegoalt'] = 'Ein Bild mit einer versteckten Nachricht';
$string['step_code_fix_pattern'] = 'Codekorrektur';
$string['step_crypto_calc'] = 'Berechnung';
$string['step_dynamic_flag'] = 'Persönliches Flag';
$string['step_flag'] = 'Flag oder Antwort';
$string['step_forensics_select'] = 'Elemente auswählen';
$string['step_hash_crack'] = 'Persönliche Hashliste';
$string['step_matrix'] = 'Zugriffskontrollmatrix';
$string['step_order'] = 'Geordnete Reihenfolge';
$string['step_password_policy'] = 'Passwortrichtlinie';
$string['stepcorrect'] = 'Dieser Schritt ist richtig.';
$string['stepid'] = 'Schritt-ID';
$string['stepoption'] = 'Option';
$string['steptext'] = 'Erwartete Werte';
$string['steptext_help'] = 'Ein Eintrag pro Zeile.

Flag oder Antwort: Jede Zeile ist eine akzeptierte Antwort.
Persönliches Flag: Leer lassen; die Option legt fest, wie das Flag angezeigt wird. Fügen Sie {challenge:id} (die ID des Schritts) in die Aufgabe ein, z. B. in den Text einer Caesar-Aufgabe, sodass jede Person einen eigenen Geheimtext erhält; das Flag wird nie im Klartext übertragen.
Elemente auswählen: Die korrekten Elemente; Lernende geben sie in beliebiger Reihenfolge an.
Codekorrektur: +regulärer Ausdruck muss im Code der Lernenden vorkommen, -regulärer Ausdruck darf nicht vorkommen.
Berechnung: id=erwarteter Wert oder id=erwarteter Wert~Toleranz; Lernende erhalten für jede ID ein Eingabefeld. Persönliche Zahlen: Fügen Sie {num:a} (Zahl 2–99 oder {num:a:10:50}), {prime:p} (oder {prime:p:50:250}), {hex:k} (32 Hex-Ziffern oder {hex:k:16}) oder {word:w} in den Fragetext ein und schreiben Sie dann den erwarteten Wert als id=calc:Formel, z. B. y=calc:modpow(g, a, p). Funktionen: modpow, modinv, gcd, mod, ecmul(k, x, y, a, p), ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4(key, data), aesround(n, key, block), aesecb(key, data), aescbc(key, iv, data), caesar, upper, lower, len.
Passwortrichtlinie: minlength=, minentropy= (Bits) und classes= (aus Kleinbuchstaben, Großbuchstaben, Ziffern und Symbolen).

Die Werte bleiben auf dem Server. {ip:name} im Fragetext wird zu einer persönlichen Adresse aus einem Dokumentationsbereich.';
$string['steptype'] = 'Schritttyp';
$string['stepweight'] = 'Gewichtung (alle Schritte ergeben zusammen 100)';
$string['stepwrong'] = 'Dieser Schritt ist noch nicht richtig.';
$string['yourpassword'] = 'Ein Passwort, das der Richtlinie entspricht (ein Übungspasswort, keines, das Sie irgendwo verwenden)';
