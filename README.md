# Foot - Système de Réservation de Terrains de Football ⚽

## 📋 Description

Application web complète de réservation de terrains de football développée en PHP. Le système permet aux clients de réserver des terrains, commander des équipements sportifs, et laisser des avis. Les administrateurs peuvent gérer les réservations, les terrains, les produits et interagir avec les clients.

## ✨ Fonctionnalités

### Pour les Clients
- 🔐 Inscription et connexion sécurisées
- 📅 Réservation de terrains de football
- 🛒 Commande de produits (ballons, chaussures, équipements)
- ⭐ Système d'avis et de notation des terrains
- 📱 Chatbot d'assistance
- 🔔 Notifications en temps réel
- 📜 Historique des réservations et commandes

### Pour les Administrateurs
- 👥 Gestion des clients
- 🏟️ Gestion des terrains (ajout, modification, suppression)
- 📦 Gestion des produits et du stock
- 📊 Gestion des réservations et commandes
- 💬 Réponses aux avis clients
- 📧 Gestion des messages de contact

## 🛠️ Technologies Utilisées

- **Backend**: PHP 8.x
- **Base de données**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript
- **Serveur**: Apache (XAMPP)
- **Autres**: PDO pour la sécurité, Sessions PHP

## 📦 Installation

### Prérequis
- XAMPP (ou WAMP/LAMP) avec PHP 8.x et MySQL
- Git

### Étapes d'installation

1. **Cloner le repository**
```bash
git clone https://github.com/AhmedYassineAfli/Foot.git
cd Foot
```

2. **Configurer la base de données**
- Ouvrir phpMyAdmin (`http://localhost/phpmyadmin`)
- Importer le fichier `urbain_db.sql` ou `urbain_db_complete.sql`

3. **Configurer la connexion à la base de données**
- Éditer le fichier `config/db.php`
- Modifier les paramètres de connexion si nécessaire:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'urbain_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

4. **Démarrer le serveur**
- Démarrer Apache et MySQL depuis XAMPP
- Accéder à l'application: `http://localhost/foot`

## 🗄️ Structure de la Base de Données

- **client** - Informations des clients
- **adminn** - Informations des administrateurs
- **terrain** - Terrains disponibles
- **reservation** - Réservations de terrains
- **product** - Produits en vente/location
- **commande** - Commandes clients
- **detail_commande** - Détails des commandes
- **avis_terrain** - Avis et notes
- **contact** - Messages de contact
- **notifications** - Notifications clients
- **faq_bot** - Questions/réponses du chatbot

## 👤 Compte Admin par Défaut

- **Email**: `admin@urbain.com`
- **Mot de passe**: `password`

## 🔒 Sécurité

- Mots de passe hashés avec `password_hash()` (bcrypt)
- Protection contre les injections SQL avec PDO et requêtes préparées
- Validation et sanitisation des entrées utilisateur
- Tokens sécurisés pour la réinitialisation de mot de passe

## 📱 Fonctionnalités Avancées

- ✅ Système de notation et avis avec réponses admin
- ✅ Chatbot intelligent pour assistance
- ✅ Gestion automatique de la disponibilité des produits
- ✅ Nettoyage automatique des réservations annulées
- ✅ Système de notifications
- ✅ Gestion des heures indisponibles

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à ouvrir une issue ou soumettre une pull request.

## 📄 Licence

Ce projet est développé à des fins éducatives.

## 👨‍💻 Auteur

**Ahmed Yassine Afli**
- GitHub: [@AhmedYassineAfli](https://github.com/AhmedYassineAfli)

---

⭐ N'oubliez pas de mettre une étoile si ce projet vous a aidé !
