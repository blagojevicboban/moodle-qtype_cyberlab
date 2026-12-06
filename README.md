# CyberLab question type for Moodle (qtype_cyberlab)

Quiz questions for the CyberLab family. Every student gets a personal challenge: the server derives the values (shift of a
cipher, attacker IP address, the flag itself) from the question id, a random per-attempt nonce and a site secret, so a
flag copied from a classmate is wrong. The expected flag is never sent to the browser and never stored in the open.

**Status: 0.2.0 alpha (phase 4).** The teacher puts the exercise into the question text with the CyberLab button of the
editor and adds graded steps below; every step is checked on the server and the expected values never reach the browser.

| Step type | What the student does | What the teacher enters |
|---|---|---|
| Flag or answer | types an answer | accepted answers, one per line (optionally case-sensitive) |
| Personal flag | breaks a cipher text that is different for every student | encoding (Caesar with a personal shift, Base64, hex, or a picture with the flag hidden in the low bits of the red channel); put `{challenge:id}` into the question text |
| Select items | lists the malicious items found in a log or email | the correct items (compared as a set) |
| Code fix | writes the fixed code | `+regex` that must match, `-regex` that must not |
| Calculation | fills a field per value (RSA n, phi, d, shared secret) | `id=value` or `id=value~tolerance` |
| Password policy | chooses a password | `minlength=`, `minentropy=`, `classes=` |

The weights of all steps add up to 100 and the grade is the sum of the weights of the passed steps (partial credit). After
the check each step shows correct or not yet, never the expected value. `{ip:name}` in the question text becomes a personal
address from a documentation range. Backup and restore keep the scenario. Included: `classes/local/grader.php` (grading),
`stepform.php` (form rows and validation), `generator.php` (per-student values), PHPUnit tests.

## Requirements

Moodle 4.5 to 5.3, PHP 8.2 or later, `filter_cyberlab` 0.3.0 or later.

## License

GNU GPL v3 or later.
