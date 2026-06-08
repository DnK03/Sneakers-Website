# 🚀 Ghid Rapid de Instalare - Sneakers Shop

## ⚡ Quick Start (5 minute setup)

### Pasul 1: Instalează dependențele
```bash
cd sneakers_laravel
composer install
```

### Pasul 2: Configurează mediul
```bash
cp .env.example .env
php artisan key:generate
```

### Pasul 3: Configurează baza de date în .env
```env
DB_DATABASE=sneakers_shop
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Pasul 4: Creează baza de date
```sql
CREATE DATABASE sneakers_shop;
```

### Pasul 5: Rulează migrările și seeders
```bash
php artisan migrate --seed
```

### Pasul 6: Pornește serverul
```bash
php artisan serve
```

## 🎉 Gata! Accesează aplicația

- **URL**: http://localhost:8000
- **Admin**: admin@sneakers.com / password
- **User**: user@sneakers.com / password

## 📋 Checklist de Verificare

- [ ] PHP 8.1+ instalat
- [ ] Composer instalat
- [ ] MySQL/MariaDB pornit
- [ ] Baza de date creată
- [ ] `.env` configurat corect
- [ ] Migrări rulate cu succes
- [ ] Seeders rulați cu succes
- [ ] Server pornit pe port 8000

## 🐛 Troubleshooting Rapid

### Eroare: "could not find driver"
```bash
# Instalează extensia PDO MySQL
sudo apt-get install php8.1-mysql  # Ubuntu/Debian
sudo systemctl restart apache2
```

### Eroare: "Permission denied" pentru storage
```bash
chmod -R 775 storage bootstrap/cache
```

### Eroare: Route [login] not defined
```bash
composer require laravel/ui
php artisan ui bootstrap --auth
```

## 💡 Funcționalități Disponibile

✅ Catalog produse cu 20 adidași
✅ 6 categorii (Running, Basketball, Casual, etc.)
✅ Căutare și filtrare avansată
✅ Coș de cumpărături
✅ Sistem de comenzi
✅ Panou admin pentru gestionare produse
✅ Autentificare utilizatori

## 🎯 Pași Următori

1. Explorează aplicația la http://localhost:8000
2. Autentifică-te cu contul admin pentru a accesa panoul admin
3. Adaugă produse noi sau modifică cele existente
4. Testează procesul complet de cumpărare

## 📚 Documentație Completă

Pentru mai multe detalii, consultă **README.md**

---

**Happy coding! 👟💻**
