# Weboline - Avis de conges

Module PrestaShop permettant d'afficher automatiquement un bandeau d'information pendant une periode de conges ou de fermeture temporaire.

Le module est volontairement simple : il n'ajoute aucune table SQL, ne modifie aucun fichier du coeur, n'utilise aucun override et ne charge aucune dependance JavaScript.

## Compatibilite

- PrestaShop 8.2.1
- PHP 8.1 et PHP 8.2
- Theme Classic de PrestaShop
- Themes compatibles avec les hooks standards `displayNavFullWidth` et `displayHeader`

Le module est concu pour PrestaShop 8.2.1.

le code a fait l’objet de contrôles statiques, mais que la validation finale doit être réalisée sur une boutique de test PrestaShop 8.2.1.

## Fonctionnalites

- Activation ou desactivation du bandeau depuis le back-office.
- Date et heure de debut d'affichage.
- Date et heure de fin d'affichage.
- Message configurable avec HTML limite et assaini.
- Couleur de fond configurable au format `#RRGGBB`.
- Couleur de texte configurable au format `#RRGGBB`.
- Affichage uniquement pendant la periode configuree.
- Chargement CSS uniquement lorsque le bandeau doit etre affiche.

## Prerequis

- Une boutique PrestaShop 8.2.1 fonctionnelle.
- PHP 8.1 ou PHP 8.2 cote boutique.
- Acces au gestionnaire de modules.

## Installation par ZIP

1. Generer ou recuperer l'archive `webolineholidaynotice-1.0.1.zip`.
2. Aller dans `Modules > Gestionnaire de modules`.
3. Cliquer sur `Installer un module`.
4. Envoyer l'archive ZIP.
5. Installer le module.

L'archive doit contenir directement le dossier `webolineholidaynotice` a sa racine.

## Installation manuelle

1. Copier le dossier `webolineholidaynotice` dans le repertoire `modules/` de PrestaShop.
2. Aller dans `Modules > Gestionnaire de modules`.
3. Rechercher `Weboline - Avis de conges`.
4. Installer le module.

## Configuration

La page de configuration est accessible via le bouton `Configurer` du gestionnaire de modules.

Champs disponibles :

- activation du bandeau ;
- date et heure de debut ;
- date et heure de fin ;
- message ;
- couleur de fond ;
- couleur du texte.

Les dates sont interpretees dans le fuseau horaire configure pour la boutique.

Les couleurs doivent respecter strictement le format hexadecimal `#RRGGBB`.

## Logique d'affichage des dates

Le bandeau est affiche uniquement si :

1. l'option d'activation est cochee ;
2. la date courante de la boutique est superieure ou egale a la date de debut ;
3. la date courante de la boutique est inferieure ou egale a la date de fin.

Si une date est absente, invalide, incomplete ou si la date de fin est anterieure a la date de debut, aucun bandeau n'est affiche.

Le module s'appuie sur le fuseau horaire configure dans PrestaShop et non directement sur le fuseau horaire serveur.

## Emplacement du bandeau

Le bandeau est rendu via le hook `displayNavFullWidth`. La feuille de style est chargee via `displayHeader` avec l'enregistrement officiel des assets du controleur front-office.

En dehors de la periode configuree, le module ne genere aucun balisage visible.

## Procedure de test

### Installation

- Verifier que l'installation reussit.
- Verifier la presence du bouton `Configurer`.
- Verifier que le module est desactive par defaut.
- Verifier l'absence de bandeau apres installation.

### Configuration

- Enregistrer des valeurs valides.
- Verifier le refus d'une date invalide.
- Verifier le refus d'une couleur invalide.
- Verifier le refus d'une date de fin anterieure a la date de debut.
- Verifier que les anciennes valeurs sont conservees lorsqu'une soumission est invalide.

### Affichage

- Verifier que le bandeau est absent lorsque le module est desactive.
- Verifier que le bandeau est absent avant la date de debut.
- Verifier que le bandeau est present entre les deux dates.
- Verifier que le bandeau est present exactement a la date de debut.
- Verifier que le bandeau est present exactement a la date de fin.
- Verifier que le bandeau est absent apres la date de fin.
- Verifier que le bandeau est visible sur la page d'accueil.
- Verifier que le bandeau est visible sur une page produit.
- Verifier que le bandeau est visible sur le panier.
- Verifier l'affichage sur mobile.
- Verifier l'affichage correct d'un message avec accents.
- Verifier que le HTML autorise est affiche.
- Verifier qu'un script injecte dans le message est supprime ou neutralise.

### Desinstallation

- Verifier la suppression complete des cles de configuration.
- Verifier qu'aucun fichier du coeur n'a ete modifie.
- Verifier qu'aucune table SQL ne reste.

## Creation de l'archive

Depuis la racine du depot :

```sh
./build.sh
```

Le script produit :

```text
webolineholidaynotice-1.0.1.zip
```

Le dossier `vendor/` et les fichiers de developpement ne sont pas inclus dans l'archive du module.

## Cache

Le bandeau depend de l'heure courante. Le module n'utilise pas de cache Smarty persistant pour son template.

Le cache global de PrestaShop ou un cache de reverse proxy peut necessiter une purge apres une modification immediate des parametres.

## Desinstallation

La desinstallation supprime les cles de configuration creees par le module. Elle ne supprime ni table SQL ni fichier du coeur, car le module n'en cree pas.

## Limitations de la version 1.0.1

- Pas de bouton de fermeture.
- Pas de cookie.
- Pas de compte a rebours.
- Pas de repetition annuelle.
- Pas de ciblage par groupe client, categorie ou page.
- Pas de multiboutique avancee.
- Pas de page Symfony personnalisee.
- Pas de controleur front-office.

## Licence

MIT. Voir le fichier `LICENSE`.
