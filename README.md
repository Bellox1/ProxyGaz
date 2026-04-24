# ⛽ ProxyGaz - Plateforme de Distribution de Gaz

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

Une application web moderne de mise en relation entre vendeurs de gaz et consommateurs, développée avec **Laravel 12**. Cette plateforme permet de localiser les points de vente, de consulter la disponibilité des stocks en temps réel et de réserver ses bouteilles pour éviter les déplacements inutiles.

---

## ✨ Fonctionnalités Principales

### 🌍 Partie Publique (Client)
*   **Géolocalisation des vendeurs** : Visualisez les boutiques à proximité via une carte interactive (OpenStreetMap).
*   **Statut en direct** : Consultez si une boutique est ouverte ou fermée avant de vous déplacer.
*   **Catalogue des modèles** : Découvrez les différents modèles de bouteilles (6kg, 12.5kg, etc.) et les marques disponibles (Oryx, Total, SODIGAZ).

### 💎 Espace Client Premium
*   **Visibilité des stocks** : Consultez le nombre exact de bouteilles disponibles par modèle.
*   **Affichage des prix** : Accédez aux tarifs officiels et promotions en vigueur.
*   **Système de réservation** : Réservez votre bouteille en ligne pour garantir sa disponibilité à votre arrivée.
*   **Historique** : Suivi des réservations passées et en cours.

### 🏪 Espace Vendeur (Merchant)
*   **Gestion de boutique** : Créez et configurez les informations de votre point de vente (adresse, horaires, photos).
*   **Gestion des stocks** : Mettez à jour facilement le nombre de bouteilles disponibles en quelques clics.
*   **Tableau de bord** : Vue d'ensemble sur les réservations reçues et les statistiques de visibilité.
*   **Badge Premium** : Option pour mettre en avant la boutique dans les résultats de recherche.

### 🛡️ Espace Administrateur
*   **Modération** : Validation des nouveaux vendeurs et boutiques pour garantir la sécurité.
*   **Gestion des abonnements** : Suivi des paiements premium (clients et vendeurs).
*   **Statistiques globales** : Monitoring de l'activité, des revenus et de la croissance de la plateforme.

---

## 🛠️ Stack Technique

*   **Framework Backend** : Laravel 12
*   **Langage** : PHP 8.2+
*   **Frontend** :
    *   **Blade Templates** (Moteur de template)
    *   **Tailwind CSS** (Styling moderne et responsive)
    *   **Alpine.js** (Interactivité légère)
*   **Build Tool** : Vite
*   **Base de données** : MySQL / SQLite (pour le développement)
*   **Cartographie** : OpenStreetMap / Leaflet

---

## 🚀 Installation et Configuration

Suivez ces étapes pour lancer le projet en local :

### 1. Prérequis
Assurez-vous d'avoir installé :
*   PHP >= 8.2
*   Composer
*   Node.js & NPM

### 2. Cloner le projet
```bash
git clone https://github.com/votre-utilisateur/proxygaz.git
cd ProxyGaz
```

### 3. Installer les dépendances
**Backend (PHP) :**
```bash
composer install
```

**Frontend (JS/CSS) :**
```bash
npm install
```

### 4. Configuration de l'environnement
Copiez le fichier d'exemple et générez la clé d'application :
```bash
cp .env.example .env
php artisan key:generate
```
*Note : Configurez votre base de données dans le fichier `.env`.*

### 5. Base de données
Lancez les migrations et les seeders pour avoir des données de test :
```bash
php artisan migrate --seed
```

### 6. Lancer l'application
Vous aurez besoin de deux terminaux (ou utilisez la commande personnalisée) :

**Option A (Deux terminaux) :**
*   **Term 1** : `php artisan serve`
*   **Term 2** : `npm run dev`

**Option B (Commande optimisée) :**
```bash
composer dev
```

L'application sera accessible sur [http://localhost:8000](http://localhost:8000).

---

## 🔑 Rôles et Accès (Développement)

Si vous avez utilisé les seeders (`--seed`), vous pouvez vous connecter avec :
*   **Utilisateur de test** : `test@example.com` / `password`
*   **Accès Dashboard** : `/dashboard`

---

## 📄 Licence

Ce projet est sous licence MIT.
