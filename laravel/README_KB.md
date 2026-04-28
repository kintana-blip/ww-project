# 📚 Knowledge Base - Application Laravel

Une élégante application de base de connaissance pour documenter et partager le fonctionnement d'une app mobile, avec une belle interface moderne utilisant Tailwind CSS.

## 🚀 Fonctionnalités

### 📖 Pour les Visiteurs
- ✅ **Accueil dynamique** - Vue d'ensemble de tous les articles
- 🔍 **Recherche fulltext** - Chercher dans les titres, contenus et tags
- 📁 **Catégories** - Organiser les articles par sujet
- 🏷️ **Tags** - Filtrer par mots clés
- 👁️ **Compteur de vues** - Voir les articles populaires
- 👍 **Système de votes** - Dire si un article est utile ou pas
- 💬 **Commentaires** - Poser des questions avec modération
- 📱 **UI responsive** - Fonctionne sur desktop et mobile

### ⚙️ Pour les Administrateurs
- 📝 **Gestion des articles** - CRUD complet
- 📂 **Gestion des catégories** - Créer et organiser
- 🏷️ **Gestion des tags** - Ajouter des étiquettes
- 💬 **Modération des commentaires** - Approuver/Rejeter
- 👁️ **Statistiques** - Voir les stats en temps réel

---

## 📦 Structure du Projet

```
laravel/
├── app/
│   ├── Models/
│   │   ├── Article.php
│   │   ├── Category.php
│   │   ├── Tag.php
│   │   ├── Comment.php
│   │   └── Vote.php
│   └── Http/Controllers/
│       ├── ArticleController.php
│       ├── CategoryController.php
│       ├── CommentController.php
│       └── VoteController.php
├── database/
│   ├── migrations/
│   ├── factories/
│   │   ├── CategoryFactory.php
│   │   ├── ArticleFactory.php
│   │   └── TagFactory.php
│   └── seeders/
│       └── KnowledgeBaseSeeder.php
├── resources/
│   └── views/
│       ├── kb/
│       │   ├── index.blade.php (Accueil)
│       │   ├── show.blade.php (Détail article)
│       │   ├── search.blade.php (Résultats recherche)
│       │   └── category.blade.php (Articles par catégorie)
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── articles/
│       │   │   ├── index.blade.php
│       │   │   ├── create.blade.php
│       │   │   └── edit.blade.php
│       │   └── categories/
│       │       ├── index.blade.php
│       │       ├── create.blade.php
│       │       ├── edit.blade.php
│       │       └── show.blade.php
│       └── layouts/
│           └── app.blade.php (Template principal)
└── routes/
    └── web.php (Routes)
```

---

## 🛠️ Installation

### Prérequis
- PHP 8.3+
- Composer
- Laravel 13
- SQLite (ou MySQL)

### Étapes

1. **Cloner et installer les dépendances**
```bash
cd laravel
composer install
```

2. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Créer la base de données et charger les données**
```bash
php artisan migrate:fresh --seed
```

4. **Démarrer le serveur**
```bash
php artisan serve
```

L'application sera disponible à `http://localhost:8000`

---

## 🌐 Routes Disponibles

### Routes Publiques (Knowledge Base)

| Route | Méthode | Description |
|-------|---------|-------------|
| `/kb` | GET | Accueil de la KB avec tous les articles |
| `/kb/search?q=...` | GET | Rechercher dans les articles |
| `/kb/category/{slug}` | GET | Articles d'une catégorie |
| `/kb/{slug}` | GET | Détail d'un article |
| `/kb/{id}/vote` | POST | Voter utile/pas utile |
| `/kb/{id}/comment` | POST | Ajouter un commentaire |

### Routes Admin (Protégées par authentification)

| Route | Méthode | Description |
|-------|---------|-------------|
| `/admin` | GET | Dashboard avec stats |
| `/admin/articles` | GET | Liste des articles |
| `/admin/articles/create` | GET | Créer un article |
| `/admin/articles` | POST | Sauvegarder un article |
| `/admin/articles/{id}/edit` | GET | Éditer un article |
| `/admin/articles/{id}` | PUT | Mettre à jour |
| `/admin/articles/{id}` | DELETE | Supprimer |
| `/admin/categories` | GET/POST/PUT/DELETE | CRUD catégories |

---

## 👤 Authentification

Pour accéder aux routes admin, vous devez vous authentifier.

### Créer un utilisateur admin

```bash
php artisan tinker
User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password123')
]);
exit
```

### Se connecter

```
Email: admin@example.com
Password: password123
```

**Note** : L'authentification est protégée par le middleware `auth` sur les routes `/admin`.

---

## 🗄️ Base de Données

### Tables

1. **categories** - Les catégories d'articles
   - id, name, slug, description, icon, timestamps

2. **articles** - Les articles/documentation
   - id, category_id, title, slug, content, image, views, published_at, timestamps

3. **tags** - Les tags/étiquettes
   - id, name, slug, timestamps

4. **article_tag** - Relation many-to-many
   - id, article_id, tag_id, unique(article_id, tag_id), timestamps

5. **comments** - Les commentaires
   - id, article_id, name, email, content, approved, timestamps

6. **votes** - Les votes (utile/pas utile)
   - id, article_id, type (enum), ip_address, timestamps

---

## 📊 Données de Test

Le seeder `KnowledgeBaseSeeder` crée automatiquement :
- 4 catégories : Getting Started, Features, Troubleshooting, FAQs
- 20 articles (5 par catégorie)
- 10 tags aléatoires
- Relations automatiques

Pour regénérer les données :
```bash
php artisan migrate:fresh --seed
```

---

## 🎨 Interface & Design

L'interface utilise :
- **Tailwind CSS** - Framework CSS moderne
- **Icons texte** - Emojis pour une interface friendly
- **Design responsive** - Fonctionne sur tous les appareils
- **Dark/Light friendly** - Compatible avec les préférences système

---

## 🔧 Fonctionnalités Techniques

### Search
La recherche cherche dans :
- Les **titres** des articles
- Le **contenu** des articles
- Les **tags** associés
- Utilise l'opérateur SQL `LIKE` pour la flexibilité

### Votes
- Traçage par **adresse IP** (pas de login requis)
- Empêche les votes multiples du même utilisateur
- Permet de mettre à jour sons vote

### Commentaires
- Modération activée : les commentaires doivent être approuvés avant publication
- Stocke : nom, email, contenu, statut d'approbation
- Admin peut approuver ou supprimer

### Slugs
Tous les articles et catégories utilisent des **slugs** (URL-friendly) :
- Généré automatiquement depuis le titre/nom
- Utilise `Illuminate\Support\Str::slug()`
- Garantit des URLs propres et SEO-friendly

---

## 📝 Créer un Article

1. Se connecter à l'admin (`/admin`)
2. Cliquer sur "Créer un Article"
3. Remplir :
   - Titre (requis)
   - Catégorie (requise)
   - Contenu (requis)
   - Tags (optionnel)
   - Image (optionnelle, max 2MB)
   - Date de publication (aujourd'hui par défaut)
4. Cliquer "Créer l'Article"

---

## 🔍 Exemple d'Utilisation

### Accéder à la KB
```
http://localhost:8000/kb
```

### Rechercher
```
http://localhost:8000/kb/search?q=installation
```

### Voir par catégorie
```
http://localhost:8000/kb/category/getting-started
```

### Lire un article
```
http://localhost:8000/kb/installation-et-configuration
```

### Admin
```
http://localhost:8000/admin
```

---

## 🚀 Prochaines Étapes (Optionnel)

- [ ] Ajouter la pagination avancée (infinite scroll)
- [ ] Implémenter la mise en cache (Redis)
- [ ] Ajouter les analytics (Google Analytics)
- [ ] Export PDF des articles
- [ ] Système de notifications
- [ ] API REST pour mobile
- [ ] System de rating pour les articles

---

## 📞 Support

Pour toute question ou bug, consultez la documentation Laravel : https://laravel.com

---

## 📄 Licence

MIT License - Libre d'utilisation

---

**Créé avec ❤️ pour documenter votre app mobile !**
