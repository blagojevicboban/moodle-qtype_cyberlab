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
 * Authoring helper for qtype_cyberlab: inserts starter syntax examples into steptext for the chosen step type.
 *
 * @module     qtype_cyberlab/form-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** Starter templates for each CyberLab grading step type. */
export const EXAMPLES = {
    'flag': 'FLAG{example_answer}',
    'dynamic_flag': '',
    'forensics_select': '192.0.2.44\n203.0.113.10',
    'code_fix_pattern': '+prepare\\s*\\(\n-\\$_(GET|POST)\\s*\\[',
    'crypto_calc': 'y=calc:modpow(g, a, p)\nn=143~0',
    'password_policy': 'minlength=12\nminentropy=50\nclasses=3',
    'hash_crack': 'summer2024\nfootball\ndragon',
    'matrix': 'student: grades=r, exams=r\nteacher: grades=rw, exams=rw',
    'order': 'reconnaissance\ninitial_access\nprivilege_escalation\nexfiltration',
};

/**
 * Attach an "Insert syntax example" button below each step's expected-values textarea.
 *
 * @param {string} buttonLabel localized button text
 */
export const init = (buttonLabel = 'Insert syntax example') => {
    document.querySelectorAll('textarea[name^="steptext["]').forEach((textarea) => {
        if (textarea.dataset.cyberlabHelper) {
            return;
        }
        textarea.dataset.cyberlabHelper = '1';
        const match = /^steptext\[(\d+)\]$/.exec(textarea.name);
        if (!match) {
            return;
        }
        const index = match[1];
        const select = document.querySelector(`select[name="steptype[${index}]"]`);
        if (!select) {
            return;
        }
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-outline-secondary btn-sm mt-1';
        btn.textContent = buttonLabel;
        btn.addEventListener('click', () => {
            const example = EXAMPLES[select.value];
            if (example !== undefined) {
                textarea.value = example;
                textarea.focus();
            }
        });
        textarea.after(btn);
    });
};
