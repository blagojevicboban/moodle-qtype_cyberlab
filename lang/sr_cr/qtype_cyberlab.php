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
 * Language strings for qtype_cyberlab, language 'sr_cr'.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['addstep'] = 'Додај корак';
$string['aihints'] = 'Lab Tutor наговештаји';
$string['aihints_desc'] = 'Дозволи ученицима да траже постепене наговештаје од Lab Tutor-а на овом питању';
$string['aihints_help'] = 'Када је укључено и опциони додатак Lab Tutor (local_labtutor) је активан на сајту, ученици могу тражити постепене наговештаје без готовог решења.';
$string['answer'] = 'Одговор';
$string['casesensitive'] = 'Разликује велика и мала слова';
$string['crackedpasswords'] = 'Разбијене лозинке (раздвојене зарезима или редовима)';
$string['cyberlabheader'] = 'CyberLab';
$string['encoding_base64'] = 'Base64';
$string['encoding_caesar'] = 'Цезарова шифра (померај је лични)';
$string['encoding_hex'] = 'Хексадецимално';
$string['encoding_png'] = 'Слика (заставица је сакривена у пикселима)';
$string['encoding_vigenere'] = 'Вижнер порука од пара (лични кључ и шифрат)';
$string['error_fields'] = 'Сваки ред израчунавања мора бити ознака=вредност, са различитим ознакама од малих слова и цифара.';
$string['error_formula'] = 'Формула после calc: није исправна: користите бројеве, \'текст\', имена параметара, + - * / % и функције modpow, modinv, gcd, mod, ecmul, ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4, aesround, aesecb, aescbc, caesar, upper, lower, len са тачним бројем аргумената.';
$string['error_nosteps'] = 'Додајте бар један корак.';
$string['error_pattern'] = 'Регуларни израз није исправан.';
$string['error_stepempty'] = 'Корак ове врсте тражи бар једну ставку у очекиваним вредностима.';
$string['error_stepid'] = 'Сваки корак треба другачију ознаку од малих слова и цифара, која почиње словом (највише 16 знакова).';
$string['error_steptype'] = 'Непозната врста корака.';
$string['error_stepweight'] = 'Тежина корака мора бити позитиван цео број.';
$string['error_weightssum'] = 'Тежине свих корака морају да дају 100.';
$string['fixedcode'] = 'Ваш поправљени код';
$string['hashtype_md5'] = 'Листа MD5 хешева (без соли)';
$string['hashtype_sha256salt'] = 'Листа сољених SHA-256 хешева';
$string['insertexample'] = 'Убаци пример синтаксе';
$string['matrixanswer'] = 'Матрица контроле приступа (корисник: ресурс=право, по редовима)';
$string['mod_appsec_cookies'] = 'Веб безбедност — Колачићи';
$string['mod_appsec_idor'] = 'Веб безбедност — IDOR';
$string['mod_appsec_jwt'] = 'Веб безбедност — JWT';
$string['mod_appsec_sqli'] = 'Веб безбедност — SQL инјекција';
$string['mod_appsec_xss'] = 'Веб безбедност — XSS';
$string['mod_crypto_classic'] = 'Класична криптографија';
$string['mod_crypto_modern'] = 'Савремена криптографија и PKI';
$string['mod_forensics_headers'] = 'Форензика — HTTP заглавља';
$string['mod_forensics_logs'] = 'Форензика — Логови, ОС и стеганографија';
$string['mod_password_lab'] = 'Лозинке и контрола приступа';
$string['mod_phishing_lab'] = 'Фишинг и аутентификација';
$string['module'] = 'Модул вежбе';
$string['module_help'] = 'Модул вежбе коју убацујете у текст питања дугметом CyberLab у едитору. Служи само за опис питања; оцену одређују кораци испод.';
$string['optionnone'] = 'Нема';
$string['orderitems'] = 'Ставке редоследом (раздвојене зарезима, стрелицама -> или редовима)';
$string['pair_challenge'] = 'Кључ: {$a->key} | Порука: {$a->ciphertext}';
$string['pleaseenteranswer'] = 'Унесите одговор.';
$string['pluginname'] = 'CyberLab';
$string['pluginname_help'] = 'Ученик решава безбедносну вежбу (шифру, лог, рањив код) коју убаците у текст питања. Питање има оцењене кораке: заставицу, личну заставицу, листу ставки, поправку кода, израчунавање или политику лозинке. Сваки корак проверава сервер и очекиване вредности никад не стижу у прегледач.';
$string['pluginname_link'] = 'question/type/cyberlab';
$string['pluginnameadding'] = 'Додавање CyberLab питања';
$string['pluginnameediting'] = 'Измена CyberLab питања';
$string['pluginnamesummary'] = 'Задаци из сајбер безбедности са личном заставицом за сваког ученика, које проверава сервер.';
$string['privacy:metadata'] = 'Тип питања CyberLab не чува личне податке осим оних које чува сâм систем питања.';
$string['selectitems'] = 'Ставке које сте пронашли (раздвојене зарезима или редовима)';
$string['stegoalt'] = 'Слика са скривеном поруком';
$string['step_code_fix_pattern'] = 'Поправка кода';
$string['step_crypto_calc'] = 'Израчунавање';
$string['step_dynamic_flag'] = 'Лична заставица';
$string['step_flag'] = 'Заставица или одговор';
$string['step_forensics_select'] = 'Избор ставки';
$string['step_hash_crack'] = 'Лична листа хешева';
$string['step_matrix'] = 'Матрица контроле приступа';
$string['step_order'] = 'Редослед ставки';
$string['step_password_policy'] = 'Политика лозинке';
$string['stepcorrect'] = 'Овај корак је тачан.';
$string['stepid'] = 'Ознака корака';
$string['stepoption'] = 'Опција';
$string['steptext'] = 'Очекиване вредности';
$string['steptext_help'] = 'Једна ставка по реду.\n\nЗаставица или одговор: сваки ред је прихватљив одговор.\nЛична заставица: оставите празно; опција је начин приказа заставице. У вежбу ставите {challenge:ознака} (ознака корака), на пример у текст Цезарове вежбе, па сваки ученик добија другачији шифрат; заставица се никад не шаље отворено.\nИзбор ставки: тачне ставке, ученик их наводи било којим редом.\nПоправка кода: +регуларни израз мора да се поклопи са кодом ученика, -регуларни израз не сме.\nИзрачунавање: ознака=очекивана вредност или ознака=очекивана вредност~толеранција; ученик добија поље за сваку ознаку. Лични бројеви: у текст питања ставите {num:a} (број 2-99, или {num:a:10:50}), {prime:p} (или {prime:p:50:250}), {hex:k} (32 хекса цифре, или {hex:k:16}) или {word:w}, па очекивану вредност напишите као ознака=calc:формула, на пример y=calc:modpow(g, a, p). Функције: modpow, modinv, gcd, mod, ecmul(k, x, y, a, p), ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4(кључ, подаци), aesround(n, кључ, блок), aesecb(кључ, подаци), aescbc(кључ, iv, подаци), caesar, upper, lower, len.\nПолитика лозинке: minlength=, minentropy= (бити) и classes= (од малих слова, великих слова, цифара и симбола).\n\nВредности остају на серверу. {ip:име} у тексту питања постаје лична адреса из документационог опсега.';
$string['steptype'] = 'Врста корака';
$string['stepweight'] = 'Тежина (сви кораци заједно дају 100)';
$string['stepwrong'] = 'Овај корак још није тачан.';
$string['yourpassword'] = 'Лозинка која испуњава политику (вежбовна лозинка, не она коју негде користите)';
