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
 * Steganography of the personal flag.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * Steganography for the personal flag: a small PNG made without the GD extension, the flag hidden in the least
 * significant bits of the red channel.
 *
 * Layout (the same one the CyberLab workspace reads): pixels in row order, the red byte of each carries one bit; the
 * first 16 bits are the length of the message in bytes (big endian), then the message, each byte from its high bit.
 *
 * @package    qtype_cyberlab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class stego {
    /** @var int Width of the picture. */
    public const WIDTH = 96;
    /** @var int Height of the picture. */
    public const HEIGHT = 64;

    /**
     * The cover picture: a smooth gradient with a little noise, personal to the attempt. RGB, three bytes a pixel.
     *
     * @param generator $generator
     * @param string $label name of the challenge
     * @return string
     */
    public static function cover(generator $generator, string $label): string {
        $noise = $generator->noise('stego/' . $label, self::WIDTH * self::HEIGHT * 3 + 6);
        $c1 = [ord($noise[0]) % 160 + 40, ord($noise[1]) % 160 + 40, ord($noise[2]) % 160 + 40];
        $c2 = [ord($noise[3]) % 160 + 40, ord($noise[4]) % 160 + 40, ord($noise[5]) % 160 + 40];
        $pixels = '';
        $at = 6;
        for ($y = 0; $y < self::HEIGHT; $y++) {
            for ($x = 0; $x < self::WIDTH; $x++) {
                $mix = ($x / (self::WIDTH - 1) + $y / (self::HEIGHT - 1)) / 2;
                for ($c = 0; $c < 3; $c++) {
                    $value = (int)round($c1[$c] + ($c2[$c] - $c1[$c]) * $mix) + (ord($noise[$at++]) % 9) - 4;
                    $pixels .= chr(max(0, min(255, $value)));
                }
            }
        }
        return $pixels;
    }

    /**
     * Hide a message in the least significant bits of the red channel.
     *
     * @param string $pixels RGB bytes
     * @param string $message at most (capacity - 16) / 8 bytes
     * @return string RGB bytes
     */
    public static function embed(string $pixels, string $message): string {
        $length = strlen($message);
        if ($length > 0xFFFF || 16 + 8 * $length > intdiv(strlen($pixels), 3)) {
            throw new \coding_exception('The message does not fit into the picture.');
        }
        $bits = str_pad(decbin($length), 16, '0', STR_PAD_LEFT);
        for ($i = 0; $i < $length; $i++) {
            $bits .= str_pad(decbin(ord($message[$i])), 8, '0', STR_PAD_LEFT);
        }
        for ($i = 0, $n = strlen($bits); $i < $n; $i++) {
            $at = 3 * $i;
            $pixels[$at] = chr((ord($pixels[$at]) & 0xFE) | (int)$bits[$i]);
        }
        return $pixels;
    }

    /**
     * Read a message hidden by embed().
     *
     * @param string $pixels RGB bytes
     * @return string
     */
    public static function extract(string $pixels): string {
        $capacity = intdiv(strlen($pixels), 3);
        $bit = function (int $i) use ($pixels): string {
            return (string)(ord($pixels[3 * $i]) & 1);
        };
        $length = 0;
        for ($i = 0; $i < 16; $i++) {
            $length = ($length << 1) | (int)$bit($i);
        }
        if (16 + 8 * $length > $capacity) {
            return '';
        }
        $message = '';
        for ($b = 0; $b < $length; $b++) {
            $byte = 0;
            for ($i = 0; $i < 8; $i++) {
                $byte = ($byte << 1) | (int)$bit(16 + 8 * $b + $i);
            }
            $message .= chr($byte);
        }
        return $message;
    }

    /**
     * A PNG file (8 bit RGB, no interlacing) written without the GD extension.
     *
     * @param string $pixels RGB bytes, WIDTH x HEIGHT
     * @return string
     */
    public static function png(string $pixels): string {
        $rows = '';
        for ($y = 0; $y < self::HEIGHT; $y++) {
            $rows .= "\0" . substr($pixels, $y * self::WIDTH * 3, self::WIDTH * 3);
        }
        $chunk = function (string $type, string $data): string {
            return pack('N', strlen($data)) . $type . $data . pack('N', crc32($type . $data));
        };
        return "\x89PNG\r\n\x1a\n" . $chunk('IHDR', pack('NNCCCCC', self::WIDTH, self::HEIGHT, 8, 2, 0, 0, 0))
            . $chunk('IDAT', gzcompress($rows, 9)) . $chunk('IEND', '');
    }

    /**
     * Read the pixels of a PNG written by png().
     *
     * @param string $png
     * @return string RGB bytes
     */
    public static function pixels(string $png): string {
        $data = '';
        for ($at = 8; $at < strlen($png);) {
            $length = unpack('N', substr($png, $at, 4))[1];
            if (substr($png, $at + 4, 4) === 'IDAT') {
                $data .= substr($png, $at + 8, $length);
            }
            $at += 12 + $length;
        }
        $rows = gzuncompress($data);
        $pixels = '';
        for ($y = 0; $y < self::HEIGHT; $y++) {
            $pixels .= substr($rows, $y * (self::WIDTH * 3 + 1) + 1, self::WIDTH * 3);
        }
        return $pixels;
    }

    /**
     * The picture of a personal flag as an image element, ready for the question text.
     *
     * @param generator $generator
     * @param string $label name of the challenge (the id of the step)
     * @param string $alt text alternative
     * @return string HTML
     */
    public static function image(generator $generator, string $label, string $alt): string {
        $png = self::png(self::embed(self::cover($generator, $label), $generator->flag($label)));
        return '<img class="cyberlab-stego" width="' . self::WIDTH * 3 . '" height="' . self::HEIGHT * 3
            . '" style="image-rendering: pixelated" alt="' . s($alt) . '" src="data:image/png;base64,'
            . base64_encode($png) . '">';
    }
}
