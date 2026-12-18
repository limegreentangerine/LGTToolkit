# Changelog

## [1.2.1] - 2026-12-18

### Fixed

- Section: an empty file or page ID no longer causes a type error. `getFile()` and `getPage()` return `false` when no ID is set.

## [1.2.0] - 2026-12-16

### Added

- Button, Content w/ Side Title and Manual Nav: choose a link type (Internal, External, File Download, Youtube Video or Vimeo Video), as in the Section block. The shared rules are in `LgtToolkit\Block\LinkType`.
- Button: the Page Anchor list includes anchors inside stacks.

### Changed

- Button, Content w/ Side Title and Manual Nav: the link type sets the target, as in Section. Internal and file links open in the same tab; external, YouTube and Vimeo links open in a new one.
- Button: removed the "Open in new Window" checkbox.

### Fixed

- Button: the Page Anchor link type never appeared, because it looked for the wrong block handle.
- Button: a previously selected page no longer overrides a chosen file.
- Section: external links typed without `http://` no longer become broken relative links. Existing blocks are fixed without re-saving.
- Button and Manual Nav: links starting with `/`, `#` or `?` no longer have `http://` added when saved. Manual Nav also accepts `mailto:` and `tel:` links.
- Anchor Menu: no longer drops anchors that share a position number with another area or stack.
- Anchor Menu: no longer crashes when the page references a deleted stack.

### Upgrade note

- Run the package upgrade: Content w/ Side Title and Manual Nav have new database columns, and saving a Manual Nav fails without them.
- Existing buttons with internal or file links used to open in a new tab and now open in the same tab.
- Anchor menus that were dropping anchors will now show them, and anchors in stacks may change position.
- Custom Content w/ Side Title templates that only use `$page` need updating to use `$link` and `$target` to show the new link types.

## [1.1.7] - 2026-12-16

### Security

- Blocks: escape plain-text values (titles, names, button text, links, file names, colours and style classes) in the block views, Video templates, and Ajax page/file list cards. Rich text fields are unchanged.
- Section, Button and Manual Nav: only output links that are relative or use http, https, mailto or tel, so `javascript:` links are dropped. The check is in `LgtToolkit\Block\SafeUrl`.
- Section: the title size can only produce `h1` to `h6`, falling back to `h3`.
- Manual Nav edit form: escape saved external URLs before printing them into JavaScript.

### Upgrade note

- HTML typed into plain text fields, such as Blockquote quotes, titles and button text, now displays as text.

## [1.1.6] - 2026-12-15

### Fixed

- Slideshow: clicking pagination items or arrows no longer stacks autoplay timers, which made slides skip.
- Slideshow: a user scroll, swipe, click or key press restarts the autoplay countdown, so autoplay can't move the track mid-gesture.

## [1.1.5] - 2026-12-04

### Fixed

- Slideshow: the active pagination item now follows the track's scroll position when it is swiped or scrolled, not only when a pagination item or button is clicked. Works without `scrollend` support.
- Slideshow: removed a leftover `console.log`.

## [1.1.4] - 2026-12-01

### Fixed

- `lgt_content_side_title` and `lgt_content_site_attribute` edit forms: resolve the rich text editor with `app('editor')` instead of `$this->app`, which is not available in the block form view.

## [1.1.3] - 2026-12-01

### Changed

- Moved the `Redirection`, `SupportTicket`, `SupportTicketQueueItem` and `SupportTicketQueueAttachment` entities from `src/Concrete/Entity` (`Concrete\Package\LgtToolkit\Entity`) to `src/Entity` under the `LgtToolkit\Entity` namespace (support ticket entities in `LgtToolkit\Entity\SupportTicket`).

### Fixed

- Composer no longer warns that classes in `src/Concrete` do not comply with PSR-4: the folder is excluded from Composer's classmap (Concrete's package autoloader loads it).

## [1.1.2] - 2026-11-24

### Added

- Support tickets: **Dashboard > Support** (`/dashboard/support`) and a **Report a problem** toolbar button let users send a ticket, with diagnostics attached, to the helpdesk portal API. Tickets that can't be delivered are queued (`LgtSupportTicketQueue`) and retried only by the `lgt_support_retry` task, scheduled under Dashboard > System & Settings > Automation, with backoff, expiry and locking. Settings come from the site's `.env` (see `.env.example`); **Dashboard > LGT Toolkit > Support Settings** shows them read-only. Disabled on non-production sites unless `LGT_SUPPORT_ENABLED_NON_PRODUCTION=true`.
- **Dashboard > Support > All Tickets** (`/dashboard/support/tickets`), super user only: every ticket submitted through the site (`LgtSupportTickets`, including the message), kept for 12 months. Sortable, filterable search list (standard `src/Search` classes) with a detail view per ticket. Each delivered ticket links to its page in the portal (the `url` from the API response, kept only when it is on the portal's own host).
- Ticket categories: Something's broken, Content help and Change request.
- `composer check` script (format check and tests), which the CodeStandards workflow already ran.

### Changed

- Updated ClassKit to 2.0.3.

### Fixed

- `lgt_mail` service on Concrete 9.5: the error list is initialised per call (it was a fatal uninitialised typed property); templates resolve via the package path or `DIR_APPLICATION`, falling back to the toolkit's `mail/` templates; failed sends and exceptions return HTTP 500 instead of using exception codes as the status; core now sets the default From address and name; `{{base_url}}` uses the canonical URL rather than the request host.

### Security

- The support form only loads a specific page version for users who can view page versions; others get the live version, so unapproved drafts can't leak through the prefilled page or diagnostics.
- Stored page and portal URLs are only rendered as links when they are `http(s)`.

## [0.0.12] - 2026-10-20

### Added

- Redirections dashboard page (`/dashboard/lgt_toolkit/redirections`) to add, edit, delete and CSV-import 301/302 redirections to pages (default 302). Each rule is also stored as an additional PagePath on the destination page; a request middleware serves the rule so 302s are honoured. The list uses the standard paginated, sortable, filterable search classes (`src/Search`).

## [0.0.10] - 2026-10-19

### Changed

Updated ClassKit dependency to ^2.0

## [0.0.9] - 2026-10-08

### Added

- Expanded PHPUnit regression coverage for slideshow configuration and rendering, AJAX endpoints, mail templates, social sharing, attribute values, blocks, dashboard output, and the responsive picture override.
- Added a lightweight PHPUnit bootstrap for testing package code without booting a Concrete CMS site.

### Changed

- Updated the README testing guidance to describe the current test suite and commands.
