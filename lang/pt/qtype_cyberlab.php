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
 * Strings for component 'qtype_cyberlab', language 'pt'.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['addstep'] = 'Adicionar uma etapa';
$string['aihints'] = 'Dicas do Lab Tutor';
$string['aihints_desc'] = 'Permitir que os estudantes peçam dicas progressivas ao Lab Tutor nesta questão';
$string['aihints_help'] = 'Quando ativado e o plugin opcional Lab Tutor (local_labtutor) estiver ativo no site, os estudantes podem pedir dicas progressivas sem ver a solução.';
$string['answer'] = 'Resposta';
$string['casesensitive'] = 'Diferenciar maiúsculas de minúsculas';
$string['crackedpasswords'] = 'Senhas descobertas (separadas por vírgulas ou linhas)';
$string['cyberlabheader'] = 'CyberLab';
$string['encoding_base64'] = 'Base64';
$string['encoding_caesar'] = 'Cifra de César (o deslocamento é pessoal)';
$string['encoding_hex'] = 'Hexadecimal';
$string['encoding_png'] = 'Imagem (a flag está oculta nos pixels)';
$string['encoding_vigenere'] = 'Mensagem Vigenère pareada (chave e texto cifrado pessoais)';
$string['error_fields'] = 'Cada linha de cálculo deve ser id=valor, com ids distintos de letras minúsculas e dígitos.';
$string['error_formula'] = 'A fórmula após calc: não está correta: use números, \'texto\', nomes de parâmetros, + - * / % e as funções modpow, modinv, gcd, mod, ecmul, ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4, aesround, aesecb, aescbc, caesar, upper, lower, len com o número correto de argumentos.';
$string['error_nosteps'] = 'Adicione pelo menos uma etapa.';
$string['error_pattern'] = 'Uma expressão regular não é válida.';
$string['error_stepempty'] = 'Uma etapa deste tipo precisa de pelo menos uma entrada nos valores esperados.';
$string['error_stepid'] = 'Cada etapa precisa de um id diferente com letras minúsculas e dígitos, começando com uma letra (máximo 16 caracteres).';
$string['error_steptype'] = 'Tipo de etapa desconhecido.';
$string['error_stepweight'] = 'O peso de uma etapa deve ser um número inteiro positivo.';
$string['error_weightssum'] = 'Os pesos de todas as etapas devem somar 100.';
$string['fixedcode'] = 'Seu código corrigido';
$string['hashtype_md5'] = 'Lista de hashes MD5 (sem sal)';
$string['hashtype_sha256salt'] = 'Lista de hashes SHA-256 com sal';
$string['insertexample'] = 'Inserir exemplo de sintaxe';
$string['matrixanswer'] = 'Matriz de controle de acesso (usuário: recurso=direito, um por linha)';
$string['mod_appsec_cookies'] = 'Segurança web — Cookies';
$string['mod_appsec_idor'] = 'Segurança web — IDOR';
$string['mod_appsec_jwt'] = 'Segurança web — JWT';
$string['mod_appsec_sqli'] = 'Segurança web — Injeção de SQL';
$string['mod_appsec_xss'] = 'Segurança web — XSS';
$string['mod_crypto_classic'] = 'Criptografia clássica';
$string['mod_crypto_modern'] = 'Criptografia moderna e PKI';
$string['mod_forensics_headers'] = 'Forense — Cabeçalhos HTTP';
$string['mod_forensics_logs'] = 'Forense — Logs, SO e esteganografia';
$string['mod_password_lab'] = 'Senhas e controle de acesso';
$string['mod_phishing_lab'] = 'Phishing e autenticação';
$string['module'] = 'Módulo do exercício';
$string['module_help'] = 'O módulo do exercício que você insere no texto da questão com o botão CyberLab do editor. Ele apenas descreve a questão; as etapas abaixo decidem a nota.';
$string['optionnone'] = 'Nenhuma';
$string['orderitems'] = 'Itens em ordem (separados por vírgulas, setas -> ou linhas)';
$string['pair_challenge'] = 'Chave: {$a->key} | Mensagem: {$a->ciphertext}';
$string['pleaseenteranswer'] = 'Por favor, informe uma resposta.';
$string['pluginname'] = 'CyberLab';
$string['pluginname_help'] = 'O estudante resolve um exercício de segurança (uma cifra, um log, um código vulnerável) que você coloca no texto da questão. A questão possui etapas avaliadas: uma flag, uma flag pessoal, uma lista de itens, uma correção de código, um cálculo ou uma política de senhas. Cada etapa é verificada no servidor e os valores esperados nunca chegam ao navegador.';
$string['pluginname_link'] = 'question/type/cyberlab';
$string['pluginnameadding'] = 'Adicionando uma questão CyberLab';
$string['pluginnameediting'] = 'Editando uma questão CyberLab';
$string['pluginnamesummary'] = 'Exercícios de cibersegurança com uma flag pessoal para cada estudante, verificados no servidor.';
$string['privacy:metadata'] = 'O tipo de questão CyberLab não armazena nenhum dado pessoal além do mecanismo de questões.';
$string['selectitems'] = 'Os itens encontrados (separados por vírgulas ou linhas)';
$string['stegoalt'] = 'Uma imagem com uma mensagem oculta';
$string['step_code_fix_pattern'] = 'Correção de código';
$string['step_crypto_calc'] = 'Cálculo';
$string['step_dynamic_flag'] = 'Flag pessoal';
$string['step_flag'] = 'Flag ou resposta';
$string['step_forensics_select'] = 'Selecionar itens';
$string['step_hash_crack'] = 'Lista de hashes pessoal';
$string['step_matrix'] = 'Matriz de controle de acesso';
$string['step_order'] = 'Sequência ordenada';
$string['step_password_policy'] = 'Política de senhas';
$string['stepcorrect'] = 'Esta etapa está correta.';
$string['stepid'] = 'ID da etapa';
$string['stepoption'] = 'Opção';
$string['steptext'] = 'Valores esperados';
$string['steptext_help'] = 'Uma entrada por linha.

Flag ou resposta: cada linha é uma resposta aceita.
Flag pessoal: deixe vazio; a opção define como a flag é exibida. Coloque {challenge:id} (o id da etapa) no exercício, por exemplo no texto de um exercício de César, e cada estudante receberá um texto cifrado diferente; a flag nunca é enviada em claro.
Selecionar itens: os itens corretos; o estudante os lista em qualquer ordem.
Correção de código: +expressão regular deve casar com o código do estudante, -expressão regular não deve casar.
Cálculo: id=valor esperado ou id=valor esperado~tolerância; o estudante recebe um campo para cada id. Números pessoais: coloque {num:a} (número 2-99 ou {num:a:10:50}), {prime:p} (ou {prime:p:50:250}), {hex:k} (32 dígitos hex ou {hex:k:16}) ou {word:w} no texto da questão e escreva o valor esperado como id=calc:fórmula, por exemplo y=calc:modpow(g, a, p). Funções: modpow, modinv, gcd, mod, ecmul(k, x, y, a, p), ecadd, md5, sha1, sha256, sha512, hex, b64, xor, rc4(key, data), aesround(n, key, block), aesecb(key, data), aescbc(key, iv, data), caesar, upper, lower, len.
Política de senhas: minlength=, minentropy= (bits) e classes= (de minúsculas, maiúsculas, dígitos e símbolos).

Os valores permanecem no servidor. {ip:name} no texto da questão se torna um endereço pessoal de uma faixa de documentação.';
$string['steptype'] = 'Tipo de etapa';
$string['stepweight'] = 'Peso (todas as etapas somam 100)';
$string['stepwrong'] = 'Esta etapa ainda não está correta.';
$string['yourpassword'] = 'Uma senha que atenda à política (uma senha de exercício, não uma que você usa em algum lugar)';
