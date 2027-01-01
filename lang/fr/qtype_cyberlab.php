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
 * Strings for component 'qtype_cyberlab', language 'fr'.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addstep'] = 'Ajouter une étape';
$string['aihints'] = 'Indices Lab Tutor';
$string['aihints_desc'] = 'Autoriser les étudiants à demander des indices progressifs à Lab Tutor sur cette question';
$string['aihints_help'] = 'Lorsque cette option est activée et que le plugin facultatif Lab Tutor (local_labtutor) est actif sur le site, les étudiants peuvent demander des indices progressifs sans voir la solution.';
$string['answer'] = 'Réponse';
$string['casesensitive'] = 'Sensible à la casse';
$string['crackedpasswords'] = 'Mots de passe cassés (séparés par des virgules ou des lignes)';
$string['cyberlabheader'] = 'CyberLab';
$string['encoding_base64'] = 'Base64';
$string['encoding_caesar'] = 'Chiffre de César (le décalage est personnel)';
$string['encoding_hex'] = 'Hexadécimal';
$string['encoding_png'] = 'Image (le drapeau est caché dans les pixels)';
$string['encoding_vigenere'] = 'Message Vigenère associé (clé et texte chiffré personnels)';
$string['error_fields'] = 'Chaque ligne de calcul doit être de la forme id=valeur, avec des identifiants distincts composés de lettres minuscules et de chiffres.';
$string['error_formula'] = 'La formule après calc: est incorrecte : utilisez des nombres, \'texte\', des noms de paramètres, + - * / % et les fonctions modpow, modinv, gcd, mod, ecmul, ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4, aesround, aesecb, aescbc, caesar, upper, lower, len avec le bon nombre d\'arguments.';
$string['error_nosteps'] = 'Ajoutez au moins une étape.';
$string['error_pattern'] = 'Une expression régulière n\'est pas valide.';
$string['error_stepempty'] = 'Une étape de ce type nécessite au moins une entrée dans les valeurs attendues.';
$string['error_stepid'] = 'Chaque étape doit avoir un identifiant distinct en lettres minuscules et chiffres, commençant par une lettre (16 caractères maximum).';
$string['error_steptype'] = 'Type d\'étape inconnu.';
$string['error_stepweight'] = 'Le poids d\'une étape doit être un entier positif.';
$string['error_weightssum'] = 'La somme des poids de toutes les étapes doit être égale à 100.';
$string['fixedcode'] = 'Votre code corrigé';
$string['hashtype_md5'] = 'Liste de hachages MD5 (sans sel)';
$string['hashtype_sha256salt'] = 'Liste de hachages SHA-256 salés';
$string['insertexample'] = 'Insérer un exemple de syntaxe';
$string['matrixanswer'] = 'Matrice de contrôle d\'accès (utilisateur: ressource=droit, un par ligne)';
$string['mod_appsec_cookies'] = 'Sécurité web — Cookies';
$string['mod_appsec_idor'] = 'Sécurité web — IDOR';
$string['mod_appsec_jwt'] = 'Sécurité web — JWT';
$string['mod_appsec_sqli'] = 'Sécurité web — Injection SQL';
$string['mod_appsec_xss'] = 'Sécurité web — XSS';
$string['mod_crypto_classic'] = 'Cryptographie classique';
$string['mod_crypto_modern'] = 'Cryptographie moderne et PKI';
$string['mod_forensics_headers'] = 'Forensique — En-têtes HTTP';
$string['mod_forensics_logs'] = 'Forensique — Journaux, OS et stéganographie';
$string['mod_password_lab'] = 'Mots de passe et contrôle d\'accès';
$string['mod_phishing_lab'] = 'Hameçonnage et authentification';
$string['module'] = 'Module d\'exercice';
$string['module_help'] = 'Le module de l\'exercice inséré dans le texte de la question via le bouton CyberLab de l\'éditeur. Il sert uniquement à décrire la question ; les étapes ci-dessous déterminent la note.';
$string['optionnone'] = 'Aucune';
$string['orderitems'] = 'Éléments dans l\'ordre (séparés par des virgules, des flèches -> ou des lignes)';
$string['pair_challenge'] = 'Clé : {$a->key} | Message : {$a->ciphertext}';
$string['pleaseenteranswer'] = 'Veuillez saisir une réponse.';
$string['pluginname'] = 'CyberLab';
$string['pluginname_help'] = 'L\'étudiant résout un exercice de sécurité (un chiffrement, un journal, un code vulnérable) que vous insérez dans le texte de la question. La question comporte des étapes notées : un drapeau, un drapeau personnel, une liste d\'éléments, une correction de code, un calcul ou une politique de mot de passe. Chaque étape est vérifiée sur le serveur et les valeurs attendues n\'atteignent jamais le navigateur.';
$string['pluginname_link'] = 'question/type/cyberlab';
$string['pluginnameadding'] = 'Ajout d\'une question CyberLab';
$string['pluginnameediting'] = 'Modification d\'une question CyberLab';
$string['pluginnamesummary'] = 'Exercices de cybersécurité avec un drapeau personnel pour chaque étudiant, vérifiés sur le serveur.';
$string['privacy:metadata'] = 'Le type de question CyberLab ne stocke aucune donnée personnelle au-delà du moteur de questions.';
$string['selectitems'] = 'Les éléments trouvés (séparés par des virgules ou des lignes)';
$string['stegoalt'] = 'Une image contenant un message caché';
$string['step_code_fix_pattern'] = 'Correction de code';
$string['step_crypto_calc'] = 'Calcul';
$string['step_dynamic_flag'] = 'Drapeau personnel';
$string['step_flag'] = 'Drapeau ou réponse';
$string['step_forensics_select'] = 'Sélectionner des éléments';
$string['step_hash_crack'] = 'Liste de hachages personnelle';
$string['step_matrix'] = 'Matrice de contrôle d\'accès';
$string['step_order'] = 'Séquence ordonnée';
$string['step_password_policy'] = 'Politique de mot de passe';
$string['stepcorrect'] = 'Cette étape est correcte.';
$string['stepid'] = 'ID de l\'étape';
$string['stepoption'] = 'Option';
$string['steptext'] = 'Valeurs attendues';
$string['steptext_help'] = 'Une entrée par ligne.

Drapeau ou réponse : chaque ligne est une réponse acceptée.
Drapeau personnel : laissez vide ; l\'option définit comment le drapeau est affiché. Insérez {challenge:id} (l\'id de l\'étape) dans l\'exercice, par exemple dans le texte d\'un exercice César, et chaque étudiant reçoit un texte chiffré différent ; le drapeau n\'est jamais envoyé en clair.
Sélectionner des éléments : les éléments corrects, l\'étudiant les liste dans n\'importe quel ordre.
Correction de code : +expression régulière doit correspondre au code de l\'étudiant, -expression régulière ne doit pas correspondre.
Calcul : id=valeur attendue ou id=valeur attendue~tolérance ; l\'étudiant dispose d\'un champ pour chaque id. Nombres personnels : placez {num:a} (nombre 2-99 ou {num:a:10:50}), {prime:p} (ou {prime:p:50:250}), {hex:k} (32 chiffres hex ou {hex:k:16}) ou {word:w} dans le texte de la question, puis écrivez la valeur attendue sous la forme id=calc:formule, par exemple y=calc:modpow(g, a, p). Fonctions : modpow, modinv, gcd, mod, ecmul(k, x, y, a, p), ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4(key, data), aesround(n, key, block), aesecb(key, data), aescbc(key, iv, data), caesar, upper, lower, len.
Politique de mot de passe : minlength=, minentropy= (bits) et classes= (parmi minuscules, majuscules, chiffres et symboles).

Les valeurs restent sur le serveur. {ip:name} dans le texte de la question devient une adresse personnelle issue d\'une plage de documentation.';
$string['steptype'] = 'Type d\'étape';
$string['stepweight'] = 'Poids (la somme des étapes vaut 100)';
$string['stepwrong'] = 'Cette étape n\'est pas encore correcte.';
$string['yourpassword'] = 'Un mot de passe conforme à la politique (un mot de passe d\'exercice, pas un mot de passe que vous utilisez ailleurs)';
