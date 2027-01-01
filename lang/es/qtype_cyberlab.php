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
 * Strings for component 'qtype_cyberlab', language 'es'.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addstep'] = 'Añadir un paso';
$string['aihints'] = 'Pistas de Lab Tutor';
$string['aihints_desc'] = 'Permitir que los estudiantes pidan pistas progresivas a Lab Tutor en esta pregunta';
$string['aihints_help'] = 'Cuando está activado y la extensión opcional Lab Tutor (local_labtutor) está activa en el sitio, los estudiantes pueden pedir pistas progresivas sin ver la solución.';
$string['answer'] = 'Respuesta';
$string['casesensitive'] = 'Distinguir mayúsculas y minúsculas';
$string['crackedpasswords'] = 'Contraseñas descifradas (separadas por comas o líneas)';
$string['cyberlabheader'] = 'CyberLab';
$string['encoding_base64'] = 'Base64';
$string['encoding_caesar'] = 'Cifrado César (el desplazamiento es personal)';
$string['encoding_hex'] = 'Hexadecimal';
$string['encoding_png'] = 'Imagen (la bandera está oculta en los píxeles)';
$string['encoding_vigenere'] = 'Mensaje Vigenère emparejado (clave y texto cifrado personales)';
$string['error_fields'] = 'Cada línea de cálculo debe ser id=valor, con identificadores distintos de letras minúsculas y dígitos.';
$string['error_formula'] = 'La fórmula después de calc: no es correcta: use números, \'texto\', nombres de parámetros, + - * / % y las funciones modpow, modinv, gcd, mod, ecmul, ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4, aesround, aesecb, aescbc, caesar, upper, lower, len con el número correcto de argumentos.';
$string['error_nosteps'] = 'Añada al menos un paso.';
$string['error_pattern'] = 'Una expresión regular no es válida.';
$string['error_stepempty'] = 'Un paso de este tipo necesita al menos una entrada en los valores esperados.';
$string['error_stepid'] = 'Cada paso necesita un id distinto de letras minúsculas y dígitos, comenzando por una letra (máximo 16 caracteres).';
$string['error_steptype'] = 'Tipo de paso desconocido.';
$string['error_stepweight'] = 'El peso de un paso debe ser un número entero positivo.';
$string['error_weightssum'] = 'Los pesos de todos los pasos deben sumar 100.';
$string['fixedcode'] = 'Su código corregido';
$string['hashtype_md5'] = 'Lista de hashes MD5 (sin sal)';
$string['hashtype_sha256salt'] = 'Lista de hashes SHA-256 con sal';
$string['insertexample'] = 'Insertar ejemplo de sintaxis';
$string['matrixanswer'] = 'Matriz de control de acceso (usuario: recurso=permiso, uno por línea)';
$string['mod_appsec_cookies'] = 'Seguridad web — Cookies';
$string['mod_appsec_idor'] = 'Seguridad web — IDOR';
$string['mod_appsec_jwt'] = 'Seguridad web — JWT';
$string['mod_appsec_sqli'] = 'Seguridad web — Inyección SQL';
$string['mod_appsec_xss'] = 'Seguridad web — XSS';
$string['mod_crypto_classic'] = 'Criptografía clásica';
$string['mod_crypto_modern'] = 'Criptografía moderna y PKI';
$string['mod_forensics_headers'] = 'Forense — Cabeceras HTTP';
$string['mod_forensics_logs'] = 'Forense — Registros, SO y esteganografía';
$string['mod_password_lab'] = 'Contraseñas y control de acceso';
$string['mod_phishing_lab'] = 'Phishing y autenticación';
$string['module'] = 'Módulo del ejercicio';
$string['module_help'] = 'El módulo del ejercicio que inserta en el texto de la pregunta con el botón CyberLab del editor. Solo describe la pregunta; los pasos de abajo deciden la calificación.';
$string['optionnone'] = 'Ninguna';
$string['orderitems'] = 'Elementos en orden (separados por comas, flechas -> o líneas)';
$string['pair_challenge'] = 'Clave: {$a->key} | Mensaje: {$a->ciphertext}';
$string['pleaseenteranswer'] = 'Por favor, introduzca una respuesta.';
$string['pluginname'] = 'CyberLab';
$string['pluginname_help'] = 'El estudiante resuelve un ejercicio de seguridad (un cifrado, un registro, un código vulnerable) que usted inserta en el texto de la pregunta. La pregunta tiene pasos calificables: una bandera, una bandera personal, una lista de elementos, una corrección de código, un cálculo o una política de contraseñas. Cada paso se comprueba en el servidor y los valores esperados nunca llegan al navegador.';
$string['pluginname_link'] = 'question/type/cyberlab';
$string['pluginnameadding'] = 'Añadir una pregunta CyberLab';
$string['pluginnameediting'] = 'Editar una pregunta CyberLab';
$string['pluginnamesummary'] = 'Ejercicios de ciberseguridad con una bandera personal para cada estudiante, comprobados en el servidor.';
$string['privacy:metadata'] = 'El tipo de pregunta CyberLab no almacena ningún dato personal más allá del motor de preguntas.';
$string['selectitems'] = 'Los elementos encontrados (separados por comas o líneas)';
$string['stegoalt'] = 'Una imagen con un mensaje oculto';
$string['step_code_fix_pattern'] = 'Corrección de código';
$string['step_crypto_calc'] = 'Cálculo';
$string['step_dynamic_flag'] = 'Bandera personal';
$string['step_flag'] = 'Bandera o respuesta';
$string['step_forensics_select'] = 'Seleccionar elementos';
$string['step_hash_crack'] = 'Lista de hashes personal';
$string['step_matrix'] = 'Matriz de control de acceso';
$string['step_order'] = 'Secuencia ordenada';
$string['step_password_policy'] = 'Política de contraseñas';
$string['stepcorrect'] = 'Este paso es correcto.';
$string['stepid'] = 'ID del paso';
$string['stepoption'] = 'Opción';
$string['steptext'] = 'Valores esperados';
$string['steptext_help'] = 'Una entrada por línea.

Bandera o respuesta: cada línea es una respuesta aceptada.
Bandera personal: déjelo vacío; la opción indica cómo se muestra la bandera. Escriba {challenge:id} (el id del paso) en el ejercicio, por ejemplo en el texto de un cifrado César, y cada estudiante recibirá un texto cifrado distinto; la bandera nunca se envía en claro.
Seleccionar elementos: los elementos correctos; el estudiante los lista en cualquier orden.
Corrección de código: +expresión regular debe coincidir con el código del estudiante, -expresión regular no debe coincidir.
Cálculo: id=valor esperado o id=valor esperado~tolerancia; el estudiante obtiene un campo por cada id. Números personales: ponga {num:a} (número 2-99 o {num:a:10:50}), {prime:p} (o {prime:p:50:250}), {hex:k} (32 dígitos hex o {hex:k:16}) o {word:w} en el texto de la pregunta y escriba el valor esperado como id=calc:fórmula, por ejemplo y=calc:modpow(g, a, p). Funciones: modpow, modinv, gcd, mod, ecmul(k, x, y, a, p), ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4(key, data), aesround(n, key, block), aesecb(key, data), aescbc(key, iv, data), caesar, upper, lower, len.
Política de contraseñas: minlength=, minentropy= (bits) y classes= (de minúsculas, mayúsculas, dígitos y símbolos).

Los valores permanecen en el servidor. {ip:name} en el texto de la pregunta se convierte en una dirección personal de un rango de documentación.';
$string['steptype'] = 'Tipo de paso';
$string['stepweight'] = 'Peso (todos los pasos suman 100)';
$string['stepwrong'] = 'Este paso todavía no es correcto.';
$string['yourpassword'] = 'Una contraseña que cumpla la política (una contraseña de práctica, no una que use en ningún sitio)';
