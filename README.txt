Insecure Student Portal - Lab Project (for security testing)

Files:
- db.php            : DB connection (intentionally insecure)
- index.php         : Login page (SQLi vulnerable)
- dashboard.php     : Simple dashboard (shows cookies)
- search.php        : Search page (XSS vulnerable)
- upload.php        : File upload (no validation)
- css/bootstrap.min.css : Minimal CSS placeholder
- init.sql          : SQL to create DB and seed sample data
- uploads/          : Directory created at runtime for uploaded files

Setup (XAMPP / WAMP / LAMP):
1. Copy the 'insecure_portal' folder into your web server's document root.
   - XAMPP: C:\xampp\htdocs\
   - WAMP: C:\wamp64\www\
   - Linux: /var/www/html/
2. Start Apache and MySQL.
3. Import 'init.sql' into MySQL (use phpMyAdmin or mysql client).
   - phpMyAdmin: open http://localhost/phpmyadmin -> Import -> choose init.sql
4. Open http://localhost/insecure_portal/index.php in your browser.
   - Login credentials provided in init.sql: admin/admin, student/password
5. Configure your browser to use Burp Suite proxy (127.0.0.1:8080) and install Burp CA cert.
6. Test vulnerabilities:
   - SQLi: try username: ' OR 1=1 --  and any password.
   - XSS: search with: <script>alert(1)</script>
   - File upload: upload a .php file to uploads/ and access it via browser.
   - View db.php directly to see exposed credentials if web root misconfigured.

WARNING:
- This app is intentionally insecure. Only run in an isolated lab environment.
- Do NOT deploy this on public-facing servers.
