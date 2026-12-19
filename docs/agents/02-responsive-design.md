# Règle 02 — Responsive design et vérifications d’écran

## Principe

Le responsive design doit toujours être examiné et testé après une modification visuelle. Les éléments positionnés doivent rester correctement alignés, lisibles et utilisables sur les différents types d’écran, sans changer ni affaiblir le design artistique.

## Points à contrôler

- aucun débordement horizontal ;
- les textes ne se chevauchent pas et conservent une hiérarchie claire ;
- les cartes, grilles, formulaires et boutons restent alignés ;
- les images et logos gardent leurs proportions ;
- le menu mobile s’ouvre, se ferme et reste utilisable ;
- les zones tactiles sont suffisamment grandes sur mobile ;
- les animations n’empêchent pas la lecture ou l’interaction ;
- le design reste reconnaissable et premium sur petit comme sur grand écran.

## Largeurs de référence

Tester autant que possible :

- très petit mobile : environ 320 px ;
- mobile étroit : environ 360 à 390 px ;
- mobile large ou petite tablette : environ 720 à 768 px ;
- tablette ou petit ordinateur : environ 1024 px ;
- desktop : environ 1440 px ;
- grand desktop : environ 1920 px ;
- très grand écran : environ 2560 px.

## Architecture responsive validée

- À `1080 px` et moins, les heroes de l’accueil et des services passent en composition empilée ; les grandes collages absolues deviennent des grilles ou des compositions relatif/fixe maîtrisées.
- À `1080 px` et moins, le hero de la page d’accueil affiche le collage visuel avant le bloc texte ; conserver cet ordre responsive tout en gardant le HTML dans son ordre sémantique initial.
- À `720 px` et moins, les sections complexes passent en une colonne, les CTA deviennent majoritairement pleine largeur et les tailles typographiques doivent rester fluides sans rendre les micro-labels illisibles.
- À `420 px` et moins, les eyebrow doivent pouvoir revenir à la ligne ; ne pas utiliser `width: max-content` sans `max-width` et vérifier que les colonnes de grille ont `min-width: 0`.
- La carte des compétences Académie doit explicitement repasser de sa composition desktop en position absolue vers une grille responsive (`position: relative`, coordonnées réinitialisées) ; ne pas se contenter de changer `grid-template-columns`.
- Les photos, polaroids et cartes de contact doivent passer en largeur fluide sur mobile (`calc(100% - …)` ou `min()`) et leurs marges desktop doivent être réduites ; les cartes FAQ ne conservent pas leurs grands décalages latéraux sous `720 px`.
- Les colonnes et enfants de grille doivent recevoir `min-width: 0` lorsque des titres longs, boutons ou images peuvent imposer une largeur minimale supérieure à l’écran.
- Les grands titres des CTA doivent être réellement réduits sur petit écran ; une taille minimale desktop peut élargir une piste de grille même lorsque le conteneur semble correct.
- À partir de `1600 px`, la grille peut s’élargir modérément et la typographie peut être renforcée, mais sans étirer les textes sur toute la largeur ; à partir de `2100 px`, la largeur utile reste plafonnée.
- Sur les écrans très hauts, les heroes des services peuvent être centrés verticalement pour éviter une grande zone vide sous la composition.

## Correction attendue

Une correction responsive ne doit pas consister uniquement à masquer un débordement avec `overflow-x: hidden`. Il faut identifier l’élément responsable, ajuster ses dimensions, ses espacements, sa grille ou son positionnement, puis vérifier à nouveau. Comme plusieurs sections utilisent `overflow: hidden` pour leurs décors, l’absence de scroll horizontal ne suffit pas : il faut aussi contrôler visuellement ou mesurer les rectangles des textes et cartes utiles afin de détecter les contenus coupés à l’intérieur de ces sections. Les captures doivent être prises après la fin des animations d’entrée ; sinon les translations temporaires peuvent ressembler à de faux chevauchements.
