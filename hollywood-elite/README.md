# Hollywood Elite — WordPress Theme

A complete, production-ready WordPress theme for **hollywoodseliteescorts.com** — a premium
companion directory with an editorial, golden-age-Hollywood design language.

Everything here is original: the design system, CSS, PHP, copy, icons and demo imagery were
written for this theme. The Perfect 10 reference site informed *structural* patterns only
(profile directory → location browsing → conversion journey), never branding, layout or code.

---

## What's inside

```
hollywood-elite/
├── style.css                      Theme header
├── functions.php                  Bootstrap + module loader
├── inc/
│   ├── helpers.php                Options, contact, term/meta accessors, URL builders, queries
│   ├── setup.php                  Supports, menus, image sizes, Customizer
│   ├── post-types.php             CPTs, taxonomies, nested permalinks
│   ├── meta.php                   Meta boxes (profiles, reviews, packages, terms)
│   ├── template-tags.php          Breadcrumbs, icons, badges, ratings, pagination
│   ├── query.php                  Filterable directory queries + canonical filter URLs
│   ├── forms.php                  Booking / register / contact / newsletter handlers
│   ├── age-gate.php               18+ gate with 30-day cookie
│   ├── seo.php                    Titles, descriptions, Open Graph, canonical
│   ├── shortcodes.php             [hee_profiles] [hee_reviews] [hee_packages] …
│   ├── assets.php                 Front-end + admin asset loading
│   ├── admin.php                  List columns + enquiry inbox
│   └── demo-content.php           One-click demo importer
├── templates/                     front-page, single, archive, taxonomy, page, 404, search…
├── page-templates/                directory, booking, cities, packages, reviews, register, contact
├── template-parts/                hero, search, cards, filters, forms, call band, footer sections
├── assets/
│   ├── css/main.css               The design system (~4.7k lines)
│   ├── css/admin.css, editor.css
│   ├── js/main.js                 Drawer, cascading selects, gallery, lightbox, filters, reveals
│   ├── js/admin.js                Media picker
│   └── images/                    SVG placeholders + demo photography
└── preview/ (repo root)           Static HTML preview of the rendered theme
```

## Installation

1. Copy the `hollywood-elite` folder into `wp-content/themes/`.
2. **Appearance → Themes → Activate** *Hollywood Elite*.
3. **Settings → Permalinks** → choose *Post name* and save (flushes nested rewrite rules).
4. **Tools → Hollywood Elite Demo** → *Import Demo Content* for a fully populated site.
5. **Appearance → Customize → Hollywood Elite** to set the brand name, phone, email,
   hero copy/image, section toggles and the age gate.

## Content model

| Type | Kind | Notes |
| --- | --- | --- |
| **Companions** | CPT `hee_profile` | Nested URL `/{region}/{city}/{name}/` |
| **Guest Reviews** | CPT `hee_review` | Rating + guest initials |
| **Packages** | CPT `hee_package` | Price + duration |
| **Enquiries** | CPT `hee_enquiry` | Private inbox for every form submission |
| **Regions** | Taxonomy `hee_region` | Top-level archive `/{region}/` |
| **Cities** | Taxonomy `hee_city` | `/{region}/{city}/` |
| **Profile types** | Taxonomy `hee_type` | `/browse/{type}/` |
| **Nationalities** | Taxonomy `hee_nationality` | `/nationality/{slug}/` |

### Profile fields

Headline, age, height, hourly/dinner/overnight rates + currency, availability
(available / limited / booked / offline), premium & verified flags, featured order,
gallery (multi-image), services, meeting options, direct phone, SEO title & description.

### Location wiring

A city belongs to a region via the `region_slug` term field. The theme generates anchored
rewrite rules from the real region slugs, so `/los-angeles-county/beverly-hills/scarlett/`
resolves without swallowing ordinary page URLs. Rules are flushed automatically when regions
change.

## Directory filters

Keyword, region, city, type, premium, verified, availability, age range, max rate and sort.
On archives the listing stays inside the current city/region/type; on the directory page the
taxonomy selects navigate to their canonical nested archives (better for SEO) and the rest of
the filters travel as query arguments.

## Design system

- **Palette** — warm noir `#0b0a09`, champagne `#c9a349`, ivory `#f7f2e9`, wine accent.
- **Type** — Playfair Display (display) + Jost (UI), fluid `clamp()` scale.
- **Components** — buttons with sheen sweep, filterable cards, marquee ticker, profile gallery
  with thumbnails/lightbox/swipe, gold-ruled section heads, editorial review cards.
- **Responsive** — breakpoints at 1180 / 1024 / 760 / 520 px; sticky mobile booking bar;
  drawer navigation; collapsible filters.
- **Accessibility** — skip link, visible focus rings, ARIA on gallery/dialog/menus,
  `prefers-reduced-motion` support.

## Static preview

`preview/index.html` is the real theme output captured from a live WordPress 6.7.2 install
with the demo content imported. Open it in a browser — the navigation between pages works.
It exists only for review; the theme itself is fully dynamic.

## Verified

Rendered with WordPress 6.7.2 + PHP 8.2 (SQLite). All 59 PHP files parse cleanly and 19 routes
(home, directory, region, city, profile, type, nationality, package, review, journal, article,
booking, destinations, packages, reviews, register, about, contact, search, 404) render with
zero PHP notices, warnings or errors.

## Legal

18+ only. All companions are independent contractors; the site is a referral service.
