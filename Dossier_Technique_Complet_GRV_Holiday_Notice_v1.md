# DOSSIER TECHNIQUE COMPLET
## Module PrestaShop 8.2.1 – GRV Holiday Notice

Version : 1.0
Auteur : GRAVOLINE

## Objectif
Développer un module PrestaShop 8.2.1 affichant automatiquement un bandeau de congés selon une période définie.

## Compatibilité
- PrestaShop 8.2.1
- PHP 8.1 et 8.2
- Thème Classic

## Fonctionnalités
- Activation / désactivation
- Date de début
- Date de fin
- Message personnalisable
- Couleur de fond
- Couleur du texte

## Architecture
Dépôt : prestashop-holiday-notice
Module : grvholidaynotice

### Hooks
- displayNavFullWidth
- displayHeader

### Configuration
- GRV_HOLIDAY_ENABLED
- GRV_HOLIDAY_START_AT
- GRV_HOLIDAY_END_AT
- GRV_HOLIDAY_MESSAGE
- GRV_HOLIDAY_BACKGROUND_COLOR
- GRV_HOLIDAY_TEXT_COLOR

## Sécurité
- Aucun override
- Aucun appel externe
- Validation stricte des données
- Nettoyage du HTML

## Back-office
HelperForm avec :
- Activation
- Date début
- Date fin
- Message
- Couleur fond
- Couleur texte

## Front-office
- Responsive
- Accessible
- Sans JavaScript
- Pleine largeur

## Tests
- Installation
- Désinstallation
- Validation
- Affichage avant période
- Affichage pendant période
- Affichage après période
- Mobile
- Desktop

## Build
Production :
grvholidaynotice-1.0.0.zip

## Git
Premier commit :
feat: initial holiday notice module for PrestaShop 8.2.1

## Roadmap
### 1.1
- Cookie
- Fermeture manuelle

### 1.2
- Multilingue avancé

### 2.0
- Périodes multiples

Fin du dossier.
