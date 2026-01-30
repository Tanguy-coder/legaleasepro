# 🏛️ LegalEasePro

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-10.10-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**Logiciel de gestion de cabinet d'avocats**

Une solution complète pour gérer efficacement votre cabinet juridique : clients, dossiers, audiences, documents et bien plus encore.

[Fonctionnalités](#-fonctionnalités) •
[Installation](#-installation) •
[Documentation](#-documentation) •
[Contribution](#-contribution)

</div>

---

## 📋 Table des matières

- [À propos](#-à-propos)
- [Fonctionnalités](#-fonctionnalités)
- [Technologies](#-technologies)
- [Prérequis](#-prérequis)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Utilisation](#-utilisation)
- [Structure du projet](#-structure-du-projet)
- [Système de permissions](#-système-de-permissions)
- [API](#-api)
- [Tests](#-tests)
- [Contribution](#-contribution)
- [Licence](#-licence)
- [Support](#-support)

---

## 🎯 À propos

**LegalEasePro** est une application web moderne et intuitive conçue spécifiquement pour les cabinets d'avocats. Elle permet de centraliser et d'optimiser la gestion de l'ensemble des activités juridiques, depuis l'enregistrement des clients jusqu'à l'archivage des dossiers clôturés.

### Objectifs principaux

- ✅ Simplifier la gestion administrative des cabinets d'avocats
- ✅ Centraliser toutes les informations clients et dossiers
- ✅ Automatiser le suivi des échéances et rendez-vous
- ✅ Sécuriser et versionner les documents juridiques
- ✅ Faciliter la collaboration entre avocats, secrétaires et comptables

---

## 🚀 Fonctionnalités

### 👥 Gestion des Clients
- Fiche client complète (identité, contact, profession, nationalité)
- Upload et stockage sécurisé des pièces d'identité
- Recherche et filtrage avancés
- Historique complet des dossiers par client
- Téléchargement des documents clients

### 📁 Gestion des Dossiers
- Création et suivi de dossiers juridiques
- Catégorisation personnalisable (civil, pénal, commercial, etc.)
- Gestion des montants et suivi des paiements
- Système d'étapes de traitement configurable
- Archivage automatique avec durée de conservation
- Assignation de responsables
- Recherche multicritères et filtres

### 📄 Gestion Documentaire
- Upload de documents multiples par dossier
- Système de versionnement intégré
- Éditeur de texte riche pour création de documents
- Recherche de documents par critères
- Téléchargement sécurisé
- Historique des modifications

### ⚖️ Gestion des Audiences
- Planification d'audiences
- Liaison avec clients et dossiers
- Suivi des dates et résultats
- Calendrier des audiences à venir

### 📅 Gestion des Rendez-vous
- Calendrier interactif (vue mensuelle, hebdomadaire, journalière)
- Création rapide de RDV
- Association client/avocat
- Notifications et rappels
- Suivi des RDV en attente

### 💼 Gestion des Acteurs
- Enregistrement des parties adverses
- Gestion des témoins, experts, etc.
- Liaison multiple dossier-acteur
- Recherche et filtrage

### 💰 Gestion Financière
- Suivi des règlements par dossier
- Gestion des montants et restes à payer
- Types de paiements personnalisables
- Rapports financiers

### 🔄 Gestion des Traitements
- Définition d'étapes de traitement par catégorie
- Modèles de constats et actes
- Suivi de progression des dossiers
- Génération automatique de documents

### 👨‍💼 Administration
- Gestion des utilisateurs et rôles
- Configuration des catégories de dossiers
- Paramétrage des traitements
- Contrôle d'accès granulaire

### 📊 Tableau de Bord
- Vue d'ensemble des activités
- Statistiques en temps réel :
  - Dossiers en cours
  - Dossiers archivés
  - Nombre de clients
  - RDV en attente
- Indicateurs de performance

---

## 🛠️ Technologies

### Backend
- **Framework** : Laravel 10.10
- **PHP** : 8.1+
- **Authentification** : Laravel Breeze
- **API** : Laravel Sanctum
- **ORM** : Eloquent
- **Mail** : Laravel Mail

### Frontend
- **Template Engine** : Blade
- **CSS Framework** : Bootstrap 5.3.3 + Tailwind CSS
- **JavaScript** : 
  - jQuery 3.7.1
  - Alpine.js 3.4.2
  - Axios
- **Composants UI** :
  - DataTables (tableaux interactifs)
  - Select2 (sélection avancée)
  - FullCalendar 6.1.11 (calendrier)
  - SweetAlert2 (alertes)
  - Toastr (notifications)

### Outils de développement
- **Build** : Vite 5.0
- **Package Manager** : NPM / Composer
- **CSS Preprocessor** : Sass
- **Icons** : iCheck, Custom icons

---

## 📦 Prérequis

Avant d'installer LegalEasePro, assurez-vous d'avoir :

- **PHP** : >= 8.1
- **Composer** : >= 2.0
- **Node.js** : >= 18.x
- **NPM** : >= 9.x
- **Base de données** : MySQL >= 8.0 ou PostgreSQL >= 13
- **Serveur web** : Apache ou Nginx
- **Extensions PHP requises** :
  - OpenSSL
  - PDO
  - Mbstring
  - Tokenizer
  - XML
  - Ctype
  - JSON
  - BCMath
  - Fileinfo

---

## 💻 Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/toor96/LegalEasePro.git
cd LegalEasePro
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Installer les dépendances JavaScript

```bash
npm install
```

### 4. Configurer l'environnement

```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

### 5. Configurer la base de données

Éditez le fichier `.env` et configurez votre connexion à la base de données :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=legaleasepro
DB_USERNAME=votre_username
DB_PASSWORD=votre_password
```

### 6. Exécuter les migrations

```bash
php artisan migrate
```

### 7. Créer le lien symbolique pour le stockage

```bash
php artisan storage:link
```

### 8. Compiler les assets

```bash
# Pour le développement
npm run dev

# Pour la production
npm run build
```

### 9. Démarrer le serveur

```bash
php artisan serve
```

L'application sera accessible à l'adresse : `http://localhost:8000`

---

## ⚙️ Configuration

### Configuration du mail

Configurez vos paramètres SMTP dans le fichier `.env` :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=votre_email@example.com
MAIL_PASSWORD=votre_mot_de_passe
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Configuration du stockage

Les fichiers uploadés (documents, pièces d'identité) sont stockés dans :

```
storage/app/public/Documents/
```

### Cache et optimisation

Pour optimiser les performances en production :

```bash
# Cache de configuration
php artisan config:cache

# Cache des routes
php artisan route:cache

# Cache des vues
php artisan view:cache

# Pour nettoyer tous les caches
php artisan optimize:clear
```

---

## 📖 Utilisation

### Premier démarrage

1. **Créer le premier administrateur** : Utilisez les seeders ou créez un utilisateur manuellement avec `groupe_id = 1`

2. **Configurer les groupes** : Créez les groupes utilisateurs (Admin, Avocat, Secrétaire, Comptable)

3. **Créer les catégories de dossiers** : Définissez vos catégories (Civil, Pénal, Commercial, etc.)

4. **Configurer les traitements** : Paramétrez les étapes de traitement par catégorie

### Workflow typique

#### Pour un avocat :
1. Enregistrer un nouveau client
2. Créer un dossier pour ce client
3. Uploader les documents nécessaires
4. Planifier des audiences et RDV
5. Suivre l'avancement du traitement
6. Archiver le dossier une fois terminé

#### Pour une secrétaire :
1. Gérer les RDV au calendrier
2. Enregistrer les clients
3. Uploader les documents
4. Mettre à jour les informations des dossiers

#### Pour un comptable :
1. Enregistrer les règlements
2. Suivre les montants dus
3. Générer des rapports financiers

### Raccourcis utiles

- `/clear-cache` : Vider le cache de configuration
- `/storage` : Créer le lien symbolique de stockage

---

## 📂 Structure du projet

```
LegalEasePro/
├── app/
│   ├── Console/              # Commandes Artisan
│   ├── Http/
│   │   ├── Controllers/      # 16 contrôleurs métier
│   │   ├── Middleware/       # Middlewares personnalisés
│   │   ├── Requests/         # Validation des requêtes
│   │   └── Resources/        # Formatage des réponses API
│   ├── Mail/                 # Classes de mail
│   ├── Models/               # 17 modèles Eloquent
│   └── Providers/            # Service providers
│
├── database/
│   ├── migrations/           # 24 migrations
│   ├── seeders/              # Seeders
│   └── factories/            # Factories pour tests
│
├── public/
│   ├── css/                  # Styles compilés
│   ├── js/                   # Scripts compilés
│   ├── assets/               # Assets sources
│   └── richtexteditor/       # Éditeur de texte riche
│
├── resources/
│   ├── css/                  # Styles sources
│   ├── js/                   # Scripts sources
│   └── views/
│       ├── auth/             # Vues d'authentification
│       ├── layouts/          # Templates de base
│       ├── pages/            # 30 pages métier
│       └── components/       # Composants Blade
│
├── routes/
│   ├── web.php               # Routes web
│   ├── api.php               # Routes API
│   └── auth.php              # Routes d'authentification
│
├── storage/
│   └── app/
│       └── public/
│           └── Documents/    # Documents uploadés
│
└── tests/                    # Tests unitaires et fonctionnels
```

---

## 🔐 Système de permissions

LegalEasePro utilise un système de rôles basé sur les groupes :

### Groupes disponibles

| Groupe ID | Nom | Description | Accès |
|-----------|-----|-------------|-------|
| 1 | **Admin** | Administrateur système | Accès complet + gestion des utilisateurs |
| 2 | **SubAdmin** | Sous-administrateur | Accès étendu sans gestion utilisateurs |
| 3 | **Secrétaire** | Secrétaire | Gestion clients, RDV, documents |
| 4 | **Comptable** | Comptable | Gestion financière et règlements |

### Middlewares

```php
// Routes administrateur uniquement
Route::middleware(['auth', 'admin'])->group(function() {
    Route::resource('users', UserController::class);
});

// Routes métier (tous les utilisateurs connectés)
Route::middleware(['auth', 'api'])->group(function() {
    Route::resource('clients', ClientController::class);
    Route::resource('dossiers', DossierController::class);
    // ...
});
```

### Permissions par fonctionnalité

#### Admin (groupe_id = 1)
- ✅ Gestion des utilisateurs
- ✅ Gestion des groupes
- ✅ Configuration du système
- ✅ Accès à toutes les fonctionnalités

#### Autres utilisateurs
- ✅ Gestion des clients
- ✅ Gestion des dossiers
- ✅ Gestion des documents
- ✅ Gestion des audiences et RDV
- ✅ Consultation des archives

---

## 🔌 API

### Endpoints principaux

#### Clients
```http
GET    /clients              # Liste des clients
POST   /clients              # Créer un client
GET    /clients/{id}         # Détails d'un client
PUT    /clients/{id}         # Modifier un client
GET    /client/search?search={term}  # Rechercher un client
```

#### Dossiers
```http
GET    /dossiers             # Liste des dossiers
POST   /dossies/store        # Créer un dossier
GET    /dossiers/{id}        # Détails d'un dossier
POST   /dossiers/{id}/update # Modifier un dossier
GET    /fetch/dossier/{client_id}  # Dossiers d'un client
GET    /client/dossier/search?search={term}  # Rechercher
```

#### Documents
```http
POST   /documents/store      # Upload un document
GET    /documents/{id}       # Liste des documents d'un dossier
GET    /document/{version}/dowload  # Télécharger une version
```

#### Rendez-vous
```http
GET    /rdvs                 # Liste des RDV
POST   /rdvs                 # Créer un RDV
GET    /calendrier           # Calendrier des RDV
```

### Format des réponses

```json
{
  "data": [
    {
      "id": 1,
      "libelle": "Dossier Civil - Divorce",
      "montant": 500000,
      "reste": 250000,
      "client": {
        "nom": "Dupont",
        "prenom": "Jean"
      }
    }
  ]
}
```

---

## 🧪 Tests

### Exécuter les tests

```bash
# Tous les tests
php artisan test

# Tests spécifiques
php artisan test --filter ClientTest

# Avec couverture de code
php artisan test --coverage
```

### Types de tests

- **Tests unitaires** : `tests/Unit/`
- **Tests fonctionnels** : `tests/Feature/`
- **Tests d'authentification** : `tests/Feature/Auth/`

---

## 🤝 Contribution

Les contributions sont les bienvenues ! Voici comment contribuer :

### 1. Forker le projet

```bash
git clone https://github.com/votre-username/LegalEasePro.git
```

### 2. Créer une branche

```bash
git checkout -b feature/nouvelle-fonctionnalite
```

### 3. Commiter vos changements

```bash
git commit -m "feat: ajout de la fonctionnalité X"
```

### 4. Pousser vers la branche

```bash
git push origin feature/nouvelle-fonctionnalite
```

### 5. Ouvrir une Pull Request

### Convention de commits

Nous utilisons les [Conventional Commits](https://www.conventionalcommits.org/) :

- `feat:` Nouvelle fonctionnalité
- `fix:` Correction de bug
- `docs:` Documentation
- `style:` Formatage, points-virgules manquants, etc.
- `refactor:` Refactorisation du code
- `test:` Ajout de tests
- `chore:` Maintenance

### Code de conduite

- Respectez les standards PSR-12 pour PHP
- Utilisez ESLint pour JavaScript
- Documentez votre code
- Écrivez des tests pour les nouvelles fonctionnalités

---

## 📝 Licence

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

```
MIT License

Copyright (c) 2024 LegalEasePro

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 💬 Support

### Documentation

- [Laravel Documentation](https://laravel.com/docs/10.x)
- [Bootstrap Documentation](https://getbootstrap.com/docs/5.3/)
- [FullCalendar Documentation](https://fullcalendar.io/docs)

### Besoin d'aide ?

- 📧 Email : support@legaleasepro.com
- 🐛 Issues : [GitHub Issues](https://github.com/votre-username/LegalEasePro/issues)
- 💬 Discussions : [GitHub Discussions](https://github.com/votre-username/LegalEasePro/discussions)

### FAQ

**Q: Comment réinitialiser un mot de passe utilisateur ?**  
R: Utilisez la fonctionnalité "Mot de passe oublié" ou exécutez `php artisan tinker` et utilisez `Hash::make()`.

**Q: Comment changer la langue de l'application ?**  
R: Modifiez `'locale' => 'fr'` dans `config/app.php`.

**Q: Comment sauvegarder la base de données ?**  
R: Utilisez `mysqldump` ou `pg_dump` selon votre SGBD.

**Q: L'upload de fichiers ne fonctionne pas ?**  
R: Vérifiez les permissions sur `storage/` et exécutez `php artisan storage:link`.

---

## 🎉 Remerciements

Merci à tous les contributeurs et aux technologies open source qui rendent ce projet possible :

- [Laravel](https://laravel.com)
- [Bootstrap](https://getbootstrap.com)
- [FullCalendar](https://fullcalendar.io)
- [DataTables](https://datatables.net)
- [Select2](https://select2.org)
- Et tous les autres packages utilisés !

---

## 📊 Statistiques du projet

- **Modèles** : 17
- **Contrôleurs** : 16
- **Migrations** : 24
- **Vues** : 30+
- **Middlewares** : 4 personnalisés
- **Routes** : 50+

---

<div align="center">

**Fait avec ❤️ pour les cabinets d'avocats**

[⬆ Retour en haut](#-legaleasepro)

</div>
