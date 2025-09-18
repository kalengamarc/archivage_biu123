# Archivage BIU

Application de gestion et de partage de documents académiques pour la Bibliothèque Interuniversitaire (BIU).

## Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)
- Composer (pour les dépendances optionnelles)

## Installation

1. Cloner le dépôt :
   ```bash
   git clone [URL_DU_DEPOT] archivage_biu123
   cd archivage_biu123
   ```

2. Configurer la base de données :
   - Créer une base de données MySQL nommée `archivage_biu`
   - Importer le fichier `database/schema.sql`

3. Configurer l'application :
   - Copier `.env.example` vers `.env` et modifier les paramètres si nécessaire
   - Ajuster les permissions des dossiers :
     ```bash
     chmod -R 755 storage/
     chmod -R 755 public/uploads/
     ```

4. Accéder à l'application :
   - Ouvrir un navigateur et aller à l'URL : `http://localhost/archivage_biu123/public`

## Structure du projet

```
archivage_biu123/
├── config/               # Fichiers de configuration
├── controllers/          # Contrôleurs
├── models/               # Modèles
├── public/               # Fichiers accessibles publiquement
│   ├── assets/           # CSS, JS, images
│   └── index.php         # Point d'entrée de l'application
├── views/                # Vues
│   ├── documents/        # Vues des documents
│   ├── errors/           # Pages d'erreur
│   └── layouts/          # Mises en page
├── .htaccess            # Configuration Apache
└── README.md            # Ce fichier
```

## Fonctionnalités

- Gestion des documents (CRUD)
- Téléchargement de fichiers
- Catégorisation des documents
- Interface responsive
- Gestion des erreurs

## Sécurité

- Protection CSRF
- Validation des entrées
- Échappement des sorties
- Gestion des erreurs sécurisée

## Licence

Ce projet est sous licence MIT.
