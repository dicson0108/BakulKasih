(() => {
  let toast = null;
  let dismissTimer = null;

  document.addEventListener('click', (event) => {
    const button = event.target instanceof Element
      ? event.target.closest('button[data-placeholder-action]')
      : null;

    if (!button) return;

    window.clearTimeout(dismissTimer);
    toast?.remove();

    toast = document.createElement('div');
    toast.className = 'placeholder-toast';

    const message = document.createElement('span');
    message.setAttribute('role', 'status');
    message.setAttribute('aria-live', 'polite');
    message.textContent = 'This feature is not available in this version.';

    const dismiss = document.createElement('button');
    dismiss.type = 'button';
    dismiss.className = 'placeholder-toast__dismiss';
    dismiss.setAttribute('aria-label', 'Dismiss notification');
    dismiss.textContent = '×';
    dismiss.addEventListener('click', () => {
      window.clearTimeout(dismissTimer);
      toast?.remove();
      toast = null;
    });

    toast.append(message, dismiss);
    document.body.append(toast);
    dismissTimer = window.setTimeout(() => {
      toast?.remove();
      toast = null;
    }, 3000);
  });
})();
