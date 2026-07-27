# 📚 Gestion d'une Bibliothèque — Projet Laravel

Application web de gestion de bibliothèque développée avec **Laravel 13**, permettant de gérer les auteurs, les livres, les membres et les emprunts.

Projet réalisé par **Serigne Mbaye Diouf** — ESITEC / Groupe SUP de CO Dakar.

## 🚀 Fonctionnalités

- **Auteurs** : création, liste, détail, modification, suppression
- **Livres** : liés à un auteur, avec titre, résumé et année de publication
- **Membres** : gestion des inscrits (email unique)
- **Emprunts** : liaison livre + membre, avec date d'emprunt et action « marquer comme rendu »
- Suppression en cascade (supprimer un auteur supprime ses livres, etc.)
- Validation des formulaires avec messages d'erreur
- Messages de confirmation après chaque action

## 🛠️ Technologies utilisées

- **Laravel 13** (PHP 8.3)
- **MySQL** (via XAMPP)
- **Blade** (moteur de templates)
- **Eloquent ORM**

## 📦 Installation

```bash
git clone https://github.com/dioufserignembaye93-stack/bibliotheque-laravel.git
cd bibliotheque-laravel
composer install
cp .env.example .env
php artisan key:generate
```

Configurer la base de données dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bibliotheque
DB_USERNAME=root
DB_PASSWORD=
```

Puis lancer les migrations et le peuplement de la base :

```bash
php artisan migrate --seed
php artisan serve
```

L'application est ensuite accessible sur `http://127.0.0.1:8000`.

## 🗂️ Structure du projet

```
app/Http/Controllers/   → Controllers Resource (Author, Book, Member, Loan)
app/Models/              → Models Eloquent et leurs relations
database/migrations/     → Structure des tables
database/factories/      → Génération de fausses données
database/seeders/        → Peuplement de la base
resources/views/         → Vues Blade (layout + 4 CRUD)
routes/web.php           → Déclaration des routes
```

## 🧩 Modèle de données

- Un **Auteur** possède plusieurs **Livres**
- Un **Livre** appartient à un **Auteur**
- Un **Membre** possède plusieurs **Emprunts**
- Un **Emprunt** appartient à un **Livre** et à un **Membre**