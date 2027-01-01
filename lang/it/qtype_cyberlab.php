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
 * Strings for component 'qtype_cyberlab', language 'it'.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addstep'] = 'Aggiungi un passaggio';
$string['aihints'] = 'Suggerimenti Lab Tutor';
$string['aihints_desc'] = 'Consenti agli studenti di chiedere suggerimenti progressivi a Lab Tutor per questa domanda';
$string['aihints_help'] = 'Quando è attivo e il plugin facoltativo Lab Tutor (local_labtutor) è abilitato sul sito, gli studenti possono chiedere suggerimenti progressivi senza vedere la soluzione.';
$string['answer'] = 'Risposta';
$string['casesensitive'] = 'Distingui maiuscole e minuscole';
$string['crackedpasswords'] = 'Password decifrate (separate da virgole o righe)';
$string['cyberlabheader'] = 'CyberLab';
$string['encoding_base64'] = 'Base64';
$string['encoding_caesar'] = 'Cifrario di Cesare (lo scorrimento è personale)';
$string['encoding_hex'] = 'Esadecimale';
$string['encoding_png'] = 'Immagine (la flag è nascosta nei pixel)';
$string['encoding_vigenere'] = 'Messaggio Vigenère abbinato (chiave e testo cifrato personali)';
$string['error_fields'] = 'Ogni riga di calcolo deve essere id=valore, con id distinti composti da lettere minuscole e cifre.';
$string['error_formula'] = 'La formula dopo calc: non è corretta: usa numeri, \'testo\', nomi di parametri, + - * / % e le funzioni modpow, modinv, gcd, mod, ecmul, ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4, aesround, aesecb, aescbc, caesar, upper, lower, len con il giusto numero di argomenti.';
$string['error_nosteps'] = 'Aggiungi almeno un passaggio.';
$string['error_pattern'] = 'Un\'espressione regolare non è valida.';
$string['error_stepempty'] = 'Un passaggio di questo tipo richiede almeno una voce nei valori attesi.';
$string['error_stepid'] = 'Ogni passaggio richiede un id diverso composto da lettere minuscole e cifre, che inizi con una lettera (massimo 16 caratteri).';
$string['error_steptype'] = 'Tipo di passaggio sconosciuto.';
$string['error_stepweight'] = 'Il peso di un passaggio deve essere un numero intero positivo.';
$string['error_weightssum'] = 'I pesi di tutti i passaggi devono sommare a 100.';
$string['fixedcode'] = 'Il tuo codice corretto';
$string['hashtype_md5'] = 'Elenco hash MD5 (senza sale)';
$string['hashtype_sha256salt'] = 'Elenco hash SHA-256 con sale';
$string['insertexample'] = 'Inserisci esempio di sintassi';
$string['matrixanswer'] = 'Matrice di controllo degli accessi (utente: risorsa=diritto, una per riga)';
$string['mod_appsec_cookies'] = 'Sicurezza web — Cookie';
$string['mod_appsec_idor'] = 'Sicurezza web — IDOR';
$string['mod_appsec_jwt'] = 'Sicurezza web — JWT';
$string['mod_appsec_sqli'] = 'Sicurezza web — SQL injection';
$string['mod_appsec_xss'] = 'Sicurezza web — XSS';
$string['mod_crypto_classic'] = 'Crittografia classica';
$string['mod_crypto_modern'] = 'Crittografia moderna e PKI';
$string['mod_forensics_headers'] = 'Forense — Intestazioni HTTP';
$string['mod_forensics_logs'] = 'Forense — Log, SO e steganografia';
$string['mod_password_lab'] = 'Password e controllo degli accessi';
$string['mod_phishing_lab'] = 'Phishing e autenticazione';
$string['module'] = 'Modulo dell\'esercizio';
$string['module_help'] = 'Il modulo dell\'esercizio inserito nel testo della domanda tramite il pulsante CyberLab dell\'editor. Serve solo a descrivere la domanda; i passaggi sotto determinano il voto.';
$string['optionnone'] = 'Nessuna';
$string['orderitems'] = 'Elementi in ordine (separati da virgole, frecce -> o righe)';
$string['pair_challenge'] = 'Chiave: {$a->key} | Messaggio: {$a->ciphertext}';
$string['pleaseenteranswer'] = 'Inserisci una risposta.';
$string['pluginname'] = 'CyberLab';
$string['pluginname_help'] = 'Lo studente risolve un esercizio di sicurezza (un cifrario, un log, un codice vulnerabile) inserito nel testo della domanda. La domanda prevede passaggi valutati: una flag, una flag personale, un elenco di elementi, una correzione di codice, un calcolo o una politica delle password. Ogni passaggio è verificato sul server e i valori attesi non arrivano mai al browser.';
$string['pluginname_link'] = 'question/type/cyberlab';
$string['pluginnameadding'] = 'Aggiunta di una domanda CyberLab';
$string['pluginnameediting'] = 'Modifica di una domanda CyberLab';
$string['pluginnamesummary'] = 'Esercizi di cybersicurezza con una flag personale per ogni studente, verificati sul server.';
$string['privacy:metadata'] = 'Il tipo di domanda CyberLab non memorizza alcun dato personale oltre al motore delle domande.';
$string['selectitems'] = 'Gli elementi trovati (separati da virgole o righe)';
$string['stegoalt'] = 'Un\'immagine con un messaggio nascosto';
$string['step_code_fix_pattern'] = 'Correzione del codice';
$string['step_crypto_calc'] = 'Calcolo';
$string['step_dynamic_flag'] = 'Flag personale';
$string['step_flag'] = 'Flag o risposta';
$string['step_forensics_select'] = 'Seleziona elementi';
$string['step_hash_crack'] = 'Elenco hash personale';
$string['step_matrix'] = 'Matrice di controllo degli accessi';
$string['step_order'] = 'Sequenza ordinata';
$string['step_password_policy'] = 'Politica delle password';
$string['stepcorrect'] = 'Questo passaggio è corretto.';
$string['stepid'] = 'ID del passaggio';
$string['stepoption'] = 'Opzione';
$string['steptext'] = 'Valori attesi';
$string['steptext_help'] = 'Una voce per riga.

Flag o risposta: ogni riga è una risposta accettata.
Flag personale: lasciare vuoto; l\'opzione stabilisce come viene mostrata la flag. Inserisci {challenge:id} (l\'id del passaggio) nell\'esercizio, ad esempio nel testo di un esercizio di Cesare, e ogni studente riceverà un testo cifrato diverso; la flag non viene mai inviata in chiaro.
Seleziona elementi: gli elementi corretti, lo studente li elenca in qualsiasi ordine.
Correzione del codice: +espressione regolare deve corrispondere al codice dello studente, -espressione regolare non deve corrispondere.
Calcolo: id=valore atteso o id=valore atteso~tolleranza; lo studente ottiene un campo per ogni id. Numeri personali: inserisci {num:a} (numero 2-99 o {num:a:10:50}), {prime:p} (o {prime:p:50:250}), {hex:k} (32 cifre hex o {hex:k:16}) o {word:w} nel testo della domanda, poi scrivi il valore atteso come id=calc:formula, ad esempio y=calc:modpow(g, a, p). Funzioni: modpow, modinv, gcd, mod, ecmul(k, x, y, a, p), ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4(key, data), aesround(n, key, block), aesecb(key, data), aescbc(key, iv, data), caesar, upper, lower, len.
Politica delle password: minlength=, minentropy= (bit) e classes= (tra minuscole, maiuscole, cifre e simboli).

I valori restano sul server. {ip:name} nel testo della domanda diventa un indirizzo personale da un intervallo di documentazione.';
$string['steptype'] = 'Tipo di passaggio';
$string['stepweight'] = 'Peso (tutti i passaggi sommano a 100)';
$string['stepwrong'] = 'Questo passaggio non è ancora corretto.';
$string['yourpassword'] = 'Una password conforme alla politica (una password di esercizio, non una che usi altrove)';
