# Café Sakura — Demo Website (Uni Projekt)

## Setup (lokal)
1. Lege das Verzeichnis `cafesakura` in deinem Webserver-Root (z. B. XAMPP htdocs).
2. Stelle sicher, PHP läuft (z. B. XAMPP/MAMP).
3. Erzeuge in `public/` den Ordner `uploads` und gib Schreibrechte:
   `mkdir public/uploads && chmod 775 public/uploads`
4. Erzeuge Ordner `data` neben `public`: `mkdir data`
5. Setze Admin-Passwort:
   - Erzeuge einen Hash: `php -r "echo password_hash('deinPasswort', PASSWORD_DEFAULT);"`
   - Kopiere die Ausgabe in `public/admin_login.php` als `ADMIN_HASH`.
6. Rufe `http://localhost/cafesakura/public/index.html` auf.

## Hinweise
- Kontakt-Mails: `mail()` funktioniert nur, wenn Mailserver konfiguriert ist.
- Sicherheit: Dies ist eine einfache Demo. Für Produktion: HTTPS, CSRF, stärkere Auth, Rate-Limit, DB statt Flatfile.
