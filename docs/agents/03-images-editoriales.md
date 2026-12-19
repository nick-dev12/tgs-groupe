# Images éditoriales et médias responsives

## Principes

- Les images générées pour la direction éditoriale sont dans `public/assets/img/editorial/`.
- Ne pas écraser les images originales fournies ou générées par l’utilisateur.
- Les icônes avec trop de vide transparent peuvent être déclinées en versions recadrées `-trim.webp`.
- Les versions responsives doivent être nommées selon la largeur : `-420.webp`, `-480.webp`, `-720.webp`, etc.

## Utilisation dans les vues

- Pour les images éditoriales des sections, utiliser `resources/views/partials/editorial-image.php` au lieu d’écrire une balise `<img>` isolée.
- Ce partial ajoute automatiquement `srcset`, `sizes`, `width`, `height`, `loading="lazy"` et `decoding="async"` lorsque les fichiers existent.
- Les images réellement visibles dès le premier écran, comme les mini-cartes du hero, peuvent utiliser `loading="eager"` ou `fetchpriority="high"`.

## Direction visuelle

- Les images doivent rester incrustées dans des compositions premium : cadres arrondis, surfaces glassmorphism, pastilles neutres et zooms doux.
- Ne pas ajouter de bordures colorées autour des images.
- Ne pas utiliser les portraits fictifs comme s’ils représentaient les vrais témoins ou partenaires cités.

## Images générées des pages services v3

- Les masters validés sont organisés par univers dans `public/assets/img/editorial/technologies/`, `studio/`, `academie/` et `orientation/`.
- Les PNG sources fournis par l’utilisateur restent dans les dossiers `prompts/taysir-*` ; ne pas les écraser.
- Les quatre images principales de hero sont chargées en `eager` + `fetchpriority="high"` ; les autres visuels éditoriaux des pages services sont aussi en `eager`, car ils constituent la composition elle-même, puis pré-décodés en JavaScript pour limiter les saccades du premier scroll.
- Pour les nouvelles images de service, toujours fournir un `sizes` réaliste au partial afin que le navigateur choisisse une variante `-420`, `-480`, `-720` ou `-768` plutôt que le master.
