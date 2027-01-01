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
 * Language strings for qtype_cyberlab, language 'sr_lt'.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['addstep'] = 'Dodaj korak';
$string['aihints'] = 'Lab Tutor nagoveštaji';
$string['aihints_desc'] = 'Dozvoli učenicima da traže postepene nagoveštaje od Lab Tutora na ovom pitanju';
$string['aihints_help'] = 'Kada je uključeno i opcioni plugin Lab Tutor (local_labtutor) je aktivan na sajtu, učenici mogu tražiti postepene nagoveštaje bez gotovog rešenja.';
$string['answer'] = 'Odgovor';
$string['casesensitive'] = 'Razlikuje velika i mala slova';
$string['crackedpasswords'] = 'Razbijene lozinke (razdvojene zarezima ili redovima)';
$string['cyberlabheader'] = 'CyberLab';
$string['encoding_base64'] = 'Base64';
$string['encoding_caesar'] = 'Cezarova šifra (pomeraj je lični)';
$string['encoding_hex'] = 'Heksadecimalno';
$string['encoding_png'] = 'Slika (zastavica je sakrivena u pikselima)';
$string['encoding_vigenere'] = 'Vižner poruka od para (lični ključ i šifrat)';
$string['error_fields'] = 'Svaki red izračunavanja mora biti oznaka=vrednost, sa različitim oznakama od malih slova i cifara.';
$string['error_formula'] = 'Formula posle calc: nije ispravna: koristite brojeve, \'tekst\', imena parametara, + - * / % i funkcije modpow, modinv, gcd, mod, ecmul, ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4, aesround, aesecb, aescbc, caesar, upper, lower, len sa tačnim brojem argumenata.';
$string['error_nosteps'] = 'Dodajte bar jedan korak.';
$string['error_pattern'] = 'Regularni izraz nije ispravan.';
$string['error_stepempty'] = 'Korak ove vrste traži bar jednu stavku u očekivanim vrednostima.';
$string['error_stepid'] = 'Svaki korak treba drugačiju oznaku od malih slova i cifara, koja počinje slovom (najviše 16 znakova).';
$string['error_steptype'] = 'Nepoznata vrsta koraka.';
$string['error_stepweight'] = 'Težina koraka mora biti pozitivan ceo broj.';
$string['error_weightssum'] = 'Težine svih koraka moraju da daju 100.';
$string['fixedcode'] = 'Vaš popravljeni kod';
$string['hashtype_md5'] = 'Lista MD5 heševa (bez soli)';
$string['hashtype_sha256salt'] = 'Lista soljenih SHA-256 heševa';
$string['insertexample'] = 'Ubaci primer sintakse';
$string['matrixanswer'] = 'Matrica kontrole pristupa (korisnik: resurs=pravo, po redovima)';
$string['mod_appsec_cookies'] = 'Veb bezbednost — Kolačići';
$string['mod_appsec_idor'] = 'Veb bezbednost — IDOR';
$string['mod_appsec_jwt'] = 'Veb bezbednost — JWT';
$string['mod_appsec_sqli'] = 'Veb bezbednost — SQL injekcija';
$string['mod_appsec_xss'] = 'Veb bezbednost — XSS';
$string['mod_crypto_classic'] = 'Klasična kriptografija';
$string['mod_crypto_modern'] = 'Savremena kriptografija i PKI';
$string['mod_forensics_headers'] = 'Forenzika — HTTP zaglavlja';
$string['mod_forensics_logs'] = 'Forenzika — Logovi, OS i steganografija';
$string['mod_password_lab'] = 'Lozinke i kontrola pristupa';
$string['mod_phishing_lab'] = 'Fišing i autentifikacija';
$string['module'] = 'Modul vežbe';
$string['module_help'] = 'Modul vežbe koju ubacujete u tekst pitanja dugmetom CyberLab u editoru. Služi samo za opis pitanja; ocenu određuju koraci ispod.';
$string['optionnone'] = 'Nema';
$string['orderitems'] = 'Stavke redosledom (razdvojene zarezima, strelicama -> ili redovima)';
$string['pair_challenge'] = 'Ključ: {$a->key} | Poruka: {$a->ciphertext}';
$string['pleaseenteranswer'] = 'Unesite odgovor.';
$string['pluginname'] = 'CyberLab';
$string['pluginname_help'] = 'Učenik rešava bezbednosnu vežbu (šifru, log, ranjiv kod) koju ubacite u tekst pitanja. Pitanje ima ocenjene korake: zastavicu, ličnu zastavicu, listu stavki, popravku koda, izračunavanje ili politiku lozinke. Svaki korak proverava server i očekivane vrednosti nikad ne stižu u browser.';
$string['pluginname_link'] = 'question/type/cyberlab';
$string['pluginnameadding'] = 'Dodavanje CyberLab pitanja';
$string['pluginnameediting'] = 'Izmena CyberLab pitanja';
$string['pluginnamesummary'] = 'Zadaci iz sajber bezbednosti sa ličnom zastavicom za svakog učenika, koje proverava server.';
$string['privacy:metadata'] = 'Tip pitanja CyberLab ne čuva lične podatke osim onih koje čuva sâm sistem pitanja.';
$string['selectitems'] = 'Stavke koje ste pronašli (razdvojene zarezima ili redovima)';
$string['stegoalt'] = 'Slika sa skrivenom porukom';
$string['step_code_fix_pattern'] = 'Popravka koda';
$string['step_crypto_calc'] = 'Izračunavanje';
$string['step_dynamic_flag'] = 'Lična zastavica';
$string['step_flag'] = 'Zastavica ili odgovor';
$string['step_forensics_select'] = 'Izbor stavki';
$string['step_hash_crack'] = 'Lična lista heševa';
$string['step_matrix'] = 'Matrica kontrole pristupa';
$string['step_order'] = 'Redosled stavki';
$string['step_password_policy'] = 'Politika lozinke';
$string['stepcorrect'] = 'Ovaj korak je tačan.';
$string['stepid'] = 'Oznaka koraka';
$string['stepoption'] = 'Opcija';
$string['steptext'] = 'Očekivane vrednosti';
$string['steptext_help'] = 'Jedna stavka po redu.\n\nZastavica ili odgovor: svaki red je prihvatljiv odgovor.\nLična zastavica: ostavite prazno; opcija je način prikaza zastavice. U vežbu stavite {challenge:oznaka} (oznaka koraka), na primer u tekst Cezarove vežbe, pa svaki učenik dobija drugačiji šifrat; zastavica se nikad ne šalje otvoreno.\nIzbor stavki: tačne stavke, učenik ih navodi bilo kojim redom.\nPopravka koda: +regularni izraz mora da se poklopi sa kodom učenika, -regularni izraz ne sme.\nIzračunavanje: oznaka=očekivana vrednost ili oznaka=očekivana vrednost~tolerancija; učenik dobija polje za svaku oznaku. Lični brojevi: u tekst pitanja stavite {num:a} (broj 2-99, ili {num:a:10:50}), {prime:p} (ili {prime:p:50:250}), {hex:k} (32 heksa cifre, ili {hex:k:16}) ili {word:w}, pa očekivanu vrednost napišite kao oznaka=calc:formula, na primer y=calc:modpow(g, a, p). Funkcije: modpow, modinv, gcd, mod, ecmul(k, x, y, a, p), ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4(ključ, podaci), aesround(n, ključ, blok), aesecb(ključ, podaci), aescbc(ključ, iv, podaci), caesar, upper, lower, len.\nPolitika lozinke: minlength=, minentropy= (biti) i classes= (od malih slova, velikih slova, cifara i simbola).\n\nVrednosti ostaju na serveru. {ip:ime} u tekstu pitanja postaje lična adresa iz dokumentacionog opsega.';
$string['steptype'] = 'Vrsta koraka';
$string['stepweight'] = 'Težina (svi koraci zajedno daju 100)';
$string['stepwrong'] = 'Ovaj korak još nije tačan.';
$string['yourpassword'] = 'Lozinka koja ispunjava politiku (vežbovna lozinka, ne ona koju negde koristite)';
