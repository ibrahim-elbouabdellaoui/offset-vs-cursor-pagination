# offset-vs-cursor-pagination / Backend

Ce répertoire contient l'API (construite avec Laravel ) chargée de fournir les données pour démontrer la différence de performance entre deux méthodes de pagination sur de grands ensembles de données : **OFFSET** vs **CURSOR**.

##  Ce qui est implémenté

1. **API Endpoints** :
   - `/api/users-offset` : Récupère les utilisateurs en utilisant la méthode classique `OFFSET/LIMIT`.
   - `/api/users-cursor/next` et `/api/users-cursor/prev` : Récupèrent les utilisateurs en utilisant la méthode optimisée de curseur (`Cursor Pagination`). Les temps d'exécution sont renvoyés avec chaque requête.
2. **Seeding massif de données** : Le fichier `UserSeeder` utilise des insertions par lots (chunks de 1000) pour générer **1 000 000 (1 million)** d'utilisateurs rapidement dans la base de données.

##  Étapes pour faire fonctionner la démo

### 1. Prérequis
- PHP 
- Composer
- Une base de données (MySQL ...)

### 2. Installation
Naviguez dans le dossier backend et installez les dépendances :
```bash
cd backend
composer install
```

### 3. Configuration
Créez une copie du fichier d'environnement et générez la clé de l'application :
```bash
cp .env.example .env
php artisan key:generate
```
*(Optionnel mais important)* : Configurez votre connexion à la base de données dans le fichier `.env` (ex: `DB_CONNECTION=mysql`, `DB_DATABASE=pagination_db`, etc.).

### 4. Migration & Seeding (Génération d'1 million de lignes)
On crée les tables et on injecte le million de lignes.
```bash
php artisan migrate

# La commande suivante peut prendre un peu de temps selon votre machine,
# car elle génère exactement 1 000 000 de fausses lignes d'utilisateurs.
# (vous pouvez toujours ajuster le nombres de lignes à générer)
php artisan db:seed
```

### 5. Lancer le serveur local
Une fois la base de données prête, démarrez le serveur Laravel :
```bash
php artisan serve
```
Le backend tourne désormais sur `http://localhost:8000`.