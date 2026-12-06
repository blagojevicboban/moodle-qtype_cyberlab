# Changelog

## Unreleased

- Personal numbers in the question text: `{num:a}`, `{prime:p}`, `{hex:k}`, `{word:w}` (with optional ranges), different for
  every student and attempt.
- Calculation fields can be formulas, `id=calc:formula`: `modpow`, `modinv`, `gcd`, `mod`, `ecmul`, `ecadd`, `md5`, `sha1`,
  `sha256`, `sha512`, `hex`, `b64`, `xor`, `rc4`, `aesround`, `aesecb`, `aescbc`, `caesar`, `upper`, `lower`, `len`. Only these
  functions can run; the editing form refuses a formula that does not read correctly.
- AES (128, 192, 256) in PHP, round by round, as in the CyberLab workspace; tests against FIPS 197, NIST SP 800-38A and OpenSSL.
- Fixed: the Serbian (Cyrillic) help text of the steps had the keywords turned into Cyrillic (`{challenge:id}`, `minlength=`).
- Personal flag as a picture: the encoding "Picture" puts into `{challenge:id}` a small PNG made on the server (no GD needed) with the
  flag in the least significant bits of the red channel; different for every student and attempt.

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
