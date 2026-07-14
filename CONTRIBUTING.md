# Contribuer

Merci de votre interet pour `prestashop-holiday-notice`.

Ce projet fournit un module PrestaShop volontairement simple, sans override, sans table SQL et sans dependance externe d'execution.

## Environnement recommande

- PrestaShop 8.2.1 pour la validation fonctionnelle.
- PHP 8.1 ou PHP 8.2 pour la compatibilite cible.
- Composer pour les outils de developpement.

## Regles de contribution

- Garder le module compatible avec PrestaShop 8.2.1.
- Ne pas modifier le coeur de PrestaShop.
- Ne pas ajouter d'override.
- Ne pas ajouter de table SQL sans justification forte.
- Ne pas ajouter de script distant, de telemetrie ou d'appel externe.
- Ne pas ajouter `vendor/` ni d'archive ZIP au depot.
- Mettre a jour le README et le CHANGELOG quand le comportement utilisateur change.

## Controles avant Pull Request

Depuis la racine du depot :

```sh
php -l webolineholidaynotice/webolineholidaynotice.php
find webolineholidaynotice -name '*.php' -exec php -l {} \;
composer validate --strict
./build.sh
unzip -l webolineholidaynotice-1.2.0.zip
git status
```

Si vous disposez d'une boutique de test PrestaShop 8.2.1, validez aussi :

- installation du ZIP depuis le gestionnaire de modules ;
- configuration back-office ;
- affichage de la modal sur la page d'accueil ;
- absence de modal hors page d'accueil ;
- fermeture par bouton, fond sombre et touche Escape ;
- fermeture conservee pendant la session ;
- desinstallation propre.

## Style de code

- PHP compatible 8.1.
- Methodes courtes et explicites.
- Configuration centralisee via constantes.
- Commentaires utiles uniquement lorsque le comportement PrestaShop ou la securite le justifie.

