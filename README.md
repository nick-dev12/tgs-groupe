# Taysir Group Services

Site vitrine PHP natif de Taysir Group Services : conseil, développement web et ERP, formation, studio visuel, orientation voyage et commerce connecté.

## Architecture

- PHP natif avec organisation MVC dans `app/` ;
- vues dans `resources/views/` ;
- contenus structurés dans `data/` ;
- assets publics dans `public/assets/` ;
- point d’entrée web : `public/index.php` ;
- sitemap et robots.txt générés dynamiquement par `app/Controllers/SeoController.php`.

## Développement local

Sous Apache/WAMP, le site est servi depuis la racine du projet grâce aux réécritures vers `public/`.

Test rapide sans Apache :

```bash
php -S localhost:8000 -t public public/router.php
```

Vérification syntaxe :

```bash
php scripts/lint.php
```

## Configuration

Copier `.env.example` vers `.env` si nécessaire, puis adapter :

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tgs-senegal.com
APP_TIMEZONE=Africa/Dakar
```

`APP_URL` contrôle les URLs canoniques, Open Graph, Schema.org, `robots.txt` et `sitemap.xml`.

## Règles projet

Avant toute modification visuelle, responsive ou SEO, consulter `docs/agents/README.md` et les règles numérotées associées.
