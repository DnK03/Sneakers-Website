# 👟 Sneakers Shop - Laravel E-commerce Platform

O platformă completă de e-commerce pentru vânzarea de adidași, construită cu Laravel 10 și tehnologii moderne.

## 🌟 Caracteristici Principale

### Funcționalități Publice
- 🏠 **Pagină Principală**: Afișarea produselor recente și categoriilor populare
- 🔍 **Căutare și Filtrare**: Filtrare avanșată după brand, culoare, preț, categorie
- 📝 **Detalii Produs**: Pagini detaliate pentru fiecare produs cu informații complete
- 📋 **Categorii**: Organizarea produselor pe categorii (Running, Basketball, Casual, etc.)

### Funcționalități Utilizator
- 🔐 **Autentificare**: Sistem de login și înregistrare
- 🛒 **Coș de Cumpărături**: Gest ionare completă a coșului (adăugare, editare, ștergere)
- 📦 **Comenzi**: Plasare și urmărire comenzi
- 💳 **Checkout**: Proces simplificat de finalizare comandă
- 📊 **Istoric Comenzi**: Vizualizare istoric complet al comenzilor

### Panou Admin
- ⚙️ **Gestionare Produse**: CRUD complet pentru produse
- 📊 **Dashboard**: Vizualizare rapidă a tuturor produselor
- ✏️ **Editare Stoc**: Actualizare rapidă a stocului și prețurilor

## 💻 Tehnologii Utilizate

- **Framework**: Laravel 10.x
- **PHP**: 8.1+
- **Bază de date**: MySQL / MariaDB
- **Frontend**: Blade Templates cu CSS custom
- **Autentificare**: Laravel UI (Bootstrap Auth scaffolding)

## 🛠️ Instalare și Configurare

### Cerințe Preliminare

- PHP >= 8.1
- Composer
- MySQL / MariaDB
- Node.js și NPM (opțional, pentru asset building)

### Pași de Instalare

#### 1. Clonează / Copiază proiectul
```bash
cd sneakers_laravel
```

#### 2. Instalează dependențele PHP
```bash
composer install
```

#### 3. Configurează mediul
```bash
# Copiază fișierul .env.example
cp .env.example .env

# Generează cheia aplicației
php artisan key:generate
```

#### 4. Configurează baza de date

Editează fișierul `.env` și configurează conexiunea la baza de date:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sneakers_shop
DB_USERNAME=root
DB_PASSWORD=your_password
```

#### 5. Creează baza de date

Crează o bază de date nouă în MySQL:

```sql
CREATE DATABASE sneakers_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

#### 6. Rulează migrațiile și seeders

```bash
# Rulează migrațiile pentru a crea tabelele
php artisan migrate

# Populează baza de date cu date de test
php artisan db:seed
```

**Nota**: Seeders creează 2 utilizatori de test:
- Admin: `admin@sneakers.com` / `password`
- User: `user@sneakers.com` / `password`

#### 7. Instalează Laravel UI pentru autentificare (dacă este necesar)

```bash
composer require laravel/ui
php artisan ui bootstrap --auth
npm install && npm run build
```

#### 8. Pornește serverul de dezvoltare

```bash
php artisan serve
```

Aplicația va fi accesibilă la: **http://localhost:8000**

## 👥 Conturi de Test

După rularea seederilor, puteți utiliza următoarele conturi:

### Cont Admin
- **Email**: admin@sneakers.com
- **Parola**: password
- **Permisiuni**: Acces la panoul admin pentru gestionarea produselor

### Cont Utilizator
- **Email**: user@sneakers.com
- **Parola**: password
- **Permisiuni**: Acces la funcționalitățile de cumpărături

## 📚 Structura Bazei de Date

### Tabele Principale

#### Users
- id, name, email, password, is_admin, timestamps

#### Categories
- id, name, slug, description, timestamps

#### Products
- id, name, brand, description, price, size, color, stock, image_url, category_id, timestamps

#### Cart
- id, user_id, product_id, quantity, timestamps

#### Orders
- id, user_id, total_price, status, shipping_address, timestamps

#### Order_Items
- id, order_id, product_id, quantity, price, timestamps

## 🛣️ Route-uri Principale

### Route-uri Publice
- `GET /` - Pagina principală
- `GET /products` - Lista produse
- `GET /products/{product}` - Detalii produs
- `GET /categories/{category}` - Produse pe categorie

### Route-uri Autentificate
- `GET /cart` - Coș de cumpărături
- `POST /cart/{product}` - Adaugă în coș
- `GET /orders` - Comenzile mele
- `GET /orders/checkout` - Finalizare comandă
- `POST /orders` - Plasează comanda

### Route-uri Admin
- `GET /admin/products` - Lista produse (admin)
- `GET /admin/products/create` - Adaugă produs
- `GET /admin/products/{product}/edit` - Editează produs
- `DELETE /admin/products/{product}` - Șterge produs

## 🎨 Personalizare

### Schimbarea Stilurilor
Stilurile CSS sunt integrate direct în fiecare view Blade. Pentru a modifica design-ul:
1. Deschide fișierele din `resources/views/`
2. Modifică secțiunea `@section('styles')`

### Adaugarea de Categorii
1. Deschide `database/seeders/CategorySeeder.php`
2. Adăuga noi categorii în array-ul `$categories`
3. Rulează `php artisan db:seed --class=CategorySeeder`

### Adaugarea de Produse
1. Accesați panoul admin: `/admin/products`
2. Autentificați-vă cu contul admin
3. Clic pe "Adaugă Produs Nou"

## 🔧 Comenzi Utile

```bash
# Curăță cache-ul
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Recreează baza de date și seeders
php artisan migrate:fresh --seed

# Rulează doar seeders
php artisan db:seed

# Creează un link simbolic pentru storage (dacă folosiți imagini locale)
php artisan storage:link
```

## 📝 Funcționalități Viitoare

- [ ] Sistem de review-uri și rating-uri
- [ ] Wishlist (lista de dorințe)
- [ ] Filtrare avanșată pe mărimi
- [ ] Integrare cu sisteme de plată (Stripe, PayPal)
- [ ] Upload imagini locale pentru produse
- [ ] Sistem de cupoane de reducere
- [ ] Newsletter și no tificări email
- [ ] Rapoarte și statistici în panoul admin
- [ ] Multi-limbaj (i18n)
- [ ] API RESTful pentru mobile apps

## 🐛 Debugging

### Problema: "Base table or view not found"
**Soluție**: Rulează migrațiile:
```bash
php artisan migrate
```

### Problema: "Class 'App\Models\User' not found"
**Soluție**: Regenerează autoloader-ul:
```bash
composer dump-autoload
```

### Problema: Route-uri de autentificare lipsă
**Soluție**: Instalează Laravel UI:
```bash
composer require laravel/ui
php artisan ui bootstrap --auth
```

## 📝 Licență

Acest proiect este open-source și disponibil sub licența MIT.

## 👤 Autor

Creat pentru demonstrație și învățare.

## 📞 Contact și Suport

Pentru probleme sau întrebări, vă rugăm să creați un issue pe repository.

---

**Enjoy coding! 🚀👟**
