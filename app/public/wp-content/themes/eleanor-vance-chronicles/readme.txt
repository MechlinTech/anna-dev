=== Eleanor Vance Chronicles ===
Contributors: eleanorvancestudio
Requires at least: 6.0
Tested up to: 6.8
Requires PHP: 8.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

A dark, atmospheric fantasy author theme. The Home and Characters pages are built from sections you manage in the WordPress admin.

== Installation ==

1. Go to Appearance > Themes > Add New Theme > Upload Theme.
2. Choose eleanor-vance-chronicles.zip, click Install Now, then Activate.
3. The About, Books, Characters and Contact pages are created automatically. The Home page is the site front page.

The theme loads Tailwind CSS and Google Fonts from their CDNs, so the site needs internet access.

== Managing the Home and Characters pages ==

Open Page Sections > Home or Page Sections > Characters.

* Add a section: pick a type, click Add section.
* Edit: click a section to open it and change the text.
* Replace an image or video: click "Choose / upload", pick a file from the Media Library or upload a new one. Remove clears it.
* Reorder: drag the handle, or use the arrows.
* Hide: switch Visible off. Delete: the trash button. Duplicate: the copy button.
* Save changes to publish. "Reset this page" restores the original content and layout.

Section types: Hero, Banner image, Heading and text, Feature row, Character profile, Book catalogue.

Link fields accept a full URL, #section-id, or [home], [about], [characters], [books], [contact].

Feature rows alternate image sides automatically; choose Left or Right to override.

== Dark theme ==

The site always uses the dark theme. There is no light mode switch.

== Notes ==

* The bundled hero video is about 13 MB. If your host limits uploads, raise upload_max_filesize and post_max_size, or install and then replace the video from Page Sections > Home > Hero.
* Book details (titles, editions, excerpts) live in ev_get_chronicles_books() in functions.php.

== Changelog ==

= 2.0.0 =
* Home and Characters pages are now built from sections managed in the admin (add, edit, reorder, hide, duplicate, delete, replace images).
* Permanent dark theme; the light/dark switch was removed and the order dialog now follows the dark theme.
* All images now ship inside the theme instead of being loaded from external hosts.