# Changelog

All notable changes to **[DD] RPG Suite** (`cv6/RPG`) are documented in this file.

## [1.0.0 Release Candidate 1] - 2026-12-31

### Added
- Public RPG Suite publisher directory and detail pages at `/rpg/publisher/` (Cards & Index view, BBCode description, Report, Search, Sitemap, AdminSearch, and EntityChooser) migrated from `[DD] Character Database`.
- Extension code events `cv6_rpg_publisher_list_providers` and `cv6_rpg_publisher_detail_sections` for modular publisher filters, badges, and detail sections.
- Optional ISO-3166-1 alpha-2 `country_code` field on publishers with localized names via `cv6\RPG\Data\Country` (`ext-intl` with English fallback), ACP dropdown/label, Export/Import support, and a compact colored logo status icon in the ACP publisher list.
- Dedicated `cv6Rpg / viewPublisher` permission (with default grant for the Administrative group and `cv6ManagePublisher` to `cv6ManageRpg` migration in `Setup.php`).
- Options `cv6RpgEnableGenre` (migrated from `[DD] Character Database`), `cv6RpgEnablePublisher`, and `cv6RpgPublisherViews`, plus public navigation entry `cv6RpgPublishers`.
- Added `[DD] Scene Board` (`cv6/SceneBoard`) to the AdminCP RPG Suite Ecosystem & Add-on Overview.

### Changed
- Raised required `[DD] - Core Library` dependency to `1.8.0+`.

## [1.0.0 Beta 3] - 2026-11-15

### Changed
- Redesigned the AdminCP RPG Suite Ecosystem & Add-on Overview (`admin.php?rpg/manager`) with dedicated `Installed` and `Available` version columns, concise `RC` version abbreviations, compact icon-only Resource links, unified status badges, and a block footer showing the last update check timestamp.
- Removed the redundant `RPG Suite options` link from the AdminCP side navigation.

## [1.0.0 Beta 2] - 2026-11-15

### Added
- Zero-credential remote version check on the AdminCP RPG Suite Ecosystem & Add-on Overview (`admin.php?rpg/manager`) with a 6-hour `simpleCache` TTL, update badges, and a manual "Check for updates" action.
- Right-hand sidebar widget position (`cv6_rpg_dashboard_sidebar`) and genre filter widget support across all dashboard positions on `/rpg/`.
- Dedicated `[DD] RPG Suite: Campaign Assets (BattleMaps & Handouts)` widget (`cv6_rpg_campaign_assets`) for the campaign overview page (`cv6_campaign_main`).

## [1.0.0 Beta 1] - 2026-11-08

### Added
- Standalone RPG domain platform for Genres (`xf_cv6_genre`) and Publishers (`xf_cv6_publisher`) with AdminCP management, sorting, and publisher JSON/ZIP export & import.
- Automatic style property management (`cv6Genre` group and `cv6Genre_<class>` properties) for genre pills, badges, and filters.
- AdminCP RPG Suite Ecosystem & Add-on Overview (`admin.php?rpg/manager`) displaying installed, disabled, and available RPG Suite modules with direct enable toggles and XFRM links.
- Public RPG Suite Dashboard (`index.php?rpg/`) with left-sidebar Genre filter across all genre-aware widgets (Settings, Campaigns, Characters, BattleMaps, Handouts, and Recent Dice Rolls).
- Modular bridge connecting `[DD] Character Database`, `[DD] Dice Roller`, `[DD] BattleMap Generator`, and `[DD] Handout Generator` (Setting primary wiresets, Campaign Forum wireset provisioning, rollable character attributes/skills, character-specific dice sets, campaign content linking, and In-Thread RPG Companion bar).
- CLI command `php cmd.php dd-rpg:sync-schema` and automatic add-on lifecycle listeners for non-destructive schema synchronization.
