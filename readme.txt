=== Wee-Core ===
Contributors: 1hotdesigns
Requires at least: 7.0
Tested up to: 7.0
Requires PHP: 8.1
Stable tag: 1.0.15
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shared additions and core extras for the WeellooW family.

== Description ==

Shared additions and core extras for the WeellooW family.

Wee-Core is part of the WeellooW family: WeellooW (theme), Wee-Builder (builder), Wee-Builder Pro, Wee-Core and Wee-White-Label.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`.
2. Activate it in the WordPress admin.

== Changelog ==

= 1.0.15 =
* Author is now 1HotDesigns (1hotdesigns.com) in the plugin header and the readme.

= 1.0.14 =
* Page Options: the Loop Grid tab is now right below Header.

= 1.0.13 =
* Page Options > Loop Grid: added Highlighted Words and Highlight Color for the card title.

= 1.0.12 =
* Fixed: your own fuzzy visitor counter values were saved with "px" and then ignored.
* Fixed: a sticky or phone logo that is the same file as the default logo now follows the dark mode logo.
* Added: Options > Logo > Dark Mode Logo (with a retina version), shown while the site is in dark mode.

= 1.0.11 =
* Page Options: a Section Rail tab gives every page, post and item its own rail settings.
* Logo margins also apply in the editor, so the header there matches the page.
* Options > Logo: Logo width sits directly above Logo height.
* Options > Logo: the width is 100% and the height 60px by default, and both now apply to the builder's Site Logo element.
* Options: a size typed without a unit is read as px (line heights stay plain numbers), and each size field says what to type.
* Options: Save Changes works again when a hidden field holds a value between two steps (for example a 1.12 line height).

= 1.0.10 =
* Options > Logo also applies to the builder's Site Logo element.
* The "Featured images Info" link opens the Slideshows section of Global Options.
* Extra featured images show as a slideshow in the Featured Image element on a single post, page or project; grid cards keep the main image.
* A link to #weelloow_page_options opens the Page Options box and scrolls to it.
* Page Options has a Loop Grid tab: card color, logo image and background image for this item's Loop Grid card.
* The search box and buttons on the Options screen line up with the column under them.
* A portfolio project built in Wee-Builder uses the full page width; its featured image keeps its size.

= 1.0.9 =
* Responsive text sensitivity also shrinks heading sizes set in px on small screens.
* A changed Site width now also sizes boxed Wee-Builder containers.
* The theme Options screen and the Featured images Info box are shown only with the WeellooW theme or a child of it (patch 1500).

= 1.0.8 =
* Performance > Font Face Rendering also sets font-display on Custom Fonts and on the Google Fonts link (Block prints block; Swap Non-Icon Fonts and Swap All print swap), and answers the builder's `wee_builder_font_display` filter (patch 1194).
* Options: the fields of a typography set refuse a reference to another set (patch 1193).
* Options font picker: the Standard Fonts stacks come from the builder's one list when the builder is active (patch 1192).
* Options: a typography box part (font family, variant, size, line height, letter spacing) can be linked to a global typography set (Avada's Global Typography globe); saved as `var(--wee-font-<set>)` / `var(--wee-fontset-<set>-size|lh|ls|weight)`, the tokens the builder prints for the same sets (patches 1190, 1191).
* Test only: the Default editor test expects Classic when nothing is saved and Block only after Block is chosen (patches 1188, 1189).
* Every typography box in Options (Menus, Mobile Menu, Body, H1-H6, Post Title, Post Title Extras, Toggle, Button, Lightbox, Footer Headings) has a Backup Font field, like Avada. The font family is printed with the backup after it ("family, backup"); an empty backup adds nothing (patch 1187).
* New WeellooW > Builder Options screen (layout of Avada's Builder Options): the Wee-Builder Elements switches and the Post Types switches in Avada's card layout. It edits the same saved options as Options > Builder Elements (patch 1181).
* Options > Menu has a Menus Typography box (font family, variant, size, letter spacing, text transform, colour) for the main menu top-level items, like the Mobile Menu Typography box; the saved fields are unchanged (patch 1179).

= 1.0.7 =
* Options > Builder Elements is one page of collapsed accordions, one per element, like Avada's Builder Elements (it was one sub-menu entry per element).
* Default editor is switched to Classic once on every site, including a site that saved Block; choosing Block again afterwards is kept.

= 1.0.6 =
* Mobile Menu typography box; Options top and bottom Save bars and search box sized to match Avada.
* Editor choice in Options: use Wee-Builder in place of the block editor.
* The classic editor is the default editor (Options > Builder Elements > Default editor), so no Classic Editor plugin is needed.
* Portfolio post screen follows Avada: the project options are the first "Portfolio" tab of Page Options (button sets and help lines, saved as before) and Page Options sit under the editor; new Featured Image Dimensions option for a project.
* Projects get the Format and Custom Fields boxes, and posts, pages and projects a "Featured images Info" box that links to the number-of-boxes option.

= 1.0.5 =
* Version aligned with the rest of the WeellooW family.

= 1.0.4 =
* Version aligned with the rest of the WeellooW family.

= 1.0.3 =
* Page Options: per-page header and footer template select; version aligned with the family.

= 1.0.2 =
* Version aligned with the rest of the WeellooW family.

= 1.0.1 =
* Builder elements wiring
