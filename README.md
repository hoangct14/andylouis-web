# Andy Louis Web

Web app PHP custom framework cua NINA. Entry point la `index.php` o root source, khong dung thu muc `public`.

## Yeu Cau

- PHP 8.2 tro len, 64-bit.
- MySQL hoac MariaDB.
- Apache/LiteSpeed co bat rewrite va doc duoc `.htaccess`.
- Composer dependencies da co san trong `vendor`, nen khi deploy thong thuong khong can chay `composer install`.
- Node/NPM chi can khi muon build lai Tailwind CSS.

## Cau Truc Chinh

- `index.php`: file khoi dong app.
- `bootstrap/app.php`: tao container va app core.
- `config`: cau hinh app, database, auth, filesystem, type.
- `src/Routes`: route web va admin.
- `src/Controllers`: controller web va admin.
- `src/Views`: template BladeOne.
- `upload`, `caches`, `compiled`: cac thu muc can co quyen ghi.
- `demo108y2024_caohuynh_1849224w.sql`: database dump mau.

## Setup Local Bang XAMPP

1. Dat source vao:

```text
/Applications/XAMPP/xamppfiles/htdocs/andylouis-web
```

2. Tao VirtualHost trong:

```text
/Applications/XAMPP/xamppfiles/etc/extra/httpd-vhosts.conf
```

Vi du:

```apache
<VirtualHost *:80>
    ServerName andylouis-web.local
    DocumentRoot "/Applications/XAMPP/xamppfiles/htdocs/andylouis-web"
    <Directory "/Applications/XAMPP/xamppfiles/htdocs/andylouis-web">
        Options Indexes FollowSymLinks Includes ExecCGI
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Them host local trong `/etc/hosts`:

```text
127.0.0.1       andylouis-web.local
```

4. Tao file `.env` tu `.env.example`.

Vi du local:

```env
APP_TIMEZONE=Asia/Ho_Chi_Minh
APP_URL=http://andylouis-web.local/
SITE_PATH=/
ENVIRONMENT=dev
AUTHOR=Local
MSHD=andylouis-web-local-2026
APP_RANDOM_KEY=

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=andylouisweb
DB_USERNAME=root
DB_PASSWORD=
DB_PREFIX=table_

LANG_DEFAULT=vi
LANG_SEO_DEFAULT=vi
LANG_CONFIG=session
CACHE_HTML=false
CACHE_HTML_TIME=10
MOBILE=false

GG_RECAPTCHA=false
GG_URLAPI=
GG_SITEKEY=
GG_SECRETKEY=
```

5. Start Apache va MySQL trong XAMPP.

6. Tao database va import SQL:

```bash
/Applications/XAMPP/xamppfiles/bin/mysql -uroot -e "CREATE DATABASE IF NOT EXISTS andylouisweb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
/Applications/XAMPP/xamppfiles/bin/mysql -uroot andylouisweb < demo108y2024_caohuynh_1849224w.sql
```

Co the import bang phpMyAdmin neu quen thao tac GUI hon.

7. Cap quyen ghi cho cac thu muc:

```bash
chmod -R 775 caches compiled upload
```

8. Mo website:

```text
http://andylouis-web.local/
```

## Admin

URL dang nhap admin:

```text
http://andylouis-web.local/admin/user/login
```

Tai khoan local hien tai:

```text
Username: admin
Password: Admin@123456
```

Nen doi mat khau ngay sau khi dang nhap thanh cong, dac biet khi dua len hosting.

## Build CSS

Chi can chay khi muon build lai Tailwind CSS:

```bash
npm install
npm run dev
```

Build production:

```bash
npm run build
```

Luu y: app PHP van chay duoc neu khong chay `npm run dev`; lenh nay chi watch/build CSS.

## Deploy Len MatBao

1. Upload toan bo source vao `public_html` neu chay domain root.
2. Tao database tren hosting MatBao.
3. Import `demo108y2024_caohuynh_1849224w.sql`.
4. Tao file `.env` tu `.env.example`.
5. Sua thong tin domain va database:

```env
APP_URL=https://your-domain.com/
SITE_PATH=/
ENVIRONMENT=production

DB_HOST=localhost
DB_DATABASE=matbao_database_name
DB_USERNAME=matbao_database_user
DB_PASSWORD=matbao_database_password
DB_PREFIX=table_
```

Neu chay trong thu muc con, vi du `https://your-domain.com/web/`:

```env
APP_URL=https://your-domain.com/web/
SITE_PATH=/web/
```

`APP_RANDOM_KEY` co the de trong. App se tu sinh key theo `DB_DATABASE`.

6. Cap quyen ghi cho:

```text
caches
compiled
upload
```

7. Kiem tra `.htaccess` da duoc upload o root source.

## Loi Thuong Gap

- `Objet non trouve` hoac `404`: Apache dang tro sai DocumentRoot hoac VirtualHost chua dung.
- `Parse error ... /lib/php/auth.php`: PHP dang nap nham PEAR Auth cua XAMPP. Source da sua `config/config.php` de require config bang `__DIR__`; hay restart Apache neu van gap lai.
- `Config Error..!`: thuong do `random_key` khong khop database/domain. De trong `APP_RANDOM_KEY` va dam bao `DB_DATABASE` trong `.env` dung.
- Khong vao duoc admin: kiem tra `table_user`, `table_user_limit`, va reset password admin neu can.
- Loi database: kiem tra `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_PREFIX=table_`.

## Ghi Chu

- Khong commit file `.env` len repository public.
- Khong xoa `vendor` khi upload host neu host khong co Composer.
- Sau khi deploy production, doi mat khau admin va cap nhat `MSHD` thanh chuoi bi mat rieng.
