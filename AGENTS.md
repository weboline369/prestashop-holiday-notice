# Consignes pour les agents

## Portee

Ces consignes s'appliquent a tout le depot `prestashop-holiday-notice`.

Lire aussi le fichier de reprise :

- `DEVELOPMENT_CONTEXT.md`

## Contexte projet

Le depot contient un module PrestaShop 8.2.1 nomme `webolineholidaynotice`.

Le dossier installable du module est exclusivement :

```text
webolineholidaynotice/
```

L'archive de livraison doit contenir ce dossier directement a sa racine.

## Regles de developpement

- Ne pas modifier le coeur de PrestaShop.
- Ne pas ajouter d'override.
- Ne pas ajouter de table SQL pour ce module.
- Ne pas ajouter de dependance JavaScript.
- Ne pas ajouter de framework CSS.
- Ne pas ajouter d'appel externe, de script distant ou de telemetrie.
- Stocker la configuration avec `Configuration`.
- Garder la logique d'affichage temporel centralisee dans `shouldDisplayNotice()`.
- Respecter PHP 8.1 et PHP 8.2.
- Ne pas annoncer de validation sur boutique PrestaShop sans l'avoir reellement executee.

## Commandes de controle

Executer au minimum apres modification fonctionnelle :

```sh
php -l webolineholidaynotice/webolineholidaynotice.php
find webolineholidaynotice -name '*.php' -exec php -l {} \;
composer validate --strict
./build.sh
unzip -l webolineholidaynotice-1.1.1.zip
git status
```

Dans l'environnement Codex local, prefixer les commandes avec `rtk`.

## Build

Le script officiel est :

```sh
./build.sh
```

Il doit produire :

```text
webolineholidaynotice-1.1.1.zip
```

Ne pas inclure dans l'archive :

- `.git/`
- `vendor/`
- `build/`
- fichiers IDE
- fichiers racine de developpement comme `README.md`, `composer.json`, `phpstan.neon`

## Documentation

Mettre a jour `DEVELOPMENT_CONTEXT.md` a chaque evolution significative :

- changement de version ;
- changement de comportement ;
- nouveau hook ;
- nouvelle limite connue ;
- nouvelle commande de controle ;
- resultat important de test sur boutique.

Mettre a jour `README.md` a chaque evolution significative.s
