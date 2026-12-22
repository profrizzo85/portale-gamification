# Portale Gamification

Web application **ultra-leggera e portabile** per la gamification scolastica, scritta in **PHP puro (8.1+)** senza framework e senza dipendenze da installare.

- **Persistenza:** un solo file SQLite (`data/gamification.sqlite`), creato automaticamente al primo avvio.
- **Portabilità:** funziona su Raspberry Pi, shared hosting PHP o in locale con il server built-in di PHP.
- **Peso:** nessun `node_modules`, nessun `vendor`, nessun build step. Il codice applicativo è sotto i 5 MB.
- **Frontend:** HTML/CSS/Vanilla JS, interfaccia in italiano, responsive.
- **QR code:** generazione lato client (qrcodejs) e scansione da fotocamera (html5-qrcode, opzionale).

## Funzionalità

- **Login docente** protetto da sessione PHP e token CSRF.
- **Classi:** creazione, rinomina, eliminazione, contatore studenti.
- **Studenti:** generazione automatica ID `<NOMECLASSE>_<6HEX>` (es. `3E_A1B2C3`), aggiunta/eliminazione.
- **Badge:** catalogo con nome, descrizione, categoria, icona, colore esadecimale, livello stelle (1–3), anteprima in tempo reale, modifica/eliminazione (rimozione a cascata dalle assegnazioni).
- **Assegnazione badge:** da dettaglio classe, con input manuale ID o scansione QR da fotocamera; prevenzione duplicati.
- **Pagina pubblica studente:** `/student/{id}` accessibile senza login (link/QR), mostra badge ottenuti, stelle, nota e data.
- **Export CSV:** compatibile con Excel (BOM UTF-8, separatore `;`).
- **Stampa tessere / PDF:** pagina stampabile con QR ad alta nitidezza e layout ritagliabile (usa "Salva come PDF" dal browser).

## Struttura progetto

```text
public/
  index.php                 # front controller / router
  .htaccess                 # rewrite URL (Apache)
  assets/
    style.css               # stile leggero responsive
    app.js                  # Vanilla JS (modali, QR, scanner, anteprima)
    qrcode.min.js           # generazione QR (locale)
    html5-qrcode.min.js     # scansione QR da fotocamera (locale)
src/
  Database.php              # PDO SQLite + auto-migrazione schema
  Auth.php                  # sessione, login/logout, CSRF
  helpers.php               # funzioni utili (escape, redirect, flash, ecc.)
  Controllers/
    AuthController.php
    ClassController.php
    StudentController.php
    BadgeController.php
    ExportController.php
views/
  layout.php
  auth/login.php
  classes/index.php
  classes/show.php
  classes/print_cards.php
  badges/index.php
  students/public.php
  errors/404.php
data/
  .htaccess                 # blocca download diretto del DB
  gamification.sqlite       # creato automaticamente al primo avvio
```

## Requisiti

- PHP **8.1+**
- Estensioni PHP: `pdo_sqlite`, `mbstring`, `session` (normalmente già presenti)
- Browser moderno per la UI (la scansione QR da fotocamera richiede HTTPS o `localhost`)

## 1) Avvio rapido locale

Dalla cartella del progetto:

```bash
php -S localhost:8000 -t public
```

Poi apri: <http://localhost:8000>

**Credenziali iniziali:**
- username: `admin`
- password: `admin123`

> Puoi cambiare le credenziali iniziali (solo al primo avvio, quando il DB viene creato) con variabili ambiente:
> `APP_ADMIN_USER` e `APP_ADMIN_PASS`.

## 2) Deploy su Raspberry Pi / server Apache

1. Copia il progetto sul server (es. `/var/www/gamification`).
2. Imposta il DocumentRoot su `public/` (consigliato):

```apache
<VirtualHost *:80>
    ServerName gamification.local
    DocumentRoot /var/www/gamification/public

    <Directory /var/www/gamification/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Abilita mod_rewrite (se serve):

```bash
sudo a2enmod rewrite
sudo systemctl reload apache2
```

4. Assicurati che PHP abbia i permessi di scrittura sulla cartella `data/` (vedi sotto).

### Esempio Nginx

```nginx
server {
    listen 80;
    server_name gamification.local;
    root /var/www/gamification/public;
    index index.php;

    # Blocca accesso a file nascosti
    location ~ /\. {
        deny all;
    }

    # Serve file statici direttamente
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock; # adatta alla tua versione
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

> Su Nginx il `.htaccess` in `data/` non viene usato: il blocco `location ~ /\. { deny all; }` e il fatto che `data/` sia fuori da `public/` proteggono il database. Mantieni comunque `data/` fuori dal document root quando possibile.

## 3) Permessi cartella `data/` (SQLite)

SQLite deve poter creare/scrivere il file DB e i file WAL:

```bash
mkdir -p data
chmod 775 data
# Se il web server gira come www-data (Debian/Raspberry Pi OS):
sudo chown -R $USER:www-data data
```

In alternativa (meno restrittivo, ma semplice su hosting condiviso):

```bash
chmod 777 data
```

## 4) Backup

Il backup è una semplice copia del file database:

```bash
cp data/gamification.sqlite backup/gamification_$(date +%Y%m%d_%H%M).sqlite
```

Per un backup più sicuro a caldo, puoi usare:

```bash
sqlite3 data/gamification.sqlite ".backup 'backup/gamification.sqlite'"
```

## Configurazione (variabili ambiente opzionali)

- `APP_ADMIN_USER` — username admin iniziale (default: `admin`, usato solo alla prima creazione DB)
- `APP_ADMIN_PASS` — password admin iniziale (default: `admin123`, usata solo alla prima creazione DB)
- `APP_BASE_URL` — URL base forzato (es. `https://scuola.example.it`), utile dietro reverse proxy
- `APP_DEBUG` — `1` per mostrare errori dettagliati (solo sviluppo)

## Note su sicurezza

- Tutte le operazioni di scrittura richiedono login + token CSRF.
- Query SQL eseguite con PDO prepared statements.
- Output HTML escapato con `htmlspecialchars`.
- Il DB SQLite è in `data/` e protetto da `.htaccess` (Apache). Su Nginx mantenere `data/` fuori dal web root.
- La pagina pubblica studente espone solo l'ID studente e i badge assegnati (nessun dato personale sensibile).
- Per uso in rete/Internet, metti l'app dietro **HTTPS** (necessario anche per la scansione QR da fotocamera sui dispositivi mobili).

## Personalizzazione rapida

- **Stili:** `public/assets/style.css`
- **Logica frontend:** `public/assets/app.js`
- **Schema/seed DB:** `src/Database.php`
- **Rotte:** `public/index.php`

## Licenza

Usa e modifica liberamente per scopi didattici/scolastici.


