# Politique de securite

## Versions supportees

La branche principale supporte la derniere version publiee du module.

| Version | Support |
| ------- | ------- |
| 1.2.x   | Oui     |
| < 1.2   | Non     |

## Signaler une vulnerabilite

Merci de ne pas ouvrir d'issue publique pour une faille de securite.

Signalez le probleme via le canal de contact du mainteneur du depot GitHub, en indiquant :

- la version du module concernee ;
- la version de PrestaShop ;
- les etapes de reproduction ;
- l'impact estime ;
- une proposition de correction si disponible.

Le projet n'execute pas d'appel externe, ne charge pas de script distant et ne cree pas de table SQL. Les zones sensibles principales sont donc :

- l'assainissement du message HTML configure en back-office ;
- la validation des couleurs ;
- la validation des dates ;
- le rendu Smarty avec HTML autorise.

