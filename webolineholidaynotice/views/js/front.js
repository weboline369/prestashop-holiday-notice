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

    // Niveau 1 : le hook injecte le HTML dans le footer, mais la modal doit vivre au niveau body.
    // Niveau 2 : cela evite qu'un style du footer ou d'un conteneur parent perturbe le positionnement fixed.
    if (modal.parentNode !== document.body) {
      document.body.appendChild(modal);
    }

    var closeButtons = modal.querySelectorAll('[data-weboline-holiday-close]');
    var primaryButton = modal.querySelector('.weboline-holiday-modal__button');
    var sessionKey = modal.getAttribute('data-weboline-holiday-session-key');

    function hasSessionApproval() {
      // Niveau 1 : sessionStorage memorise la fermeture pour l'onglet/session en cours.
      // Niveau 2 : try/catch evite une erreur si le navigateur bloque le stockage.
      try {
        return sessionKey && window.sessionStorage.getItem(sessionKey) === '1';
      } catch (error) {
        return false;
      }
    }

    function rememberSessionApproval() {
      // Niveau 1 : apres fermeture, la modal ne revient plus pendant la session.
      // Niveau 2 : la navigation reste possible meme si sessionStorage est indisponible.
      try {
        if (sessionKey) {
          window.sessionStorage.setItem(sessionKey, '1');
        }
      } catch (error) {
      }
    }

    function closeModal() {
      // Niveau 1 : hidden retire visuellement la modal sans supprimer le noeud.
      // Niveau 2 : la classe body est retiree pour rendre le scroll de la page.
      rememberSessionApproval();
      modal.setAttribute('hidden', 'hidden');
      document.body.classList.remove('weboline-holiday-modal-open');
    }

    if (hasSessionApproval()) {
      modal.setAttribute('hidden', 'hidden');
      return;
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
