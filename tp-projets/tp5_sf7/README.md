# TP5 Symfony 7 — Formulaires et Validation

## Prérequis
- PHP >= 8.2
- Composer installé
- MySQL / MariaDB
- Symfony CLI (recommandé)

---

## ÉTAPES D'EXÉCUTION (dans l'ordre)

### 1. Copier les fichiers dans votre projet existant

Si vous avez déjà un projet Symfony tp5_sf7 :
```
Copiez uniquement les dossiers : src/ et templates/
```

Si vous partez de zéro, créez d'abord un projet Symfony :
```bash
symfony new tp5_sf7 --version="7.1.*" --webapp
cd tp5_sf7
```
Puis remplacez src/ et templates/ par les fichiers fournis.

---

### 2. Configurer la base de données

Ouvrez le fichier `.env` et modifiez cette ligne selon votre config :
```
DATABASE_URL="mysql://root:@127.0.0.1:3306/tp5_sf7?serverVersion=8.0.32&charset=utf8mb4"
```
- Si votre MySQL a un mot de passe : `mysql://root:monmotdepasse@127.0.0.1:3306/tp5_sf7`
- Si vous utilisez XAMPP/WAMP : généralement root sans mot de passe

---

### 3. Installer les dépendances

```bash
composer install
```

---

### 4. Créer la base de données

```bash
php bin/console doctrine:database:create
```

---

### 5. Créer les tables (migration)

```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```
Tapez `yes` pour confirmer.

---

### 6. Lancer le serveur de développement

```bash
symfony server:start
```
OU si vous n'avez pas la CLI Symfony :
```bash
php -S localhost:8000 -t public/
```

---

### 7. Ouvrir dans le navigateur

```
http://localhost:8000
```

---

## Structure des fichiers fournis

```
src/
├── Controller/
│   └── IndexController.php     ← Routes: /, /article/new, /article/edit/{id}, /article/delete/{id}
├── Entity/
│   └── Article.php             ← Entité avec contraintes @Assert
├── Form/
│   └── ArticleType.php         ← Classe formulaire (champs nom + prix)
└── Repository/
    └── ArticleRepository.php

templates/
├── base.html.twig              ← Layout Bootstrap 5
├── inc/
│   └── navbar.html.twig        ← Barre de navigation
└── articles/
    ├── index.html.twig         ← Liste des articles
    ├── new.html.twig           ← Formulaire ajout
    └── edit.html.twig          ← Formulaire modification
```

---

## Contraintes de validation implémentées

| Champ | Contrainte | Message |
|-------|-----------|---------|
| nom | Length(min:5, max:50) | "Le nom doit comporter au moins/plus N caractères" |
| prix | NotEqualTo(0) | "Le prix d'un article ne doit pas être égal à 0" |

La validation HTML5 est désactivée (`novalidate`) pour que Symfony affiche ses propres messages d'erreur.

---

## Commandes utiles

```bash
# Vider le cache
php bin/console cache:clear

# Voir toutes les routes
php bin/console debug:router

# Régénérer les migrations si vous modifiez l'entité
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```
