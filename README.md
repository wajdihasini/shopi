# 🛍️ ShopLaravel — Application E-Commerce Complète

> Projet DS2 — Programmation Web 2 | Laravel | 2ème année E-Business

---

## 🏗️ Architecture du projet

```
ShopLaravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           → Authentification (Login, Register, Password)
│   │   │   ├── ProductController.php
│   │   │   ├── CartController.php
│   │   │   ├── OrderController.php
│   │   │   ├── ReviewController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── ProfileController.php
│   │   │   └── Admin/
│   │   │       └── AdminController.php
│   │   ├── Middleware/
│   │   │   └── AdminMiddleware.php
│   │   └── Requests/
│   │       ├── StoreProductRequest.php
│   │       └── StoreOrderRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   └── Review.php
│   └── Providers/
├── database/
│   ├── migrations/             → 6 tables + timestamps
│   ├── seeders/                → Données de test réalistes
│   └── factories/
├── resources/views/            → Blade templates (layout + pages)
├── routes/
│   ├── web.php                 → Routes web protégées par middleware
│   └── api.php                 → API REST (bonus)
└── public/                     → Assets compilés
```

---

## ⚙️ Installation

### Prérequis
- PHP >= 8.1
- Composer
- MySQL 8+
- Node.js >= 18

### Étapes

```bash
# 1. Cloner le projet
git clone https://github.com/votre-username/shoplara.git
cd shoplara

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JS
npm install && npm run build

# 4. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 5. Configurer la base de données dans .env
# DB_DATABASE=shoplara
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Lancer les migrations + seeders
php artisan migrate --seed

# 7. Créer le lien storage
php artisan storage:link

# 8. Lancer le serveur
php artisan serve
```

### Accès par défaut
| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Admin | admin@shop.com | password |
| User | user@shop.com | password |

---

## 🎯 Fonctionnalités implémentées

### ✅ Obligatoires
- [x] Authentification complète (inscription, connexion, email verification, reset password)
- [x] CRUD Produits avec upload d'images
- [x] Catalogue public avec recherche, filtres, tri
- [x] Panier (ajout, modification quantité, suppression)
- [x] Commandes (passage, historique, statuts)
- [x] Évaluations (notation étoiles + commentaires)

### 🔴 Bonus Niveau 3 (3 pts)
- [x] Gestion des rôles Admin/User
- [x] Interface Admin complète (dashboard, gestion produits/commandes/users)
- [x] Pagination
- [x] Upload d'images
- [x] Recherche AJAX

---

## 🔒 Sécurité
- **CSRF** : `@csrf` sur tous les formulaires + middleware VerifyCsrfToken
- **XSS** : `{{ }}` Blade pour l'échappement automatique, `{!! !!}` évité
- **SQL Injection** : Eloquent ORM exclusivement, paramètres liés
- **Autorisation** : Policies Laravel (Gate) + middleware auth/admin
- **Validation** : Form Requests avec règles strictes

---

## 🗄️ Schéma de base de données

```
users          → id, name, email, password, role, avatar, email_verified_at
categories     → id, name, slug, description, image
products       → id, user_id(FK), category_id(FK), title, description, price, stock, image, is_active
orders         → id, user_id(FK), total, status(pending/validated/cancelled), notes, address
order_items    → id, order_id(FK), product_id(FK), quantity, unit_price
reviews        → id, user_id(FK), product_id(FK), rating(1-5), comment
```

### Relations Eloquent
- User `hasMany` Products, Orders, Reviews
- Category `hasMany` Products
- Product `belongsTo` User, Category | `hasMany` OrderItems, Reviews
- Order `belongsTo` User | `hasMany` OrderItems
- OrderItem `belongsTo` Order, Product
- Review `belongsTo` User, Product
