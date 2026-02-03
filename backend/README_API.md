# Backend Laravel - API REST

## 🚀 Description

API REST Laravel pour l'application de gestion fiduciaire avec authentification Sanctum.

## 📋 Prérequis

- PHP 8.1+
- Composer
- MySQL
- Node.js (pour le frontend)

## 🛠️ Installation

### 1. Installer les dépendances
```bash
cd backend
composer install
```

### 2. Configuration de l'environnement
```bash
cp .env.example .env
```

Modifiez le fichier `.env` avec vos paramètres de base de données:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestion_fiduciaire
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### 3. Créer la base de données
Créez une base de données MySQL nommée `gestion_fiduciaire`:
```sql
CREATE DATABASE gestion_fiduciaire CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Exécuter les migrations
```bash
php artisan migrate
```

### 5. Lancer le serveur
```bash
php artisan serve
```

L'API sera accessible sur `http://localhost:8000`

## 🔐 Authentification

L'API utilise **Laravel Sanctum** pour l'authentification par tokens.

### Inscription
```http
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Réponse:**
```json
{
  "success": true,
  "message": "Utilisateur créé avec succès",
  "data": {
    "user": { ... },
    "access_token": "1|xxxxxxxxxxxxxx",
    "token_type": "Bearer"
  }
}
```

### Connexion
```http
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

### Déconnexion
```http
POST /api/logout
Authorization: Bearer {token}
```

### Utiliser le token
Pour les routes protégées, ajoutez le header:
```
Authorization: Bearer {votre_token}
```

## 📚 Endpoints API

### Clients

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/clients` | Liste tous les clients |
| GET | `/api/clients/{id}` | Détails d'un client |
| POST | `/api/clients` | Créer un client |
| PUT | `/api/clients/{id}` | Modifier un client |
| DELETE | `/api/clients/{id}` | Supprimer un client |
| GET | `/api/clients/{id}/statistiques` | Statistiques d'un client |

**Exemple - Créer un client:**
```http
POST /api/clients
Content-Type: application/json

{
  "nom": "Entreprise ABC",
  "email": "contact@abc.com",
  "telephone": "0123456789",
  "adresse": "123 Rue Example",
  "code_postal": "75001",
  "ville": "Paris",
  "budget_annuel": 50000,
  "statut": "actif"
}
```

### Dossiers

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/dossiers` | Liste tous les dossiers |
| GET | `/api/dossiers/{id}` | Détails d'un dossier |
| POST | `/api/dossiers` | Créer un dossier |
| PUT | `/api/dossiers/{id}` | Modifier un dossier |
| DELETE | `/api/dossiers/{id}` | Supprimer un dossier |
| GET | `/api/dossiers/client/{clientId}` | Dossiers d'un client |

**Exemple - Créer un dossier:**
```http
POST /api/dossiers
Content-Type: application/json

{
  "client_id": 1,
  "collaborateur_id": 1,
  "titre": "Audit fiscal 2024",
  "description": "Audit annuel",
  "budget": 5000,
  "statut": "en_cours",
  "date_debut": "2024-01-01",
  "date_fin": "2024-12-31"
}
```

### Collaborateurs

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/collaborateurs` | Liste tous les collaborateurs |
| GET | `/api/collaborateurs/{id}` | Détails d'un collaborateur |
| POST | `/api/collaborateurs` | Créer un collaborateur |
| PUT | `/api/collaborateurs/{id}` | Modifier un collaborateur |
| DELETE | `/api/collaborateurs/{id}` | Supprimer un collaborateur |
| GET | `/api/collaborateurs/disponibles` | Collaborateurs disponibles |
| GET | `/api/collaborateurs/{id}/planning` | Planning d'un collaborateur |

### Tâches

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/taches` | Liste toutes les tâches |
| GET | `/api/taches/{id}` | Détails d'une tâche |
| POST | `/api/taches` | Créer une tâche |
| PUT | `/api/taches/{id}` | Modifier une tâche |
| DELETE | `/api/taches/{id}` | Supprimer une tâche |

**Exemple - Créer une tâche:**
```http
POST /api/taches
Content-Type: application/json

{
  "dossier_id": 1,
  "collaborateur_id": 1,
  "titre": "Révision des comptes",
  "description": "Vérifier les comptes du T1",
  "statut": "a_faire",
  "priorite": "haute",
  "date_debut": "2024-01-15",
  "date_fin": "2024-01-20",
  "heures_estimees": 8
}
```

## 🧪 Tester l'API

### Avec cURL
```bash
# Test simple
curl http://localhost:8000/api/test

# Inscription
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@test.com","password":"password123","password_confirmation":"password123"}'

# Liste des clients
curl http://localhost:8000/api/clients
```

### Avec Postman
1. Importez la collection d'endpoints
2. Configurez l'URL de base: `http://localhost:8000/api`
3. Pour les routes protégées, ajoutez le token dans Headers:
   - Key: `Authorization`
   - Value: `Bearer {votre_token}`

## 📊 Structure de la Base de Données

### Tables principales:
- **users** - Utilisateurs de l'application
- **clients** - Clients de la fiduciaire
- **collaborateurs** - Employés/collaborateurs
- **dossiers** - Dossiers clients
- **taches** - Tâches liées aux dossiers
- **personal_access_tokens** - Tokens d'authentification Sanctum

## 🔧 Commandes Utiles

```bash
# Lancer le serveur
php artisan serve

# Exécuter les migrations
php artisan migrate

# Réinitialiser la base de données
php artisan migrate:fresh

# Créer un nouveau contrôleur
php artisan make:controller NomController

# Créer un nouveau modèle avec migration
php artisan make:model NomModele -m

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Lister toutes les routes
php artisan route:list
```

## 🌐 CORS

CORS est configuré pour autoriser les requêtes depuis:
- `http://localhost:3000` (Frontend NextJS)
- `http://127.0.0.1:3000`

Pour modifier, éditez `config/cors.php`

## 🔒 Sécurité

- ✅ Authentification par tokens (Sanctum)
- ✅ Validation des données entrantes
- ✅ Protection CSRF
- ✅ Soft deletes sur les modèles
- ✅ Mass assignment protection

## 📝 Format des Réponses

Toutes les réponses API suivent ce format:

**Succès:**
```json
{
  "success": true,
  "data": { ... },
  "message": "Message de succès"
}
```

**Erreur:**
```json
{
  "success": false,
  "message": "Message d'erreur",
  "errors": { ... }
}
```

## 🚀 Déploiement

### Production
1. Configurez les variables d'environnement
2. Exécutez les migrations
3. Optimisez l'application:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 📞 Support

Pour toute question, consultez:
- [Documentation Laravel](https://laravel.com/docs)
- [Documentation Sanctum](https://laravel.com/docs/sanctum)
