# CyberLab question type for Moodle (qtype_cyberlab)

**Website:** [CyberLab on CodeLab Edu](https://codelabedu.com/cybersecurity-labs-moodle) · [playground](https://codelabedu.com/play-cyberlab) · [free question packs](https://codelabedu.com/packs)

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
| Calculation | fills a field per value (RSA n, phi, d, shared secret, AES round, curve point) | `id=value`, `id=value~tolerance` or `id=calc:formula` for personal numbers |
| Password policy | chooses a password | `minlength=`, `minentropy=`, `classes=` |

The weights of all steps add up to 100 and the grade is the sum of the weights of the passed steps (partial credit). After
the check each step shows correct or not yet, never the expected value. `{ip:name}` in the question text becomes a personal
address from a documentation range. Backup and restore keep the scenario. Included: `classes/local/grader.php` (grading),
`stepform.php` (form rows and validation), `generator.php` (per-student values), PHPUnit tests.

### Personal numbers and formulas

Put parameters into the question text and every student gets different values (the same for the same attempt, so the
server can calculate the expected value when it grades):

| Parameter | Value |
|---|---|
| `{num:a}`, `{num:a:10:50}` | a whole number 2-99, or in the range |
| `{prime:p}`, `{prime:p:50:250}` | a prime 11-97, or in the range |
| `{hex:k}`, `{hex:k:16}` | 32 hex digits, or the given number |
| `{word:w}` | a word |

The first occurrence with a range defines the parameter; later `{num:a}` show the same value. A calculation field is then
written `id=calc:formula`, for example `y=calc:modpow(g, a, p)` for Diffie-Hellman with `{prime:p:100:250}`, `{num:g:2:9}`
and `{num:a:2:50}` in the text. A formula has numbers, `'text'`, parameter names, `+ - * / %` (whole numbers) and these
functions, nothing else, so it cannot reach the server:

- numbers: `modpow(b, e, m)`, `modinv(a, m)`, `gcd(a, b)`, `mod(a, m)`;
- curves `y^2 = x^3 + ax + b` over a prime field: `ecmul(k, x, y, a, p)` and `ecadd(x1, y1, x2, y2, a, p)` give `x,y` or `O`;
- text and hashes: `md5`, `sha1`, `sha256`, `sha512`, `hex`, `b64`, `caesar(text, shift)`, `upper`, `lower`, `len`;
- bytes (hex text): `xor(a, b)`, `rc4(key, data)`, `aesround(n, key, block)` (the state after round n; 0 is the first
  AddRoundKey), `aesecb(key, data)`, `aescbc(key, iv, data)`; AES-128, -192 and -256, blocks of 16 bytes.

Numbers stay below 2^31 so the arithmetic is exact. The values are the same as in the workspace of `filter_cyberlab`
(AES, RC4, curves, Diffie-Hellman), so the student can calculate them there. Diffie-Hellman secrets in a
man-in-the-middle exercise are `modpow` too.

## Requirements

Moodle 4.5 to 5.3, PHP 8.2 or later, `filter_cyberlab` 0.3.0 or later.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

## License

GNU GPL v3 or later.
