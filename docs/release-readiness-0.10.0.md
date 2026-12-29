# Content Trees 0.10.0 release readiness

Verified and published 28 October 2026 as **WordPress.org SVN revision 3771698**, author `ulfben`. The first commit attempt was atomically rejected because WordPress.org forbids `tags/0.10.0/tags/`. The internal provider directory was renamed from `tags/` to `tag/`, and its registration, widget include, delivery allowlist and tooling paths were updated. The public Tags block/widget/shortcode names are unchanged. This correction and the earlier release-tooling changes remain local in Git; the preceding GitHub source is [`f6ab772`](https://github.com/ulfben/Content-Trees/commit/f6ab7728b9a4491fedf2ee13f6b8b6c787b626c8). The readme and artwork are unchanged.

## Local upload preview

The corrected upload preview in `dist/svn-upload/` contains:

| Location | Contents |
| --- | --- |
| `trunk/` | 29 allowlisted installable files, with `content-trees.php` directly inside trunk |
| `tags/0.10.0/` | The same 29 files, with identical SHA-256 hashes |
| `assets/` | Four screenshots and two banners, outside the plugin download |

`dist/svn-upload.manifest.json` records hashes for all 64 files. Its SHA-256 is `3425b2305ea85dea1813ffb714a39cd71c77e9ff41163054e2520143437afa52`. No dependencies, tests, playground files, tooling or GitHub README are included in the plugin trees. The earlier `dist/svn/` preview and manifest are retained as rejected-attempt evidence and must not be uploaded.

The corrected release was committed to `https://plugins.svn.wordpress.org/content-trees` with the owner's explicit authorization. A fresh export of revision 3771698 in `dist/svn-published-r3771698/` matches all 64 manifest hashes. All six published PNGs have `svn:mime-type=image/png`, and the SVN working copy at workspace `svn/content-trees/` is clean. No ZIP was built locally and no Git push was made.

The [public plugin page](https://wordpress.org/plugins/content-trees/) returns HTTP 200, and the WordPress.org Plugin API reports version 0.10.0 with WordPress 6.3 / PHP 7.4 requirements. The [generated download](https://downloads.wordpress.org/plugin/content-trees.0.10.0.zip) is available and contains exactly 29 installable files; every file hash matches the published tag. A downloaded verification copy is retained at `dist/wordpressorg-0.10.0-r3771698.zip`.

## Checks completed

- Plugin header, runtime constant, all four block versions, evaluated editor asset versions and readme stable tag agree on **0.10.0**.
- `readme.txt` has matching WordPress/PHP requirements, GPL license, contributor, five tags, a short description below 150 characters, the current changelog and four consecutively numbered screenshot captions. The generated Markdown copies retain their screenshot images and match the readme.
- All screenshots were visually inspected against their captions: Archive, Pages, Categories, Tags. Each is a valid 1120×650 PNG (approximately 27–35 KB). Both banners were visually inspected: valid PNGs at exactly 772×250 and 1544×500 (approximately 42–45 KB). Filenames, image encodings and file sizes pass directory checks. A custom icon is absent and optional.
- PHP syntax, encoding, metadata, disposable-test bootstrap guards, PHPCompatibility/WPCS, ESLint and Prettier pass. WPCS retains one existing `tax_query` performance warning and no errors.
- After the internal Tags folder correction, the full integration suite passes on both local WordPress 7.1.3 / PHP 8.5.11 and WordPress 6.3 / PHP 7.4.33, including taxonomy count-cache checks, cache cleanup and multisite uninstall behavior.
- All five browser suites pass: taxonomy baseline, controls and loading; Pages; Archive. These include navigation without JavaScript, keyboard/touch controls, independent instances, complete lists, retries, announcements and safe links. This is not a manual screen-reader certification.
- Normal WordPress loading from a separate delivery directory registers all four blocks/widgets/shortcodes. Delivery hashes and exact file set, registered scripts/styles, sidebar rendering and Archive REST responses pass.
- Runtime-enabled **Plugin Check 2.1.0 on the corrected staged `trunk/`** reports **0 errors and 3 warnings**. The warnings are performance advisories for exclusion queries in Archive and taxonomy code, and `tax_query` in taxonomy code. They are retained without suppression. Raw findings/environment are in the workspace's ignored `maintenance/check-results/content-trees/plugin-check/20261028-222217-345/`. WP-CLI also emits a PHP 8.5 deprecation from its bundled dependency, outside the plugin.
- [GitHub Actions run 40763153794](https://github.com/ulfben/Content-Trees/actions/runs/40763153794) passes on the reorganized commit: coding standards, WordPress 6.3 / PHP 7.4, latest WordPress / PHP 8.5 with browser checks, and Plugin Check. The additional local release-tooling changes have not been pushed to GitHub.

## Structure-related fixes

The public build allowlist was already updated for the new folders. The older workspace packaging helper was not: it still read the prototype and its nine Archive-only files. It now resolves the standalone repository and consumes the same 29-file allowlist. Its `-ValidateOnly` path passes; no ZIP was built.

The workspace package smoke checker no longer pins 0.7.0 or assumes root-level renderers/assets. The version helper accepts 0.x.y and updates `archive/block.json`. The readme generator preserves screenshot embeds and supports `--check`. ESLint applies Node globals to CommonJS development scripts as well as JS/MJS, so the existing untracked playground no longer makes lint fail.

The repository now provides `composer check:release` and `php tools/prepare-svn.php`, with release validation added to CI. Validation compares the allowlist with every runtime file in the six implementation/shared directories and checks the readme and artwork. A workspace guard test verified that omitting a runtime file, introducing a nested `tags/` path, removing a screenshot, giving a banner incorrect dimensions or changing the stable tag fails validation. Preparing from a relocated copy succeeds; preparing over an existing preview fails without changing its manifest.

## Publication evidence

The ignored workspace folder `maintenance/check-results/content-trees/svn-release-0.10.0/` contains the rejected transaction output, corrected SVN status, successful commit output, current/minimum integration logs, published image properties and hash-verification result. Keep the manifest outside SVN. Never modify the published version tag.

See the official [SVN guide](https://developer.wordpress.org/plugins/wordpress-org/how-to-use-subversion/), [artwork rules](https://developer.wordpress.org/plugins/wordpress-org/plugin-assets/) and [readme rules](https://developer.wordpress.org/plugins/wordpress-org/how-your-readme-txt-works/).
