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
}
