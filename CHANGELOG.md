# Changelog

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
