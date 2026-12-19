# Règle 04 — Direction artistique premium éditoriale validée

## Direction à conserver

La direction validée par l'utilisateur repose sur une esthétique éditoriale, spatiale et immersive :

- typographies très grandes, condensées et structurantes, avec lignes pleines, lignes contourées et accents italic/script ;
- compositions asymétriques avec hiérarchie forte et objets visuels qui se chevauchent ;
- un objet visuel dominant par composition plutôt que des grilles remplies d'images ;
- cartes inclinées, flottantes, polaroids, tickets, notes épinglées et formes découpées ;
- formes organiques/blob, cercles, pastilles sticker, rubans, flèches rondes et trajectoires pointillées ;
- couleurs franches mais contrôlées, propres à chaque univers de service ;
- grands mots ou monogrammes en arrière-plan ;
- textes courts, particulièrement dans les zones d'ouverture ;
- surfaces claires premium, ombres douces et bordures épaisses blanches façon stickers ;
- images utilisées comme objets de composition et découpées dans des cercles, blobs ou cadres organiques, pas comme simples illustrations plaquées.

## Motion design attendu

- Les entrées au scroll doivent être variées : gauche, droite, haut, bas et scale/profondeur.
- Les animations doivent se rejouer lorsqu'un élément ressort puis revient dans le viewport, à la montée comme à la descente.
- Les cartes flottantes peuvent conserver une profondeur au scroll et une micro-rotation mesurée.
- Le motion doit rester premium : visible, vivant, mais jamais chaotique.
- La fluidité prime sur l'excès d'effets : éviter les effets coûteux qui rendent le scroll saccadé.
- `prefers-reduced-motion` doit continuer à désactiver ou fortement réduire les animations.

## Pages de services

Chaque page service doit avoir un univers visuel distinct, épuré et immersif, tout en restant cohérente avec l'identité Taysir. Ne pas dupliquer simplement la page d'accueil : varier les compositions, les motifs, les rythmes typographiques et les objets visuels.

Les quatre scénarios v3 actuellement validés sont :

- **Taysir Technologies** : laboratoire système/data, grande fenêtre produit organique, badges circulaires, collage ERP façon navigateurs, blueprint en modules colorés et lanes de pipeline ;
- **Taysir Studio** : table de production visuelle expressive, image découpée en blob, polaroid matière, contact sheet perforée, tickets print et shot list épinglée ;
- **Taysir Académie** : terrain de progression ludique et premium, titre centré, bulles organiques de compétences, lanes colorées de formats, escalier de jalons et sceau de validation ;
- **Taysir Orientation Voyage** : atlas de mobilité, carte d'embarquement projet, image circulaire, polaroid Dakar, checkpoints sur route pointillée, documents validés et panneau de départ.

Ne pas réintroduire une structure répétitive de type hero à deux colonnes + grille de cartes + CTA centré sur toutes les pages. Les compositions peuvent rester cohérentes par la typographie, la palette et le motion, mais doivent différer par leur architecture et leurs objets visuels.

## Hero de la page d’accueil

Le premier écran de l’accueil doit expliquer immédiatement ce que Taysir fait, sans slogan abstrait. La formulation validée associe les grandes familles d’activités — digital, formation, image/production et mobilité — puis le paragraphe précise concrètement les applications, sites, ERP, formations, productions visuelles, projets d’études, voyages et commerce en ligne.

Les cartes et bulles autour du visuel principal ne doivent pas être purement décoratives : elles doivent nommer les quatre services opérationnels, distinguer les cinq pôles complémentaires et identifier la marketplace Etaysir ou les produits numériques. Toute future variation du hero doit conserver cette lisibilité sémantique.

## Fluidité et contraintes techniques

- Ne pas réintroduire `backdrop-filter` sur les surfaces visibles pendant le scroll : les mesures ont montré que c'était la cause principale des saccades.
- Préserver l'effet de verre par translucidité, ombres douces, bordures neutres et superpositions.
- Éviter les grands `filter: blur()` décoratifs ; préférer des dégradés radiaux déjà doux.
- Les objets de profondeur utilisent les propriétés indépendantes `translate` et `rotate` afin de ne pas écraser les transformations d'entrée, de tilt ou de composition.
- Ne pas ajouter de `will-change` permanent sans mesure : la piste a été testée et n'a pas démontré d'amélioration fiable dans ce projet.
