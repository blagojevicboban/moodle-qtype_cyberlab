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
 * Tests of the steganography of the personal flag.
 *
 * @package    qtype_cyberlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_cyberlab\local;

/**
 * Tests of the steganography of the personal flag.
 *
 * @package    qtype_cyberlab
 * @category   test
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \qtype_cyberlab\local\stego
 */
final class stego_test extends \basic_testcase {
    /**
     * The message comes back out of the PNG, and only the red low bits change.
     */
    public function test_round_trip(): void {
        $generator = new generator('secret', 7, 'nonce1');
        $cover = stego::cover($generator, 'hidden');
        $this->assertSame(stego::WIDTH * stego::HEIGHT * 3, strlen($cover));
        $png = stego::png(stego::embed($cover, $generator->flag('hidden')));
        $this->assertSame("\x89PNG\r\n\x1a\n", substr($png, 0, 8));
        $pixels = stego::pixels($png);
        $this->assertSame($generator->flag('hidden'), stego::extract($pixels));
        for ($i = 0; $i < strlen($cover); $i++) {
            $this->assertSame(ord($cover[$i]) & ($i % 3 === 0 ? 0xFE : 0xFF), ord($pixels[$i]) & ($i % 3 === 0 ? 0xFE : 0xFF));
        }
    }

    /**
     * Another attempt gives another picture and another flag; the same one gives the same.
     */
    public function test_personal(): void {
        $a = stego::image(new generator('secret', 7, 'n1'), 'hidden', 'alt');
        $this->assertSame($a, stego::image(new generator('secret', 7, 'n1'), 'hidden', 'alt'));
        $this->assertNotSame($a, stego::image(new generator('secret', 7, 'n2'), 'hidden', 'alt'));
        $this->assertStringContainsString('src="data:image/png;base64,', $a);
        $this->assertStringNotContainsString('FLAG{', $a);
    }

    /**
     * A message that does not fit is refused.
     */
    public function test_too_long(): void {
        $this->expectException(\coding_exception::class);
        stego::embed(str_repeat("\0", stego::WIDTH * stego::HEIGHT * 3), str_repeat('x', 800));
    }

    /**
     * The placeholder of a picture step becomes an image.
     */
    public function test_placeholder(): void {
        $steps = [['id' => 'hidden', 'type' => 'dynamic_flag', 'encoding' => 'png', 'weight' => 100]];
        $text = grader::apply_placeholders('Look: {challenge:hidden}', $steps, new generator('secret', 7, 'n1'));
        $this->assertStringContainsString('<img class="cyberlab-stego"', $text);
    }
}
