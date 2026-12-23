# Release Notes

## v4.4.0 - 2026-12-23

### What's Changed

* Discover package launchers automatically by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/72

**Full Changelog**: https://github.com/doppar/doppar/compare/v4.3.1...v4.4.0

## v4.3.1 - 2026-12-15

### What's Changed

* Redirect Inertia guests to the login page instead of returning 401 by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/71

**Full Changelog**: https://github.com/doppar/doppar/compare/v4.3.0...v4.3.1

## v4.3.0 - 2026-12-15

### What's Changed

* ci: test on PHP 8.6 by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/69
* Move error handling into the doppar/faultline package by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/70

**Full Changelog**: https://github.com/doppar/doppar/compare/v4.2.0...v4.3.0

## v4.2.0 - 2026-11-04

### What's Changed

* readme updated by adding ripple by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/67
* Add stateless and lottery options to the session configuration by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/68

**Full Changelog**: https://github.com/doppar/doppar/compare/v4.1.3...v4.2.0

## v4.1.3 - 2026-10-11

### What's Changed

* Drop pre-8.5 PDO MySQL constant fallbacks by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/66

**Full Changelog**: https://github.com/doppar/doppar/compare/v4.1.2...v4.1.3

## v4.1.2 - 2026-09-26

### What's Changed

* Delete composer.lock by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/65

**Full Changelog**: https://github.com/doppar/doppar/compare/v4.1.1...v4.1.2

## v4.1.1 - 2026-09-25

### What's Changed

* fix: added missing insight middleware by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/63
* remove hardcoded insight profiler middleware code by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/64

**Full Changelog**: https://github.com/doppar/doppar/compare/v4.1.0...v4.1.1

## v4.1.0 - 2026-09-25

### What's Changed

* (feat) add insight package to skeleton by [@rrr63](https://github.com/rrr63) in https://github.com/doppar/doppar/pull/61
* Implement Authable on User for multi-actor auth by [@sanzgrapher](https://github.com/sanzgrapher) in https://github.com/doppar/doppar/pull/62

### New Contributors

* [@sanzgrapher](https://github.com/sanzgrapher) made their first contribution in https://github.com/doppar/doppar/pull/62

**Full Changelog**: https://github.com/doppar/doppar/compare/4.0.1...v4.1.0

## 4.0.1 - 2026-09-19

### What's Changed

* Fix PHPUnit session driver to use supported file backend by [@xentixar](https://github.com/xentixar) in https://github.com/doppar/doppar/pull/58
* update test version check to 4.0.0 by [@xentixar](https://github.com/xentixar) in https://github.com/doppar/doppar/pull/54
* Update .gitignore to remove composer.lock and package-lock.json by [@xentixar](https://github.com/xentixar) in https://github.com/doppar/doppar/pull/59
* Update .gitignore to include schema/database.sqlite by [@xentixar](https://github.com/xentixar) in https://github.com/doppar/doppar/pull/60

**Full Changelog**: https://github.com/doppar/doppar/compare/4.0.0...4.0.1

## 4.0.0 - 2026-09-19

Doppar 4.0 is a major release. It targets PHP 8.5 and Symfony 8.1, ships a new application skeleton, and hardens the framework's security surface. It also brings attribute-driven DTO validation, a redesigned error page, and `env.toml` configuration.

Because this is a major version, some changes are breaking. Read **Breaking changes** before upgrading a 3.x app.

### Highlights

- **New application skeleton.** The folder layout is reorganised: `app/` → `src/`, `config/` → `runtime/config/`, `routes/` → `runtime/routes/`, `bootstrap/` → `runtime/`, `database/` → `schema/`.
- **`env.toml` replaces `.env`.** Environment configuration is now TOML-based. Copy `env.toml.example` to get started.
- **Symfony Mailer replaces PHPMailer.** `Mail` now runs on `symfony/mailer` with a new `config/mail.php`.
- **Attribute-based DTO validation.** Validate `#[BindPayload]` DTOs with constraint attributes: `#[NotBlank]`, `#[StringType]`, `#[Integer]`, `#[Length]` and `#[Between]`.
- **Redesigned error page** for development.
- **`ServiceProvider` is now `ServiceLauncher`.** Generate one with `php doppar make:launcher`.
- **A cleaner core.** `Router` depends on `GatewayInterface` instead of extending `App\Http\Kernel`, and the base path is injected through the `Application` constructor instead of a global `BASE_PATH` constant.
- **`vendor:publish` prompts** you to choose which launcher to publish.

### Security hardening

- **Encryption moves to AES-256-GCM (AEAD).** Existing AES-256-CBC ciphertexts still decrypt. This release also fixes an `APP_KEY` decoding bug.
- **Path traversal** fixed in `Storage` and `Support\File`.
- **Uploads are checked by content.** The `mimes` validation rule now inspects real file content, so spoofed MIME types are rejected.
- **SQL identifier injection** fixed in the query builder.
- **Mass assignment** fixed on `update()`.
- **Session ID regenerates** after a successful login.

### Fixes

- `Schema::table()` generated `CREATE TABLE` instead of `ALTER TABLE` on every driver.
- Fixed a DI resolution-order bug.
- `Model::__get()` no longer swallows `\Throwable`.
- Fixed `after_created` hook ordering.
- Fixed PostgreSQL enum type validation.
- Terminating callback dependencies are now resolved through the container.
- Fixed `base_path()` handling of absolute paths across platforms, which also fixes a crash in `Router::getControllerClasses()`.
- `response()->view()` now goes through the Odo rendering engine.
- Fixed 2FA QR code generation for `chillerlan/php-qrcode` v6.
- `Request::capture()` is now separate from superglobal reads.

### Breaking changes

| Area | What changed |
|---|---|
| PHP | Requires PHP **^8.5**. |
| Skeleton | Folder layout changed (see Highlights). Update `composer.json` autoload and your paths. |
| Environment | `.env` → `env.toml`. |
| Providers | `ServiceProvider` → `ServiceLauncher`; `make:provider` → `make:launcher`. |
| Attributes | Framework attributes moved out of `Phaseolies\Utilities\Attributes` (see below). |
| Mail | PHPMailer removed; update `config/mail.php` for Symfony Mailer. |
| Casting | `#[CastToDate]` removed. Use `#[ToDate]`. |
| Base path | The global `BASE_PATH` constant is removed. |

**Attribute namespaces**

| Attribute | New namespace |
|---|---|
| `#[Route]`, `#[Mapper]`, `#[Throttle]` | `Phaseolies\Support\Router\Attributes` |
| `#[Middleware]` | `Phaseolies\Middleware\Attributes` |
| `#[Bind]`, `#[Resolver]` | `Phaseolies\DI\Attributes` |
| `#[Transaction]` | `Phaseolies\Database\Attributes` |
| `#[Model]` | `Phaseolies\Database\Entity\Attributes` |
| `#[BindPayload]` | `Phaseolies\Http\Requests\Attributes` |

### Ecosystem

The first-party packages (Queue, Embeds, Guard, Flarion, Oauthic, Orion, Airbend, Bloom, Axios, Notifier, Insight, Twig-bridge) are released alongside the core.

### Upgrading

Documentation: https://doppar.com/versions/4.x/installation
What's new: https://doppar.com/versions/4.x/releases

**Full Changelog**: https://github.com/doppar/framework/compare/v3.26.6...v4.0.0

### What's Changed

* merged with 3.x to master by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/36
* Merge pull request #36 from doppar/3.x by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/37
* 4.x: introduce 4.x skeleton: by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/38
* Rename ServiceProvider to Launcher by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/39
* Route attribute namespace updated in 4.x by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/40
* Migrate Mailer from PHPMailer to Symfony Mailer (Doppar 4.x) by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/41
* bump welcome page docs version: by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/42
* runtime bootstrap and cleanup by [@xentixar](https://github.com/xentixar) in https://github.com/doppar/doppar/pull/43
* update default test: by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/44
* Fix SQLite file path in post-create-project command by [@xentixar](https://github.com/xentixar) in https://github.com/doppar/doppar/pull/45
* refactor: Router depends on GatewayInterface instead of extending Kernel by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/46
* Environment configuration switches from .env to env.toml by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/47
* .env to env.toml git test action hook by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/48
* minimize the comments from runtime/app.php by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/49
* welcome page updated for 4.x by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/50
* finalize the doppar 4.x version welcome page by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/51
* fix: database seeder namespace path: by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/52
* readme.md updated by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/53
* Boot the app once for PHPUnit by [@xentixar](https://github.com/xentixar) in https://github.com/doppar/doppar/pull/55
* updated README.md file by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/56
* set miminum stability to stable in composer.json by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/57

### New Contributors

* [@xentixar](https://github.com/xentixar) made their first contribution in https://github.com/doppar/doppar/pull/43

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.4.0...4.0.0

## v3.4.0 - 2026-04-30

### What's Changed

* Add explicit request termination lifecycle and terminable dispatch result by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/34

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.3.0...v3.4.0

## v3.3.0 - 2026-04-26

### What's Changed

* Readme.md updated by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/32
* adding frontend install command in composer file by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/33

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.2.3...v3.3.0

## v3.2.3 - 2026-04-04

### What's Changed

* adding some new validation rules by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/31

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.2.2...v3.2.3

## v3.2.2 - 2026-03-19

### What's Changed

* fix: 404 page not found issue after upgrading documentation site vite… by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/30

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.2.1...v3.2.2

## v3.2.1 - 2026-03-17

### What's Changed

* remove preInstall from composer.json file by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/29

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.2.0...v3.2.1

## v3.2.0 - 2026-03-14

### What's Changed

* tests.yml updated for cron test: by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/27
* multi actor authentication: by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/28

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.1.2...v3.2.0

## v3.1.2 - 2026-02-11

### What's Changed

* Fix: PHP 8.5 PDO MySQL Constant Deprecations (Backward Compatible) by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/26

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.1.1...v3.1.2

## v3.1.1 - 2026-01-29

### What's Changed

* unit test version update to 12.5 by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/25

**Full Changelog**: https://github.com/doppar/doppar/compare/3.1.0...v3.1.1

## 3.1.0 - 2025-12-14

### What's Changed

* \[Composer\] Always use latest framework version by [@rrr63](https://github.com/rrr63) in https://github.com/doppar/doppar/pull/24

### New Contributors

* [@rrr63](https://github.com/rrr63) made their first contribution in https://github.com/doppar/doppar/pull/24

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.0.1...3.1.0

## v3.0.1 - 2025-12-06

### What's Changed

* readme file updated by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/23

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.0.0...v3.0.1

## v3.0.0-beta.5 - 2025-11-27

### What's Changed

* jit variable remove from .env by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/20
* Fix: Prevent “Headers Already Sent” Error Caused by BOM/Whitespace in Config Files by [@abdulmajidcse](https://github.com/abdulmajidcse) in https://github.com/doppar/doppar/pull/21

### New Contributors

* [@abdulmajidcse](https://github.com/abdulmajidcse) made their first contribution in https://github.com/doppar/doppar/pull/21

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.0.0-beta.4...v3.0.0-beta.5

## v3.0.0-beta.4 - 2025-11-22

### What's Changed

* Introducing \[odo\] template engine for doppar by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/19

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.0.0-beta.3...v3.0.0-beta.4

## v3.0.0-beta.3 - 2025-11-22

### What's Changed

* veriry 2fa user middleware updated and increase security by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/18

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.0.0-beta.2...v3.0.0-beta.3

## v3.0.0-beta.2 - 2025-11-21

### What's Changed

* adding verify 2fa user middleware to increase security by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/17

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.0.0-beta.1...v3.0.0-beta.2

## v3.0.0-beta.1 - 2025-11-03

### What's Changed

* version 3.0.0 composer.json by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/16

**Full Changelog**: https://github.com/doppar/doppar/compare/v3.0.0-beta.0...v3.0.0-beta.1

## v3.0.0-beta.0 - 2025-11-01

### What's Changed

* README.md updated by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/14
* exists_in new input validation key by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/15

**Full Changelog**: https://github.com/doppar/doppar/compare/2.5.6-beta.4...v3.0.0-beta.0

## 2.5.6-beta.4 - 2025-10-23

### What's Changed

* Entity ORM namespace added by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/13

**Full Changelog**: https://github.com/doppar/doppar/compare/2.5.6-beta.3...2.5.6-beta.4

## 2.5.6-beta.3 - 2025-10-20

### What's Changed

* postgresql database driver supported by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/12

**Full Changelog**: https://github.com/doppar/doppar/compare/2.5.6-beta.2...2.5.6-beta.3

## 2.5.6-beta.2 - 2025-10-18

This update introduces a before-exception hook that enables logging of exceptions before they are thrown in the Doppar application.

It enhances observability and debugging by capturing exception context at the earliest possible stage.

With this change, developers can now easily handle exceptions at the application level, allowing for more flexible and consistent error management.

This update enhances session input handling by preventing sensitive user data, such as passwords and other important fields, from being stored in the session

The list of excluded fields is now configurable via config/app.php, allowing developers to easily customize it based on their application’s security requirements.

Benefits

Enhanced Security: Prevents exposure of confidential data in session storage.
Better Maintainability: Centralized exclusion list for sensitive fields.

```

"exclude_sensitive_input" => [
        'password',
        '_insight_redirect_chain'
],



























```
### What's Changed

* \[feat\] before-exception hook for improved exception logging by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/10

**Full Changelog**: https://github.com/doppar/doppar/compare/2.5.6-beta.1...2.5.6-beta.2

## 2.5.6-beta.1 - 2025-10-16

### What's Changed

* composer.json updated for beta environment by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/9

**Full Changelog**: https://github.com/doppar/doppar/compare/2.5.6-beta...2.5.6-beta.1

## 2.5.6-beta - 2025-10-16

### What's Changed

* composer.json updated for beta environment by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/8

**Full Changelog**: https://github.com/doppar/doppar/compare/2.5.5...2.5.6-beta

## 2.5.5 - 2025-10-15

### What's Changed

* Skeleton by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/7

**Full Changelog**: https://github.com/doppar/doppar/compare/2.5.4...2.5.5

## 2.5.4 - 2025-10-15

### What's Changed

* Adding sqlite for default database driver by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/6

**Full Changelog**: https://github.com/doppar/doppar/compare/2.5.3...2.5.4

## 2.5.3 - 2025-10-14

### What's Changed

* email and welcome page updated: by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/5

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.5.2...2.5.3

## v2.5.2 - 2025-10-10

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.5.1...v2.5.2

## v2.5.1 - 2025-10-09

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.5.0...v2.5.1

## v2.5.0 - 2025-10-06

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.4.9...v2.5.0

## v2.4.9 - 2025-10-02

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.4.8...v2.4.9

## v2.4.8 - 2025-09-15

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.4.7...v2.4.8

## v2.4.7 - 2025-09-11

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.4.6...v2.4.7

## v2.4.6 - 2025-09-10

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.4.5...v2.4.6

## v2.4.5 - 2025-08-10

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.4.4...v2.4.5

## v2.4.4 - 2025-08-05

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.4.3...v2.4.4

## v2.4.3 - 2025-08-02

### What's Changed

* auth model dynamic by [@techmahedy](https://github.com/techmahedy) in https://github.com/doppar/doppar/pull/4

### New Contributors

* [@techmahedy](https://github.com/techmahedy) made their first contribution in https://github.com/doppar/doppar/pull/4

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.4.2...v2.4.3

## v2.4.2 - 2025-07-25

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.4.1...v2.4.2

## v2.4.1 - 2025-07-19

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.4.0...v2.4.1

## v2.4.0 - 2025-07-12

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.3.9...v2.4.0

## v2.3.8 - 2025-06-27

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.3.7...v2.3.8

## v2.3.7 - 2025-06-21

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.3.6...v2.3.7

## v2.3.5 - 2025-05-31

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.3.3...v2.3.5

## v2.3.4 - 2025-05-29

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.3.3...v2.3.4

## v2.3.3 - 2025-05-28

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.2.6...v2.3.3

## v2.3.2 - 2025-05-28

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.3.1...v2.3.2

## v2.2.9 - 2025-05-26

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.2.6...v2.2.9

## v2.2.6 - 2025-05-25

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.2.3...v2.2.6

## v2.2.5 - 2025-05-25

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.2.3...v2.2.5

## v2.2.4 - 2025-05-24

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.2.3...v2.2.4

## v2.2.3 - 2025-05-23

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.1.9...v2.2.3

## v2.2.1 - 2025-05-22

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.1.9...v2.2.1

## v2.1.9 - 2025-05-21

**Full Changelog**: https://github.com/doppar/doppar/compare/v2.1.5...v2.1.9

## Unreleased
