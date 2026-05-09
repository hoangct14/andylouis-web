# Deploy MatBao

## Yeu cau

- PHP 8.2 tro len.
- MySQL/MariaDB.
- Apache hoac LiteSpeed co ho tro `.htaccess`.

## Upload source

- Upload toan bo source vao `public_html` neu chay domain root.
- Neu chay trong thu muc con, upload vao thu muc con va cap nhat `SITE_PATH`.
- Giu lai thu muc `vendor`, vi source nay khong co `composer.json` root de cai lai package tren host.

## Cau hinh `.env`

Tao file `.env` tu `.env.example`, sau do sua cac dong chinh:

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

Neu host chay trong thu muc con, vi du `https://your-domain.com/web/`, dung:

```env
APP_URL=https://your-domain.com/web/
SITE_PATH=/web/
```

`APP_RANDOM_KEY` co the de trong. App se tu sinh theo `DB_DATABASE`.

## Database

1. Tao database tren hosting MatBao.
2. Import file SQL:

```text
demo108y2024_caohuynh_1849224w.sql
```

3. Dam bao prefix trong `.env` la:

```env
DB_PREFIX=table_
```

## Permission

Cap quyen ghi cho cac thu muc:

```text
caches
compiled
upload
```

## Admin

Admin URL mac dinh:

```text
/admin/user/login
```

Tai khoan local hien tai:

```text
admin
Admin@123456
```

Nen doi mat khau sau khi dang nhap thanh cong tren host.
