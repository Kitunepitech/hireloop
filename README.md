# 💼 Job Board — HireLoop

> Le project a été réalisé avec Laravel. Il s'agit d'une plateforme web de recherche d'emploi et de gestion de recrutements développée dans le cadre du projet Epitech MSC Pro (T-WEB-501).


## 📝 À propos du projet

**HireLoop** est une application web dynamique dédiée à la recherche d'emploi. Elle permet :
* **Aux candidats** : de consulter des annonces ciblées, de postuler en ligne et de suivre leurs candidatures.
* **Aux recruteurs** : de publier et gérer des offres d'emploi, de gérer leur entreprise et de traiter les candidatures reçues.
* **Aux administrateurs** : de superviser l'ensemble des utilisateurs, entreprises et annonces via un dashboard complet.


## 🛠️ Stack Technique

* **Backend** : PHP 8.5.4, Laravel 11.x (https://laravel.com/framework/docs/installation)
* **Frontend** : Blade, HTML5, CSS3 / Bootstrap, JavaScript / Vite (npm)
* **Base de données** : MySQL 8.4.11 (https://dev.mysql.com/doc/)
* **Outil de Build** : Vite / NPM


## 🚀 Guide d'installation (Setup)

Suivez ces étapes pour installer et exécuter le projet sur votre environnement local.

### 1. Clonage du dépôt

Ouvrez votre terminal et exécutez les commandes suivantes :

```bash
# Se déplacer dans votre répertoire de travail
cd /chemin/vers/votre/dossier

# Cloner le projet via SSH
git clone https://github.com/Kitunepitech/hireloop.git

# Accéder au dossier du projet
cd cd hireloop

```

---

### 2. Installation des dépendances

Assurez-vous que **PHP**, **Composer**, **Node.js** et **MySQL** sont installés sur votre machine.
---
> **Note Linux / Ubuntu (Optionnel) :**
> Si MySQL ou l'extension PHP-MySQL ne sont pas installés :
> ```bash
> sudo apt update
> sudo apt install mysql-server php-mysql -y
> 
> ```
> 
> 


```bash
# Installateur de dépendances PHP
composer install

# Installateur de dépendances JavaScript & Assets
npm install

```

### 3. Configuration de l'environnement

1. Dupliquez le fichier d'exemple `.env.example` pour créer votre propre `.env` :
```bash
cp .env.example .env

```


2. Éditez le fichier `.env` pour configurer la connexion à votre base de données locale :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hireloop
DB_USERNAME=votre_identifiant
DB_PASSWORD=votre_mot_de_passe

SESSION_DRIVER=file

```


3. Générez la clé d'application Laravel :
```bash
php artisan key:generate

```



---

### 4. Initialisation de la Base de Données

* **Pour une première installation** (Crée les tables et injecte des jeux de données de test) :
```bash
php artisan migrate --seed

```


* **Pour une base de données déjà existante** :
```bash
php artisan migrate

```



---

## 💻 Lancement du serveur

Pour exécuter l'application en mode développement, vous devez ouvrir **deux terminaux** :

1. **Terminal 1 — Serveur Laravel Backend** :
```bash
php artisan serve

```


2. **Terminal 2 — Compilateur de scripts Frontend (Vite)** :
```bash
npm run dev

```



---

## 🌐 Accès à l'application

Une fois les deux serveurs lancés, ouvrez votre navigateur web et rendez-vous sur :

* 🏠 **Accueil du site** : [http://127.0.0.1:8000](http://127.0.0.1:8000)

### 🔑 Identifiants de démonstration (apres `--seed`) :

* **Admin** : `admin@epitech.fr` / `admin123admin`
* **Recruteur** : `marc.leroy@hireloop.fr` / `password123`
* **Candidat** : `lucas.durand@epitech-candidat.fr` / `password123`