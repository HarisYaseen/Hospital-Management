HMS - Local XAMPP Setup Notes
================================

Quick steps to get the project running on Windows with XAMPP.

1) XAMPP: start Apache and MySQL via the XAMPP Control Panel.

2) Project location:
   - This repo's vhost is configured to use:
     D:/SAT Software Solutions/hms/public
   - You can leave the project where it is, or copy it under
     C:\xampp\htdocs\hms and adjust the vhost accordingly.

3) Apache vhosts:
   - Open C:\xampp\apache\conf\extra\httpd-vhosts.conf and add the
     VirtualHost block found in config/hosts/httpd-vhosts.conf (or copy the file).
   - Ensure Apache's main config includes vhosts (httpd.conf should include conf/extra/httpd-vhosts.conf).
   - Enable `mod_rewrite` in Apache if routes require it (it's usually enabled in XAMPP).

4) Windows hosts file:
   - Add the following line to C:\Windows\System32\drivers\etc\hosts (requires admin):
     127.0.0.1    hms.local
   - A sample hosts file is in config/hosts/hosts.

5) Database:
   - The project expects a database named `hms` and default DB config is in config/db.php
     (host=localhost, user=root, pass="", dbname=hms) which matches XAMPP default.
   - To import the schema and default data, run `import_hms.bat` from the project root as Administrator.
     This will call the local XAMPP MySQL binary. If XAMPP is installed elsewhere, edit `import_hms.bat`.

6) Permissions and PHP settings:
   - Ensure PHP has `mysqli` enabled (default in XAMPP).
   - If you see missing short tags (<?), enable `short_open_tag` in php.ini or run the provided `fix_short_tags.php` helper.

7) Test:
   - Restart Apache after vhost/hosts changes.
   - Open http://hms.local/ in your browser.
   - Login credentials (default users): username `admin` password `12345` (passwords in DB are hashed).

If you want, I can:
- apply the vhost block directly into your XAMPP httpd-vhosts.conf (requires exact XAMPP path),
- create an admin-run batch to append the hosts entry (requires running as Administrator), or
- run through the steps with you interactively.
