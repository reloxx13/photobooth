# Photobooth agent guide

Follow this guide. [AGENTS.local.md](AGENTS.local.md) (if present) overrides defaults.

## Scope

- Implementer: **automatically** load [photobooth-coding](.agents/skills/photobooth-coding/SKILL.md) before editing code, config, scripts, or docs. Follow plan; update before deviating. Keep scope/compatibility unless changed. Update tests for behavior changes. Run plan checks and **automatically** run a final self-review with [photobooth-code-review](.agents/skills/photobooth-code-review/SKILL.md) before claiming done; report commands/results.
- Checker: **automatically** load [photobooth-code-review](.agents/skills/photobooth-code-review/SKILL.md) before reviewing. Review vs. plan. Read-only unless fixes requested. Blockers first; name missing tests.
- Skill sources/install: [recommended skills](.agents/docs/recommend-skills.md).

## Local workflow

- Setup, Docker, watchers, callbacks: [README.md](README.md).
- Host setup: `npm install`, `php bin/composer install`. Requirements/scripts: [package.json](package.json), [composer.json](composer.json).
- Sources: `assets/js/`, `assets/sass/`. Rebuild: `npm run build:gulp`. Leave generated `resources/js/`, `resources/css/` untouched.
- Translations: `resources/lang/`. Sort EN: `npm run format:lang`.
- Preserve user data/private files. No credentials/private keys in Git/logs.
- Admin, config, path, platform, UI changes: read [code patterns](.agents/docs/code-patterns.md).
- New Git worktrees: `.worktrees/<name>` (ignored in [.gitignore](.gitignore)), not sibling dirs.

## Checks

- Writing tests / choosing QA: read [test best practices](.agents/docs/test-best-practices.md).
- Review: read-only checks. `composer cgl` and `ddev qa` rewrite PHP. Full build runs formatters, writes `HEAD`, deletes `welcome/.skip_welcome`. `ddev pre-commit` runs full build + QA.

## Pull requests

- Use [.github/pull_request_template.md](.github/pull_request_template.md).
- Update docs on behavior/config changes; user-facing entries in [docs/changelog.md](docs/changelog.md) as appropriate.
