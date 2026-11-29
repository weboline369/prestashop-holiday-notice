# Changelog

## [1.3.3] - 2026-11-29

- Ajout du hook `displayFooterBefore`, appelé par le thème GRAVOLINE, pour afficher la modal sur la page d'accueil.

## [1.3.2] - 2026-11-29

- Correction du warning `Undefined array key "is_default"` sur la page de configuration : les langues transmises à `HelperForm` incluent maintenant l'indicateur de langue par défaut.

## [1.3.1] - 2026-11-29

- Correction de visibilité de `getLocalPath()` pour éviter une incompatibilité de signature avec `ModuleCore` de PrestaShop 9.2.1.
- Compatibilité PHP déclarée à partir de PHP 8.1, sans plafond artificiel à PHP 8.4.
- Vérification locale partielle sur PrestaShop 9.2.1 avec PHP 8.5.12 : chargement du module, hooks et mise à niveau.
- Le formulaire complet et le rendu front-office restent à vérifier dans le navigateur de la boutique.

## [1.3.0] - 2026-09-15

- Publication d'un flux public `notice.json` a la racine du dossier du module, regenere a chaque enregistrement de la configuration.
- Contenu du flux : activation, dates de debut et de fin, message assaini, couleurs, fuseau horaire de la boutique. Donnees deja publiques, aucun secret.
- Ecriture atomique (fichier temporaire + renommage) pour qu'aucun consommateur ne lise un JSON partiellement ecrit.
- Ajout d'un `.htaccess` dedie au dossier du module : en-tete `Access-Control-Allow-Origin: *` et `Cache-Control: no-store` sur `notice.json` uniquement.
- Regeneration automatique du flux et du `.htaccess` a l'installation et a l'ouverture de la page de configuration (self-healing apres mise a jour).
- Suppression du flux et du `.htaccess` du module a la desinstallation.
- Usage prevu : consommation du flux par des sites statiques Bootstrap Studio et par une tache planifiee alwaysdata pour piloter les repondeurs automatiques (mode pull, aucun appel externe depuis le module).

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
