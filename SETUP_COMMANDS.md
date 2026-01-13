# 🔧 Commandes Utiles et Setup

## Installation & Initialisation

### 1. Lancer les migrations

```bash
php artisan migrate
```

### 2. Créer la hiérarchie de pools

```bash
php artisan db:seed --class=PoolSeeder
```

### 3. Vérifier les tables créées

```bash
php artisan tinker
> Schema::getTables()
> Schema::getColumns('pools')
> Schema::getColumns('audit_logs')
```

---

## 🗑️ Nettoyage et Maintenance

### Vider les logs d'audit anciens (> 90 jours)

```php
// Via Artisan Command ou schedule
AuditLog::where('created_at', '<', now()->subDays(90))->delete();
```

### Recalculer les indices

```bash
php artisan optimize:clear
php artisan config:cache
```

---

## 📝 Commandes Artisan Personnalisées (À créer)

### Créer une commande pour nettoyer les audits

```bash
php artisan make:command CleanOldAuditLogs
```

```php
// app/Console/Commands/CleanOldAuditLogs.php
protected function handle()
{
    $days = $this->option('days') ?? 90;
    $deleted = AuditLog::where('created_at', '<', now()->subDays($days))->delete();
    $this->info("$deleted logs supprimés");
}
```

Programmer dans `app/Console/Kernel.php`:

```php
$schedule->command('clean:audit-logs --days=90')->monthly();
```

---

## 🧪 Tests Unitaires

### Tester la création de pools

```php
// tests/Feature/PoolTest.php
public function test_can_create_pool()
{
    $pool = Pool::factory()->create();
    $this->assertDatabaseHas('pools', ['id' => $pool->id]);
}

public function test_pool_hierarchy()
{
    $root = Pool::create(['nom' => 'Root', 'slug' => 'root', 'niveau' => 0]);
    $child = Pool::create([
        'nom' => 'Child',
        'slug' => 'child',
        'parent_id' => $root->id,
        'niveau' => 1
    ]);

    $hierarchy = $child->getHierarchy();
    $this->assertCount(2, $hierarchy);
}
```

### Tester l'audit

```php
public function test_audit_log_created_on_employee_update()
{
    $employee = Employee::factory()->create();
    $employee->update(['nom' => 'Nouveau Nom']);

    $this->assertDatabaseHas('audit_logs', [
        'model' => Employee::class,
        'model_id' => $employee->id,
        'action' => 'update',
        'field_name' => 'nom',
    ]);
}
```

---

## 🔍 Requêtes Utiles (Tinker)

```bash
php artisan tinker
```

```php
// Voir tous les pools
Pool::all();

// Voir l'arbre des pools
$root = Pool::root()->first();
$root->children; // Enfants directs
$root->descendants(); // Tous les descendants

// Compter les employés par pool
Pool::withCount('employees')->get();

// Voir les modifications d'un employé
$emp = Employee::find(1);
$emp->auditLogs()->limit(5)->get();

// Voir qui a modifié quoi aujourd'hui
AuditLog::whereDate('created_at', today())->with('user')->get();

// Statistiques d'audit
AuditLog::groupBy('action')->selectRaw('action, count(*) as total')->get();

// Trouver les employés sans pool
Employee::whereNull('pool_id')->get();

// Assigner un pool à tous les employés Delta
$delta = Pool::where('slug', 'delta')->first();
Employee::where('service', 'Delta')->update(['pool_id' => $delta->id]);
```

---

## 📊 Requêtes SQL Directes

### Afficher la hiérarchie des pools

```sql
-- Vue de la hiérarchie (MySQL recursive CTE)
WITH RECURSIVE pool_hierarchy AS (
    SELECT id, nom, parent_id, 0 as level
    FROM pools
    WHERE parent_id IS NULL

    UNION ALL

    SELECT p.id, p.nom, p.parent_id, ph.level + 1
    FROM pools p
    INNER JOIN pool_hierarchy ph ON p.parent_id = ph.id
)
SELECT REPEAT('  ', level) as indent, nom
FROM pool_hierarchy
ORDER BY level, nom;
```

### Compte des modifications par utilisateur

```sql
SELECT u.name, COUNT(*) as modifications
FROM audit_logs a
JOIN users u ON a.user_id = u.id
WHERE a.created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY a.user_id
ORDER BY modifications DESC;
```

### Employés et leur hiérarchie de pools

```sql
SELECT e.nom, e.prenom, p.nom as pool, p2.nom as parent_pool
FROM employees e
LEFT JOIN pools p ON e.pool_id = p.id
LEFT JOIN pools p2 ON p.parent_id = p2.id
ORDER BY p.nom, e.nom;
```

---

## 📦 Export/Import

### Exporter les données en JSON

```php
// Exporter pools avec hiérarchie
$pools = Pool::with('children', 'responsable')->get();
json_encode($pools);

// Exporter audit_logs
$logs = AuditLog::with('user')->get();
json_encode($logs);
```

### Importer des pools depuis CSV

```php
// À implémenter: Job d'import
use League\Csv\Reader;

$csv = Reader::createFromPath('pools.csv');
$csv->setHeaderOffset(0);
foreach ($csv->getRecords() as $record) {
    Pool::create($record);
}
```

---

## 🚨 Dépannage

### Erreur: "Table pools doesn't exist"

```bash
# Vérifier le statut des migrations
php artisan migrate:status

# Réappliquer les migrations
php artisan migrate --refresh
```

### Erreur: "Foreign key constraint fails"

```bash
# Vérifier les clés étrangères
php artisan tinker
> DB::select("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME='employees'")
```

### Erreur: "Observer not firing"

```bash
# Vérifier que l'Observer est enregistré dans AppServiceProvider
php artisan tinker
> app(AppServiceProvider::class)->boot()
```

---

## 📈 Optimisations de performance

### Pour les grandes bases de données

1. **Paginer les logs d'audit**

```php
$logs = AuditLog::paginate(50);
```

2. **Ajouter un cache pour la hiérarchie**

```php
$hierarchy = Cache::remember('pools.hierarchy', 3600, function () {
    return Pool::with('children', 'responsable')->get();
});
```

3. **Index supplémentaires** (si besoin)

```sql
CREATE INDEX idx_audit_created ON audit_logs(created_at);
CREATE INDEX idx_audit_user ON audit_logs(user_id);
CREATE INDEX idx_pool_parent ON pools(parent_id);
```

---

## 🔐 Sécurité

### Points clés à vérifier

1. ✅ Les routes Admin/Audit nécessitent authentification
2. ✅ Les policies contrôlent qui peut voir/modifier les données
3. ✅ L'audit log enregistre l'IP et user-agent
4. ✅ Les soft deletes préservent l'historique

### À implémenter

```php
// app/Policies/PoolPolicy.php
public function view(User $user, Pool $pool)
{
    return $user->role === 'ADMIN' ||
           $user->id === $pool->responsable_id;
}
```

---

**Dernière mise à jour**: 13 janvier 2026
