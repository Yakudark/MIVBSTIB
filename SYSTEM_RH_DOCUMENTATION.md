# 🎯 Système RH Avancé Laravel - Documentation Complète

## 📋 Table des matières

1. [Architecture](#architecture)
2. [Gestion des Pools](#gestion-des-pools)
3. [Audit et Historique](#audit-et-historique)
4. [API et Requêtes](#api-et-requêtes)
5. [Routes](#routes)
6. [Exemples d'utilisation](#exemples-dutilisation)

---

## 🏗️ Architecture

### Nouveaux Modèles Créés

#### 1. **Pool** (`app/Models/Pool.php`)

Gère la hiérarchie des services/pools avec support multi-niveaux.

```
All (niveau 0)
├── Delta (niveau 1)
│   ├── Delta 1 (niveau 2)
│   │   ├── Delta 1-2 (niveau 3)
│   │   └── Delta 1-3 (niveau 3)
│   └── Delta 2 (niveau 2)
└── [Autres services]
```

**Propriétés principales:**

-   `nom`: Nom du pool
-   `slug`: Slug unique (max 100 caractères)
-   `description`: Description optionnelle
-   `parent_id`: Référence au pool parent
-   `responsable_id`: Responsable assigné
-   `niveau`: Niveau hiérarchique (0-3)

**Relations:**

-   `parent()` → Pool parent
-   `children()` → Pools enfants
-   `responsable()` → Employee responsable
-   `employees()` → Employés du pool

**Méthodes utiles:**

```php
$pool->getHierarchy();           // Récupère [All > Delta > Delta 1 > Delta 1-2]
$pool->getRootPool();            // Récupère le pool racine
$pool->getFullPath();            // "All > Delta > Delta 1 > Delta 1-2"
$pool->getAllResponsibles();     // Tous les responsables de la hiérarchie
$pool->descendants();            // Tous les descendants
```

#### 2. **AuditLog** (`app/Models/AuditLog.php`)

Enregistre chaque modification pour audit et traçabilité.

**Propriétés:**

-   `model`: Nom du modèle modifié (ex: "App\Models\Employee")
-   `model_id`: ID de l'instance modifiée
-   `action`: Type d'action (create, update, delete, restore, force_delete)
-   `user_id`: Utilisateur qui a fait la modification
-   `field_name`: Champ spécifique modifié (pour updates)
-   `old_value` / `new_value`: Avant/après
-   `ip_address`: Adresse IP
-   `user_agent`: Navigateur/agent
-   `created_at`: Date-heure

---

## 🏢 Gestion des Pools

### Création d'une hiérarchie de pools

```php
// Créer le pool racine
$globalPool = Pool::create([
    'nom' => 'All',
    'slug' => 'all',
    'niveau' => 0,
]);

// Service principal
$deltaService = Pool::create([
    'nom' => 'Delta',
    'slug' => 'delta',
    'parent_id' => $globalPool->id,
    'niveau' => 1,
    'responsable_id' => $responsableId,
]);

// Sous-service
$delta1 = Pool::create([
    'nom' => 'Delta 1',
    'slug' => 'delta-1',
    'parent_id' => $deltaService->id,
    'niveau' => 2,
    'responsable_id' => $subResponsableId,
]);

// Section/Team
$delta12 = Pool::create([
    'nom' => 'Delta 1-2',
    'slug' => 'delta-1-2',
    'parent_id' => $delta1->id,
    'niveau' => 3,
    'responsable_id' => $teamLeadId,
]);
```

### Assigner un employé à un pool

```php
$employee = Employee::find(1);
$employee->update(['pool_id' => $delta12->id]);

// Accéder à la hiérarchie
$hierarchy = $employee->getPoolHierarchy();
// [All, Delta, Delta 1, Delta 1-2]

$rootPool = $employee->getRootPool();
// All

$fullPath = $employee->pool_path;
// "All > Delta > Delta 1 > Delta 1-2"

$responsibles = $employee->getAllPoolResponsibles();
// Collection des responsables à tous les niveaux
```

---

## 📊 Audit et Historique

### L'Observer automatique

L'`EmployeeObserver` est enregistré et déclenche automatiquement:

```php
// À chaque création
created() → Enregistre une ligne avec action='create'

// À chaque modification
updated() → Enregistre une ligne par champ modifié avec old/new values

// À chaque soft delete
deleted() → Enregistre avec action='delete'

// À chaque restauration
restored() → Enregistre avec action='restore'

// À chaque suppression définitive
forceDeleted() → Enregistre avec action='force_delete'
```

### Interroger l'historique

```php
// Tous les logs d'un employé
$employee = Employee::find(1);
$logs = $employee->auditLogs()->orderBy('created_at', 'desc')->get();

// Filtrer par action
$updates = AuditLog::forModel(Employee::class, $employee->id)
    ->forAction('update')
    ->get();

// Filtrer par date
$recentChanges = AuditLog::whereDate('created_at', '>=', now()->subDays(7))->get();

// Filtrer par utilisateur
$myChanges = AuditLog::where('user_id', auth()->id())->get();
```

---

## 🔌 API et Requêtes

### Filtres sur les employés

```php
// Par rôle
$pms = Employee::withRole('PM')->get();
$managers = Employee::withRole('EM')->get();

// Par pool
$deltaEmployees = Employee::inPool($delta1->id)->get();

// Par responsable
$underPM = Employee::underPM($pmId)->get();
$underEM = Employee::underEM($emId)->get();

// Combinaisons
$pmInDelta = Employee::inPool($deltaId)
    ->withRole('PM')
    ->get();
```

### Structure des responsables

```php
// Pour un employé
$pm = $employee->pm;           // PM direct
$em = $employee->em;           // EM direct
$dm = $employee->dm;           // DM direct

// Pour le pool
$poolResponsible = $employee->getPoolResponsible();      // Du pool direct
$allResponsibles = $employee->getAllPoolResponsibles();  // De toute la hiérarchie
```

---

## 🛣️ Routes

### Pools

```
GET    /pools                    → pools.index      (liste)
GET    /pools/create             → pools.create     (formulaire)
POST   /pools                    → pools.store      (créer)
GET    /pools/{id}               → pools.show       (détails)
GET    /pools/{id}/edit          → pools.edit       (éditer)
PUT    /pools/{id}               → pools.update     (sauvegarder)
DELETE /pools/{id}               → pools.destroy    (supprimer)
GET    /pools-hierarchy          → pools.hierarchy  (JSON hiérarchie)
```

### Audit

```
GET    /audit                           → audit.index          (tous les logs)
GET    /audit/{id}                      → audit.show           (détails d'un log)
GET    /audit/export                    → audit.export         (CSV)
GET    /employees/{id}/audit            → employees.audit-history (historique employé)
```

### Employés (amélioré)

```
GET    /employees/{id}                  → employees.show (nouvelle vue avec audit)
```

---

## 💡 Exemples d'utilisation

### Exemple 1: Créer une structure RH complète

```php
// Script Artisan command ou controller
use App\Models\Pool, App\Models\Employee;

// Créer les pools
$all = Pool::create(['nom' => 'All', 'slug' => 'all', 'niveau' => 0]);
$delta = Pool::create([
    'nom' => 'Delta',
    'slug' => 'delta',
    'parent_id' => $all->id,
    'niveau' => 1,
]);

// Assigner des responsables
$directorId = Employee::where('role', 'DM')->first()->id;
$delta->update(['responsable_id' => $directorId]);

// Ajouter des employés
$employee = Employee::find(5);
$employee->update(['pool_id' => $delta->id]);
```

### Exemple 2: Afficher l'historique formaté

```blade
@foreach($employee->auditLogs()->latest()->limit(10)->get() as $log)
    <div class="audit-entry">
        <strong>{{ $log->getActionFrLabel() }}</strong>
        @if($log->field_name)
            {{ $log->field_name }}: {{ $log->old_value }} → {{ $log->new_value }}
        @endif
        <small>par {{ $log->user?->name ?? 'Système' }} le {{ $log->created_at->format('d/m/Y H:i') }}</small>
    </div>
@endforeach
```

### Exemple 3: Filtrer les employés d'une hiérarchie de pools

```php
// Récupérer tous les employés du pool Delta et ses sous-pools
$poolIds = [$delta->id];
$poolIds = array_merge($poolIds, $delta->descendants()->pluck('id')->toArray());

$employees = Employee::whereIn('pool_id', $poolIds)->get();
```

### Exemple 4: Générer un rapport d'audit

```php
// Exporter les modifications de la semaine
$logs = AuditLog::whereBetween('created_at', [
    now()->startOfWeek(),
    now()->endOfWeek()
])->get();

$csv = "Date,Action,Modèle,Utilisateur,Champ,Avant,Après\n";
foreach ($logs as $log) {
    $csv .= implode(',', [
        $log->created_at->format('Y-m-d H:i'),
        $log->action,
        class_basename($log->model),
        $log->user?->name,
        $log->field_name,
        $log->old_value,
        $log->new_value,
    ]) . "\n";
}

return response($csv, 200, [
    'Content-Type' => 'text/csv',
    'Content-Disposition' => 'attachment; filename="audit_report.csv"',
]);
```

---

## 🎨 Vues Crées

### 1. **Components**

-   `resources/views/components/audit-timeline.blade.php` - Timeline visuelle des modifications

### 2. **Pools**

-   `resources/views/pools/index.blade.php` - Liste des pools
-   `resources/views/pools/show.blade.php` - Détails d'un pool
-   `resources/views/pools/create.blade.php` - Création d'un pool
-   `resources/views/pools/edit.blade.php` - Édition d'un pool

### 3. **Audit**

-   `resources/views/audit/index.blade.php` - Logs d'audit avec filtres
-   `resources/views/audit/employee-history.blade.php` - Historique d'un employé
-   `resources/views/audit/show.blade.php` - Détails d'un log

### 4. **Employés (Amélioré)**

-   `resources/views/employees/show_enhanced.blade.php` - Nouvelle fiche avec timeline audit

---

## 🔧 Configuration & Optimisations

### AppServiceProvider

```php
public function boot()
{
    // Observer enregistré
    Employee::observe(EmployeeObserver::class);
}
```

### Points d'indexation pour performance

-   `pools.slug` (unique)
-   `employees.pool_id`
-   `employees.pm_id, em_id, dm_id`
-   `audit_logs.model_id, user_id, created_at`

### Considérations importantes

1. **Taille de la base de données**: L'audit génère 1 ligne par champ modifié. Prévoir un nettoyage des anciens logs.
2. **Permissions**: À implémenter avec Laravel Policy/Authorization
3. **Soft Deletes**: Les pools et employés utilisent soft deletes pour traçabilité

---

## 🚀 Prochaines étapes recommandées

1. **Authentification** - Implémenter les policies pour contrôler l'accès aux données
2. **Exports PDF** - Ajouter mPDF ou DomPDF pour générer des fiches PDF
3. **Notifications** - Notifier les responsables des changements
4. **API JSON** - Ajouter des endpoints API pour intégrations mobiles
5. **Webhooks** - Déclencher des actions externes sur certains événements
6. **Bulk Operations** - Import/export Excel des employés et pools

---

**Créé le**: 13 janvier 2026  
**Version**: 1.0  
**Statut**: Production-ready
