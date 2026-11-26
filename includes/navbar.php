<?php

$page_type = $page_context['type'] ?? 'home';
$home_path = localized_path('index.php');

if ($page_type === 'team') {
    $nav_items = [
        ['href' => '#services', 'label' => trans('nav.services')],
        ['href' => appointments_url(), 'label' => trans('nav.book'), 'external' => true],
    ];
} elseif ($page_type === 'privacy') {
    $nav_items = [
        ['href' => $home_path . '#team', 'label' => trans('nav.team')],
        ['href' => $home_path . '#Social', 'label' => trans('nav.info')],
        ['href' => '#', 'label' => trans('nav.top')],
    ];
} elseif ($page_type === 'error') {
  $nav_items = [
    ['href' => $home_path . '#team', 'label' => trans('nav.team')],
    ['href' => $home_path . '#Social', 'label' => trans('nav.info')],
    ['href' => appointments_url(), 'label' => trans('nav.book'), 'external' => true],
  ];
} else {
    $nav_items = [
        ['href' => '#team', 'label' => trans('nav.team')],
        ['href' => '#Social', 'label' => trans('nav.info')],
        ['href' => appointments_url(), 'label' => trans('nav.book'), 'external' => true],
    ];
}
?>
<nav class="navbar navbar-expand-lg fixed-top" id="navbar-set" data-bs-theme="light">
  <div class="container-fluid bebas-neue">
    <a class="navbar-brand" href="<?= htmlspecialchars($home_path) ?>">
      <span class="logo-wrapper">
        <img src="<?= htmlspecialchars(asset_url('assets/img/logoBlack.png')) ?>" alt="Visualz" class="logo">
        <img src="<?= htmlspecialchars(asset_url('assets/img/logoWhite.png')) ?>" alt="Visualz hover" class="logo-hover">
      </span>
    </a>
  
    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="<?= htmlspecialchars(trans('nav.menu')) ?>">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarScroll">
      
      <ul class="navbar-nav ms-auto my-lg-0">
<?php foreach ($nav_items as $item): ?>
        <li class="nav-item my-auto">
          <a class="nav-link ms-3" href="<?= htmlspecialchars($item['href']) ?>">
            <?= htmlspecialchars($item['label']) ?><?php if (!empty($item['external'])): ?> <i class="fa-solid fa-arrow-up-right-from-square fs-4"></i><?php endif; ?>
          </a>
        </li>
<?php endforeach; ?>
      </ul>
    </div>
  </div>
</nav>
<div id="navbar-spacer" aria-hidden="true"></div>


<script>
  function syncNavbarSpacerHeight() {
    const navbar = document.getElementById('navbar-set');
    const spacer = document.getElementById('navbar-spacer');

    if (!navbar || !spacer) {
      return;
    }

    spacer.style.height = navbar.offsetHeight + 'px';
    document.documentElement.style.setProperty('--navbar-height', navbar.offsetHeight + 'px');
  }

  const navbarCollapse = document.getElementById('navbarScroll');

  function scrollToHash(destination) {
    const target = document.getElementById(destination.hash.slice(1));

    if (!target) {
      return;
    }

    syncNavbarSpacerHeight();
    const navbar = document.getElementById('navbar-set');
    const targetTop = target.getBoundingClientRect().top + window.scrollY - (navbar ? navbar.offsetHeight : 0);

    window.history.pushState(null, '', destination.hash);
    window.scrollTo({
      top: targetTop,
      behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
    });
  }

  document.querySelectorAll('.navbar-nav .nav-link').forEach(function(navLink) {
    navLink.addEventListener('click', function (event) {
      const destination = new URL(navLink.href, window.location.href);
      const isCurrentHash = destination.origin === window.location.origin
        && destination.pathname === window.location.pathname
        && destination.search === window.location.search
        && destination.hash;

      if (!isCurrentHash) {
        setTimeout(syncNavbarSpacerHeight, 200);
        return;
      }

      event.preventDefault();

      const navbarToggler = document.querySelector('.navbar-toggler');
      const menuIsOpen = navbarToggler
        && navbarCollapse
        && window.getComputedStyle(navbarToggler).display !== 'none'
        && (navbarCollapse.classList.contains('show') || navbarCollapse.classList.contains('collapsing'));

      if (menuIsOpen) {
        const collapse = bootstrap.Collapse.getOrCreateInstance(navbarCollapse);
        const scrollAfterClose = function () {
          scrollToHash(destination);
        };

        navbarCollapse.addEventListener('hidden.bs.collapse', scrollAfterClose, { once: true });

        if (navbarCollapse.classList.contains('collapsing') && navbarToggler.getAttribute('aria-expanded') === 'true') {
          navbarCollapse.addEventListener('shown.bs.collapse', function () {
            collapse.hide();
          }, { once: true });
        } else {
          collapse.hide();
        }

        return;
      }

      scrollToHash(destination);
    });
  });

  window.addEventListener('load', syncNavbarSpacerHeight);
  window.addEventListener('resize', syncNavbarSpacerHeight);
  document.addEventListener('DOMContentLoaded', syncNavbarSpacerHeight);
</script>
