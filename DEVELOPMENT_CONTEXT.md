# Contexte de reprise

Ce fichier sert de point de reprise pour les futurs developpements du module `webolineholidaynotice`.

## Etat actuel

- Depot local : chemin dependant de l'environnement de developpement.
- Branche principale : `main`
- Module installable : `webolineholidaynotice`
- Version actuelle : `1.3.3`
- Archive actuelle : `webolineholidaynotice-1.3.3.zip`
- Commit initial : `90e339e feat: initial holiday notice module for PrestaShop 8.2.1`
- Depot GitHub : `weboline369/prestashop-holiday-notice`.

## Objectif du module

Afficher automatiquement une modal d'information pendant une periode de conges ou de fermeture temporaire sur la page d'accueil d'une boutique PrestaShop.

Le module doit rester simple :

- pas d'override ;
- pas de table SQL ;
- pas de controleur front-office ;
- pas de dependance JavaScript externe ;
- pas de framework CSS ;
- stockage uniquement via `Configuration`.

## Compatibilite visee

- PrestaShop 8.2.1 et PrestaShop 9.2.1
- PHP 8.1 ou supérieur, selon la version de PrestaShop
- Theme Classic
- Themes compatibles avec les hooks standards PrestaShop 8

La boutique Docker locale PS 9.2.1 utilise PHP 8.5.12. Le chargement, l'activation et la mise a niveau du module ont ete verifies ; le formulaire BO et le rendu FO restent a verifier dans le navigateur.

## Structure importante

```text
prestashop-holiday-notice/
├── README.md
├── build.sh
├── composer.json
├── phpstan.neon
└── webolineholidaynotice/
    ├── config.xml
    ├── logo.png
    ├── webolineholidaynotice.php
    └── views/
        ├── css/front.css
        ├── js/front.js
        └── templates/hook/holiday-notice.tpl
```

Fichiers generes a l'execution sur boutique, absents du depot et de l'archive :

- `webolineholidaynotice/notice.json` : flux public publie a chaque enregistrement de la configuration ;
- `webolineholidaynotice/.htaccess` : en-tetes CORS et cache pour notice.json uniquement.

## Fonctionnement actuel

- `displayFooterBefore` et `displayFooter` rendent la modal lorsque les conditions sont remplies et que la page courante est l'accueil.
- `displayHeader` charge `views/css/front.css` et `views/js/front.js` pendant la periode active, afin d'eviter un rendu non stylise si la detection d'accueil est trop tardive dans certains themes.
- La modal affiche la periode configuree sans les heures sous forme `Du JJ/MM/AAAA au JJ/MM/AAAA inclus`.
- `displayNavFullWidth`, `displayBanner` et `displayTop` restent enregistres pour compatibilite historique mais ne rendent plus de contenu en 1.1.0.
- `shouldDisplayNotice()` centralise la logique d'affichage.
- En 1.3.0, le module publie un flux public `notice.json` a la racine du dossier du module, regenere a chaque enregistrement de la configuration, a l'installation, et a l'ouverture de la page de configuration si absent ou desynchronise.
- Le flux contient uniquement des donnees deja publiques (activation, dates, message assaini, couleurs, fuseau horaire). La comparaison avec l'heure courante reste a la charge du consommateur.
- L'ecriture du flux est atomique (fichier `.tmp` puis renommage) pour qu'aucun consommateur ne lise un JSON partiel.
- Un `.htaccess` dedie ajoute `Access-Control-Allow-Origin: *` et `Cache-Control: no-store` sur `notice.json` uniquement, dans un `FilesMatch`.
- `contentUpdate()` n'existe plus dans PrestaShop 8 (elle a ete retiree apres 1.6) : la regeneration est donc declenchee directement depuis `processConfigurationForm()`, `install()` et `getContent()`, verifie sur la source du coeur 8.2.x.
- La desinstallation supprime `notice.json` et le `.htaccess` du module (si celui-ci contient bien la regle du module).
- Le message publie dans le flux est tronque a 10000 caracteres par securite (constante `NOTICE_FEED_MAX_MESSAGE_LENGTH`).
- Un echec d'ecriture du flux n'echoue pas la sauvegarde de la configuration : le marchand voit un message d'erreur et la configuration reste valide.
- Mode pull : le module n'effectue aucun appel externe. Les consommateurs prevus sont les sites statiques Bootstrap Studio (extrait JS vanilla) et une tache planifiee alwaysdata pilotant l'API mailbox (`PATCH /v1/mailbox/{id}/`, champs `autoresponder_*`).
- Les dates sont lues avec le fuseau horaire `PS_TIMEZONE`.
- Les couleurs sont acceptees uniquement au format `#RRGGBB`.
- Le message est assaini avant enregistrement avec une liste limitee de balises HTML.
- Le template affiche le message avec `nofilter`, uniquement parce que la valeur est nettoyee avant stockage.

## Points sensibles a conserver

- Ne pas utiliser de cache Smarty pour le bandeau : il depend de l'heure courante.
- Ne pas rendre de balisage visible hors periode ou hors page d'accueil.
- Ne pas retourner de contenu depuis `displayHeader`.
- Ne pas enregistrer partiellement la configuration si une valeur est invalide.
- Ne pas ajouter d'appel externe, de telemetrie ou de script distant.
- Ne pas versionner `vendor/`, `build/` ou les archives ZIP.

## Commandes utiles

```sh
php -l webolineholidaynotice/webolineholidaynotice.php
find webolineholidaynotice -name '*.php' -exec php -l {} \;
composer validate --strict
./build.sh
unzip -l webolineholidaynotice-1.3.3.zip
git status
```

Dans certains environnements Codex locaux, les commandes shell peuvent devoir etre prefixees par `rtk`, par exemple :

```sh
rtk git status
rtk ./build.sh
```

Pour les commandes complexes non supportees par `rtk`, utiliser :

```sh
rtk proxy <commande>
```

## Verifications deja executees

- Verification de la source du coeur PrestaShop 8.2.x : `contentUpdate()` absente, seule `_clearCache()` existe ; choix d'un appel direct depuis le module.
- `php -l` sur tous les fichiers `.php` du module : OK apres 1.3.0.
- `composer validate --strict` : OK apres 1.3.0.
- `./build.sh` : OK, produit `webolineholidaynotice-1.3.0.zip` avec le dossier `webolineholidaynotice/` a la racine.
- `unzip -l webolineholidaynotice-1.3.0.zip` : `notice.json` et `.htaccess` correctement exclus de l'archive.
- Aucune validation sur boutique PrestaShop effectuee pour 1.3.0 : installation, affichage de la modal, regeneration du flux et desinstallation restent a tester.

- `php -l webolineholidaynotice/webolineholidaynotice.php` : OK.
- Lint PHP sur tous les fichiers `.php` du module : OK.
- `composer validate --strict` : OK.
- `./build.sh` : OK.
- `unzip -l webolineholidaynotice-1.0.0.zip` : archive initiale OK, dossier racine `webolineholidaynotice/`.
- Recherche `TODO|FIXME` : aucune occurrence.
- Recherche URL externe : aucune occurrence.
- Recherche scripts distants / secrets : aucune occurrence.

PHPStan n'a pas ete execute lors de l'initialisation, car le binaire n'etait pas installe localement et les dependances Composer n'avaient pas ete installees.

## Tests restants prioritaires

A faire sur une boutique de test PrestaShop 8.2.1 :

- installation ZIP depuis le gestionnaire de modules ;
- presence du bouton `Configurer` ;
- module desactive par defaut ;
- absence du bandeau apres installation ;
- sauvegarde de valeurs valides ;
- refus des dates invalides ;
- refus des couleurs invalides ;
- refus d'une date de fin anterieure a la date de debut ;
- conservation des anciennes valeurs apres soumission invalide ;
- affichage absent avant debut, present au debut, present pendant, present a la fin, absent apres fin ;
- affichage sur accueil, produit et panier ;
- affichage mobile ;
- accents et HTML autorise ;
- neutralisation d'un script injecte ;
- desinstallation et suppression des cles de configuration.

## Perspective 1.3.0 : diffusion vers sites statiques et repondeurs alwaysdata

Cas d'usage : gerer l'avis de conges depuis le back-office PrestaShop, puis diffuser l'information vers des sites statiques Bootstrap Studio et vers les repondeurs automatiques (vacation) des boites IMAP hebergees chez alwaysdata.

Decision d'architecture retenue : mode pull. Le module publie un etat JSON, les consommateurs distants viennent le chercher. Le module n'effectue aucun appel externe, la regle reste respectee.

- Le module publie un fichier statique `notice.json` a la racine du dossier du module, regenere a chaque enregistrement de configuration depuis `processConfigurationForm()`.
- Le JSON decrit l'etat publie : activation, date de debut, date de fin, message, couleurs. Il ne contient aucune logique d'heure : la comparaison avec l'heure courante reste a la charge du consommateur.
- Le contenu publie est volontairement limite aux donnees deja visibles publiquement sur la page d'accueil. Aucune donnee client, aucun secret.
- Un fichier `.htaccess` dedie au dossier du module ajoute l'en-tete `Access-Control-Allow-Origin: *` pour autoriser la consommation par les autres domaines.
- Les sites Bootstrap Studio recoivent un extrait JavaScript vanilla, distinct du module : fetch du JSON, affichage de la modal si la periode est active, memorisation de la fermeture en `sessionStorage`.
- Cote alwaysdata, une tache planifiee telecharge le JSON et pilote l'API REST alwaysdata en mode pull : ressource `mailbox`, champs `autoresponder_enabled`, `autoresponder_subject`, `autoresponder_message` (reference : https://api.alwaysdata.com/v1/mailbox/doc/, authentification par token API dedie).
- `autoresponder_days` ne planifie pas le repondeur : il limite uniquement la frequence des reponses par expediteur. L'activation et la desactivation aux bornes de la periode restent assurees par la tache planifiee.
- Livrable annexe, hors dossier module et hors archive ZIP : script `build/alwaysdata-sync.sh` plus documentation des etapes d'installation chez alwaysdata (token API, tache planifiee).
- Statut : proposition en attente de validation, aucune implementation demarree, aucune validation sur boutique.

## Historique de reprise

### 2026-07-14

- Creation du module initial.
- Creation du build ZIP installable.
- Creation du commit initial.
- Ajout de ce fichier de contexte et de `AGENTS.md`.
- Correctif 1.0.1 prepare pour ajouter `displayBanner` et `displayTop` comme hooks de repli front-office.
- Evolution 1.1.0 : remplacement du bandeau par une modal responsive sur la page d'accueil avec bouton `J'ai compris`.
- Passe de commentaires ajoutee pour expliquer le code en deux niveaux : intention generale et point de vigilance pour un dev junior.
- Correctif 1.1.1 : assets front charges plus fiablement pendant la periode active et fermeture memorisee avec sessionStorage.
- Evolution 1.2.0 : ajout de l'affichage de la periode de conges dans la modal.
- Ajustement post-1.3.0 : l'affichage front de la periode masque les heures et ajoute `inclus` apres la date de fin ; les heures restent conservees pour la logique d'affichage.
- Perspective 1.3.0 enregistree : publication d'un flux JSON par le module et pilotage pull des repondeurs alwaysdata pour diffusion vers des sites statiques Bootstrap Studio. Implementation non demarree, en attente de validation.
- Evolution 1.3.0 (partie 1 uniquement) : publication du flux `notice.json` + `.htaccess` dedie, regeneration sur sauvegarde/installation/ouverture de la page de configuration, suppression a la desinstallation, version passee en 1.3.0, archive excluant les fichiers generes. Les sites Bootstrap Studio et la tache planifiee alwaysdata restent a realiser.
- Correctif 1.3.1 : `getLocalPath()` passe en public pour respecter la signature de `ModuleCore` sur PrestaShop 9.2.1 ; contrainte PHP Composer ouverte à `>=8.1`. Sur la boutique Docker locale PS 9.2.1 / PHP 8.5.12, le module charge, reste actif, enregistre ses hooks et publie le flux ; version DB mise a niveau jusqu'a 1.3.1. Le rendu du formulaire BO n'a pas pu etre valide depuis le CLI (contexte admin absent).
- Correctif 1.3.2 : les langues transmises à `HelperForm` reçoivent `is_default` depuis `PS_LANG_DEFAULT`, pour supprimer le warning du template de formulaire sur la page de configuration.
- Correctif 1.3.3 : ajout de `displayFooterBefore` aux hooks du module et du rendu de modal ; ce hook est appelé par le thème GRAVOLINE installé sur le PS9 local. `displayFooter` reste actif pour les autres thèmes.
