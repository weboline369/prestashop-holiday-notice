# Contexte de reprise

Ce fichier sert de point de reprise pour les futurs developpements du module `webolineholidaynotice`.

## Etat actuel

- Depot local : `/Volumes/DEV-SSD/GitHub/prestashop-holiday-notice`
- Branche principale : `main`
- Module installable : `webolineholidaynotice`
- Version actuelle : `1.2.0`
- Archive actuelle : `webolineholidaynotice-1.2.0.zip`
- Commit initial : `90e339e feat: initial holiday notice module for PrestaShop 8.2.1`
- Depot GitHub : non cree lors de l'initialisation, car `gh` n'etait pas disponible localement.

## Objectif du module

Afficher automatiquement une modal d'information pendant une periode de conges ou de fermeture temporaire sur la page d'accueil d'une boutique PrestaShop 8.2.1.

Le module doit rester simple :

- pas d'override ;
- pas de table SQL ;
- pas de controleur front-office ;
- pas de dependance JavaScript externe ;
- pas de framework CSS ;
- stockage uniquement via `Configuration`.

## Compatibilite visee

- PrestaShop 8.2.1
- PHP 8.1 et PHP 8.2
- Theme Classic
- Themes compatibles avec les hooks standards PrestaShop 8

L'environnement de creation local utilisait PHP 8.4.14 pour les controles syntaxiques. La validation finale doit etre faite sur une boutique de test PrestaShop 8.2.1 avec PHP 8.1 ou PHP 8.2.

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
        └── templates/hook/holiday-notice.tpl
```

## Fonctionnement actuel

- `displayFooter` rend la modal lorsque les conditions sont remplies et que la page courante est l'accueil.
- `displayHeader` charge `views/css/front.css` et `views/js/front.js` pendant la periode active, afin d'eviter un rendu non stylise si la detection d'accueil est trop tardive dans certains themes.
- La modal affiche la periode configuree sous forme `Du JJ/MM/AAAA HH:MM au JJ/MM/AAAA HH:MM`.
- `displayNavFullWidth`, `displayBanner` et `displayTop` restent enregistres pour compatibilite historique mais ne rendent plus de contenu en 1.1.0.
- `shouldDisplayNotice()` centralise la logique d'affichage.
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
unzip -l webolineholidaynotice-1.2.0.zip
git status
```

Dans cet environnement Codex, les commandes shell doivent etre prefixees par `rtk` selon les consignes locales, par exemple :

```sh
rtk git status
rtk ./build.sh
```

Pour les commandes complexes non supportees par `rtk`, utiliser :

```sh
rtk proxy <commande>
```

## Verifications deja executees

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
