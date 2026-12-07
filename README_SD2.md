# Konferencijų sistema · SD2

SD2 tęsia SD1 Laravel projektą. Visi prisijungę naudotojai konferencijų sąrašą atidaro adresu `/conferences`. Bendrajame Blade puslapyje veiksmai rodomi pagal naudotojo rolę.

## Paleidimas su „Laragon“

Projekto aplanką atverk „Laragon“ terminale. Reikia PHP 8.3 ar naujesnės versijos, „Composer“ ir įjungto `pdo_sqlite` plėtinio.

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
php artisan migrate --seed
php artisan serve
```

Jei jau turi `.env` su veikiančia duomenų baze ir programos raktu, praleisk aplinkos failo kopijavimą ir rakto generavimą. Esamai SD1 duomenų bazei pakanka `php artisan migrate --seed`. Stiliai ir JavaScript jau įtraukti į `public`, todėl galima iškart atverti [sistemą naršyklėje](http://127.0.0.1:8000).

## Demonstracinės paskyros

Vietinėje aplinkoje `php artisan migrate --seed` sukuria šias paskyras. Visų slaptažodis yra `password`.

| El. paštas | Rolė |
| --- | --- |
| `client@example.test` | Klientas |
| `employee@example.test` | Darbuotojas |
| `admin@example.test` | Administratorius |

1. Susikurk kliento paskyrą arba prisijunk turima ir užsiregistruok į planuojamą konferenciją.
2. Prisijunk kaip darbuotojas. Atsidaryk konferenciją ir peržiūrėk jos dalyvių sąrašą. Darbuotojui rodomos ir įvykusios konferencijos.
3. Prisijunk kaip administratorius. Sukurk, redaguok ir ištrink planuojamą konferenciją. Administratoriaus skiltyje atnaujink pasirinkto naudotojo vardą ir pavardę.

Automatinės patikros paleidžiamos komanda `php artisan test`. Jos naudoja laikiną SQLite duomenų bazę.
