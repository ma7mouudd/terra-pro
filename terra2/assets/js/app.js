// TerraConnect : menu mobile, ombre de la barre de navigation, apparition au défilement
(function () {
  'use strict';

  var nav = document.getElementById('navbar');
  var burger = document.getElementById('burger');
  var menu = document.getElementById('menu');

  function surDefilement() {
    if (nav) nav.classList.toggle('scrolled', window.scrollY > 8);
  }
  window.addEventListener('scroll', surDefilement, { passive: true });
  surDefilement();

  if (burger && menu) {
    burger.addEventListener('click', function () {
      var ouvert = menu.classList.toggle('ouvert');
      burger.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
      burger.firstElementChild.className = ouvert ? 'fa-solid fa-xmark' : 'fa-solid fa-bars';
    });
  }

  var items = document.querySelectorAll('.reveal');
  if (!('IntersectionObserver' in window)) {
    items.forEach(function (i) { i.classList.add('vu'); });
    return;
  }
  var obs = new IntersectionObserver(function (entrees) {
    entrees.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add('vu'); obs.unobserve(e.target); }
    });
  }, { threshold: 0.12 });
  items.forEach(function (i) { obs.observe(i); });
})();
