# Agrinexus WordPress Theme

A custom classic WordPress theme built for **Agrinexus Resilience Limited**, a Kenya-based agricultural research, training and consulting company. The theme combines an editorial green identity with Bento-style content cards, responsive typography, subtle interaction design and a persistent dark-mode option.

The project is intentionally lightweight: no page-builder dependency, no CSS framework, no animation library and no build step. Styling and behaviour are written directly in PHP, CSS and vanilla JavaScript.

![Agrinexus homepage](docs/homepage-preview.png)

## Highlights

- Custom front page with a full-viewport hero, word-reveal motion and scroll cue.
- Reusable editorial and Bento card system across the inner pages.
- Green-led palette with forest, sage, lime and warm-brown variations.
- Serif display typography paired with a clean sans-serif body face.
- Light and dark modes with a persistent, keyboard-accessible toggle.
- Responsive layouts for desktop, tablet and mobile.
- Accessible navigation, skip link, focus states and reduced-motion support.
- Projects custom post type with structured project metadata.
- Contact Form 7 integration with spam protection and Flamingo storage.
- Native WordPress Customizer controls for branding, hero content, contact details, images and calls to action.
- Print styles, editor styles and a theme preview image.

## Requirements

- WordPress 6.4 or newer
- PHP 8.0 or newer
- Contact Form 7 and Flamingo for the forms
- The included `agrinexus-core` plugin for Projects and project fields

## Repository structure

This repository tracks only the custom WordPress code:

```text
app/public/wp-content/themes/agrinexus/   Theme
app/public/wp-content/plugins/agrinexus-core/   Required site plugin
docs/   README images
LICENSE
```

WordPress core, uploads, local configuration and database files are not tracked.

## Installation

1. Copy `app/public/wp-content/themes/agrinexus` into a WordPress installation’s `wp-content/themes/` directory.
2. Copy `app/public/wp-content/plugins/agrinexus-core` into `wp-content/plugins/`.
3. Install and activate **Contact Form 7** and **Flamingo** from the WordPress plugin directory.
4. Activate **Agrinexus Core**.
5. Activate the **Agrinexus** theme under **Appearance → Themes**.
6. Set **Settings → Permalinks** to **Post name**.
7. Configure the site content, menus and images through the WordPress admin.

The repository does not include a database export, uploads or client content. Those are environment-specific and should be managed separately.

## Content and image editing

The public interface is editable without touching theme files.

| Content | Location |
|---|---|
| Homepage hero, badge, introduction and secondary button | **Appearance → Customize → Agrinexus Settings → Homepage Hero** |
| Logo and favicon | **Appearance → Customize → Site Identity** |
| Page heroes | **Pages → [page] → Featured Image** |
| Images inside page content | **Pages → [page]**, select the image → **Replace** |
| Section photos | **Appearance → Customize → Agrinexus Settings → Section Images** |
| Service-card images | **Appearance → Customize → Agrinexus Settings → Service Card Images** |
| Knowledge Hub category images | **Appearance → Customize → Agrinexus Settings → Knowledge Hub Category Images** |
| Contact details | **Appearance → Customize → Agrinexus Settings → Contact Details** |
| Projects | **Projects** |
| Articles | **Posts** |
| Menus | **Appearance → Menus** |

## Design system

- **Display type:** serif headings for editorial hierarchy.
- **Body type:** system sans-serif stack for speed and clarity.
- **Primary palette:** deep forest green, botanical green, sage, lime and warm brown.
- **Surfaces:** cream and paper tones in light mode; near-black green and deep brown in dark mode.
- **Shape language:** rounded and asymmetric Bento cards rather than a uniform grid of rectangles.
- **Motion:** CSS transforms and opacity, IntersectionObserver reveals and requestAnimationFrame where motion needs sequencing. All non-essential motion is disabled under `prefers-reduced-motion`.

![Agrinexus dark mode](docs/homepage-dark-preview.png)

## Process timelines

The About and Services pages reuse their existing process content in a horizontal, numbered timeline with an animated connector and hover states.

![Process timeline](docs/process-timeline.png)

## Browser support

The theme targets current versions of Chrome, Edge, Firefox and Safari. CSS `:has()` is used for a small number of card-group layouts; browsers without support fall back to a readable stacked layout.

## Accessibility

- Semantic landmarks and a skip-to-content link.
- Keyboard-accessible menu, dark-mode toggle and hero scroll cue.
- Visible focus styles.
- Form labels and validation states.
- Reduced-motion alternatives for all decorative motion.
- Decorative images use empty alt text; meaningful images use descriptive alt text.

## Author

**Anthony Maxmillan**

- Live site: [agrinexuskenya.com](https://agrinexuskenya.com)
- GitHub: [github.com/BradleyMaxmillan](https://github.com/BradleyMaxmillan)
- Portfolio: [portfolio-kohl-iota-53.vercel.app](https://portfolio-kohl-iota-53.vercel.app/)

## License

The theme is released under the GNU General Public License v2 or later. See [LICENSE](LICENSE).

The Agrinexus name, logo, photography and written content remain the property of Agrinexus Resilience Limited and are included here for the company’s website project.
