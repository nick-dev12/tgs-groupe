# Règle 05 — SEO technique, canonicals et données structurées

## Domaine canonique

- Le domaine canonique officiel est `https://tgs-senegal.com`.
- Il reste configurable avec `APP_URL`, mais les balises SEO ne doivent jamais utiliser `localhost` ni une URL relative.
- Les helpers `app_url()`, `absolute_url()` et `absolute_asset()` dans `app/Support/helpers.php` doivent être utilisés pour les canonicals, Open Graph, Schema.org, robots et sitemap.
- Les règles Apache redirigent `www.tgs-senegal.com` vers l’apex et le HTTP du domaine officiel vers HTTPS. Ne pas les appliquer à `localhost` ni à un domaine temporaire.

## Métadonnées des pages

- Les métadonnées éditoriales SEO sont définies dans les clés `seo` de `data/home.php` et `data/services.php` : `title`, `description`, `canonical`, `image`, `image_alt`.
- Chaque page indexable doit avoir un titre unique, une métadescription unique, un H1 unique et une canonical absolue.
- Les pages d’erreur doivent rester en `noindex` et ne pas recevoir de canonical vers l’accueil.
- Ne pas ajouter de meta keywords : Google ne les utilise pas.

## Open Graph et Twitter Cards

- Les images de partage sont dans `public/assets/img/og/`.
- Le format attendu est JPEG `1200 × 630`, idéalement sous 300 Ko.
- Ne pas utiliser les masters WebP éditoriaux comme images Open Graph : conserver des JPEG dédiés pour la compatibilité des crawlers et réseaux sociaux.

## Schema.org

- Les graphes JSON-LD sont centralisés dans `app/Support/Seo.php`.
- L’accueil expose notamment `ProfessionalService`, `WebSite`, `WebPage` et `FAQPage`.
- Les pages services exposent `ProfessionalService`, `WebSite`, `WebPage`, `Service` et `BreadcrumbList`.
- Ne pas inventer de prix, notes, avis, certifications ou coordonnées dans les données structurées.
- `taysir-technologies.com` et `etaysir.com` ne doivent pas être ajoutés en `sameAs` tant que leur état/certificat n’est pas corrigé et validé par l’utilisateur.

## Robots et sitemap

- `/robots.txt` et `/sitemap.xml` sont générés dynamiquement par `app/Controllers/SeoController.php`.
- Le sitemap doit contenir uniquement les pages indexables publiques : accueil et pages services.
- Les routes API restent exclues du crawling avec `Disallow: /api/`.
- Quand une page indexable est ajoutée ou supprimée, mettre à jour son contenu `seo`, sa canonical, ses données structurées et vérifier sa présence ou son absence dans le sitemap.

## Validation minimale après modification SEO

- `php scripts/lint.php` ;
- accueil et services en `200`, page inconnue en `404` ;
- JSON-LD parseable et sans URL locale ;
- aucun titre ni description dupliqué ;
- images Open Graph présentes en `1200 × 630` ;
- `robots.txt` en `text/plain`, `sitemap.xml` en XML valide ;
- aucune erreur console ni image cassée dans le navigateur.
