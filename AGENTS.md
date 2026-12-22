# Grido Running Club — Regole del progetto

## Stack
- **CMS:** Kirby CMS (Plainkit)
- **Repository GitHub:** `https://github.com/Gridorunningclub/Grido.git`

## Griglia di layout (invisibile)
- Per tutto lo sviluppo del frontend utilizzare una **griglia CSS a 6 colonne** (`--grid-columns: 6`) con:
  - **Margini esterni (superiore, inferiore, sinistro e destro):** `12px` (`--grid-margin: 12px`)
  - **Distanza tra le colonne (gutter):** `12px` (`--grid-gutter: 12px`)
- Definita in `assets/css/grid.css` (`.grid`, `.subgrid`, `.col-span-1..6`, `.col-start-1..6`, `.col-full`).
- La griglia è **solo strutturale per lo sviluppo**: non deve mai essere resa visibile (nessun overlay, linea o guida visiva sul sito).

## Design System (Font e Colori)
- **Font:** `GT Planar` (`assets/fonts/GTPlanarVF.ttf`, definita in `assets/css/tokens.css`). Pesi supportati nei blocchi: **Regular (`400`)**, **Medium (`500`)** e **Bold (`700`)** (sempre dritti con `slnt: 0`; voci del menu nell'header e testi nei rettangoli in **uppercase**; header e pulsanti in **Bold (`700`)**, `20px`).
- **Corpo testo nei blocchi custom (regola obbligatoria):** in tutti i blocchi custom esistenti e futuri, il campo per scegliere il corpo del testo NON deve essere a inserimento libero (`type: number`), ma un selettore (`extends: fields/font-size`, definito in `site/blueprints/fields/font-size.yml`) con le sole opzioni consentite: **`16px`, `20px`, `24px`, `40px`, `80px`, `84px`**.
- **Palette colori obbligatoria** (in `assets/css/tokens.css`):
  - Bianco: `--color-white: #FFFFFF`
  - Verde: `--color-green: #00FF80`
  - Nero: `--color-black: #000000`
- **Contenuto pagine:** ogni pagina gestisce i propri contenuti tramite campo `layout` e blocchi custom (`site/blueprints/fields/layout.yml` e `site/blueprints/blocks/`).
- **Spaziatura verticale tra blocchi (default):** tra un blocco/sezione e l'altro deve esserci sempre una distanza di default di **`60px`** (`--block-gap: 60px`, salvo eccezioni esplicite come `flushTop`/`flushBottom` = `0px` o `gapBottom` = `12px`).

## Ottimizzazione immagini per il web (regola obbligatoria)
- **Hook automatico Kirby (`site/config/config.php`):** ogni volta che viene caricata o sostituita un'immagine (`.jpg`, `.jpeg`, `.png`, `.webp`) dal Panel di Kirby (`file.create:after` e `file.replace:after`), viene automaticamente ottimizzata sul posto:
  - Ridimensionamento proporzionale a lato massimo **`1920px`** (se più grande), preservando l'orientamento EXIF.
  - Compressione web (JPEG progressivo qualità `80`, WebP qualità `82`, PNG livello `9` con filtri e palette ottimizzata quando riduce il peso senza alterare trasparenze), mantenendo sempre lo stesso nome file e UUID Kirby.
  - I file **`.svg`** e **`.gif` animate** non vengono alterati per preservare vettorialità e animazioni.
- **Regola per l'agente:** ogni volta che vengono aggiunte o modificate nuove immagini nella cartella `/content`, verificare sempre che siano ottimizzate per il web prima di committare e pushare su GitHub.

## Workflow Git obbligatorio
- **Prima di iniziare qualsiasi nuova modifica (controllo obbligatorio):** verificare **SEMPRE** che la cartella locale sia allineata con `origin/main` (lavorano più colleghi sulla stessa repository):
  1. Eseguire `git fetch origin` e controllare se `origin/main` è avanti rispetto al branch locale (`git status`).
  2. Se la repo remota non è allineata alla cartella locale, eseguire sempre `git pull origin main` prima di iniziare a modificare qualsiasi file.
- **Dopo ogni modifica al sito**, eseguire sempre:
  1. `git status` / `git diff` per verificare i file modificati.
  2. `git add` dei file interessati, **includendo sempre anche tutti i file nuovi e modificati nella cartella `/content`** insieme a tutto il resto (rispettando il `.gitignore` di Kirby — non committare mai `/site/accounts/`, `/site/sessions/`, `/site/cache/`, `/site/config/.license` o `/media/*`).
  3. `git commit` con un **messaggio di commit personalizzato e descrittivo** che spieghi in modo chiaro la modifica appena effettuata.
  4. `git push origin main` per mantenere la repository su GitHub sempre aggiornata.
