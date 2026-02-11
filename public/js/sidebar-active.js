(function () {
  function normalize(path) {
    return (path || '').replace(/\/+$/, '').toLowerCase();
  }

  function applyActive() {
    try {
      const navLinks = document.querySelectorAll('.sidebar-menu .nav-link');
      if (!navLinks.length) return;

      const currentPath = normalize(window.location.pathname);

      navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:')) return;

        let linkPath = href;
        try {
          linkPath = new URL(href, window.location.origin).pathname;
        } catch (e) {
          // fallback: use href as-is
        }
        linkPath = normalize(linkPath);

        // Matching rules: exact, current starts with link, link starts with current,
        // or last path segment matches (for index pages)
        const isExact = currentPath === linkPath;
        const isParent = linkPath !== '/' && currentPath.startsWith(linkPath + '/');
        const isChildLike = currentPath !== '' && linkPath.startsWith(currentPath + '/');

        const curSegments = currentPath.split('/').filter(Boolean);
        const linkSegments = linkPath.split('/').filter(Boolean);
        const lastMatch = curSegments.length && linkSegments.length && curSegments[0] === linkSegments[0];

        const li = link.closest('.nav-item');
        if (isExact || isParent || isChildLike || lastMatch) {
          link.classList.add('active');
          if (li) {
            li.classList.add('menu-open');
            li.classList.add('active');
          }
        } else {
          link.classList.remove('active');
          if (li) {
            li.classList.remove('menu-open');
            li.classList.remove('active');
          }
        }
      });
    } catch (err) {
      console.warn('sidebar-active error:', err);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      applyActive();
      setTimeout(applyActive, 300);
    });
  } else {
    applyActive();
    setTimeout(applyActive, 300);
  }
})();
