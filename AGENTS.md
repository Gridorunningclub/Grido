# Grido Running Club — Regole del progetto

## Stack
- **CMS:** Kirby CMS (Plainkit)
- **Repository GitHub:** `https://github.com/Gridorunningclub/Grido.git`

## Griglia di layout (invisibile)
- Per tutto lo sviluppo del frontend utilizzare una **griglia CSS a 6 colonne** (`--grid-columns: 6`) con:
  - **Distanza dai margini laterali:** `12px` (`--grid-margin: 12px`)
  - **Distanza tra le colonne (gutter):** `12px` (`--grid-gutter: 12px`)
- Definita in `assets/css/grid.css` (`.grid`, `.subgrid`, `.col-span-1..6`, `.col-start-1..6`, `.col-full`).
- La griglia è **solo strutturale per lo sviluppo**: non deve mai essere resa visibile (nessun overlay, linea o guida visiva sul sito).

## Workflow Git obbligatorio
- **Dopo ogni modifica al sito**, eseguire sempre:
  1. `git status` / `git diff` per verificare i file modificati.
  2. `git add` dei file interessati (rispettando il `.gitignore` di Kirby — non committare mai `/site/accounts/`, `/site/sessions/`, `/site/cache/`, `/site/config/.license` o `/media/*`).
  3. `git commit` con un **messaggio di commit personalizzato e descrittivo** che spieghi in modo chiaro la modifica appena effettuata.
  4. `git push origin main` per mantenere la repository su GitHub sempre aggiornata.
