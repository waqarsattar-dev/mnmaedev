---
# Project Progress Log

## Last Updated

2026-05-05 — Milestone 1 foundation scaffold completed in repo.

## Current State

- **Working:** Local WordPress install (Laragon); custom block theme `custom-site-theme` and plugin `custom-site-core` scaffolded; `theme.json` design tokens; required HTML templates and template parts; `DISALLOW_FILE_EDIT` in `wp-config.php`; documentation under `docs/`; Git repository initialized.
- **Created/modified paths:**
  - `wp-content/themes/custom-site-theme/` (full theme tree)
  - `wp-content/plugins/custom-site-core/` (plugin shell)
  - `docs/` (Milestone 1, bilingual URLs, sitemap, WP Engine, staging, design reference)
  - `.gitignore`
  - `wp-config.php` (hardening constants)
  - `PROGRESS.md`
- **Architecture:** Presentation in theme; all future CPTs/blocks/bilingual logic in `custom-site-core`.

## What Was Done This Session

- Initialized **custom-site-theme** as a block theme with `style.css`, `functions.php`, `theme.json` (navy-led palette, typography, spacing, layout widths), `assets/css/global.css`, empty `assets/js`, `fonts`, `images`, `patterns/`.
- Added all required **templates** (`front-page`, `page`, `single`, `index`, `archive`, CPT singles/archives, `404`, `search`) and **template parts** (`header`, `mobile-header`, `footer`, `language-switcher`, `breadcrumb`, `cta-band`, `trust-strip`, `proposal-form`).
- Initialized **custom-site-core** plugin with bootstrap class and placeholders for `blocks/` and `languages/`.
- Applied baseline **admin hardening**: `DISALLOW_FILE_EDIT`, optional `WP_ENVIRONMENT_TYPE` default `local`.
- Documented **`/ar/`** URLs, **sitemap**, **WP Engine** (no Redis assumptions, cache exclusions), **staging**, **wireframe design reference** (pending HTML files), **Milestone 1 checklist**.
- Ran **`git init`** at project root.

## In Progress / Half Done

- **Remote Git:** Add `origin` and push (client-hosted or GitHub/GitLab).
- **Staging on WP Engine:** Create environment and deploy; activate theme + plugin.
- **Wireframes:** Add canonical HTML to `docs/wireframes/` when provided.

## Next Steps (Do This First When You Return)

1. `git remote add origin <url>` and push (decide whether to track full WordPress core or only `wp-content` + `docs` — see below).
2. In wp-admin (or WP-CLI): activate **Custom Site Theme** and **Custom Site Core**.
3. Create WP Engine staging; apply cache exclusions from `docs/WP-ENGINE.md`.
4. Begin Milestone 2: CPTs/taxonomies, bilingual routing, custom blocks.

## Known Issues / Blockers

- **Wireframe HTML** not yet in repo — `docs/DESIGN-REFERENCE.md` records this.
- **`wp-config.php`** contains environment-specific settings; for shared/public repos prefer `wp-config-sample.php` + env vars and keep secrets out of Git.

## Key Decisions & Context

- **Lean `theme.json`:** Single accent color; no default palette/gradients; custom font sizes disabled to reduce editor breakage until patterns lock layouts.
- **Git scope:** Repository initialized empty; first commit should be intentional (either full site including core or subtree policy).

---
