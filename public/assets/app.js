document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.getElementById('menuToggle');
  const closeBtn = document.getElementById('drawerClose');
  const drawer = document.getElementById('sidebarDrawer');
  const backdrop = document.getElementById('drawerBackdrop');

  function openDrawer() {
    if (!drawer) return;
    drawer.classList.add('active');
    backdrop.classList.add('active');
  }

  function closeDrawer() {
    if (!drawer) return;
    drawer.classList.remove('active');
    backdrop.classList.remove('active');
  }

  if (toggleBtn) toggleBtn.addEventListener('click', openDrawer);
  if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
  if (backdrop) backdrop.addEventListener('click', closeDrawer);

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeDrawer();
  });

  const currentPath = window.location.pathname.split('/').pop() + window.location.search;
  document.querySelectorAll('.drawer-nav a').forEach((link) => {
    const href = link.getAttribute('href');
    if (href === currentPath || (currentPath === '' && href === 'index.php')) {
      link.classList.add('active');
    }
  });

  const cards = document.querySelectorAll('.menu-card');
  cards.forEach((card, index) => {
    setTimeout(() => {
      card.classList.add('visible');
    }, 70 * index);
  });

  const quickSearch = document.getElementById('quickSearch');
  if (quickSearch) {
    quickSearch.addEventListener('input', (e) => {
      const keyword = e.target.value.toLowerCase().trim();
      cards.forEach((card) => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(keyword) ? 'flex' : 'none';
      });
    });
  }
});