/* Reveal each profile element once, without hiding content before JS loads. */
(() => {
  const section = document.querySelector('.doctor-overview');
  if (!section || !('IntersectionObserver' in window)) return;
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  if (motion.matches) return;

  const items = section.querySelectorAll('.doctor-overview__collage, .doctor-overview__content > h2, .doctor-overview__detail');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      if (!motion.matches) entry.target.classList.add('is-revealed');
      observer.unobserve(entry.target);
    });
  }, { threshold: 0.12 });
  items.forEach(item => observer.observe(item));

  const decorationObserver = new IntersectionObserver(entries => {
    if (!entries.some(entry => entry.isIntersecting)) return;
    if (!motion.matches) section.classList.add('has-entered');
    decorationObserver.disconnect();
  }, { threshold: 0.1 });
  decorationObserver.observe(section);
})();
