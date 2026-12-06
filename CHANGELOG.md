# Changelog

## Unreleased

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
