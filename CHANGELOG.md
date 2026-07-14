# Changelog

## [1.2.0] - 2026-07-14

- Ajout de l'affichage de la periode de conges dans la modal.
- Format d'affichage ajoute : `Du JJ/MM/AAAA HH:MM au JJ/MM/AAAA HH:MM`.

## [1.1.1] - 2026-07-14

- Chargement plus fiable des assets front pendant la periode active pour eviter un rendu non stylise dans le footer.
- Ajout d'une memorisation de fermeture par session avec `sessionStorage`.
- Conservation du rendu HTML uniquement sur la page d'accueil.

## [1.1.0] - 2026-07-14

- Remplacement de l'affichage en bandeau par une modal responsive sur la page d'accueil.
- Ajout d'un bouton `J'ai compris` pour fermer la modal et poursuivre la navigation.
- Chargement conditionnel d'un JavaScript local sans dependance externe.
- Ajout du hook `displayFooter` pour rendre la modal en bas du document.

## [1.0.1] - 2026-07-14

- Ajout des hooks de repli `displayBanner` et `displayTop` pour les themes qui n'executent pas `displayNavFullWidth`.
- Ajout d'un rendu anti-doublon lorsque plusieurs hooks front-office sont executes sur la meme page.
- Ajout d'un script d'upgrade pour enregistrer les nouveaux hooks sur les installations existantes.

## [1.0.0] - 2026-07-14

- Version initiale du module `webolineholidaynotice`.
- Ajout d'un bandeau configurable pour les periodes de conges ou fermeture temporaire.
- Configuration back-office via HelperForm.
- Affichage front-office via `displayNavFullWidth`.
- Chargement CSS conditionnel via `displayHeader`.
