@echo off
cd /d C:\xampp\htdocs\mudep-project
git add -A
git commit -m "refactor: deduplication RapportFinancierController + BackedEnum statuts

- RapportFinancierController : suppression getReportDataForExport() (60 lignes dupliquees)
  Extraction en buildReportData(Request): array - utilise par index() + download()/downloadPdf()/downloadDoc()

- Enums PHP 8.1 crees :
  App\Enums\MemberStatus (PENDING, APPROVED, REJECTED, SUSPENDED)
  App\Enums\CotisationStatut (EN_ATTENTE, VALIDE, REJETE)

- Models : isPending/isApproved/isValide etc. utilisent les enums en interne
  Constantes de classe conservees pour compat Blade (migration complete = PR separe)

- AuthenticatedSessionController + EnsureUserIsMember : import MemberStatus
  remplacement du FQCN \App\Models\Member::STATUS_APPROVED par MemberStatus::APPROVED->value

- RapportFinancierController : import CotisationStatut, match() pour montants"
git log --oneline -3
pause
