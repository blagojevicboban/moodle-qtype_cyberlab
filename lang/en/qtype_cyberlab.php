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
 * Language strings for qtype_cyberlab, language 'en'.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['addstep'] = 'Add a step';
$string['aihints'] = 'Lab Tutor hints';
$string['aihints_desc'] = 'Allow students to ask Lab Tutor for progressive hints on this question';
$string['aihints_help'] = 'When enabled and the optional Lab Tutor plugin (local_labtutor) is active on the site, students may ask for progressive hints without seeing the solution.';
$string['answer'] = 'Answer';
$string['casesensitive'] = 'Case-sensitive';
$string['crackedpasswords'] = 'Cracked passwords (separated by commas or lines)';
$string['cyberlabheader'] = 'CyberLab';
$string['encoding_base64'] = 'Base64';
$string['encoding_caesar'] = 'Caesar cipher (the shift is personal)';
$string['encoding_hex'] = 'Hexadecimal';
$string['encoding_png'] = 'Picture (the flag is hidden in the pixels)';
$string['encoding_vigenere'] = 'Partner Vigenere message (personal key and ciphertext)';
$string['error_fields'] = 'Each calculation line must be id=value, with different ids of lower-case letters and digits.';
$string['error_formula'] = 'The formula after calc: is not correct: use numbers, \'text\', names of parameters, + - * / % and the functions modpow, modinv, gcd, mod, ecmul, ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4, aesround, aesecb, aescbc, caesar, upper, lower, len with the right number of arguments.';
$string['error_nosteps'] = 'Add at least one step.';
$string['error_pattern'] = 'A regular expression is not valid.';
$string['error_stepempty'] = 'A step of this type needs at least one entry in the expected values.';
$string['error_stepid'] = 'Every step needs a different id of lower-case letters and digits, starting with a letter (at most 16 characters).';
$string['error_steptype'] = 'Unknown step type.';
$string['error_stepweight'] = 'The weight of a step must be a positive whole number.';
$string['error_weightssum'] = 'The weights of all steps must add up to 100.';
$string['fixedcode'] = 'Your fixed code';
$string['hashtype_md5'] = 'MD5 hash list (unsalted)';
$string['hashtype_sha256salt'] = 'Salted SHA-256 hash list';
$string['insertexample'] = 'Insert syntax example';
$string['matrixanswer'] = 'Access control matrix (user: resource=right, one per line)';
$string['mod_appsec_cookies'] = 'Web security — Cookies';
$string['mod_appsec_idor'] = 'Web security — IDOR';
$string['mod_appsec_jwt'] = 'Web security — JWT';
$string['mod_appsec_sqli'] = 'Web security — SQL injection';
$string['mod_appsec_xss'] = 'Web security — XSS';
$string['mod_crypto_classic'] = 'Classical cryptography';
$string['mod_crypto_modern'] = 'Modern cryptography and PKI';
$string['mod_forensics_headers'] = 'Forensics — HTTP headers';
$string['mod_forensics_logs'] = 'Forensics — Logs, OS and steganography';
$string['mod_password_lab'] = 'Passwords and access control';
$string['mod_phishing_lab'] = 'Phishing and authentication';
$string['module'] = 'Exercise module';
$string['module_help'] = 'The module of the exercise you put into the question text with the CyberLab button of the editor. It is only used to describe the question; the steps below decide the grade.';
$string['optionnone'] = 'None';
$string['orderitems'] = 'Items in order (separated by commas, arrows -> or lines)';
$string['pair_challenge'] = 'Key: {$a->key} | Message: {$a->ciphertext}';
$string['pleaseenteranswer'] = 'Please enter an answer.';
$string['pluginname'] = 'CyberLab';
$string['pluginname_help'] = 'The student solves a security exercise (a cipher, a log, a vulnerable code sample) that you put into the question text. The question has graded steps: a flag, a personal flag, a list of items, a code fix, a calculation or a password policy. Every step is checked on the server and the expected values never reach the browser.';
$string['pluginname_link'] = 'question/type/cyberlab';
$string['pluginnameadding'] = 'Adding a CyberLab question';
$string['pluginnameediting'] = 'Editing a CyberLab question';
$string['pluginnamesummary'] = 'Cybersecurity exercises with a personal flag for every student, checked on the server.';
$string['privacy:metadata'] = 'The CyberLab question type does not store any personal data beyond the question engine.';
$string['selectitems'] = 'The items you found (separated by commas or lines)';
$string['stegoalt'] = 'A picture with a hidden message';
$string['step_code_fix_pattern'] = 'Code fix';
$string['step_crypto_calc'] = 'Calculation';
$string['step_dynamic_flag'] = 'Personal flag';
$string['step_flag'] = 'Flag or answer';
$string['step_forensics_select'] = 'Select items';
$string['step_hash_crack'] = 'Personal hash list';
$string['step_matrix'] = 'Access control matrix';
$string['step_order'] = 'Ordered sequence';
$string['step_password_policy'] = 'Password policy';
$string['stepcorrect'] = 'This step is correct.';
$string['stepid'] = 'Step id';
$string['stepoption'] = 'Option';
$string['steptext'] = 'Expected values';
$string['steptext_help'] = 'One entry per line.\n\nFlag or answer: each line is an accepted answer.\nPersonal flag: leave empty; the option is how the flag is shown. Put {challenge:id} (the id of the step) into the exercise, for example into the text of a Caesar exercise, and every student gets a different cipher text; the flag is never sent in the clear.\nSelect items: the correct items, the student lists them in any order.\nCode fix: +regular expression must match the code of the student, -regular expression must not match.\nCalculation: id=expected value, or id=expected value~tolerance; the student gets a field for each id. Personal numbers: put {num:a} (a number 2-99, or {num:a:10:50}), {prime:p} (or {prime:p:50:250}), {hex:k} (32 hex digits, or {hex:k:16}) or {word:w} into the question text, then write the expected value as id=calc:formula, for example y=calc:modpow(g, a, p). Functions: modpow, modinv, gcd, mod, ecmul(k, x, y, a, p), ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4(key, data), aesround(n, key, block), aesecb(key, data), aescbc(key, iv, data), caesar, upper, lower, len.\nPassword policy: minlength=, minentropy= (bits) and classes= (of lower case, upper case, digits and symbols).\n\nThe values stay on the server. {ip:name} in the question text becomes a personal address from a documentation range.';
$string['steptype'] = 'Step type';
$string['stepweight'] = 'Weight (all steps add up to 100)';
$string['stepwrong'] = 'This step is not correct yet.';
$string['yourpassword'] = 'A password that meets the policy (an exercise password, not one you use anywhere)';
