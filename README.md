# Anna Dev — Eleanor Vance WordPress site

Local WP development site for the **Eleanor Vance** fantasy-author theme.

The GitHub repo is meant to track the **custom theme and project docs**, not WordPress core, Local runtime files, uploads, or secrets.

## What is tracked

| Path | Purpose |
| --- | --- |
| `app/public/wp-content/themes/eleanor-vance/` | Custom theme (templates, assets, content config) |
| `README.md` | This file |
| `.gitignore` | Keeps non-essential / sensitive files out of Git |

## What is ignored (not sent to GitHub)

- **Secrets:** `wp-config.php`, `.env` / `.envrc`
- **Local WP runtime:** `logs/`, `conf/`
- **WordPress core:** `wp-admin/`, `wp-includes/`, core PHP files
- **Generated / local data:** `uploads/`, `cache/`, `upgrade/`
- **Third-party plugins:** e.g. Elementor (reinstall as needed)
- **Default themes:** Twenty Twenty\* / Hello Elementor
- **Build binary:** `eleanor-vance/bin/tailwindcss.exe` (large; download separately)

## Requirements

- [Local WP](https://localwp.com/) (or another WordPress environment)
- WordPress 6.x
- Optional: Elementor (if used on the site)
- PowerShell (to rebuild theme CSS)

## Setup

1. Clone this repo into your Local sites folder (or sync the theme into an existing site).
2. Create / open a Local WP site so WordPress core, `wp-config.php`, and the database exist locally.
3. Confirm the active theme is **Eleanor Vance**  
   (`Appearance → Themes`).
4. Install any required plugins (e.g. Elementor) from the WordPress admin.
5. Copy media into `wp-content/uploads/` as needed (uploads are not in Git).

If you only need the theme on another WordPress install, copy:

```text
app/public/wp-content/themes/eleanor-vance/
```

into that site’s `wp-content/themes/` folder and activate it.

## Theme overview

Custom theme lives at:

```text
app/public/wp-content/themes/eleanor-vance/
```

| Task | Edit |
| --- | --- |
| Menu links / site identity | `inc/navigation.php` |
| Homepage books, characters, copy | `inc/content-home.php` |
| Homepage section markup | `template-parts/home/*.php` |
| Contact page | `page-contact.php`, `template-parts/contact/`, `inc/contact.php` |
| Custom CSS | `assets/css/src/input.css` then rebuild |
| Footer | `inc/footer-config.php`, `template-parts/footer/` |

More detail: [`app/public/wp-content/themes/eleanor-vance/README.md`](app/public/wp-content/themes/eleanor-vance/README.md)

## Rebuild theme CSS

From the theme folder:

```powershell
cd app\public\wp-content\themes\eleanor-vance
.\bin\build-css.ps1
```

This regenerates readable `assets/css/theme.css` via Tailwind.  
If `bin/tailwindcss.exe` is missing, download the Tailwind standalone CLI for Windows and place it at `bin/tailwindcss.exe`.

## Security notes

- Never commit `wp-config.php` or real database credentials.
- Keep production salts, API keys, and SMTP secrets out of Git.
- Treat `uploads/` as environment-specific content, not source code.

## License

Theme and project files: proprietary / client work unless otherwise stated.  
WordPress is licensed under GPL-2.0-or-later.
