# 🚀 BACKEND - API LARAVEL

## 📋 CE QUI A ÉTÉ CRÉÉ

Votre backend Laravel est maintenant complet avec :

### ✅ **Base de données MySQL**
- **4 tables créées** dans la base `gestion_fiduciaire`
- Migrations exécutées avec succès

### ✅ **Modèles (Models)**
- `Client` - Gestion des clients
- `Collaborateur` - Gestion des employés
- `Dossier` - Gestion des dossiers clients
- `Tache` - Gestion des tâches (capacity planning)

### ✅ **Contrôleurs API**
- `ClientController` - CRUD complet pour les clients
- `CollaborateurController` - CRUD + capacity planning

### ✅ **Routes API configurées**
- Toutes les routes sont dans `routes/api.php`
- Préfixe automatique : `/api`

---

## 📊 STRUCTURE DE LA BASE DE DONNÉES

### **Table : clients**
```sql
- id (clé primaire)
- nom
- email (unique)
- telephone
- adresse, code_postal, ville
- budget_annuel (budget total du client)
- budget_utilise (budget déjà consommé)
- statut (actif, inactif, en_attente)
- timestamps (created_at, updated_at)
- deleted_at (soft delete)
```

### **Table : collaborateurs**
```sql
- id
- nom, prenom
- email (unique)
- telephone
- poste (ex: Comptable, Manager)
- departement
- capacite_hebdomadaire (heures par semaine, ex: 40)
- heures_occupees (heures déjà assignées)
- statut (actif, conge, inactif)
- timestamps
- deleted_at
```

### **Table : dossiers**
```sql
- id
- client_id (relation avec clients)
- reference (ex: DOS-2026-001)
- nom
- description
- date_debut, date_fin
- budget_alloue (budget prévu)
- budget_consomme (budget utilisé)
- statut (en_cours, termine, en_attente, annule)
- priorite (basse, normale, haute, urgente)
- timestamps
- deleted_at
```

### **Table : taches**
```sql
- id
- dossier_id (relation avec dossiers)
- collaborateur_id (relation avec collaborateurs)
- titre
- description
- date_debut, date_fin
- heures_estimees
- heures_realisees
- statut (a_faire, en_cours, termine, bloque)
- priorite (basse, normale, haute)
- timestamps
- deleted_at
```

---

## 🌐 ENDPOINTS DE L'API

Toutes les routes sont préfixées par `/api`

### **📁 CLIENTS**

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/clients` | Liste tous les clients |
| GET | `/api/clients/{id}` | Détails d'un client |
| POST | `/api/clients` | Créer un nouveau client |
| PUT | `/api/clients/{id}` | Modifier un client |
| DELETE | `/api/clients/{id}` | Supprimer un client |
| GET | `/api/clients/{id}/statistiques` | Statistiques d'un client |

### **👥 COLLABORATEURS**

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/collaborateurs` | Liste tous les collaborateurs |
| GET | `/api/collaborateurs/disponibles` | Collaborateurs disponibles |
| GET | `/api/collaborateurs/{id}` | Détails d'un collaborateur |
| GET | `/api/collaborateurs/{id}/planning` | Planning d'un collaborateur |
| POST | `/api/collaborateurs` | Créer un collaborateur |
| PUT | `/api/collaborateurs/{id}` | Modifier un collaborateur |
| DELETE | `/api/collaborateurs/{id}` | Supprimer un collaborateur |

### **🧪 TEST**

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/test` | Vérifier que l'API fonctionne |

---

## 🚀 COMMENT UTILISER L'API

### **Serveur démarré sur :** 
```
http://127.0.0.1:8000
```

### **1. Tester l'API**
Ouvrez votre navigateur ou utilisez curl :
```bash
http://127.0.0.1:8000/api/test
```

Réponse attendue :
```json
{
    "success": true,
    "message": "API Laravel fonctionne correctement !",
    "version": "1.0",
    "date": "2026-02-03 16:17:52"
}
```

### **2. Créer un client**
```bash
POST http://127.0.0.1:8000/api/clients
Content-Type: application/json

{
    "nom": "Entreprise ABC",
    "email": "contact@abc.com",
    "telephone": "0123456789",
    "adresse": "123 Rue Example",
    "code_postal": "75001",
    "ville": "Paris",
    "budget_annuel": 50000
}
```

### **3. Lister tous les clients**
```bash
GET http://127.0.0.1:8000/api/clients
```

### **4. Voir un client spécifique**
```bash
GET http://127.0.0.1:8000/api/clients/1
```

### **5. Créer un collaborateur**
```bash
POST http://127.0.0.1:8000/api/collaborateurs
Content-Type: application/json

{
    "nom": "Dupont",
    "prenom": "Jean",
    "email": "jean.dupont@email.com",
    "telephone": "0123456789",
    "poste": "Comptable",
    "departement": "Comptabilité",
    "capacite_hebdomadaire": 40
}
```

### **6. Voir les collaborateurs disponibles**
```bash
GET http://127.0.0.1:8000/api/collaborateurs/disponibles?heures=10
```
Retourne les collaborateurs ayant au moins 10 heures de disponibles

---

## 🔧 COMMANDES UTILES

```bash
# Démarrer le serveur
php artisan serve

# Voir les routes
php artisan route:list

# Créer une migration
php artisan make:migration nom_de_la_migration

# Exécuter les migrations
php artisan migrate

# Annuler la dernière migration
php artisan migrate:rollback

# Créer un contrôleur
php artisan make:controller NomController

# Créer un modèle
php artisan make:model NomModel

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

---

## 💡 CONCEPTS CLÉS

### **🔹 Modèles (Models)**
- Représentent les tables de la base de données
- Permettent de manipuler les données facilement
- Contiennent les relations entre les tables

### **🔹 Contrôleurs (Controllers)**
- Gèrent la logique métier
- Traitent les requêtes HTTP
- Retournent des réponses JSON

### **🔹 Routes (Routes)**
- Définissent les URLs de l'API
- Associent une URL à un contrôleur

### **🔹 Migrations**
- Historique de la base de données
- Permettent de créer/modifier les tables
- Versionning de la structure

### **🔹 API REST**
- Architecture stateless (sans état)
- Communication via HTTP
- Format JSON pour les données

---

## 🎯 PROCHAINES ÉTAPES

1. **Connecter le frontend au backend**
   - Modifier le frontend NextJS pour appeler l'API
   - Utiliser `fetch` ou `axios` pour les requêtes HTTP

2. **Ajouter des données de test**
   - Créer des seeders
   - Remplir la base avec des données d'exemple

3. **Ajouter l'authentification**
   - Laravel Sanctum pour les tokens
   - Protection des routes sensibles

4. **Créer les contrôleurs manquants**
   - DossierController
   - TacheController

5. **Ajouter des validations**
   - Form Requests
   - Règles de validation personnalisées

6. **Créer des tests**
   - Tests unitaires
   - Tests d'intégration

---

## 📞 BESOIN D'AIDE ?

- Documentation Laravel : https://laravel.com/docs
- Documentation API REST : https://restfulapi.net/
- MySQL Workbench : Pour visualiser votre base de données

---

**Votre backend est maintenant opérationnel ! 🎉**

Le serveur tourne sur **http://127.0.0.1:8000** et vous pouvez commencer à l'utiliser depuis votre frontend NextJS.
