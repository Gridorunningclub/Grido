# Grido Running Club — Regole del progetto

## Stack
- **CMS:** Kirby CMS (Plainkit)
- **Repository GitHub:** `https://github.com/Gridorunningclub/Grido.git`

## Workflow Git obbligatorio
- **Dopo ogni modifica al sito**, eseguire sempre:
  1. `git status` / `git diff` per verificare i file modificati.
  2. `git add` dei file interessati (rispettando il `.gitignore` di Kirby — non committare mai `/site/accounts/`, `/site/sessions/`, `/site/cache/`, `/site/config/.license` o `/media/*`).
  3. `git commit` con un **messaggio di commit personalizzato e descrittivo** che spieghi in modo chiaro la modifica appena effettuata.
  4. `git push origin main` per mantenere la repository su GitHub sempre aggiornata.
