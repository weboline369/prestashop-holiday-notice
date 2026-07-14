(function () {
  'use strict';

  function onReady(callback) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', callback);
      return;
    }

    callback();
  }

  onReady(function () {
    var modal = document.querySelector('[data-weboline-holiday-modal]');

    if (!modal) {
      return;
    }

    var closeButtons = modal.querySelectorAll('[data-weboline-holiday-close]');
    var primaryButton = modal.querySelector('.weboline-holiday-modal__button');

    function closeModal() {
      modal.setAttribute('hidden', 'hidden');
      document.body.classList.remove('weboline-holiday-modal-open');
    }

    document.body.classList.add('weboline-holiday-modal-open');

    closeButtons.forEach(function (button) {
      button.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !modal.hasAttribute('hidden')) {
        closeModal();
      }
    });

    if (primaryButton) {
      primaryButton.focus();
    }
  });
})();
