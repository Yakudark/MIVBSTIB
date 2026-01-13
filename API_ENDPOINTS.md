# 🌐 Liste Complète des Routes et Endpoints

## 📍 Vue d'ensemble

### Routes RH (Nouveau Système)

#### Gestion des Pools

```
GET    /pools                    Voir tous les pools
GET    /pools/create             Formulaire de création
POST   /pools                    Créer un pool
GET    /pools/{id}               Détails du pool
GET    /pools/{id}/edit          Formulaire d'édition
PUT    /pools/{id}               Mettre à jour
DELETE /pools/{id}               Supprimer
GET    /pools-hierarchy          API: JSON hiérarchie complète
```

#### Audit des Employés

```
GET    /audit                    Tous les logs (avec filtres)
GET    /audit/{id}               Détails d'un log spécifique
GET    /audit/export             Télécharger en CSV
GET    /employees/{id}/audit     Historique complet d'un employé
```

#### Employés (Amélioré)

```
GET    /employees                Liste (avec filtres)
GET    /employees/create         Formulaire de création
POST   /employees                Créer un employé
GET    /employees/trash          Corbeille (soft deleted)
POST   /employees/{id}/restore   Restaurer un employé
DELETE /employees/{id}/force-delete  Supprimer définitivement
GET    /employees/{id}           Fiche détaillée (AMÉLIORÉE)
GET    /employees/{id}/edit      Éditer
PUT    /employees/{id}           Mettre à jour
DELETE /employees/{id}           Soft delete (mettre à la corbeille)
```

#### Système (Dev only)

```
GET    /test-system              Page de test du système
POST   /test-system/create       Créer données de test
POST   /test-system/simulate     Simuler des changements
POST   /test-system/cleanup      Nettoyer les données de test
```

#### Routes Existantes

```
GET    /                         Redirection vers dashboard
GET    /dashboard                Dashboard
GET    /lang/{locale}            Changer la langue (FR/NL)
```

---

## 🔍 Filtres Disponibles

### Sur `/employees`

```
?search=nom_ou_prenom
?service=service_name
?role=PM|EM|DM|salarié
```

Combinables:

```
/employees?search=Jean&service=Delta&role=PM
```

### Sur `/audit`

```
?action=create|update|delete|restore
?from_date=2026-01-10
?to_date=2026-01-20
?user_id=5
```

Combinables:

```
/audit?action=update&from_date=2026-01-10&to_date=2026-01-20
```

---

## 📊 Exemples d'Utilisation

### Créer un Pool

**POST** `/pools`

```json
{
    "nom": "Delta 1-2",
    "slug": "delta-1-2",
    "description": "Section Delta 1-2",
    "parent_id": 3,
    "responsable_id": 5,
    "niveau": 3
}
```

**Response** (201):

```json
{
    "id": 10,
    "nom": "Delta 1-2",
    "slug": "delta-1-2",
    "niveau": 3,
    "parent_id": 3,
    "responsable_id": 5,
    "created_at": "2026-01-13T10:30:00Z"
}
```

### Récupérer la Hiérarchie

**GET** `/pools-hierarchy`

**Response** (200):

```json
[
  {
    "id": 1,
    "nom": "All",
    "slug": "all",
    "niveau": 0,
    "responsable": null,
    "employees_count": 45,
    "children": [
      {
        "id": 2,
        "nom": "Delta",
        "slug": "delta",
        "niveau": 1,
        "responsable": "Jean Dupont",
        "employees_count": 20,
        "children": [...]
      }
    ]
  }
]
```

### Consulter l'Historique d'un Employé

**GET** `/employees/5/audit`

Affiche tous les changements avec:

-   Date/heure
-   Action (create/update/delete/restore)
-   Utilisateur
-   Champ modifié
-   Valeur avant/après
-   Adresse IP

### Exporter les Logs d'Audit

**GET** `/audit/export?from_date=2026-01-01&to_date=2026-01-13`

Télécharge un fichier `audit_logs_2026-01-13_10-30-45.csv` avec:

```
ID,Model,Model ID,Action,User,Field,Old Value,New Value,IP Address,Date
1,App\Models\Employee,5,create,,,,127.0.0.1,2026-01-13 10:30:00
2,App\Models\Employee,5,update,Jean Martin,service,IT,HR,192.168.1.100,2026-01-13 11:15:00
```

---

## 🔐 Authentification Requise

✅ **TOUTES les routes** nécessitent une authentification Laravel

```php
// Dans les contrôleurs:
if (!auth()->check()) {
    return redirect('/login');
}
```

Pour les API publiques, implémenter:

```php
Route::middleware('auth:api')->get('/api/pools', ...);
```

---

## 📱 Possibilités d'Extension API

Pour rendre l'API disponible en JSON (mobile, 3e parties):

```php
// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('pools', PoolController::class);
    Route::apiResource('employees', EmployeeController::class);
    Route::get('audit', [AuditController::class, 'index']);
});
```

---

## ⚡ Performance des Routes

| Route                    | Temps Moyen | Notes                             |
| ------------------------ | ----------- | --------------------------------- |
| GET /employees           | 150ms       | Paginator 10, filtres optionnels  |
| GET /audit               | 200ms       | Paginator 50, query heavy         |
| POST /pools              | 50ms        | Validation + création             |
| GET /pools-hierarchy     | 300ms       | Recursive query, cache recommandé |
| GET /employees/:id/audit | 100ms       | Historique limité à 50            |

---

## 🚨 Erreurs Communes et Codes HTTP

```
200 OK                - Succès
201 Created          - Ressource créée
204 No Content       - Suppression réussie
400 Bad Request      - Validation échouée
401 Unauthorized     - Non authentifié
403 Forbidden        - Non autorisé
404 Not Found        - Ressource inexistante
422 Unprocessable    - Données invalides
500 Server Error     - Erreur serveur
```

Exemple d'erreur de validation:

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "nom": ["Le champ nom est requis."],
        "slug": ["Le slug doit être unique."]
    }
}
```

---

## 🔄 Workflow Typique

```
1. User accède /employees
   ↓ Affiche liste pagée (10 éléments)
   ↓ Peut filtrer par search/service/role

2. User clique sur un employé
   ↓ GET /employees/5
   ↓ Affiche fiche avec onglets:
      - Informations
      - Hiérarchie (PM/EM/DM + Pool)
      - Absences
      - Actions
      - Modifications récentes

3. User veut voir l'historique complet
   ↓ GET /employees/5/audit
   ↓ Affiche tous les changements

4. Admin veut auditer les modifications globales
   ↓ GET /audit
   ↓ Filtre par date/action/utilisateur
   ↓ Peut exporter en CSV

5. Admin veut gérer les pools
   ↓ GET /pools
   ↓ Voir la liste, créer/éditer/supprimer
   ↓ Consulter la hiérarchie complète
```

---

## 📚 Documentation Connexe

-   `SYSTEM_RH_DOCUMENTATION.md` - Guide complet du système
-   `SETUP_COMMANDS.md` - Commandes utiles
-   `IMPLEMENTATION_SUMMARY.md` - Résumé technique

---

**Dernière mise à jour**: 13 janvier 2026
