---
name: photobooth-coding
description: Implement features, fix bugs, or refactor Photobooth. Trace entry point, preserve config/platform behavior, verify changed path.
---

# Photobooth coding

Follow `AGENTS.md` and `AGENTS.local.md` (local overrides defaults). Read plan. Check working tree before editing; keep unrelated changes/local config. Git/remote actions only if authorized.

## Skills

Load closest catalog skill; if missing, continue and report gap.

- `lean-build`: features/integrations.
- `surgical-patch`: confirmed defects/narrow changes (fix owning layer).
- `safe-refactor`: behavior-preserving refactors (baseline first).
- `diagnosing-bugs`: unclear cause (find failing boundary first).
- `test-audit`: add/change/remove tests (one focused regression test).
- `subagent-workflow`: delegation requested/required.

## Workflow

1. Identify expected behavior, entry point, callers, owning layer. Trace affected layers before edit.
2. Config: trace `src/Configuration/Section/` -> `lib/configsetup.inc.php` -> consumer. Keep stored keys on admin moves. Compatible defaults. Preserve auth, CSRF, stale-form checks.
3. Frontend: edit `assets/js/`, `assets/sass/`, templates. Build with `npm run build:gulp` (`build:sass` / `tw:admin` for Sass/admin Tailwind). Target PHP 8.4.1+ / Node 24+ (`composer.json`, `package.json`). Reuse path/URL/platform helpers. Check [supported platforms](../../../docs/install/supported_platformscand_cameras.md) for OS-dependent commands/hardware.
4. Read [code patterns](../../docs/code-patterns.md) and [test best practices](../../docs/test-best-practices.md) when relevant.
5. Run relevant `AGENTS.md` checks (`php bin/composer` if `composer` absent; `composer phpunit` = `tests/Unit/`, `node --test tests/js/*.test.cjs`). Check UI in DDEV (`https://photobooth.ddev.site:9443/`, HTTP `:9080`) + visible Chrome; if `ddev` missing from `PATH`, run local checks and report gap. Rerun original failure case. Run a quick self-review with `photobooth-code-review` before claiming done. Reuse valid results.
6. Update docs/changelog for changed behavior/settings. Keep schema `min`/`max` aligned with admin UI slider bounds. Report changes, actual results, platform/device/browser gaps.

## Gotchas

- **Overlays/stages:** Mount `.sidenav` directly under `<body>`, never inside `.stage--result` (breaks `position: fixed`). Never keep two `.stage` elements active at once; deactivate and restore.
- **Re-rendering:** `api.renderPic()` fires `print.auto` + `commands.post_photo`. Pass `{ skipAutoPrint: true, skipPostCommand: true }` when swapping variants of processed photo.
- **AdminInput:** `renderInput()` already calls `htmlspecialchars()`; never pre-escape with `htmlentities()`. `note` renders only for checkboxes.
- **Config/themes:** Register new sections in `PhotoboothConfiguration.php` (else Symfony Config strips silently). Mark event fields `'data-theme-field' => 'true'`.
- **CLI workers/paths:** Dynamic image endpoints (`api/randomImg.php?dir=...`) may lack leading slash and cannot be HTTP-fetched from CLI workers; resolve locally with path validation. Guard `PHP_BINARY` with `PHP_SAPI === 'cli'`; use `bypass_shell => true` for detached Windows `proc_open`.
- **JSON/secrets:** Never trust client-supplied base URLs with stored secrets. Verify HTTP status, `res.ok`, and payload keys between JS and API. Never leak Basic Auth credentials in process `argv` (`ps`); strip `url(...)` wrappers, preserve `base_path` prefixes, reject CRLF/null bytes, and match peer duplicate-query semantics (e.g. Go uses first param).
- **Background workers & `/tmp`:** Never use unlocked token files (TOCTOU) or predictable paths in shared `/tmp`. Use a private `0700` dir under `var/run/` plus a `.lock` file with `flock` around check + side effect + unlink. Poll loops must check cancellation token and exit without acting on unreachable APIs. Prefer POSIX `sh -c`, verify required binaries (`nohup`, `curl`, `flock`) before returning `true`, and check command exit codes alongside output file existence. Avoid calling persistent config-mutating APIs from ephemeral timers without an opt-out flag (e.g. `persist=false`). Account for Apache/php-fpm `KillMode=control-group` stopping children on reload.
- **External/binary parsing & tests:** Never raw-byte-scan structured formats (e.g. JPEG); parse marker segments by length. On `/proc` or OS scans, fail closed on non-`ENOENT` errors and truncated lines. Keep concurrency tests deterministic (barriers/`synctest`, never arbitrary `time.Sleep`) and test failure/boundary paths.
