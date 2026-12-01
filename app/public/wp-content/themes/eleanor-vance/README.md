# Eleanor Vance Theme

Client-ready WordPress theme for the fantasy author homepage.

## Folder map

```text
eleanor-vance/
├── front-page.php              # Homepage assembler only
├── header.php / footer.php     # Shell wrappers
├── functions.php               # Thin bootstrap (loads /inc)
├── inc/                        # PHP logic + editable content
│   ├── navigation.php          # Menu labels/URLs (edit here)
│   ├── content-home.php        # Books, characters, copy, images
│   ├── helpers.php
│   ├── setup.php
│   └── assets.php
├── template-parts/
│   ├── navigation/             # Primary + mobile menus
│   ├── footer/                 # Brand, links, forms
│   └── home/                   # Hero, books, characters, etc.
├── assets/
│   ├── css/src/input.css       # Custom CSS source
│   ├── css/theme.css           # Built readable CSS
│   ├── js/site.js
│   └── images/
└── bin/build-css.ps1           # Rebuild CSS
```

## Where to edit what

| Task | File |
| --- | --- |
| Change menu links | `inc/navigation.php` |
| Change author name / email | `inc/navigation.php` → `ev_site_identity()` |
| Change book/character copy | `inc/content-home.php` |
| Change homepage section layout | `template-parts/home/*.php` |
| Change custom CSS polish | `assets/css/src/input.css` then rebuild |
| Add a new homepage section | Create `template-parts/home/new.php`, add data in `content-home.php`, include it in `front-page.php` |

## Rebuild CSS

```powershell
.\bin\build-css.ps1
```

This writes a readable `assets/css/theme.css` (not minified).

Important: Tailwind only keeps classes it finds in scanned files (`*.php`, `inc/**`, `template-parts/**`, `assets/js/**`). Keep layout utility classes in templates, not only inside PHP data arrays.

## Navigation

Header and footer menus both use `ev_nav_items()` so labels stay in sync.
Update once in `inc/navigation.php`.
