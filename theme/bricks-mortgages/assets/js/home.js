(() => {
  const motion = window.matchMedia('(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)');
  if (!('IntersectionObserver' in window) || !motion.matches) return;

  const sections = document.querySelectorAll('.bm-about-copy, .bm-step, .bm-guide-copy');
  const observer = new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;

      observer.unobserve(entry.target);
      if (!entry.target.contains(document.activeElement)) {
        entry.target.classList.add('bm-entered');
      }
    }
  }, { threshold: 0.18 });

  sections.forEach(section => {
    if (section.getBoundingClientRect().top >= window.innerHeight) {
      observer.observe(section);
    }
  });

  motion.addEventListener('change', () => {
    if (!motion.matches) observer.disconnect();
  });
})();
