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
