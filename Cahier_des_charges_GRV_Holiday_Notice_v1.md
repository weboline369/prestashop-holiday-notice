# Cahier des charges technique

## Module PrestaShop 8.2.1 -- GRV Holiday Notice

**Version :** 1.0 **Projet :** prestashop-holiday-notice

# 1. Objectif

Développer un module PrestaShop 8.2.1 permettant d'afficher
automatiquement un bandeau d'information pendant une période de congés
configurée dans le back-office.

Le module doit être simple, autonome, sans override et compatible avec
les futures mises à jour mineures de PrestaShop 8.

# 2. Compatibilité

-   PrestaShop 8.2.1
-   PHP 8.1 et 8.2
-   Thème Classic
-   Hooks officiels uniquement

# 3. Fonctionnalités

Le module doit permettre :

-   Activation / désactivation.
-   Date et heure de début.
-   Date et heure de fin.
-   Message HTML limité.
-   Couleur de fond.
-   Couleur du texte.

Le bandeau n'est affiché que pendant la période configurée.

# 4. Hors périmètre

Ne pas développer :

-   popup,
-   cookie,
-   fermeture du bandeau,
-   compte à rebours,
-   répétition annuelle,
-   multiboutique avancée,
-   ciblage par page,
-   ciblage par groupe,
-   statistiques.

# 5. Architecture

Nom du dépôt :

    prestashop-holiday-notice

Nom du module :

    grvholidaynotice

Structure :

-   README.md
-   CHANGELOG.md
-   LICENSE
-   build.sh
-   composer.json
-   phpstan.neon
-   grvholidaynotice/

# 6. Hooks

Enregistrer :

-   displayNavFullWidth
-   displayHeader

displayHeader sert uniquement au chargement du CSS.

# 7. Configuration

Utiliser exclusivement Configuration.

Clés :

-   GRV_HOLIDAY_ENABLED
-   GRV_HOLIDAY_START_AT
-   GRV_HOLIDAY_END_AT
-   GRV_HOLIDAY_MESSAGE
-   GRV_HOLIDAY_BACKGROUND_COLOR
-   GRV_HOLIDAY_TEXT_COLOR

Aucune table SQL.

# 8. Back-office

Créer un HelperForm contenant :

-   interrupteur Oui / Non,
-   date début,
-   date fin,
-   message,
-   couleur fond,
-   couleur texte.

Validation :

-   couleurs au format #RRGGBB,
-   date fin \>= date début,
-   HTML nettoyé.

# 9. Front-office

Le bandeau doit :

-   être responsive,
-   occuper toute la largeur,
-   être accessible,
-   ne pas être en position fixe,
-   fonctionner sans JavaScript.

# 10. Sécurité

-   Validation stricte des entrées.
-   Protection CSRF native.
-   Aucun appel externe.
-   Aucun script distant.
-   Nettoyage du HTML avant affichage.

# 11. Cycle de vie

Installation :

-   parent::install()
-   enregistrement des hooks
-   création des valeurs par défaut

Désinstallation :

-   suppression des clés
-   parent::uninstall()

# 12. Gestion du cache

Ne pas utiliser de cache Smarty persistant.

Documenter la nécessité éventuelle de vider le cache PrestaShop après
modification immédiate.

# 13. Build

Le script build.sh doit produire :

grvholidaynotice-1.0.0.zip

Le dossier racine de l'archive doit être :

grvholidaynotice/

# 14. Git

Premier commit :

feat: initial holiday notice module for PrestaShop 8.2.1

Créer un dépôt GitHub privé si gh est disponible.

# 15. Tests

Contrôler :

-   installation,
-   désinstallation,
-   validation des formulaires,
-   affichage avant période,
-   affichage pendant période,
-   affichage après période,
-   desktop,
-   mobile,
-   absence d'override,
-   archive ZIP installable.

# 16. Livrables

-   dépôt Git,
-   dépôt GitHub,
-   archive ZIP installable,
-   README,
-   CHANGELOG,
-   documentation,
-   rapport final.

# 17. Critères d'acceptation

Le projet est accepté si :

1.  le module s'installe sans erreur ;
2.  aucune modification du cœur de PrestaShop n'est nécessaire ;
3.  le bandeau apparaît uniquement pendant la période configurée ;
4.  la configuration est conservée entre deux redémarrages ;
5.  la désinstallation supprime les paramètres ;
6.  l'archive ZIP est directement installable.

# 18. Évolutions prévues

Version 1.1 :

-   bouton de fermeture,
-   cookie,
-   aperçu du bandeau.

Version 1.2 :

-   multilingue complet,
-   choix du hook,
-   icône.

Version 2.0 :

-   plusieurs périodes de fermeture,
-   planification annuelle,
-   bannières multiples.
