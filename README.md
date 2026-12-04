# Dentiva

Webes fogászati időpontfoglaló és pácienskezelő alkalmazás (vizsgaremek).

Készítették: Páger Dávid, Varga Patrik László

## Funkciók

- **Páciens:** regisztráció, bejelentkezés, szolgáltatások megtekintése, időpontfoglalás, saját foglalások megtekintése, módosítása és lemondása.
- **Orvos:** saját időbeosztás kezelése, hozzárendelt foglalások és páciensadatok megtekintése, foglalás teljesítettnek jelölése.
- **Admin:** szolgáltatások, páciensek, foglalások és rendelési idők kezelése.
- Többnyelvű felület (magyar, angol, német) – tervezett.

## Technológiák

- Laravel 13 (PHP 8.5), Blade sablonok
- MySQL 8
- Tailwind CSS 4, Vite, vanilla JavaScript
- Pest (tesztek)

## Adatbázis

| Tábla | Tartalom |
| --- | --- |
| `users` | felhasználók, `role` oszloppal: `patient`, `doctor`, `admin` |
| `services` | szolgáltatások (név, leírás, időtartam percben, ár forintban, aktív-e) |
| `appointments` | foglalások (páciens, orvos, szolgáltatás, kezdés, befejezés, állapot) |
| `working_hours` | az orvosok rendelési ideje a hét napjaira |

## Telepítés (Windows)

Előfeltétel: PHP 8.5, Composer, Node.js, MySQL Server 8 (pl. MySQL Installer).

1. Hozz létre egy üres adatbázist (pl. MySQL Workbench-ben):
   ```sql
   CREATE DATABASE dentiva CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Telepítsd a csomagokat és készítsd el a beállításfájlt:
   ```bash
   composer install
   npm install
   copy .env.example .env
   php artisan key:generate
   ```
3. A `.env` fájlban add meg a saját MySQL jelszavadat (`DB_PASSWORD=`).
4. Táblák létrehozása és feltöltése teszt adatokkal:
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Indítás: `npm run build`, majd `php artisan serve` (vagy Laravel Herd).

## Teszt felhasználók

Mindegyik jelszava: `password`

| Szerep | Email |
| --- | --- |
| Admin | `admin@dentiva.test` |
| Orvos | `orvos@dentiva.test` |
| Páciens | `paciens@dentiva.test` |

## Tesztek futtatása

```bash
php artisan test
```
