# Recap Attività

Dashboard delle attività sportive. Frontend statico + API PHP + MySQL su InfinityFree; il codice si pubblica da GitHub con un workflow FTP.

```
public/            -> tutto ciò che finisce online (htdocs)
  index.html       -> dashboard
  api/index.php    -> API (GET: lettura, POST: inserimento con token)
db/                -> schema.sql e seed.sql (NON pubblicati; si importano da phpMyAdmin)
.github/workflows/deploy.yml
```

## 1. Hosting e database (una tantum)

1. Nel pannello InfinityFree controlla che il dominio abbia HTTPS attivo.
2. **FTP Details**: annota host, utente e password. Dal File Manager individua la cartella `htdocs` del dominio (di solito `/htdocs/` oppure `/<dominio>/htdocs/`) e cancella gli eventuali file di esempio.
3. **MySQL Databases**: crea il database e annota host, nome completo, utente e password.
4. Apri phpMyAdmin sul database e importa, in ordine, `db/schema.sql` e poi `db/seed.sql` (dati 2022-2026 dall'Excel). Il seed va eseguito una sola volta.

## 2. GitHub e deploy

1. Repository → **Settings → Secrets and variables → Actions**.
   - *Secrets*: `FTP_HOST`, `FTP_USER`, `FTP_PASSWORD`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, `ADMIN_TOKEN` (una stringa lunga e casuale, servirà per le scritture).
   - *Variables*: `FTP_DIR` (cartella `htdocs` del punto 2.2, con `/` finale) e, solo se serve, `FTP_PROTOCOL` (default `ftps`; se la connessione fallisce prova `ftp`).
2. Fai push su `main`, oppure lancia **Actions → Deploy → Run workflow**.
3. Verifiche dal browser:
   - il sito si apre e mostra la dashboard;
   - `/api/index.php` restituisce un JSON con le attività;
   - `/api/config.php` risponde 403 e non mostra nulla;
   - dopo un secondo deploy i dati sono ancora lì (il database non viene toccato dal deploy).

Nota: le richieste automatiche (curl, script) possono essere bloccate dalla protezione browser di InfinityFree, quindi i test vanno fatti dal browser.
