---
name: photobooth-code-review
description: Review Photobooth PRs, branches, or local diffs. Trace changes and verify with DDEV, tests, or browser.
---

# Photobooth code review

Follow `AGENTS.md` and `AGENTS.local.md` (local overrides defaults). Read review plan. Full review: full diff vs. base. Follow-up: new changes + open findings vs. current code. Record PR base, head, comments, CI. Match results to reviewed head.

## Skills

Load applicable catalog skills; if missing, continue and report gap.

- `ponytail:ponytail-review`: review + prioritize confirmed findings.
- `test-audit`: changed tests / regression test.
- `diagnosing-bugs`: unclear failure cause.
- `verify-and-stop`: verification-only or post-fix checks.
- `superpowers:receiving-code-review`: assess/address feedback.
- `subagent-workflow`: delegation requested/required (assign browser owner first).
- `lat-md`: project graph if present, else read docs directly.

## Checks

- **Config/admin:** Trace `lib/configsetup.inc.php` + `resources/lang/` -> `api/admin.php` + `ConfigurationService` -> consumer. Check new defaults vs. old configs. Moves: verify section, translation keys, form name separately.
- **i18n / no hardcoded strings:** Reject hardcoded user-facing strings in PHP (`lib/configsetup.inc.php` labels, select `options`, `placeholder`, notes), templates, JS UI/tooltips, and user-facing API errors; require `resources/lang/` keys via `$languageService->translate()` / `photoboothTools.getTranslation()` (check EN/DE parity; note JS/API fallbacks separately only if translations cannot load).
- **UI:** Trace `template/` or `assets/` to rendered page. Use DDEV + visible Chrome across states/viewports. Compare positions with overlays shown/hidden if layout must stay fixed. Decode rendered QR locally when in scope.
- **Capture/print/upload:** Trace entry point -> output. Check auth + input validation at public boundaries, exit codes alongside file existence, and whether ephemeral actions trigger persistent side effects (e.g. config writes on disk). Use local/demo data. Report hardware/service gaps.
- **Deep bug checklist:** Check for TOCTOU races around unlocked token/state files (require `flock` across check + side effect + delete), predictable paths in shared `/tmp` (prefer `0700` dir under `var/run/`), poll loops missing cancellation/failure exits, `bash` vs POSIX `sh` / missing-binary silent failures returning `true`, `KillMode=control-group` killing detached workers on reload, URL parsing gaps (`url(...)`, `base_path`, IPv6, duplicate query params, Basic Auth leaked in `ps`), raw-byte scans on structured binary formats (e.g. JPEG markers), `/proc`/OS scans failing open on non-`ENOENT` or truncated lines, schema-vs-UI `min`/`max` mismatches, and non-deterministic `time.Sleep` tests or untested error paths.
- **Platforms:** Read `docs/install/supported_platformscand_cameras.md`. Trace OS branches, paths, filenames, shell quoting, commands/options, processes, devices. Check native Windows and WSL separately if paths differ. Name platform + failure case. Report missing checks.
- **Changelog:** Check `docs/changelog.md` for new/user-facing changes under right heading (incl. outside diff). Report gaps; edit only if authorized.
- **Verification (read-only):** Match `.github/workflows/build.yml` (PHP 8.4/8.5/8.6, Node 24, Python 3.11), `gulp_sass.yml`, `linters.yaml` (`pre-commit`: `check-yaml`, `end-of-file-fixer`, `trailing-whitespace`, `black`, `shellcheck`). Report missing tools (e.g. `ddev` not on `PATH`).
  - **PHP:** `composer lint`, `composer cgl:ci`, `composer phpstan`, `composer phpunit` (`tests/Unit/` only; fallback `php bin/composer` or `php -l <file>` if `tools/` missing).
  - **JS/CSS/Lang:** `npm run eslint`, `npx prettier --check` on changed `assets/js/` + `assets/sass/`, `node --test tests/js/*.test.cjs` when touching JS tests/server. Check `resources/lang/*.json` key order read-only (never run `node scripts/sort-json.js` or `npm run format:lang`: overwrites in place). Skip mutating `npm run format`, `npm run build`, `composer cgl`. Run `npm run build:gulp` / `build:sass` / `tw:admin` only to verify built output; confirm no stray diffs in `resources/`.
  - **Shell:** `bash -n install-photobooth.sh` (+ `shellcheck` if installed).
  - **Git:** Verify clean `git status --porcelain` (ignore pre-existing unrelated changes). Distinguish baseline diffs from PR regressions.

## Report

- Match request language. Blockers first, then confirmed findings by severity: file:line, scenario, impact, coverage gaps, commands actually run + results.
- **Contributor PRs:** Check existing comments for duplicates. Blockers -> recommend **Request changes** with impact/repro. Non-blockers -> suggest inline comments if useful.
- Review-only: report only. Fixes requested: patch agreed checkout + rerun affected checks. Commits/pushes/comments/reviews/merges only if authorized.
