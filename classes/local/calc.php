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
 * Personal parameters and calculated expected values of a CyberLab question.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * The parameters a teacher puts into the question text and the formulas that turn them into the expected value of a
 * calculation field.
 *
 * Parameters are written in the question text and every student gets different values:
 * {num:a} a number 2-99, {num:a:10:50} a number in a range, {prime:p} or {prime:p:50:250} a prime, {hex:k} 32 hex digits
 * or {hex:k:16} a given number of them, {word:w} a word. The first occurrence with a range defines the parameter.
 *
 * A calculation field is written id=calc:formula, for example y=calc:modpow(g, a, p). A formula has numbers, 'text',
 * parameter names, + - * / % (whole numbers) and the functions of FUNCTIONS. Nothing else can run, so a teacher cannot
 * use a formula to reach the server.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class calc {
    /** Prefix of a formula in the expected value of a field. */
    public const PREFIX = 'calc:';

    /** Kinds of personal parameters. */
    public const KINDS = ['num', 'prime', 'hex', 'word'];

    /** Largest number a formula works with: products of two stay inside a PHP integer. */
    private const MAX_NUMBER = 2147483647;

    /** Largest multiplier of a point on a curve. */
    private const MAX_MULTIPLIER = 1000000;

    /** Longest formula. */
    private const MAX_LENGTH = 400;

    /** Longest text a function takes. */
    private const MAX_TEXT = 4096;

    /** Names of the functions and how many arguments each takes. */
    public const FUNCTIONS = [
        'modpow' => 3, 'modinv' => 2, 'gcd' => 2, 'mod' => 2, 'ecmul' => 5, 'ecadd' => 6,
        'md5' => 1, 'sha1' => 1, 'sha256' => 1, 'sha512' => 1, 'hex' => 1, 'b64' => 1, 'xor' => 2, 'rc4' => 2,
        'aesround' => 3, 'aesecb' => 2, 'aescbc' => 3, 'caesar' => 2, 'upper' => 1, 'lower' => 1, 'len' => 1,
    ];

    /** Words for the {word:name} parameter. */
    private const WORDS = ['firewall', 'packet', 'cipher', 'session', 'gateway', 'payload', 'handshake', 'kernel', 'tunnel',
        'beacon', 'sandbox', 'exploit', 'hashing', 'keyring', 'network', 'secret'];

    /** The expression pattern of a placeholder: kind, name and up to two numbers. */
    private const PLACEHOLDER = '/\{(num|prime|hex|word):([a-z][a-z0-9]{0,15})((?::\d{1,9}){0,2})\}/';

    /**
     * Is the expected value of a field a formula?
     *
     * @param string $expected
     * @return bool
     */
    public static function is_formula(string $expected): bool {
        return strncmp(trim($expected), self::PREFIX, strlen(self::PREFIX)) === 0;
    }

    /**
     * The values of the personal parameters of the question text.
     *
     * @param string $text question text
     * @param generator|null $generator
     * @return array name => int or string, empty without a generator
     */
    public static function params(string $text, ?generator $generator): array {
        $values = [];
        if ($generator === null) {
            return $values;
        }
        foreach (self::definitions($text) as $name => $def) {
            $values[$name] = self::value($generator, $name, $def['kind'], $def['args']);
        }
        return $values;
    }

    /**
     * The parameters a text defines: the first occurrence with arguments wins, otherwise the first occurrence.
     *
     * @param string $text
     * @return array name => ['kind' => string, 'args' => int[]]
     */
    private static function definitions(string $text): array {
        $defs = [];
        if (!preg_match_all(self::PLACEHOLDER, $text, $matches, PREG_SET_ORDER)) {
            return $defs;
        }
        foreach ($matches as $m) {
            $args = array_map('intval', array_values(array_filter(explode(':', $m[3]), 'strlen')));
            if (!isset($defs[$m[2]]) || (!$defs[$m[2]]['args'] && $args)) {
                $defs[$m[2]] = ['kind' => $m[1], 'args' => $args];
            }
        }
        return $defs;
    }

    /**
     * One personal value.
     *
     * @param generator $generator
     * @param string $name
     * @param string $kind
     * @param int[] $args
     * @return int|string
     */
    private static function value(generator $generator, string $name, string $kind, array $args) {
        $label = 'param/' . $name;
        switch ($kind) {
            case 'num':
                $min = $args[0] ?? 2;
                $max = max($min, $args[1] ?? max($min, 99));
                return $generator->int($label, $min, min($max, self::MAX_NUMBER));
            case 'prime':
                $min = max(2, $args[0] ?? 11);
                $max = min(max($min, $args[1] ?? 97), 100000);
                $primes = [];
                for ($n = $min; $n <= $max; $n++) {
                    if (self::is_prime($n)) {
                        $primes[] = $n;
                    }
                }
                return $primes ? $generator->pick($label, $primes) : $min;
            case 'hex':
                return $generator->hex($label, max(2, min($args[0] ?? 32, 128)));
            default:
                return $generator->pick($label, self::WORDS);
        }
    }

    /**
     * Is a small number prime?
     *
     * @param int $n
     * @return bool
     */
    public static function is_prime(int $n): bool {
        if ($n < 2) {
            return false;
        }
        for ($d = 2; $d * $d <= $n; $d++) {
            if ($n % $d === 0) {
                return false;
            }
        }
        return true;
    }

    /**
     * Put the personal parameters into a text.
     *
     * @param string $text
     * @param generator|null $generator
     * @return string
     */
    public static function apply(string $text, ?generator $generator): string {
        $values = self::params($text, $generator);
        return preg_replace_callback(self::PLACEHOLDER, function ($m) use ($values, $generator) {
            return $generator === null ? '?' : (string)$values[$m[2]];
        }, $text);
    }

    /**
     * Does the formula of a field read correctly (known functions, right number of arguments)? Names are not looked up.
     *
     * @param string $expected expected value starting with the prefix
     * @return bool
     */
    public static function is_valid(string $expected): bool {
        try {
            self::parse(substr(trim($expected), strlen(self::PREFIX)));
            return true;
        } catch (\invalid_parameter_exception $e) {
            return false;
        }
    }

    /**
     * Calculate the expected value of a field.
     *
     * @param string $expected expected value starting with the prefix
     * @param array $params the personal parameters
     * @return string|null null when the formula is wrong or a name is unknown
     */
    public static function expected(string $expected, array $params): ?string {
        try {
            $tree = self::parse(substr(trim($expected), strlen(self::PREFIX)));
            return (string)self::run($tree, $params);
        } catch (\invalid_parameter_exception $e) {
            return null;
        }
    }

    /**
     * Split a formula into tokens.
     *
     * @param string $source
     * @return array[] each [type, value] with type num, str, name or sym
     */
    private static function tokens(string $source): array {
        if (strlen($source) > self::MAX_LENGTH) {
            throw new \invalid_parameter_exception('formula too long');
        }
        $pattern = '/\s*(?:(\d{1,10})|\'([^\']*)\'|"([^"]*)"|([a-z][a-z0-9]*)|([-+*\/%(),]))/A';
        $tokens = [];
        $pos = 0;
        $length = strlen($source);
        while (true) {
            while ($pos < $length && ctype_space($source[$pos])) {
                $pos++;
            }
            if ($pos >= $length) {
                return $tokens;
            }
            if (!preg_match($pattern, $source, $m, 0, $pos)) {
                throw new \invalid_parameter_exception('bad character');
            }
            $pos += strlen($m[0]);
            if ($m[1] !== '') {
                $tokens[] = ['num', (int)$m[1]];
            } else if (($m[2] ?? '') !== '' || ($m[3] ?? '') !== '' || strpbrk($m[0], '\'"') !== false) {
                $tokens[] = ['str', ($m[2] ?? '') !== '' ? $m[2] : ($m[3] ?? '')];
            } else if (($m[4] ?? '') !== '') {
                $tokens[] = ['name', $m[4]];
            } else {
                $tokens[] = ['sym', $m[5]];
            }
        }
    }

    /**
     * Parse a formula into a tree.
     *
     * @param string $source
     * @return array
     */
    private static function parse(string $source): array {
        $tokens = self::tokens($source);
        $at = 0;
        $tree = self::parse_sum($tokens, $at);
        if ($at !== count($tokens)) {
            throw new \invalid_parameter_exception('unexpected token');
        }
        return $tree;
    }

    /**
     * Terms joined by + and -.
     *
     * @param array $tokens
     * @param int $at
     * @return array
     */
    private static function parse_sum(array $tokens, int &$at): array {
        $left = self::parse_product($tokens, $at);
        while (isset($tokens[$at]) && $tokens[$at][0] === 'sym' && in_array($tokens[$at][1], ['+', '-'], true)) {
            $op = $tokens[$at++][1];
            $left = ['op', $op, $left, self::parse_product($tokens, $at)];
        }
        return $left;
    }

    /**
     * Factors joined by *, / and %.
     *
     * @param array $tokens
     * @param int $at
     * @return array
     */
    private static function parse_product(array $tokens, int &$at): array {
        $left = self::parse_atom($tokens, $at);
        while (isset($tokens[$at]) && $tokens[$at][0] === 'sym' && in_array($tokens[$at][1], ['*', '/', '%'], true)) {
            $op = $tokens[$at++][1];
            $left = ['op', $op, $left, self::parse_atom($tokens, $at)];
        }
        return $left;
    }

    /**
     * A number, a text, a name, a call, a bracket or a minus sign.
     *
     * @param array $tokens
     * @param int $at
     * @return array
     */
    private static function parse_atom(array $tokens, int &$at): array {
        if (!isset($tokens[$at])) {
            throw new \invalid_parameter_exception('formula ends too early');
        }
        [$type, $value] = $tokens[$at++];
        if ($type === 'num' || $type === 'str') {
            return ['lit', $value];
        }
        if ($type === 'sym' && $value === '-') {
            return ['op', '-', ['lit', 0], self::parse_atom($tokens, $at)];
        }
        if ($type === 'sym' && $value === '(') {
            $inner = self::parse_sum($tokens, $at);
            self::expect($tokens, $at, ')');
            return $inner;
        }
        if ($type !== 'name') {
            throw new \invalid_parameter_exception('unexpected token');
        }
        if (!isset($tokens[$at]) || $tokens[$at] !== ['sym', '(']) {
            return ['var', $value];
        }
        $at++;
        if (!isset(self::FUNCTIONS[$value])) {
            throw new \invalid_parameter_exception('unknown function');
        }
        $args = [];
        if (!(isset($tokens[$at]) && $tokens[$at] === ['sym', ')'])) {
            do {
                $args[] = self::parse_sum($tokens, $at);
                $more = isset($tokens[$at]) && $tokens[$at] === ['sym', ','];
                if ($more) {
                    $at++;
                }
            } while ($more);
        }
        self::expect($tokens, $at, ')');
        if (count($args) !== self::FUNCTIONS[$value]) {
            throw new \invalid_parameter_exception('wrong number of arguments');
        }
        return ['call', $value, $args];
    }

    /**
     * Take a symbol that has to be next.
     *
     * @param array $tokens
     * @param int $at
     * @param string $symbol
     */
    private static function expect(array $tokens, int &$at, string $symbol): void {
        if (!isset($tokens[$at]) || $tokens[$at] !== ['sym', $symbol]) {
            throw new \invalid_parameter_exception('expected ' . $symbol);
        }
        $at++;
    }

    /**
     * Evaluate a tree.
     *
     * @param array $node
     * @param array $params
     * @return int|string
     */
    private static function run(array $node, array $params) {
        switch ($node[0]) {
            case 'lit':
                return $node[1];
            case 'var':
                if (!array_key_exists($node[1], $params)) {
                    throw new \invalid_parameter_exception('unknown name');
                }
                return $params[$node[1]];
            case 'op':
                $a = self::number(self::run($node[2], $params));
                $b = self::number(self::run($node[3], $params));
                switch ($node[1]) {
                    case '+':
                        $r = $a + $b;
                        break;
                    case '-':
                        $r = $a - $b;
                        break;
                    case '*':
                        $r = $a * $b;
                        break;
                    default:
                        if ($b === 0) {
                            throw new \invalid_parameter_exception('division by zero');
                        }
                        $r = $node[1] === '/' ? intdiv($a, $b) : $a % $b;
                }
                if (abs($r) > self::MAX_NUMBER * self::MAX_NUMBER) {
                    throw new \invalid_parameter_exception('number too large');
                }
                return $r;
        }
        $args = array_map(fn($arg) => self::run($arg, $params), $node[2]);
        return self::call($node[1], $args);
    }

    /**
     * A value as a whole number inside the limit.
     *
     * @param mixed $value
     * @return int
     */
    private static function number($value): int {
        if (is_string($value) && preg_match('/^-?\d{1,10}$/', $value)) {
            $value = (int)$value;
        }
        if (!is_int($value) || abs($value) > self::MAX_NUMBER * self::MAX_NUMBER) {
            throw new \invalid_parameter_exception('not a number');
        }
        return $value;
    }

    /**
     * A number that is small enough to multiply two of them.
     *
     * @param mixed $value
     * @return int
     */
    private static function small($value): int {
        $n = self::number($value);
        if (abs($n) > self::MAX_NUMBER) {
            throw new \invalid_parameter_exception('number too large');
        }
        return $n;
    }

    /**
     * A text argument, limited in length.
     *
     * @param mixed $value
     * @return string
     */
    private static function text($value): string {
        $text = (string)$value;
        if (strlen($text) > self::MAX_TEXT) {
            throw new \invalid_parameter_exception('text too long');
        }
        return $text;
    }

    /**
     * Bytes of a hexadecimal text.
     *
     * @param mixed $value
     * @return int[]
     */
    private static function bytes($value): array {
        $hex = preg_replace('/[\s:]+/', '', self::text($value));
        if ($hex === '' || strlen($hex) % 2 !== 0 || !ctype_xdigit($hex)) {
            throw new \invalid_parameter_exception('not hex');
        }
        return array_values(unpack('C*', hex2bin($hex)));
    }

    /**
     * Hexadecimal text of bytes.
     *
     * @param int[] $bytes
     * @return string
     */
    private static function to_hex(array $bytes): string {
        return $bytes ? bin2hex(pack('C*', ...$bytes)) : '';
    }

    /**
     * Run a function.
     *
     * @param string $name
     * @param array $a evaluated arguments
     * @return int|string
     */
    private static function call(string $name, array $a) {
        switch ($name) {
            case 'modpow':
                return self::modpow(self::small($a[0]), self::small($a[1]), self::small($a[2]));
            case 'modinv':
                return self::modinv(self::small($a[0]), self::small($a[1]));
            case 'gcd':
                [$x, $y] = [abs(self::small($a[0])), abs(self::small($a[1]))];
                while ($y) {
                    [$x, $y] = [$y, $x % $y];
                }
                return $x;
            case 'mod':
                $m = self::small($a[1]);
                if ($m < 1) {
                    throw new \invalid_parameter_exception('bad modulus');
                }
                return ((self::small($a[0]) % $m) + $m) % $m;
            case 'ecmul':
                return self::ecmul(
                    self::small($a[0]),
                    [self::small($a[1]), self::small($a[2])],
                    self::small($a[3]),
                    self::small($a[4])
                );
            case 'ecadd':
                return self::point_text(self::ecadd(
                    [self::small($a[0]), self::small($a[1])],
                    [self::small($a[2]), self::small($a[3])],
                    self::small($a[4]),
                    self::small($a[5])
                ));
            case 'md5':
            case 'sha1':
            case 'sha256':
            case 'sha512':
                return hash($name, self::text($a[0]));
            case 'hex':
                return bin2hex(self::text($a[0]));
            case 'b64':
                return base64_encode(self::text($a[0]));
            case 'xor':
                $x = self::bytes($a[0]);
                $y = self::bytes($a[1]);
                $n = min(count($x), count($y));
                return self::to_hex(array_map(fn($i) => $x[$i] ^ $y[$i], range(0, $n - 1)));
            case 'rc4':
                return self::to_hex(self::rc4(self::bytes($a[0]), self::bytes($a[1])));
            case 'aesround':
                return self::to_hex(aes::encrypt_block(self::bytes($a[2]), self::bytes($a[1]), self::small($a[0])));
            case 'aesecb':
                return self::to_hex(aes::encrypt(self::bytes($a[1]), self::bytes($a[0])));
            case 'aescbc':
                $iv = self::bytes($a[1]);
                if (count($iv) !== 16) {
                    throw new \invalid_parameter_exception('IV length');
                }
                return self::to_hex(aes::encrypt(self::bytes($a[2]), self::bytes($a[0]), $iv));
            case 'caesar':
                return generator::caesar_shift(self::text($a[0]), self::small($a[1]));
            case 'upper':
                return strtoupper(self::text($a[0]));
            case 'lower':
                return strtolower(self::text($a[0]));
            case 'len':
                return strlen(self::text($a[0]));
        }
        throw new \invalid_parameter_exception('unknown function');
    }

    /**
     * Modular power by repeated squaring.
     *
     * @param int $base
     * @param int $exp
     * @param int $mod
     * @return int
     */
    private static function modpow(int $base, int $exp, int $mod): int {
        if ($mod < 1 || $exp < 0) {
            throw new \invalid_parameter_exception('bad modulus or exponent');
        }
        $result = 1 % $mod;
        $base = (($base % $mod) + $mod) % $mod;
        while ($exp > 0) {
            if ($exp & 1) {
                $result = ($result * $base) % $mod;
            }
            $base = ($base * $base) % $mod;
            $exp >>= 1;
        }
        return $result;
    }

    /**
     * Inverse modulo a number (extended Euclid).
     *
     * @param int $a
     * @param int $mod
     * @return int
     */
    private static function modinv(int $a, int $mod): int {
        if ($mod < 2) {
            throw new \invalid_parameter_exception('bad modulus');
        }
        [$r0, $r1, $s0, $s1] = [$mod, (($a % $mod) + $mod) % $mod, 0, 1];
        while ($r1 !== 0) {
            $q = intdiv($r0, $r1);
            [$r0, $r1] = [$r1, $r0 - $q * $r1];
            [$s0, $s1] = [$s1, $s0 - $q * $s1];
        }
        if ($r0 !== 1) {
            throw new \invalid_parameter_exception('no inverse');
        }
        return (($s0 % $mod) + $mod) % $mod;
    }

    /**
     * Add two points of a curve y^2 = x^3 + ax + b over the field of p elements.
     *
     * @param int[]|null $p1 point, null is the point at infinity
     * @param int[]|null $p2
     * @param int $a
     * @param int $p prime
     * @return int[]|null
     */
    private static function ecadd(?array $p1, ?array $p2, int $a, int $p): ?array {
        if ($p < 5 || $p > 1000000) {
            throw new \invalid_parameter_exception('bad field');
        }
        $norm = fn(int $n): int => (($n % $p) + $p) % $p;
        $a = $norm($a);
        $p1 = $p1 === null ? null : [$norm($p1[0]), $norm($p1[1])];
        $p2 = $p2 === null ? null : [$norm($p2[0]), $norm($p2[1])];
        if ($p1 === null || $p2 === null) {
            return $p1 ?? $p2;
        }
        if ($p1[0] === $p2[0] && ($p1[1] + $p2[1]) % $p === 0) {
            return null;
        }
        $slope = $p1[0] === $p2[0]
            ? (3 * $p1[0] * $p1[0] + $a) % $p * self::modinv(2 * $p1[1], $p) % $p
            : ((($p2[1] - $p1[1]) % $p + $p) % $p) * self::modinv($p2[0] - $p1[0], $p) % $p;
        $x = ((($slope * $slope - $p1[0] - $p2[0]) % $p) + $p) % $p;
        return [$x, ((($slope * ($p1[0] - $x) - $p1[1]) % $p) + $p) % $p];
    }

    /**
     * Multiply a point by a whole number (double and add).
     *
     * @param int $k
     * @param int[] $point
     * @param int $a
     * @param int $p
     * @return string "x,y" or "O" for the point at infinity
     */
    private static function ecmul(int $k, array $point, int $a, int $p): string {
        if ($k < 1 || $k > self::MAX_MULTIPLIER) {
            throw new \invalid_parameter_exception('bad multiplier');
        }
        $out = null;
        foreach (str_split(decbin($k)) as $bit) {
            $out = self::ecadd($out, $out, $a, $p);
            if ($bit === '1') {
                $out = self::ecadd($out, $point, $a, $p);
            }
        }
        return self::point_text($out);
    }

    /**
     * A point as text.
     *
     * @param int[]|null $point
     * @return string
     */
    private static function point_text(?array $point): string {
        return $point === null ? 'O' : $point[0] . ',' . $point[1];
    }

    /**
     * RC4.
     *
     * @param int[] $key
     * @param int[] $data
     * @return int[]
     */
    private static function rc4(array $key, array $data): array {
        $s = range(0, 255);
        $j = 0;
        for ($i = 0; $i < 256; $i++) {
            $j = ($j + $s[$i] + $key[$i % count($key)]) % 256;
            [$s[$i], $s[$j]] = [$s[$j], $s[$i]];
        }
        $out = [];
        [$i, $j] = [0, 0];
        foreach ($data as $byte) {
            $i = ($i + 1) % 256;
            $j = ($j + $s[$i]) % 256;
            [$s[$i], $s[$j]] = [$s[$j], $s[$i]];
            $out[] = $byte ^ $s[($s[$i] + $s[$j]) % 256];
        }
        return $out;
    }
}
