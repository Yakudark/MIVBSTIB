# 📚 Documentation - Système de Pools Hiérarchiques 3 Niveaux

## 🎯 Vue d'ensemble

Ce système implémente une hiérarchie stricte de pools en 3 niveaux pour gérer la structure organisationnelle de l'entreprise.

### Hiérarchie complète

```
All (racine)
├─ Pool Principal (ex: Delta)
│  ├─ Sous-pool (ex: Delta 1)
│  │  ├─ Section (ex: Delta 1-1)
│  │  ├─ Section (ex: Delta 1-2)
│  │  └─ Section (ex: Delta 1-3)
│  └─ Sous-pool (ex: Delta 2)
│     ├─ Section (ex: Delta 2-1)
│     └─ Section (ex: Delta 2-2)
└─ Pool Principal (ex: Epsilon)
   └─ ...
```

---

## 🔧 Architecture Technique

### Tables Base de Données

#### `pools` (enrichie)

| Colonne         | Type         | Description                                |
| --------------- | ------------ | ------------------------------------------ |
| id              | BIGINT       | PK                                         |
| nom             | VARCHAR(255) | Nom complet (ex: Delta 1-2)                |
| slug            | VARCHAR(100) | URL-friendly unique                        |
| description     | TEXT         | Description du pool                        |
| parent_id       | BIGINT       | FK → pools.id (NULL pour All)              |
| responsable_id  | BIGINT       | FK → employees.id                          |
| **niveau**      | INT          | 0=All, 1=Principal, 2=Sous-pool, 3=Section |
| **numero**      | INT          | Pour sous-pool et section                  |
| **sous_numero** | INT          | Pour section uniquement                    |
| **type**        | ENUM         | all \| principal \| sous-pool \| section   |
| created_at      | TIMESTAMP    |                                            |
| updated_at      | TIMESTAMP    |                                            |
| deleted_at      | TIMESTAMP    | Soft delete                                |

#### `employees` (modifié)

-   Colonne **`statut_interne`** ajoutée
-   Values: `salarié` | `PM` | `EM` | `DM`
-   `pool_id` FK vers pools

### Modèles Eloquent

#### Pool.php - Constantes

```php
const NIVEAU_ALL = 0;           // All (racine)
const NIVEAU_PRINCIPAL = 1;     // Delta, Epsilon, Gamma
const NIVEAU_SOUS_POOL = 2;     // Delta 1, Delta 2
const NIVEAU_SECTION = 3;       // Delta 1-1, Delta 1-2
```

#### Pool.php - Relations

```php
// Relations hiérarchiques
$pool->parent()      // Pool parent (NULL si c'est la racine)
$pool->children()    // Pools enfants directs
$pool->responsable() // Employee responsable du pool
$pool->employees()   // Employees assignés à ce pool
```

#### Pool.php - Méthodes utiles

```php
// Hiérarchie
$pool->getHierarchy()      // [All, Delta, Delta 1, Delta 1-2]
$pool->getFullPath()       // "All > Delta > Delta 1 > Delta 1-2"
$pool->getRootPool()       // Retourne la racine "All"
$pool->descendants()       // Tous les descendants
$pool->getAllResponsibles()// Responsables de tous les niveaux

// Spécifiques 3 niveaux
$pool->getPrincipalPool()  // Retourne le level 1 (ex: Delta)
$pool->getSousPool()       // Retourne le level 2 (ex: Delta 1)
$pool->getSection()        // Retourne le level 3 (ex: Delta 1-2)

// Générateur
Pool::generateSectionName($principal, $numero, $sous_numero)
    // Retourne ex: "Delta 1-2"

Pool::ensureHierarchy($principalName, $numero, $sousNumero)
    // Crée/récupère la hiérarchie complète
```

#### Pool.php - Scopes

```php
Pool::root()              // WHERE parent_id IS NULL
Pool::withLevel(2)        // WHERE niveau = 2
Pool::withType('section') // WHERE type = 'section'
Pool::withResponsable()   // WHERE responsable_id IS NOT NULL
Pool::principal()         // WHERE niveau = 1
Pool::sousPool()          // WHERE niveau = 2
Pool::section()           // WHERE niveau = 3
Pool::byPrincipal('Delta')// Principal et descendants
```

#### Employee.php - Nouveau

```php
const STATUTS_INTERNES = [
    'salarié' => 'Salarié',
    'PM' => 'Project Manager',
    'EM' => 'Engagement Manager',
    'DM' => 'Delivery Manager',
];

// Utilisation
$employee->statut_interne // 'salarié', 'PM', 'EM', ou 'DM'
$employee->pool           // Relation vers Pool
```

---

## 📋 Contrôleurs

### PoolController

**Routes**: `/pools` (CRUD complet)

```php
// Listing des pools principaux avec hiérarchie
GET /pools
POST /pools              // Create principal, sous-pool ou section

// Détails
GET /pools/{id}
GET /pools/{id}/edit
PUT /pools/{id}
DELETE /pools/{id}

// API JSON (pour AJAX)
GET /pools/assignment-data?step=1&principal_id=...
```

**Validation**:

-   type: principal | sous-pool | section
-   principal_name (pour principal)
-   principal_id (pour sous-pool/section)
-   numero (1-99)
-   sous_numero (1-99)

### EmployeePoolAssignmentController

**Routes**: `/employees/{id}/assign-pool`

```php
// Formulaire d'assignation 3 étapes
GET /employees/{employee}/assign-pool

// Sauvegarder l'assignation
PUT /employees/{employee}/assign-pool

// API pour AJAX (dropdown en cascade)
GET /api/sous-pools?principal_id=...
GET /api/sections?sous_pool_id=...
```

---

## 🎨 Vues

### Pool Management

-   `/pools` - Liste hiérarchique avec filtres par couleur
-   `/pools/create` - Créer pool/sous-pool/section avec formulaires distincts
-   `/pools/{id}` - Détails et statistiques
-   `/pools/{id}/edit` - Éditer description et responsable

### Employee Pool Assignment

-   `/employees/{id}/assign-pool` - Formulaire 3 étapes en cascade
    -   **Étape 1**: Sélectionner un pool principal (Delta, Epsilon...)
    -   **Étape 2**: Sélectionner un sous-pool (1, 2, 3...)
    -   **Étape 3**: Sélectionner une section (1-1, 1-2, 1-3...)
    -   **Statut**: Assigner un statut interne (salarié, PM, EM, DM)

Utilise **Alpine.js** pour les dropdowns en cascade (AJAX).

---

## 🚀 Utilisation Pratique

### 1. Créer une hiérarchie

```
POST /pools
{
  "type": "principal",
  "principal_name": "Delta",
  "description": "Service Delta"
}

POST /pools
{
  "type": "sous-pool",
  "principal_id": 2,
  "numero": 1,
  "description": "Sous-équipe Delta 1"
}

POST /pools
{
  "type": "section",
  "principal_id": 3,
  "numero": 1,
  "sous_numero": 2,
  "description": "Section Delta 1-2"
}
```

### 2. Assigner un salarié

```
PUT /employees/{id}/assign-pool
{
  "principal_id": 2,      // Delta
  "sous_pool_id": 3,      // Delta 1
  "section_id": 5,        // Delta 1-2
  "statut_interne": "PM"  // Statut
}
```

### 3. Récupérer les relations

```php
$employee = Employee::find(1);

// Pool assigné
$employee->pool           // Pool object (Delta 1-2)
$employee->pool->nom      // "Delta 1-2"

// Hiérarchie complète
$employee->pool->getFullPath()
// "All > Delta > Delta 1 > Delta 1-2"

// Composants
$employee->pool->getPrincipalPool()  // Delta
$employee->pool->getSousPool()       // Delta 1
$employee->pool->getSection()        // Delta 1-2

// Responsables
$employee->pool->getAllResponsibles() // Tous les responsables de la chaîne

// Statut interne
$employee->statut_interne // "PM"
```

---

## 🔒 Validation Métier

### Règles implémentées

1. **Hiérarchie stricte**: Section → Sous-pool → Principal → All
2. **Numéros**:
    - Sous-pool: 1-99 (ex: Delta 1, Delta 2)
    - Section: {numero}-{sous_numero} (ex: Delta 1-2)
3. **Unicité**: Chaque nom de pool est unique
4. **Intégrité**: On ne peut supprimer un pool s'il a:
    - Des employés assignés
    - Des pools enfants
5. **Softdelete**: Les pools supprimés restent en DB (deleted_at)

---

## 📊 Seeders

### Pool3NiveauxSeeder

Crée une structure complète:

-   3 pools principaux (Delta, Epsilon, Gamma)
-   6 sous-pools (2 par principal)
-   15 sections (3 et 2 sections respectivement)
-   **Total: 26 pools**

```bash
php artisan db:seed --class=Pool3NiveauxSeeder
```

Résultat:

```
All
├─ Delta
│  ├─ Delta 1 (avec Delta 1-1, Delta 1-2, Delta 1-3)
│  └─ Delta 2 (avec Delta 2-1, Delta 2-2)
├─ Epsilon
│  ├─ Epsilon 1 (avec Epsilon 1-1)
│  └─ Epsilon 2 (avec Epsilon 2-1)
└─ Gamma
   ├─ Gamma 1 (avec Gamma 1-1)
   └─ Gamma 2 (avec Gamma 2-1)
```

---

## 🔗 Routes Complètes

```
Pools Management:
  GET    /pools                    index
  GET    /pools/create             create
  POST   /pools                    store
  GET    /pools/{pool}             show
  GET    /pools/{pool}/edit        edit
  PUT    /pools/{pool}             update
  DELETE /pools/{pool}             destroy

Employee Pool Assignment:
  GET    /employees/{employee}/assign-pool
  PUT    /employees/{employee}/assign-pool

API AJAX:
  GET    /api/sous-pools
  GET    /api/sections
```

---

## 🧪 Exemples d'Utilisation

### Exemple 1: Lister tous les Deltas

```php
$deltas = Pool::byPrincipal('Delta')->get();
// Retourne: Delta + tous ses descendants
```

### Exemple 2: Tous les employés d'une section

```php
$section = Pool::section()->where('nom', 'Delta 1-2')->first();
$employees = $section->employees()->get();
```

### Exemple 3: Responsables d'un salarié

```php
$employee = Employee::find(1);
$responsables = $employee->pool->getAllResponsibles();
// Retourne les responsables de: Delta 1-2, Delta 1, Delta, All
```

### Exemple 4: Créer hiérarchie automatiquement

```php
// Crée toute la chaîne si n'existe pas
$section = Pool::ensureHierarchy('Delta', 1, 2);
// Retourne: Delta 1-2 avec parents (Delta 1, Delta) créés
```

---

## 🐛 Dépannage

### "Impossible de supprimer : ce pool contient X sous-pool(s)"

→ Supprimez d'abord les pools enfants

### "Impossible de supprimer : X salarié(s) assigné(s)"

→ Réassignez les salariés à d'autres pools

### Dropdown vide au changement de principal

→ Vérifier que le premier select a une valeur (check network tab des devtools)

---

## 📝 Migration Guide

### Si vous aviez une ancienne structure

1. Créer les pools principaux manuellement
2. Assigner les sous-pools existants
3. Créer les sections manquantes
4. Migrer les employees vers les pools/statuts appropriés

---

## 🎓 Bonnes Pratiques

1. **Toujours utiliser `Pool::ensureHierarchy()`** pour créer une section

    - Évite les doublons
    - Crée automatiquement les parents

2. **Scopes pour les requêtes fréquentes**

    ```php
    Pool::principal()->get()      // Que les principaux
    Pool::section()->orderBy(...) // Que les sections
    ```

3. **Charger les relations nécessaires** (eager loading)

    ```php
    Pool::with(['children', 'responsable', 'employees'])->get()
    ```

4. **Valider la hiérarchie** avant suppression
    ```php
    if ($pool->children()->count() === 0 && $pool->employees()->count() === 0) {
        $pool->delete();
    }
    ```

---

**Version**: 1.0.0  
**Date**: Janvier 2026  
**Statut**: Production Ready
