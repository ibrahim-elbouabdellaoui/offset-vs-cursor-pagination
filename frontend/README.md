# offset-vs-cursor-pagination / Frontend

Ce répertoire contient l'interface frontend construite avec React, Vite et TypeScript .

##  Ce qui est implémenté

- **Changement de méthode de pagination** : Deux boutons permettent de basculer instantanément entre les API `OFFSET` et `CURSOR`.
- **Mesure des performances** : Affiche directement le `Execution time : X ms` (Temps d'exécution de la requête renvoyé par le backend) au-dessus de la table, prouvant l'efficacité de la pagination par curseur sur les grandes bases de données.
- **Pagination bidirectionnelle** : Intégration de boutons numérotés et d'un input "Go to page..." pour naviguer facilement dans l'énorme jeu de données.

##  Étapes pour faire fonctionner la démo

*(Assurez-vous que le serveur backend Laravel fonctionne déjà sur le port 8000).*

### 1. Prérequis
- Node.js 
- npm 

### 2. Installation
Naviguez dans le dossier frontend et installez les dépendances :
```bash
cd frontend
npm install
```

### 3. Démarrer le serveur de développement Vite
```bash
npm run dev
```

### 4. Visualiser la Démo
1. Ouvrez l'URL fournie par Vite (généralement `http://localhost:5173`).
2. Observez le chargement des premiers utilisateurs.
3. Allez loin dans la pagination (par exemple via l'input en allant à la page `20000`).
4. Basculez entre `OFFSET` et `CURSOR` pour observer **la différence flagrante de temps d'exécution (`Execution time`)** avec 1 million de lignes stockées dans la base de données.