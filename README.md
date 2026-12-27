
# FloraDesk Admin 🌿

**FloraDesk Admin** est une application web d'administration permettant de gérer les plantes, les stocks, les catégories et les commandes d'une jardinerie.

Ce projet a été réalisé dans le cadre du **Sprint 4 – Brief 2** chez YouCode.

## 🚀 Technologies utilisées

- PHP 8
- MySQL
- PDO
- HTML5
- Tailwind CSS
- Docker & Docker Compose
- phpMyAdmin

## ✨ Fonctionnalités

### 1. Dashboard
- Nombre total de plantes.
- Quantité totale en stock.
- Valeur totale du stock.
- Chiffre d'affaires des commandes livrées.
- Nombre de plantes en stock critique.

### 2. Gestion des plantes
- Affichage de la liste des plantes.
- Recherche par nom.
- Filtrage par catégorie.
- Ajout d'une plante.
- Modification d'une plante.
- Suppression sécurisée avec vérification des commandes.
- Détection des plantes en stock critique.

### 3. Gestion des commandes
- Affichage des commandes.
- Affichage du montant total de chaque commande.
- Consultation des détails d'une commande.
- Affichage des clients, plantes, quantités et prix unitaires.

## 📸 Captures d'écran

### Dashboard
![Dashboard](docs/screenshots/sc1.png)

### Gestion des plantes
![Gestion des plantes](docs/screenshots/sc2.png)

### Gestion des commandes
![Gestion des commandes](docs/screenshots/sc3.png)

## ⚙️ Installation et configuration

### Prérequis
- PHP 8 ou supérieur.
- Docker et Docker Compose.
- Git.

### 1. Cloner le projet

```bash
git clone https://github.com/med00-co/sp4-b2_FloraDesk_Admin.git
cd sp4-b2_FloraDesk_Admin
```

### 2. Démarrer la base de données

```bash
docker compose up -d
```

La base de données MySQL est accessible sur le port `3307`.

### 3. Accéder à phpMyAdmin

Ouvrir :

http://localhost:8080

Identifiants par défaut :

- Username : `root`
- Password : `root`

Si nécessaire, importer les fichiers SQL dans l'ordre suivant :
1. `database/schema.sql`
2. `database/data.sql`

### 4. Configurer la connexion

Vérifier les paramètres de connexion dans `config.php` :

- Host : `127.0.0.1`
- Port : `3307`
- Database : `floradesk`
- Username : `root`
- Password : `root`

### 5. Lancer l'application

Depuis le dossier du projet :

```bash
php -S localhost:8000
```

Ouvrir ensuite :

http://localhost:8000

## 📁 Structure du projet

```text
sp4-b2_FloraDesk_Admin/
│
├── assets/
│   ├── css/
│   │   ├── input.css
│   │   └── output.css
│   └── logo.png
│
├── database/
│   ├── schema.sql
│   └── data.sql
│
├── docs/
│   └── screenshots/
│       ├── sc1.png
│       ├── sc2.png
│       └── sc3.png
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── src/
│   ├── categories.php
│   ├── plantes.php
│   ├── commandes.php
│   └── dashboard.php
│
├── index.php
├── plantes.php
├── ajouter-plante.php
├── modifier-plante.php
├── commandes.php
├── detail-commande.php
├── config.php
├── docker-compose.yml
└── README.md
```

## 👨‍💻 Auteur

**Mohamed ID IRRAMI**

YouCode – 2026