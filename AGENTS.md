# TGS Taysir — notes projet

- Application PHP native, sans framework, avec architecture MVC dans `app/`.
- Avant toute modification visuelle ou structurelle, consulter les règles agents dans `docs/agents/`.
- Point d’entrée web : `public/index.php`. Sous Apache, la racine réécrit vers `public/`.
- Apache/WAMP vérifié : `http://localhost/tgs-taysir/` sert l’accueil, les assets, l’API et les erreurs 404.
- Test local rapide : `php -S localhost:8000 -t public public/router.php` depuis la racine du projet.
- Vérification syntaxe : `php scripts/lint.php`.
- Les contenus actuels sont dans `data/site.php` et `data/home.php` en attendant l’import vers MySQL.
- Les messages du formulaire sont stockés dans `storage/messages/contact-messages.jsonl` ; aucune notification email n’est encore configurée.
- Le schéma MySQL préparatoire est dans `database/schema.sql`.
- Ne jamais réimporter les commentaires de l’export WordPress : ils contiennent beaucoup de spam.
- Les fichiers médias de l’ancien WordPress ne sont pas présents localement, sauf le logo officiel fourni depuis par l’utilisateur ; ne pas copier les assets du thème commercial Digalu.
- `taysir-technologies.com` a actuellement un problème de certificat/accès : ne pas réactiver son lien externe avant correction. `etaysir.com` reste lié à la demande explicite de l’utilisateur malgré l’état actuel du domaine.

## Mode développeur (édition inline)

- Page de connexion : `/developer` (noindex, exclue du sitemap et de robots.txt).
- OTP à 6 chiffres envoyé à l'e-mail maître `DEV_MASTER_EMAIL` (`.env`) ; après activation, l'e-mail est autorisé durablement et réactive le mode sans nouveau code (exigence explicite de l'utilisateur).
- Services clés : `app/Services/DeveloperAuth.php` (OTP/sessions/fichiers JSON dans `storage/developer/`), `SmtpMailer.php` (SMTP natif ; si `SMTP_HOST` vide, les mails sont simulés dans `storage/logs/mail.log`), `DevOverrideStore.php` + `HtmlOverrides.php` (remplacements texte/image par chemin DOM, appliqués côté serveur via `DevOverridesMiddleware`).
- Images téléversées : `storage/uploads/`, servies par `/media/{name}` ; persistance assurée car toute la racine `storage/` est partagée entre releases sur le VPS.
- Interface d'édition : `public/assets/js/dev-editor.js` + `css/dev-editor.css`, injectée dans `layouts/main` uniquement avec session active (pas d'inline — CSP `script-src 'self'`).
- Identifiants SMTP et notes serveur : `DEV-README-SECRETS.md` (local, ignoré par Git — ne jamais committer).
- Attention `php -S` : `public/router.php` force `SCRIPT_NAME=/index.php` pour les routes contenant un point (ex. `/media/img_x.png`).
