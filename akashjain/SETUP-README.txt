NephroCare Admin Panel — Setup Guide
=====================================

SITE-WIDE HEADER/FOOTER COMPONENTS (new)
------------------------------------------------------------
All front-end pages (index.php, about.php, services.php, service-single.php,
blog.php, blog-single.php, contact.php, faqs.php, testimonials.php,
image-gallery.php, video-gallery.php, 404.php) were converted from static
.html files to .php files so they can share four common component files
in /includes:
  - includes/head.php    -> the <head> block (meta tags, CSS, <title>)
  - includes/header.php  -> <body> open, preloader, and the main nav/header
  - includes/footer.php  -> the <footer> section
  - includes/foot.php    -> the shared bottom <script> tags and </body></html>
Each page now looks like:
  <?php
  $pageTitle = 'Your Page Title';
  include __DIR__ . '/includes/head.php';
  include __DIR__ . '/includes/header.php';
  ?>
  ... page-specific content ...
  <?php include __DIR__ . '/includes/footer.php'; ?>
  <?php include __DIR__ . '/includes/foot.php'; ?>
To change the navigation menu, the header markup, or the footer for the
WHOLE site, edit the matching file in /includes once instead of editing
every page. A page that needs extra <script> tags at the bottom (e.g. a
page-specific dynamic-*.js file) sets $extraScripts to that HTML before
including foot.php — see blog.php or index.php for examples.
Because these are now .php files (not .html), the site must be served
through PHP (as it already is for the admin panel) rather than opened
directly as a static file.

WHY YOUR CARDS/BLOGS WERE SHOWING WITH NO DATA (now fixed)
------------------------------------------------------------
The service cards on services.php/index.php and blog cards on blog.php
were hardcoded directly into the HTML files by the original template —
they were never connected to your database, so they showed regardless of
what was (or wasn't) in the admin panel.

Fixed:
- services.php and blog.php now fetch live data from services-api.php
  and the new blogs-api.php. If you haven't added anything yet, they'll
  show "No services/blogs added yet" instead of fake cards.
- service-single.php and blog-single.php now read a ?slug= in the URL
  and load the real record from the database (e.g.
  service-single.php?slug=ckd-management).
- index.php's homepage teaser sections (the swiper carousel, the 2
  featured blog posts) are left as static highlight content by design —
  only the dedicated services.php / blog.php pages and their detail
  pages are fully live-wired to the database.

WHY login.php WAS DOWNLOADING INSTEAD OF OPENING
------------------------------------------------------------
You were opening it via http://127.0.0.1:5500 — that's VS Code's "Live
Server," which only serves static files and cannot execute PHP. You need
a real PHP + MySQL environment (see below).

SETUP STEPS
------------------------------------------------------------
1. Install XAMPP (apachefriends.org) or Laragon.
2. Copy this whole folder into htdocs (e.g. C:\xampp\htdocs\nephrocare).
3. Start Apache AND MySQL from the XAMPP control panel.
4. Open http://localhost/phpmyadmin, click "Import", and import schema.sql
   (included in this zip). This creates the database + all tables and
   seeds one admin login.
5. Open http://localhost/nephrocare/admin/login.php and log in with:

     Email:    admin@nephrocare.com
     Password: Admin@123

   CHANGE THIS PASSWORD immediately after logging in (Settings > Security).
6. Add your services and blog posts from the admin panel — they'll now
   appear live on the website automatically.

If you rename the database, update DB_NAME in admin/includes/config.php
to match.
