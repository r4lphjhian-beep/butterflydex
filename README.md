# PinoyDex – XAMPP Setup
1. Install XAMPP (PHP 8.1+). Open XAMPP Control Panel and start **Apache** and **MySQL**.
2. Copy the `pinoydex` folder to `C:\xampp\htdocs\`.
3. Open http://localhost/phpmyadmin → **Import** → choose `pinoydex/database/pinoydex.sql` → Go. (It creates the `pinoydex` database.)
4. Check `config/database.php` (defaults: host localhost, user root, empty password).
5. Visit http://localhost/pinoydex/
6. Admin: http://localhost/pinoydex/admin/login.php — username `admin`, password `Pinoy@2026` (local testing only; change the hash in `config/database.php`).
7. Make sure `uploads/butterflies/` is writable. The site loads Bootstrap from a CDN, so it needs internet.

Data notes: all 20 species start with a placeholder image. Upload real photos (with photographer + license) in Admin → Edit. Statuses are "Not Evaluated" until you verify them on the IUCN Red List; endemism/distribution should be cross-checked with PhiLep/iNaturalist.
