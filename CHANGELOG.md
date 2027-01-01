# Changelog

## 1.1.0 (2027010101), 2027-01-01

- New option *Lab Tutor hints* of a question: with the plugin `local_labtutor` 0.8.0 or later installed and switched on, students can ask for hints on that question, also in a quiz. Off by default. The option is kept in Moodle XML and in backups.

## 1.0.0 (2027010100), 2027-01-01

- Graduated from beta to `MATURITY_STABLE` (1.0.0) alongside `filter_cyberlab` 1.0.0.

## 0.4.1 (2026122800), 2026-12-28

- Fixed: a question with a calculation step could not be opened in a quiz ("Class grader not found").
- The exercises in the example questions (`examples/zis-4`) are shown again; they used an old form of the embed.
- Tests that render every step type and grade an attempt with personal numbers.

## 0.4.0 (2026122700), 2026-12-27

- Improved authoring form: localized names for all 11 CyberLab modules, per-step validation errors reported on the exact failing step field (`stepform::validate_indexed()`), and an "Insert syntax example" helper (`form-lazy.js`) for every step type.
- Enabled full Moodle Plugin CI unconditionally (removed obsolete `CYBERLAB_MOODLE_CI` gate), added `stepform_test` and `privacy_test`, updated `description.html` with all 4 plugins, and promoted maturity to `MATURITY_BETA`.

## 0.3.1 (2026-12-25)

- Import of Moodle XML: white space between two characters that need escaping (for example a space between `&` and `<`, or a line break between two HTML tags) was lost. The export now writes every field in a `<text>` element. Files of earlier versions can still be imported, without PHP warnings.

## 0.3.0 (2026120600), 2026-12-06

- Personal numbers in the question text: `{num:a}`, `{prime:p}`, `{hex:k}`, `{word:w}` (with optional ranges), different for
  every student and attempt.
- Calculation fields can be formulas, `id=calc:formula`: `modpow`, `modinv`, `gcd`, `mod`, `ecmul`, `ecadd`, `md5`, `sha1`,
  `sha256`, `sha512`, `hex`, `b64`, `xor`, `rc4`, `aesround`, `aesecb`, `aescbc`, `caesar`, `upper`, `lower`, `len`. Only these
  functions can run; the editing form refuses a formula that does not read correctly.
- AES (128, 192, 256) in PHP, round by round, as in the CyberLab workspace; tests against FIPS 197, NIST SP 800-38A and OpenSSL.
- Fixed: the Serbian (Cyrillic) help text of the steps had the keywords turned into Cyrillic (`{challenge:id}`, `minlength=`).
- Personal flag as a picture: the encoding "Picture" puts into `{challenge:id}` a small PNG made on the server (no GD needed) with the
  flag in the least significant bits of the red channel; different for every student and attempt.
- Partner Vigenere encoding (`vigenere`) for `dynamic_flag` (simulated partner key and ciphertext per student).
- New graded step types: `hash_crack` (personal MD5 or salted SHA-256 hash list via `{hashes:id}`), `matrix` (access control matrix triples), and `order` (ordered sequence of items).
- Moodle XML question bank for the 2024 curriculum in `examples/zis-4/` (excluded from release ZIPs via `.gitattributes`).

## 0.2.1 - 2026-12-05 (stable)
- The question type icon is the lock, as in the TinyMCE plugin.

## 0.2.0 (2026120304), 2026-12-03

- Phase 4: graded steps checked on the server: flag, personal flag, select items, code fix, calculation and password policy,
  with weights that add up to 100 and partial credit.
- `{challenge:id}` shows every student a different cipher text (Caesar, Base64 or hex) of the personal flag, `{ip:name}` a
  personal address from a documentation range.
- Editing form with a row per step and validation. Per-step feedback that never shows the expected value.
- Fixed: the attempt nonce was not set when an attempt started, so the personal flag could not be graded.
- PHPUnit tests for the grader, the form conversion and a full attempt.

## 0.1.0 (2026120301), 2026-12-03

- Phase 0: scaffold, the generator of per-student values, the verifier, backup and restore.
