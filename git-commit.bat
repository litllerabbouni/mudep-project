@echo off
cd /d C:\xampp\htdocs\mudep-project
git add -A
git commit -m "refactor: dette technique complete — enums, soft deletes, strict_types, seeder

RapportFinancierController :
  - buildReportData() remplace la duplication (getReportDataForExport supprimee)
  - ensureRecetteCategoriesForReport() supprimee : side-effect INSERT sur GET elimine
    -> Les categories sont inserees via RecetteCategorySeeder (deja dans DatabaseSeeder)

BackedEnum PHP 8.1 :
  - App\Enums\MemberStatus (PENDING, APPROVED, REJECTED, SUSPENDED)
  - App\Enums\CotisationStatut (EN_ATTENTE, VALIDE, REJETE) avec label()
  - Modeles : methodes is*() utilisent les enums ; constantes conservees pour compat Blade

Soft deletes :
  - SoftDeletes sur Member + Cotisation
  - Migrations 2026_06_27_000002 et 2026_06_27_000003
  - Cascade dans Member::booted() (deleting/restoring/forceDeleting)

strict_types=1 sur 12 fichiers (Enums, Models, Controllers, Middleware, Requests)

Fix migration 2026_06_27_000001 :
  - Retire ->unique() du ->change() sur registration_number
    (l'index unique existait deja, MySQL levait 'Duplicate key name')"
git log --oneline -5
pause
