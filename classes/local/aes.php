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
 * AES for the calculation steps: one block at a time, with the state after every round (FIPS 197).
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * AES-128, AES-192 and AES-256 on blocks of 16 bytes. The same as amd/src/lib/aes.js of filter_cyberlab, so the
 * expected value of a step is what the student's workspace shows.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class aes {
    /** @var int[]|null The S-box, built on first use. */
    private static ?array $sbox = null;

    /**
     * Multiplication in GF(2^8) with the AES polynomial.
     *
     * @param int $a
     * @param int $b
     * @return int
     */
    public static function gmul(int $a, int $b): int {
        $p = 0;
        for ($i = 0; $i < 8; $i++) {
            if ($b & 1) {
                $p ^= $a;
            }
            $hi = $a & 0x80;
            $a = ($a << 1) & 0xFF;
            if ($hi) {
                $a ^= 0x1B;
            }
            $b >>= 1;
        }
        return $p;
    }

    /**
     * The S-box: the inverse in GF(2^8) followed by the affine map.
     *
     * @return int[]
     */
    private static function sbox(): array {
        if (self::$sbox !== null) {
            return self::$sbox;
        }
        $box = [];
        for ($x = 0; $x < 256; $x++) {
            $inv = 0;
            if ($x) {
                for ($y = 1; $y < 256; $y++) {
                    if (self::gmul($x, $y) === 1) {
                        $inv = $y;
                        break;
                    }
                }
            }
            $s = $inv;
            for ($i = 1; $i <= 4; $i++) {
                $s ^= (($inv << $i) | ($inv >> (8 - $i))) & 0xFF;
            }
            $box[$x] = $s ^ 0x63;
        }
        self::$sbox = $box;
        return $box;
    }

    /**
     * The round keys of a key of 16, 24 or 32 bytes.
     *
     * @param int[] $key bytes
     * @return int[][] Nr + 1 round keys of 16 bytes
     */
    public static function round_keys(array $key): array {
        $nk = intdiv(count($key), 4);
        if (!in_array($nk, [4, 6, 8], true)) {
            throw new \invalid_parameter_exception('AES key length');
        }
        $sbox = self::sbox();
        $rounds = $nk + 6;
        $words = [];
        for ($i = 0; $i < $nk; $i++) {
            $words[] = array_slice($key, 4 * $i, 4);
        }
        $rcon = 1;
        for ($i = $nk; $i < 4 * ($rounds + 1); $i++) {
            $t = $words[$i - 1];
            if ($i % $nk === 0) {
                $t = [$sbox[$t[1]] ^ $rcon, $sbox[$t[2]], $sbox[$t[3]], $sbox[$t[0]]];
                $rcon = self::gmul($rcon, 2);
            } else if ($nk > 6 && $i % $nk === 4) {
                $t = array_map(fn($b) => $sbox[$b], $t);
            }
            $w = [];
            foreach ($words[$i - $nk] as $j => $b) {
                $w[] = $b ^ $t[$j];
            }
            $words[] = $w;
        }
        $keys = [];
        for ($r = 0; $r <= $rounds; $r++) {
            $keys[] = array_merge(...array_slice($words, 4 * $r, 4));
        }
        return $keys;
    }

    /**
     * Encrypt one block, stopping after a round.
     *
     * Round 0 is the first AddRoundKey; every later round is SubBytes, ShiftRows, MixColumns (not in the last round) and
     * AddRoundKey.
     *
     * @param int[] $block 16 bytes
     * @param int[] $key 16, 24 or 32 bytes
     * @param int|null $stop last round to do, null for all of them
     * @return int[] the state
     */
    public static function encrypt_block(array $block, array $key, ?int $stop = null): array {
        if (count($block) !== 16) {
            throw new \invalid_parameter_exception('AES block length');
        }
        $keys = self::round_keys($key);
        $rounds = count($keys) - 1;
        $stop = $stop === null ? $rounds : max(0, min($rounds, $stop));
        $sbox = self::sbox();
        $s = [];
        foreach ($block as $i => $b) {
            $s[$i] = $b ^ $keys[0][$i];
        }
        for ($r = 1; $r <= $stop; $r++) {
            $s = array_map(fn($b) => $sbox[$b], $s);
            $t = [];
            for ($i = 0; $i < 16; $i++) {
                $t[$i] = $s[($i + 4 * ($i % 4)) % 16];
            }
            $s = $t;
            if ($r < $rounds) {
                $t = [];
                for ($c = 0; $c < 16; $c += 4) {
                    for ($row = 0; $row < 4; $row++) {
                        $t[$c + $row] = self::gmul($s[$c + $row], 2) ^ self::gmul($s[$c + ($row + 1) % 4], 3)
                            ^ $s[$c + ($row + 2) % 4] ^ $s[$c + ($row + 3) % 4];
                    }
                }
                $s = $t;
            }
            foreach ($s as $i => $b) {
                $s[$i] = $b ^ $keys[$r][$i];
            }
        }
        return $s;
    }

    /**
     * ECB or CBC over whole blocks (no padding: the data must be a multiple of 16 bytes).
     *
     * @param int[] $data
     * @param int[] $key
     * @param int[]|null $iv 16 bytes for CBC, null for ECB
     * @return int[]
     */
    public static function encrypt(array $data, array $key, ?array $iv = null): array {
        if (!$data || count($data) % 16 !== 0) {
            throw new \invalid_parameter_exception('AES data length');
        }
        $out = [];
        $prev = $iv;
        foreach (array_chunk($data, 16) as $block) {
            if ($iv !== null) {
                foreach ($block as $i => $b) {
                    $block[$i] = $b ^ $prev[$i];
                }
            }
            $prev = self::encrypt_block($block, $key);
            $out = array_merge($out, $prev);
        }
        return $out;
    }
}
