# CSS Architecture

**Theme:** `agrinexus`
**Last reorganized:** 2026-11-27

This is a build-free CSS architecture. WordPress loads the files in this order:

1. **`../style.css`** — theme header and global design tokens (`:root` custom properties).
2. **`core/base.css`** — reset, typography, layout primitives and utilities.
3. **`core/components.css`** — shared header, navigation, buttons, cards, sections, footer, page heads and forms.
4. **`pages/*.css`** — one optional stylesheet per destination/page composition.
5. **`theme/theme.css`** — the active visual layer, loaded last on every page.
6. **`editor.css`** — block-editor-only styles, loaded through `add_editor_style()`.

The order matters: later files intentionally override earlier defaults. Do not load page files globally unless the page actually uses them.

## Folder roles

| Path | Responsibility |
|---|---|
| `core/` | Shared primitives and reusable components used by every page |
| `pages/` | Composition rules for one page or template |
| `theme/` | The active site-wide visual layer, loaded last |
| `editor.css` | Gutenberg editor canvas only |

## Page styles

| File | Loaded when |
|---|---|
| `pages/home.css` | Front page |
| `pages/about.css` | About page |
| `pages/what-we-do.css` | What We Do page |
| `pages/our-services.css` | Our Services page |
| `pages/farmer-network.css` | Farmer Network page |
| `pages/projects-impact.css` | Projects archive and single project |
| `pages/knowledge-hub.css` | Hub page, category archives and articles |
| `pages/founder.css` | Founder page |
| `pages/contact.css` | Contact page and Our Services forms |

## Rules for maintainers

- Change the shared palette in `style.css` first; do not add a second palette.
- Put a rule in `core/components.css` only if it is shared by multiple pages.
- Put a rule in `pages/` only if it is specific to that page or template.
- Keep `theme/theme.css` as the last-loaded layer; do not add page-only rules there.
- Never rename a stylesheet without updating `inc/enqueue.php` and the enqueue paths.
- Relative image URLs resolve from the stylesheet location. `theme/theme.css` uses `../../img/hero-field.svg`.
- Use filenames and selectors, not line numbers, when documenting changes; formatting changes line counts.
- The active theme layer is the restored 181-line light split-hero version. The previous 479-line dark version remains available in Git history and in `backups/2026-11-09-post-ux-redesign`.
