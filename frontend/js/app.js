// Ask before cancelling or deleting
document.querySelectorAll('[data-confirm]').forEach(b =>
  b.addEventListener('click', ev => { if (!confirm(b.dataset.confirm)) ev.preventDefault(); }));

document.querySelectorAll('[data-password-toggle]').forEach(toggle =>
  toggle.addEventListener('click', () => {
    const input = toggle.closest('.password-field').querySelector('input');
    const visible = input.type === 'password';
    input.type = visible ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', String(visible));
    toggle.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
    toggle.title = visible ? 'Hide password' : 'Show password';
  }));

const revealItems = document.querySelectorAll(
  'main > .grid, main > .card, main > .scroll, main > .section-heading, main > form, .service-card'
);

if ('IntersectionObserver' in window) {
  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.12 });

  revealItems.forEach(item => {
    item.classList.add('reveal-pending');
    revealObserver.observe(item);
  });
}
