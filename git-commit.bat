@echo off
cd /d C:\xampp\htdocs\mudep-project
git add -A
git commit -m "feat: race condition fix, form requests, tests cotisation

- Observer booted() sur Member : registration_number genere depuis l'id reel
- Migration : registration_number nullable pour permettre l'INSERT avant observer
- 6 Form Requests extraits (StoreMemberRequest, UpdateMemberRequest, etc.)
- 3 migrations SQLite-compatibles (evite ->change() sans doctrine/dbal)
- 18 tests unitaires Cotisation (logique FIFO pure, sans DB)
- 9 tests feature CotisationTest (syncDetails, getProchaineAnnee, FIFO HTTP)
- AntiBot bypass en environnement testing"
git log --oneline -3
pause
