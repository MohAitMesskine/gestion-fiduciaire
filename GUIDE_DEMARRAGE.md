# 🚀 GUIDE DE DÉMARRAGE - ÉTAPE PAR ÉTAPE

Ce guide vous explique comment démarrer le projet du début à la fin.

---

## 📋 CE QUI A ÉTÉ CRÉÉ

Voici la structure complète du projet :

```
pfe/
├── README.md                    # Documentation principale
├── .gitignore                   # Fichiers à ignorer par Git
│
└── frontend/                    # Application NextJS + React
    ├── package.json             # Liste des dépendances npm
    ├── tsconfig.json            # Configuration TypeScript
    ├── next.config.js           # Configuration NextJS
    ├── .env.example             # Exemple de variables d'environnement
    │
    └── src/
        ├── app/
        │   ├── layout.tsx       # Structure HTML de base (header, footer)
        │   ├── page.tsx         # Page d'accueil
        │   └── globals.css      # Styles globaux de l'application
        │
        └── components/
            └── Card/
                ├── Card.tsx     # Composant réutilisable "Carte"
                └── Card.css     # Styles du composant Carte
```

---

## 🛠️ ÉTAPE 1 : INSTALLER NODE.JS

### Windows :
1. Téléchargez Node.js depuis : https://nodejs.org/
2. Choisissez la version LTS (Long Term Support) - actuellement v20.x
3. Lancez l'installeur et suivez les instructions
4. Vérifiez l'installation :
   ```bash
   node --version
   npm --version
   ```

### Vous devriez voir les numéros de version s'afficher (ex: v20.11.0 et 10.2.4)

---

## 📦 ÉTAPE 2 : INSTALLER LES DÉPENDANCES

1. **Ouvrez un terminal PowerShell dans VS Code** (Terminal > Nouveau Terminal)

2. **Allez dans le dossier frontend** :
   ```powershell
   cd frontend
   ```

3. **Installez toutes les dépendances** (cela va télécharger React, NextJS, TypeScript, etc.) :
   ```powershell
   npm install
   ```
   ⏳ Cette commande peut prendre 2-3 minutes. Elle crée le dossier `node_modules` avec toutes les librairies.

---

## 🚀 ÉTAPE 3 : LANCER LE SERVEUR DE DÉVELOPPEMENT

1. **Toujours dans le dossier frontend**, lancez le serveur :
   ```powershell
   npm run dev
   ```

2. **Vous devriez voir dans le terminal** :
   ```
   ▲ Next.js 14.0.0
   - Local:        http://localhost:3000
   - Ready in 2.5s
   ```

3. **Ouvrez votre navigateur** à l'adresse : http://localhost:3000

4. 🎉 **Votre application est lancée !**

---

## 🔧 ÉTAPE 4 : MODIFIER LE CODE (TEST)

Testez le rechargement automatique :

1. Ouvrez le fichier `frontend/src/app/page.tsx`
2. Changez le titre (ligne ~17) :
   ```tsx
   <h1 className="title">
     🏢 Ma Première Application ! 🎉
   </h1>
   ```
3. Sauvegardez le fichier (Ctrl+S)
4. ✨ Votre navigateur se recharge automatiquement avec le nouveau titre !

---

## 📖 COMPRENDRE LA STRUCTURE

### 🎯 Fichiers principaux :

#### 1. `frontend/package.json`
- Liste toutes les dépendances (librairies) nécessaires
- Définit les scripts npm (dev, build, start)

#### 2. `frontend/src/app/layout.tsx`
- Structure HTML de base de l'application
- Contient le header (navigation) et le footer (pied de page)
- Entoure toutes les pages

#### 3. `frontend/src/app/page.tsx`
- La page d'accueil (route `/`)
- Contient le contenu principal
- Utilise les styles de globals.css

#### 4. `frontend/src/app/globals.css`
- Tous les styles CSS de l'application
- Organisé en sections (navigation, cartes, boutons, etc.)

#### 5. `frontend/src/components/Card/Card.tsx`
- Exemple de composant React réutilisable
- Peut être utilisé plusieurs fois avec des données différentes

---

## 🎨 COMMANDES UTILES

Dans le dossier `frontend`, vous pouvez exécuter :

| Commande | Description |
|----------|-------------|
| `npm run dev` | Lance le serveur de développement (port 3000) |
| `npm run build` | Crée une version optimisée pour la production |
| `npm start` | Lance la version de production |
| `npm run lint` | Vérifie les erreurs de code |

---

## 📚 PROCHAINES ÉTAPES

### 1. **Apprendre React et NextJS** :
   - Tutoriel officiel React : https://react.dev/learn
   - Documentation NextJS : https://nextjs.org/docs

### 2. **Créer de nouvelles pages** :
   ```
   frontend/src/app/clients/page.tsx     # Page /clients
   frontend/src/app/planning/page.tsx    # Page /planning
   frontend/src/app/rapports/page.tsx    # Page /rapports
   ```

### 3. **Créer des composants réutilisables** :
   - Bouton personnalisé
   - Formulaires
   - Tableaux de données
   - Graphiques

### 4. **Configurer le Backend** :
   - Installer Symfony ou Laravel
   - Créer une API REST
   - Connecter le frontend au backend

### 5. **Utiliser Git et GitHub** :
   ```powershell
   git init
   git add .
   git commit -m "Initial commit - Structure du projet"
   git remote add origin <votre-repo-github>
   git push -u origin main
   ```

---

## ❓ RÉSOLUTION DE PROBLÈMES

### Problème : "npm n'est pas reconnu"
**Solution** : Node.js n'est pas installé ou pas dans le PATH. Réinstallez Node.js.

### Problème : Port 3000 déjà utilisé
**Solution** : 
```powershell
# Utiliser un autre port
npm run dev -- -p 3001
```

### Problème : Erreurs lors de npm install
**Solution** : 
```powershell
# Nettoyer le cache npm
npm cache clean --force
# Réessayer
npm install
```

---

## 💡 CONCEPTS CLÉS À COMPRENDRE

### 🔹 React
- Librairie JavaScript pour créer des interfaces utilisateur
- Basé sur des **composants** réutilisables
- Utilise JSX (HTML dans JavaScript)

### 🔹 NextJS
- Framework basé sur React
- Ajoute le **routing** automatique (chaque fichier dans `app/` = une page)
- Optimisations de performance

### 🔹 TypeScript
- JavaScript avec des **types** (string, number, etc.)
- Détecte les erreurs avant l'exécution
- Meilleur autocomplétion dans VS Code

### 🔹 Components
- Blocs de code réutilisables
- Exemple : un bouton, une carte, un formulaire
- Props = paramètres passés aux composants

### 🔹 npm (Node Package Manager)
- Gestionnaire de paquets pour JavaScript
- Installe et gère les dépendances
- Scripts pour automatiser les tâches

---

## 📞 BESOIN D'AIDE ?

- Documentation React : https://react.dev
- Documentation NextJS : https://nextjs.org
- Documentation TypeScript : https://www.typescriptlang.org

Bon développement ! 🚀
