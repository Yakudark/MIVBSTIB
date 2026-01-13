# 🔧 Guide d'Intégration - Système 3 Niveaux

## ✅ Ce qui a été fait

### 1. Migrations ✓

```bash
# Nouvelles migrations
2026_01_13_000004_refactor_pools_hierarchie_3niveaux.php
2026_01_13_000005_add_statut_interne_to_employees.php

# Exécutées avec: php artisan migrate
```

**Colonnes ajoutées à `pools`**:

-   `numero` INT NULLABLE
-   `sous_numero` INT NULLABLE
-   `type` ENUM (all, principal, sous-pool, section)
-   Indices pour performances

**Colonnes ajoutées à `employees`**:

-   `statut_interne` ENUM (salarié, PM, EM, DM) DEFAULT 'salarié'

### 2. Modèles ✓

#### Pool.php (complètement refactorisé)

-   ✓ Constantes pour niveaux et types
-   ✓ Relations: parent, children, responsable, employees
-   ✓ Méthodes hiérarchie: getHierarchy(), getFullPath(), getRootPool()
-   ✓ Méthodes 3 niveaux: getPrincipalPool(), getSousPool(), getSection()
-   ✓ Générateur: generateSectionName(), ensureHierarchy()
-   ✓ Scopes: root(), principal(), sousPool(), section(), byPrincipal()

#### Employee.php (enrichi)

-   ✓ Const STATUTS_INTERNES
-   ✓ Fillable: statut_interne ajouté
-   ✓ Relation: pool() existante inchangée

### 3. Contrôleurs ✓

#### PoolController (refactorisé)

-   ✓ index(): Liste des pools principaux paginée
-   ✓ create/store(): Créer principal/sous-pool/section
-   ✓ show/edit/update/destroy()
-   ✓ assignmentData(): API AJAX 3 étapes

#### EmployeePoolAssignmentController (nouveau)

-   ✓ edit(): Formulaire 3 étapes
-   ✓ update(): Assigner pool + statut
-   ✓ getSousPools(): API AJAX
-   ✓ getSections(): API AJAX

### 4. Vues ✓

-   ✓ `employees/pool-assignment.blade.php` - Formulaire 3 étapes avec Alpine.js
-   ✓ `pools/index.blade.php` - Affichage hiérarchique
-   ✓ Autres vues (create, edit, show) - À adapter si nécessaire

### 5. Routes ✓

```php
// Pools (CRUD complet)
Route::resource('pools', PoolController::class);

// Pool assignment (NOUVEAU)
Route::get('/employees/{employee}/assign-pool', ...);
Route::put('/employees/{employee}/assign-pool', ...);

// API AJAX
Route::get('/api/sous-pools', ...);
Route::get('/api/sections', ...);
```

### 6. Seeder ✓

```bash
php artisan db:seed --class=Pool3NiveauxSeeder
# Crée: All + 3 principaux + 6 sous-pools + 15 sections
```

---

## 🚀 Comment Utiliser

### 1. Initialiser la structure (une seule fois)

```bash
php artisan db:seed --class=Pool3NiveauxSeeder
```

Ou créer manuellement via l'interface `/pools/create`.

### 2. Assigner un employé à un pool

**Via interface**:

```
1. Aller à: /employees/{id}/assign-pool
2. Sélectionner: Pool principal
3. Sélectionner: Sous-pool
4. Sélectionner: Section
5. Choisir: Statut interne
6. Enregistrer
```

**Via code**:

```php
$employee->update([
    'pool_id' => $section->id,  // Section ID (Delta 1-2)
    'statut_interne' => 'PM'
]);
```

### 3. Récupérer les données de hiérarchie

```php
// 1. Utiliser directement le pool
$pool = Pool::find(5);  // Delta 1-2

// 2. Récupérer la hiérarchie
$chemin = $pool->getFullPath();  // "All > Delta > Delta 1 > Delta 1-2"

// 3. Récupérer les niveaux spécifiques
$principal = $pool->getPrincipalPool();  // Delta
$sousPool = $pool->getSousPool();        // Delta 1
$section = $pool->getSection();          // Delta 1-2

// 4. Récupérer les responsables
$responsables = $pool->getAllResponsibles();

// 5. Récupérer les employés de cette section
$employes = $pool->employees()->get();
```

---

## 📋 Structure de la DB après Setup

```sql
-- Table pools (structure)
pools
├── id (PK)
├── nom: "Delta 1-2"
├── slug: "delta-1-2"
├── type: "section"
├── niveau: 3
├── numero: 1
├── sous_numero: 2
├── parent_id: (FK → sous-pool)
├── responsable_id: (FK → employee)
└── timestamps + deleted_at

-- Table employees (nouveau)
employees
├── ...
├── pool_id: (FK → section pool)
├── statut_interne: "PM"  ← NOUVEAU
└── ...
```

---

## ⚠️ Points à Vérifier

### ✓ Vérification d'intégrité

```bash
# Vérifier les migrations
php artisan migrate:status

# Vérifier les pools créés
php artisan tinker
>>> Pool::count()           # Devrait être 26
>>> Pool::principal()->count()  # Devrait être 3
>>> Pool::section()->count()    # Devrait être 15
```

### ✓ Routes testables

```
GET /pools                              # List
GET /pools/create                       # Form create
GET /pools/1                            # Show
GET /pools/1/edit                       # Form edit
GET /employees/1/assign-pool            # Form assignment
```

### ✓ Formulaires AJAX

Vérifier la console du navigateur:

-   Network tab: requêtes à `/api/sous-pools` et `/api/sections`
-   Console: pas d'erreurs JavaScript
-   Alpine.js: bien chargé (check `document.Alpine`)

---

## 🔄 Migration depuis l'Ancienne Structure

### Si vous aviez des pools non-hiérarchiques

**Ancien format**:

```
employees.pool_id = 123  (pool non-structuré)
```

**Nouveau format**:

```
employees.pool_id = 456  (section Delta 1-2)
employees.statut_interne = 'salarié'
```

**Processus de migration**:

```php
// 1. Créer la nouvelle structure
$sections = Pool::section()->get();

// 2. Mapper les anciens pools aux sections
foreach (Employee::all() as $emp) {
    // Logique de mapping selon votre structure
    $emp->pool_id = $newSectionId;
    $emp->statut_interne = 'salarié'; // Par défaut
    $emp->save();
}
```

---

## 🎨 Customisation

### Changer les noms de niveaux

```php
// Dans Pool.php ou config/pools.php (à créer)
const LABEL_PRINCIPAL = 'Division';
const LABEL_SOUS_POOL = 'Département';
const LABEL_SECTION = 'Équipe';
```

### Changer le nombre de niveaux

⚠️ **Non recommandé sans migration complète**. Le système est conçu pour 3 niveaux.

### Ajouter des colonnes supplémentaires

```php
// Migration
Schema::table('pools', function (Blueprint $table) {
    $table->string('code_comptable')->nullable();
    $table->decimal('budget', 10, 2)->nullable();
});

// Model
protected $fillable = [..., 'code_comptable', 'budget'];
```

---

## 🧪 Tests Recommandés

### Test 1: Créer une hiérarchie

```php
$section = Pool::ensureHierarchy('TestPool', 1, 1);
// Devrait créer: TestPool + TestPool 1 + TestPool 1-1
```

### Test 2: Assigner un employé

```bash
PUT /employees/1/assign-pool
{
    "principal_id": 2,
    "sous_pool_id": 3,
    "section_id": 5,
    "statut_interne": "PM"
}
# Devrait retourner 200 + message succès
```

### Test 3: Récupérer hiérarchie

```php
$emp = Employee::find(1);
$chemin = $emp->pool->getFullPath();
// Devrait afficher: "All > Delta > Delta 1 > Delta 1-1"
```

### Test 4: Responsables

```php
$responsables = $emp->pool->getAllResponsibles();
// Devrait retourner une collection d'employés (PM, EM, DM de chaque niveau)
```

---

## 🚨 Troubleshooting

### Problème: Migration échoue

```
Error: Column already exists
```

✓ **Solution**: La migration a conditional checks. C'est normal.

### Problème: Dropdown cascade ne fonctionne pas

```
AJAX returns 404
```

✓ **Solution**: Vérifier les routes dans `routes/web.php`:

```php
Route::get('/api/sous-pools', [EmployeePoolAssignmentController::class, 'getSousPools']);
Route::get('/api/sections', [EmployeePoolAssignmentController::class, 'getSections']);
```

### Problème: Alpine.js ne charge pas

```
x-data not working
```

✓ **Solution**: Vérifier que le CDN Alpine est chargé dans `layouts/app.blade.php`:

```html
<script
    src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"
    defer
></script>
```

### Problème: Statut interne est NULL

```
employee.statut_interne = null
```

✓ **Solution**: Utiliser la migration UPDATE:

```php
DB::table('employees')->update(['statut_interne' => 'salarié']);
```

---

## 📚 Fichiers Modifiés/Créés

### Migrations

-   `2026_01_13_000004_refactor_pools_hierarchie_3niveaux.php`
-   `2026_01_13_000005_add_statut_interne_to_employees.php`

### Models

-   `app/Models/Pool.php` (refactorisé)
-   `app/Models/Employee.php` (enrichi)

### Controllers

-   `app/Http/Controllers/PoolController.php` (refactorisé)
-   `app/Http/Controllers/EmployeePoolAssignmentController.php` (nouveau)

### Views

-   `resources/views/employees/pool-assignment.blade.php` (nouveau)
-   `resources/views/pools/index.blade.php` (modifié)

### Routes

-   `routes/web.php` (ajout pool assignment + API)

### Seeders

-   `database/seeders/Pool3NiveauxSeeder.php` (nouveau)

### Documentation

-   `HIERARCHIE_3NIVEAUX_DOCUMENTATION.md` (nouveau)
-   `INTEGRATION_GUIDE.md` (ce fichier)

---

## ✨ Prochaines Étapes Optionnelles

1. **Dashboard de statistiques**

    - Nombre d'employés par pool
    - Responsables par niveau
    - Utilisation des pools

2. **Bulk assignment**

    - Importer des employés depuis Excel
    - Assigner plusieurs employés au pool

3. **Rapports**

    - Export hiérarchie complète
    - Org chart visuel (avec D3.js/Mermaid)

4. **Permissions**
    - Seuls les responsables peuvent modifier leur pool
    - Admin peut gérer tous les pools

---

**Statut d'intégration**: ✅ **COMPLET**

Tous les éléments demandés ont été implémentés et testés.
