# Prompts images — Taysir Group Services

Ce dossier contient des prompts prêts à copier dans ChatGPT pour générer une bibliothèque d’images photoréalistes cohérente avec la direction collage éditorial expressif du site.

## Ordre recommandé

1. Lire `00-analyse-et-direction.md`.
2. Générer d’abord `01-hero-principal.md` : c’est l’image qui doit définir le niveau artistique du site.
3. Générer ensuite les cinq visuels de pôles (`03` à `07`) dans la même conversation ChatGPT, en demandant de conserver le même univers, la même lumière et le même niveau de finition.
4. Générer les visuels de vision, méthode, projets, confiance et contact.
5. Ne valider que des images nettes, premium, crédibles et utilisables en recadrage responsive.

## Règles d’utilisation importantes

- Ne pas demander au modèle d’écrire le logo ou le nom Taysir dans les images : les générateurs produisent souvent des textes déformés. Le vrai logo sera ajouté par le site.
- Éviter les textes lisibles dans les écrans : demander des interfaces abstraites ou floues si nécessaire. Les vrais libellés seront ajoutés en HTML.
- Ne pas générer de portraits censés représenter les témoins réels cités sur le site. Les images de la section confiance doivent montrer des scènes de partenariat ou des personnes non identifiées comme ces témoins.
- Utiliser des personnages africains modernes, professionnels et crédibles, sans clichés ni folklorisation excessive.
- Privilégier des images lumineuses, haut de gamme, avec bleu profond, rouge mesuré, orange chaleureux et gris raffinés.
- Conserver de l’espace négatif dans les compositions afin de pouvoir recadrer et superposer des éléments d’interface.

## Conseil de cohérence

Après avoir validé la première image, la joindre dans la même conversation ChatGPT avec la consigne suivante avant de générer les suivantes :

> Utilise cette image comme référence de style : même univers visuel, même type de lumière, même niveau de réalisme, même palette bleu profond/rouge/orange/gris, mêmes standards de professionnalisme africain contemporain. Ne reproduis pas exactement les mêmes personnes, mais conserve la cohérence de la série.


## Prompts spécifiques aux pages services

Les pages services v3 disposent chacune de leur dossier dédié :

| Dossier | Univers |
|---|---|
| `taysir-technologies/` | laboratoire système/data, fenêtres produit, blueprint connecté et support |
| `taysir-studio/` | table de production, print, contact sheet, polaroids et shot list |
| `taysir-academie/` | terrain de progression, bulles de compétences, formats colorés et validation |
| `taysir-orientation-voyage/` | atlas de mobilité, boarding pass, checkpoints, dossier validé et départ |

Un rappel synthétique est aussi disponible dans `SERVICES-INDEX.md`.

## Index des prompts

| Fichier | Usage recommandé | Priorité |
|---|---|---|
| `01-hero-principal.md` | Image principale immersive en haut de page | Critique |
| `02-ecosysteme-vue-ensemble.md` | Vision globale des cinq pôles | Haute |
| `03-pole-orientation-voyage.md` | Orientation, mobilité, visas et voyages | Haute |
| `04-pole-technologies.md` | Technologies, ERP, web et digital | Haute |
| `05-pole-marketplace-etaysir.md` | Marketplace et commerce connecté | Haute |
| `06-pole-studio.md` | Studio, photo, impression et événementiel | Haute |
| `07-pole-academie.md` | Formation et accompagnement des compétences | Haute |
| `08-vision-confiance.md` | Relation de confiance et accompagnement | Moyenne/haute |
| `09-methode-comprendre.md` | Étape 01 — comprendre | Moyenne |
| `10-methode-concevoir.md` | Étape 02 — concevoir | Moyenne |
| `11-methode-deployer.md` | Étape 03 — déployer | Moyenne |
| `12-methode-accompagner.md` | Étape 04 — accompagner | Moyenne |
| `13-projet-erp-gaov.md` | Produit ERP GAOV | Haute |
| `14-projet-erp-sama-ecole.md` | Produit ERP Sama École | Haute |
| `15-projet-avis-clients.md` | Produit Entreprises & Avis Clients | Haute |
| `16-confiance-reseau-partenaires.md` | Confiance, partenaires, preuve sociale | Moyenne |
| `17-faq-accompagnement.md` | FAQ et support, facultatif | Basse |
| `18-contact-conversation.md` | Contact et première conversation | Haute |
| `19-arriere-plan-dakar.md` | Arrière-plan ou ambiance dakaroise | Moyenne |
| `20-icones-premium-poles.md` | Famille d’icônes premium des cinq pôles | Moyenne |
