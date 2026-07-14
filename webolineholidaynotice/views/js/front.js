(function () {
  'use strict';

  // Niveau 1 : on attend que le DOM soit pret avant de chercher la modal.
  // Niveau 2 : cela evite une erreur si le script est charge avant la fin du HTML.
  function onReady(callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback);
      return;
    }

    callback();
  }

  onReady(function () {
    // Niveau 1 : la modal n'existe que sur la page d'accueil pendant la periode active.
    // Niveau 2 : si le module ne rend rien, le JS s'arrete sans effet secondaire.
    var modal = document.querySelector('[data-weboline-holiday-modal]');

    if (!modal) {
      return;
    }

    var closeButtons = modal.querySelectorAll('[data-weboline-holiday-close]');
    var primaryButton = modal.querySelector('.weboline-holiday-modal__button');

    function closeModal() {
      // Niveau 1 : hidden retire visuellement la modal sans supprimer le noeud.
      // Niveau 2 : la classe body est retiree pour rendre le scroll de la page.
      modal.setAttribute('hidden', 'hidden');
      document.body.classList.remove('weboline-holiday-modal-open');
    }

    // Niveau 1 : tant que la modal est ouverte, on bloque le scroll de fond.
    // Niveau 2 : cela evite une navigation confuse sur mobile.
    document.body.classList.add('weboline-holiday-modal-open');

    closeButtons.forEach(function (button) {
      button.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (event) {
      // Niveau 1 : Escape est un comportement standard pour fermer une modale.
      // Niveau 2 : le test hidden evite de rejouer la fermeture apres coup.
      if (event.key === 'Escape' && !modal.hasAttribute('hidden')) {
        closeModal();
      }
    });

    if (primaryButton) {
      // Niveau 1 : le focus arrive directement sur l'action principale.
      // Niveau 2 : c'est plus simple pour les utilisateurs clavier et lecteurs d'ecran.
      primaryButton.focus();
    }
  });
})();
