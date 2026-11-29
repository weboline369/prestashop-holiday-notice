# Weboline - Avis de conges

Module PrestaShop permettant d'afficher automatiquement une information de conges ou de fermeture temporaire sur la page d'accueil.

Le module est volontairement simple : il n'ajoute aucune table SQL, ne modifie aucun fichier du coeur, n'utilise aucun override et ne charge aucune dependance JavaScript.

## Telechargement

La version installable du module est disponible dans les releases GitHub du projet.

Telechargez l'archive :

```text
webolineholidaynotice-1.3.3.zip
```

Puis installez-la depuis le gestionnaire de modules PrestaShop.

## Flux public notice.json (1.3.0)

A chaque enregistrement de la configuration, le module publie un fichier statique :

```text
/modules/webolineholidaynotice/notice.json
```

Ce flux permet de diffuser l'avis de conges vers des sites externes sans exposer PrestaShop :

- contenu limite aux donnees deja publiques : activation, dates de debut et de fin, message assaini, couleurs, fuseau horaire de la boutique ;
- aucune logique d'heure dans le flux : chaque consommateur compare avec sa propre horloge ;
- le module n'effectue aucun appel externe : les consommateurs viennent chercher le flux (mode pull) ;
- un `.htaccess` dedie ajoute `Access-Control-Allow-Origin: *` et `Cache-Control: no-store` sur `notice.json` uniquement ;
- le fichier est regenere a l'installation et a l'ouverture de la page de configuration si absent ou desynchronise ;
- le flux est supprime a la desinstallation.

Consommateurs prevus :

- sites statiques Bootstrap Studio : un extrait JavaScript vanilla affiche la modal si la periode est active ;
- tache planifiee alwaysdata : lecture du flux puis pilotage de l'API alwaysdata pour activer ou desactiver les repondeurs automatiques des boites IMAP (`PATCH /v1/mailbox/{id}/`, champs `autoresponder_*`).

## Compatibilite

- PrestaShop 8.2.1 et PrestaShop 9.2.1
- PHP 8.1 ou supérieur, selon la version de PrestaShop
- Theme Classic de PrestaShop
- Thèmes appelant `displayFooterBefore` ou `displayFooter`, ainsi que `displayHeader` pour les assets

Le module vise PrestaShop 8.2.1 et 9.2.1. Sur PS 9.2.1, le chargement et la mise à niveau ont été vérifiés en local avec PHP 8.5.12 ; le parcours complet dans le back-office et le rendu front-office restent à valider.

La validation finale du formulaire et du rendu doit être réalisée dans le navigateur d'une boutique de test.

## Fonctionnalites

- Activation ou desactivation de l'affichage depuis le back-office.
- Date et heure de debut d'affichage.
- Date et heure de fin d'affichage.
- Message configurable avec HTML limite et assaini.
- Couleur de fond configurable au format `#RRGGBB`.
- Couleur de texte configurable au format `#RRGGBB`.
- Affichage uniquement pendant la periode configuree.
- Modal moderne et responsive sur la page d'accueil.
- Affichage de la periode de conges configuree.
- La periode affichee dans la modal masque les heures et indique que la date de fin est incluse.
- Bouton `J'ai compris` pour fermer la modal et poursuivre la vente en ligne.
- Chargement CSS et JavaScript local uniquement pendant la periode active.

## Prerequis

- Une boutique PrestaShop 8.2.1 ou 9.2.1 fonctionnelle.
- PHP 8.1 ou supérieur, selon la version de PrestaShop.
- Acces au gestionnaire de modules.

## Installation par ZIP

1. Telecharger l'archive `webolineholidaynotice-1.3.3.zip` depuis les releases GitHub, ou la generer avec `./build.sh`.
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

La modal est affichee uniquement si :

1. l'option d'activation est cochee ;
2. la date courante de la boutique est superieure ou egale a la date de debut ;
3. la date courante de la boutique est inferieure ou egale a la date de fin.

Si une date est absente, invalide, incomplete ou si la date de fin est anterieure a la date de debut, aucune modal n'est affichee.

Le module s'appuie sur le fuseau horaire configure dans PrestaShop et non directement sur le fuseau horaire serveur.

## Emplacement de l'affichage

La modal est rendue sur la page d'accueil via `displayFooterBefore` et `displayFooter`. Les assets sont charges via `displayHeader` avec les methodes officielles du controleur front-office.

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

- Verifier que la modal est absente lorsque le module est desactive.
- Verifier que la modal est absente avant la date de debut.
- Verifier que la modal est presente entre les deux dates.
- Verifier que la periode de conges affichee correspond aux dates configurees.
- Verifier que la modal est presente exactement a la date de debut.
- Verifier que la modal est presente exactement a la date de fin.
- Verifier que la modal est absente apres la date de fin.
- Verifier que la modal est visible sur la page d'accueil.
- Verifier que la modal est absente sur une page produit.
- Verifier que la modal est absente sur le panier.
- Verifier que le bouton `J'ai compris` ferme la modal.
- Verifier que le clic sur le fond sombre ferme la modal.
- Verifier que la touche `Escape` ferme la modal.
- Verifier que la modal reste fermee pendant la session apres fermeture.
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
webolineholidaynotice-1.3.1.zip
```

Le dossier `vendor/`, les fichiers de developpement, ainsi que `notice.json` et `.htaccess` generes a l'execution ne sont pas inclus dans l'archive du module.

## Cache

L'affichage depend de l'heure courante. Le module n'utilise pas de cache Smarty persistant pour son template.

Le cache global de PrestaShop ou un cache de reverse proxy peut necessiter une purge apres une modification immediate des parametres.

## Desinstallation

La desinstallation supprime les cles de configuration creees par le module. Elle ne supprime ni table SQL ni fichier du coeur, car le module n'en cree pas.

## Limitations de la version 1.3.3

- Pas de cookie.
- Pas de compte a rebours.
- Pas de repetition annuelle.
- Pas de ciblage par groupe client, categorie ou page.
- Pas de multiboutique avancee.
- Pas de page Symfony personnalisee.
- Pas de controleur front-office.
- Le flux `notice.json` est un fichier statique : il n'est regenere qu'a l'enregistrement de la configuration, a l'installation ou a l'ouverture de la page de configuration.

## Licence

MIT. Voir le fichier `LICENSE`.

## Contribution

Les contributions sont bienvenues. Voir `CONTRIBUTING.md`.

Pour signaler une vulnerabilite, voir `SECURITY.md`.
