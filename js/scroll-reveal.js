// Los bloques suben al entrar en pantalla (clase .cr en functions.php)
(function () {
  'use strict';

  var root = document.documentElement;
  if (!root.classList.contains('cr')) return;

  var ITEMS = 'h1, h2, h3, h4, h5, h6, p, picture, figure, form, .mark, ul.products > li.product, .woocommerce-product-gallery, .woocommerce-tabs, .woocommerce-breadcrumb, .woocommerce-ordering, nav.woocommerce-pagination, [class~="border-b-2"], .BG-product-img, .navglass,  .product_meta, .woocommerce-product-rating, .site-info, .site-info ~ div, .error-404 > *'; // igual que en components.css; sin :is()
  var SCOPES = 'main, #colophon, .error-404';
  var SKIP = '#bike-scroll-section, .back_hero, .spec'; // el hero es el LCP
  var DURATION_MS = 700;
  var START_NEXT_AT = 0.09;
  var queue = [];
  var animating = false;

  function revealNext() {
    if (animating || !queue.length) return;
    animating = true;

    var el = queue.shift();
    el.classList.add('is-visible');
    setTimeout(function () {
      el.classList.add('cr-done');
    }, DURATION_MS);

    setTimeout(function () {
      animating = false;
      revealNext();
    }, DURATION_MS * START_NEXT_AT);
  }

  function isTopLevel(node) {
    if (node.closest(SKIP) || node.classList.contains('sr-only')) return false;
    return !node.parentElement.closest(ITEMS);
  }

  var nodes = [];
  Array.prototype.forEach.call(document.querySelectorAll(SCOPES), function (scope) {
    Array.prototype.forEach.call(scope.querySelectorAll(ITEMS), function (node) {
      if (isTopLevel(node)) nodes.push(node);
    });
  });

  // Después de querySelectorAll: si falla, actúa la red de seguridad
  root.classList.add('cr-ready');

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      queue.push(entry.target);
      observer.unobserve(entry.target);
    });
    revealNext();
  }, { threshold: 0.15 });

  nodes.forEach(function (node) {
    observer.observe(node);
  });
})();
