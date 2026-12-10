// Core forms work without JavaScript; this handles optional UI feedback and mobile navigation.
(() => {
  const announcement = 'This feature is not available in this version.';
  const status = document.getElementById('placeholder-status');
  let toast = null;
  let dismissTimer = null;
  let announcementTimer = null;
  let triggerButton = null;

  const removeToast = () => {
    window.clearTimeout(dismissTimer);
    if (!toast) return;

    const hadDismissFocus = document.activeElement === toast.querySelector('.placeholder-toast__dismiss');
    toast.remove();
    toast = null;

    if (hadDismissFocus && triggerButton?.isConnected) triggerButton.focus();
    triggerButton = null;
  };

  document.addEventListener('click', (event) => {
    const button = event.target instanceof Element
      ? event.target.closest('button[data-placeholder-action]')
      : null;

    if (!button) return;

    removeToast();
    triggerButton = button;

    toast = document.createElement('div');
    toast.className = 'placeholder-toast';

    const message = document.createElement('span');
    message.textContent = announcement;

    const dismiss = document.createElement('button');
    dismiss.type = 'button';
    dismiss.className = 'placeholder-toast__dismiss';
    dismiss.setAttribute('aria-label', 'Dismiss notification');
    dismiss.textContent = 'x';
    dismiss.addEventListener('click', removeToast);

    toast.append(message, dismiss);
    document.body.append(toast);
    // Move focus to the dismiss button only on keyboard activation (detail === 0).
    if (event.detail === 0) dismiss.focus();

    // Clear and re-populate the live region after a short delay so repeated clicks re-announce.
    window.clearTimeout(announcementTimer);
    status.textContent = '';
    announcementTimer = window.setTimeout(() => {
      status.textContent = announcement;
    }, 50);
    dismissTimer = window.setTimeout(removeToast, 3000);
  });
  const navToggle = document.querySelector('.nav-toggle');
  const navClose = document.querySelector('.nav-close');
  const siteNav = document.getElementById('site-nav');

  if (navToggle && siteNav) {
    const closeNav = () => {
      siteNav.classList.remove('is-open');
      document.body.classList.remove('nav-open');
      navToggle.setAttribute('aria-expanded', 'false');
    };

    navToggle.addEventListener('click', () => {
      const isOpen = siteNav.classList.toggle('is-open');
      document.body.classList.toggle('nav-open', isOpen);
      navToggle.setAttribute('aria-expanded', String(isOpen));
      if (isOpen && navClose) navClose.focus();
    });

    if (navClose) {
      navClose.addEventListener('click', () => {
        closeNav();
        navToggle.focus();
      });
    }

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && siteNav.classList.contains('is-open')) {
        closeNav();
        navToggle.focus();
      }
    });
  }
})();
