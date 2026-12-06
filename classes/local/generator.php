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
 * Deterministic per-student challenge generator.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * Derives every per-student value of a CTF challenge from (question id, attempt nonce, secret salt).
 *
 * The same inputs always give the same values, so the server can rebuild the challenge and the expected flag when it
 * grades, and nothing secret has to be stored or sent to the browser. Different attempts give different values, so a
 * flag copied from a classmate is wrong.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class generator {
    /** @var string Binary HMAC key derived from the secret salt, the question and the attempt. */
    private string $key;

    /**
     * Constructor.
     *
     * @param string $secret site secret salt
     * @param int $questionid
     * @param string $nonce random value stored with the attempt
     */
    public function __construct(string $secret, int $questionid, string $nonce) {
        if ($secret === '') {
            throw new \coding_exception('The secret salt must not be empty.');
        }
        $this->key = hash_hmac('sha256', 'cyberlab-v1|' . $questionid . '|' . $nonce, $secret, true);
    }

    /**
     * Raw pseudo-random bytes for a label (HMAC-SHA256 in counter mode).
     *
     * @param string $label name of the value, different labels give independent values
     * @param int $length number of bytes
     * @return string
     */
    private function bytes(string $label, int $length): string {
        $out = '';
        for ($i = 0; strlen($out) < $length; $i++) {
            $out .= hash_hmac('sha256', $label . '|' . $i, $this->key, true);
        }
        return substr($out, 0, $length);
    }

    /**
     * Raw pseudo-random bytes for a label.
     *
     * @param string $label
     * @param int $length number of bytes
     * @return string
     */
    public function noise(string $label, int $length): string {
        return $this->bytes($label, $length);
    }

    /**
     * An integer in [$min, $max] without modulo bias.
     *
     * @param string $label
     * @param int $min
     * @param int $max
     * @return int
     */
    public function int(string $label, int $min, int $max): int {
        if ($max < $min) {
            throw new \coding_exception('max must not be smaller than min.');
        }
        $range = $max - $min + 1;
        $limit = intdiv(0xFFFFFFFF + 1, $range) * $range;
        for ($try = 0; $try < 64; $try++) {
            $n = unpack('N', $this->bytes($label . '#' . $try, 4))[1];
            if ($n < $limit) {
                return $min + $n % $range;
            }
        }
        return $min;
    }

    /**
     * A lower-case hexadecimal string.
     *
     * @param string $label
     * @param int $length number of hex digits
     * @return string
     */
    public function hex(string $label, int $length): string {
        return substr(bin2hex($this->bytes($label, intdiv($length + 1, 2))), 0, $length);
    }

    /**
     * One element of a list.
     *
     * @param string $label
     * @param array $choices non-empty list
     * @return mixed
     */
    public function pick(string $label, array $choices) {
        $choices = array_values($choices);
        return $choices[$this->int($label, 0, count($choices) - 1)];
    }

    /**
     * An IPv4 address in a documentation range (RFC 5737), never a real host.
     *
     * @param string $label
     * @return string
     */
    public function ip(string $label): string {
        $net = $this->pick($label . '/net', ['192.0.2', '198.51.100', '203.0.113']);
        return $net . '.' . $this->int($label . '/host', 2, 254);
    }

    /**
     * The expected flag of the attempt.
     *
     * @param string $label name of the challenge
     * @return string FLAG{...}
     */
    public function flag(string $label): string {
        return 'FLAG{' . $this->hex('flag/' . $label, 16) . '}';
    }

    /**
     * A Caesar challenge: the shift and the ciphertext of a plain text, personal to the attempt.
     *
     * @param string $plaintext letters, digits and punctuation; only A-Z and a-z are shifted
     * @return array ['shift' => int, 'ciphertext' => string]
     */
    public function caesar(string $plaintext): array {
        $shift = $this->int('caesar/shift', 1, 25);
        return ['shift' => $shift, 'ciphertext' => self::caesar_shift($plaintext, $shift)];
    }

    /** @var string[] Weak passwords from CyberLab's built-in dictionary, for personal hash cracking tasks. */
    private const CRACK_WORDS = [
        'dragon', 'monkey', 'summer', 'winter', 'spring', 'autumn', 'school', 'student',
        'teacher', 'secret', 'guitar', 'soccer', 'tiger', 'shadow', 'flower', 'cookie',
        'banana', 'orange', 'purple', 'silver', 'rocket', 'planet', 'matrix', 'ninja',
    ];

    /** @var string[] User names for personal hash cracking tasks. */
    private const CRACK_USERS = ['alice', 'bob', 'carol', 'dave', 'erin', 'frank'];

    /**
     * Shift the letters of a text.
     *
     * @param string $text
     * @param int $shift positive to the right, negative to the left
     * @return string
     */
    public static function caesar_shift(string $text, int $shift): string {
        $shift = (($shift % 26) + 26) % 26;
        return preg_replace_callback('/[A-Za-z]/', function ($m) use ($shift) {
            $base = ctype_upper($m[0]) ? 65 : 97;
            return chr($base + (ord($m[0]) - $base + $shift) % 26);
        }, $text);
    }

    /**
     * A 6-letter upper-case key for a simulated partner exercise (Vigenere).
     *
     * @param string $label
     * @return string
     */
    public function pair_key(string $label): string {
        $key = '';
        for ($i = 0; $i < 6; $i++) {
            $key .= chr(65 + $this->int('pairkey/' . $label . '/' . $i, 0, 25));
        }
        return $key;
    }

    /**
     * Vigenere cipher matching filter_cyberlab/lib/classic.js (only A-Z/a-z are shifted and advance the key).
     *
     * @param string $text
     * @param string $key
     * @param bool $decrypt
     * @return string
     */
    public static function vigenere_shift(string $text, string $key, bool $decrypt = false): string {
        $clean = preg_replace('/[^A-Za-z]/', '', strtoupper($key));
        if ($clean === '' || $clean === null) {
            return $text;
        }
        $klen = strlen($clean);
        $ki = 0;
        $out = '';
        $len = strlen($text);
        for ($i = 0; $i < $len; $i++) {
            $ch = $text[$i];
            if (($ch >= 'A' && $ch <= 'Z') || ($ch >= 'a' && $ch <= 'z')) {
                $base = ($ch >= 'A' && $ch <= 'Z') ? 65 : 97;
                $shift = ord($clean[$ki % $klen]) - 65;
                if ($decrypt) {
                    $shift = -$shift;
                }
                $out .= chr($base + (((ord($ch) - $base + $shift) % 26) + 26) % 26);
                $ki++;
            } else {
                $out .= $ch;
            }
        }
        return $out;
    }

    /**
     * A personal list of three users with weak passwords and their hashes (md5 or sha256salt).
     *
     * @param string $label step id
     * @param string $type md5 or sha256salt
     * @return array ['passwords' => string[], 'lines' => string[]]
     */
    public function hash_list(string $label, string $type = 'md5'): array {
        $pool = self::CRACK_WORDS;
        $passwords = [];
        $lines = [];
        for ($i = 0; $i < 3; $i++) {
            $idx = $this->int('crack/' . $label . '/' . $i, 0, count($pool) - 1);
            $pw = $pool[$idx];
            array_splice($pool, $idx, 1);
            $passwords[] = $pw;
            $user = self::CRACK_USERS[$i];
            if ($type === 'sha256salt') {
                $salt = $this->hex('cracksalt/' . $label . '/' . $i, 6);
                $lines[] = $user . ':' . $salt . ':' . hash('sha256', $salt . $pw);
            } else {
                $lines[] = $user . ':' . md5($pw);
            }
        }
        return ['passwords' => $passwords, 'lines' => $lines];
    }
}
