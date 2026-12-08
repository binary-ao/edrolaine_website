/*
 * EDROLAINE — correcções e complementos ao script.js original do Trucker.
 *
 * O script.js do template é carregado sem alterações (sliders, contadores, menu
 * fixo, pesquisa, FAQ, nice-select, jarallax, WOW, voltar ao topo). Este ficheiro
 * corre depois dele e trata apenas de:
 *  - menu móvel: o original bloqueava TODAS as ligações (preventDefault em cada
 *    .trucker__nav-link); aqui só as entradas com submenu abrem/fecham;
 *  - caixa de concordância do rodapé ligada a uma checkbox real;
 *  - hero da Home 1 com vários slides (o template tem uma imagem fixa);
 *  - indicadores circulares com a cor da marca (o original usa #2A9D8F fixo);
 *  - galerias de imagens, protecção de formulários e acessibilidade.
 */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function onReady(fn) {
    if (window.jQuery) { window.jQuery(fn); } else { document.addEventListener('DOMContentLoaded', fn); }
  }

  onReady(function () {
    var $ = window.jQuery;

    /* ---------- Menu móvel ---------- */
    var $bar = $('.trucker__mobile-menu-bar');
    $('.trucker__nav-link').off('click');
    $('.trucker__nav-link[data-submenu-toggle]').on('click', function (e) {
      e.preventDefault();
      var $link = $(this);
      var $submenu = $link.next('.trucker__submenu');
      var $toggleBtn = $link.find('.trucker__toggle-btn');
      $('.trucker__submenu').not($submenu).slideUp().removeClass('trucker__active');
      $('.trucker__toggle-btn').not($toggleBtn).removeClass('trucker__active');
      $('.trucker__nav-link[data-submenu-toggle]').not($link).attr('aria-expanded', 'false');
      $submenu.slideToggle(function () {
        var open = $submenu.is(':visible');
        $submenu.toggleClass('trucker__active', open);
        $toggleBtn.toggleClass('trucker__active', open);
        $link.attr('aria-expanded', open ? 'true' : 'false');
      });
    });
    $bar.on('click', function () {
      $bar.attr('aria-expanded', 'true');
      setTimeout(function () { $('.trucker__mobile-menu .trucker__close-btn').trigger('focus'); }, 120);
    });
    function closeMenu() {
      $('.trucker__mobile-menu, .trucker__overlay').removeClass('trucker__active');
      $bar.attr('aria-expanded', 'false');
    }
    $('.trucker__close-btn, .trucker__overlay').on('click', function () { $bar.attr('aria-expanded', 'false').trigger('focus'); });
    $(document).on('keydown', function (e) {
      if (e.key === 'Escape' && $('.trucker__mobile-menu').hasClass('trucker__active')) { closeMenu(); $bar.trigger('focus'); }
    });

    /* ---------- Pesquisa: foco no botão ao fechar ---------- */
    $('.close-search').on('click', function () { $('.search-trigger').trigger('focus'); });

    /* ---------- Voltar ao topo com o teclado ---------- */
    $('.scroll-up').on('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); $(this).trigger('click'); }
    });

    /* ---------- Rodapé: caixa de concordância real ---------- */
    $('.trucker__agreement-container').off('click');
    $('.trucker__agreement-container input[type=checkbox]').on('change', function () {
      $(this).siblings('.trucker__checkbox').toggleClass('trucker__checked', this.checked);
    });

    /* ---------- Hero com vários slides ---------- */
    var heroText = document.querySelector('.ed-hero-text');
    if (heroText && typeof window.Swiper !== 'undefined') {
      var layers = document.querySelectorAll('.ed-hero-slides__bg');
      var dots = document.querySelectorAll('.ed-hero-dots button');
      if (layers.length > 1) {
        var hero = new window.Swiper(heroText, {
          loop: true,
          speed: 900,
          effect: 'fade',
          fadeEffect: { crossFade: true },
          autoHeight: false,
          autoplay: reduceMotion ? false : { delay: 6500, disableOnInteraction: false, pauseOnMouseEnter: true },
          a11y: { enabled: true, prevSlideMessage: 'Slide anterior', nextSlideMessage: 'Slide seguinte' }
        });
        var sync = function () {
          var index = hero.realIndex;
          layers.forEach(function (layer, i) { layer.classList.toggle('is-active', i === index); });
          dots.forEach(function (dot, i) { dot.setAttribute('aria-current', i === index ? 'true' : 'false'); });
          // Reinicia as animações WOW do texto em cada slide
          heroText.querySelectorAll('.swiper-slide-active .wow').forEach(function (el) {
            el.style.animationName = 'none';
            void el.offsetWidth;
            el.style.animationName = '';
          });
        };
        hero.on('slideChange', sync);
        dots.forEach(function (dot, i) { dot.addEventListener('click', function () { hero.slideToLoop(i); }); });
        sync();
      }
    }

    /* ---------- Indicadores circulares (Sobre nós) com a cor da marca ---------- */
    var circles = document.querySelectorAll('.trucker__circular-progress[data-value]');
    if (circles.length && 'IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) { return; }
          io.unobserve(entry.target);
          var el = entry.target;
          var target = Math.max(0, Math.min(100, parseInt(el.getAttribute('data-value'), 10) || 0));
          if (reduceMotion) { el.style.setProperty('--ed-deg', target * 3.6); return; }
          var start = null;
          var step = function (ts) {
            if (!start) { start = ts; }
            var p = Math.min((ts - start) / 2000, 1);
            el.style.setProperty('--ed-deg', (target * p * 3.6).toFixed(1));
            if (p < 1) { requestAnimationFrame(step); }
          };
          requestAnimationFrame(step);
        });
      }, { threshold: 0.3 });
      circles.forEach(function (c) { io.observe(c); });
    }

    /* ---------- Galerias (lightbox do template: Magnific Popup) ---------- */
    if ($.fn.magnificPopup) {
      $('[data-gallery]').each(function () {
        $(this).magnificPopup({
          delegate: 'a[data-gallery-item]',
          type: 'image',
          gallery: { enabled: true, tPrev: 'Anterior', tNext: 'Seguinte', tCounter: '%curr% de %total%' },
          tClose: 'Fechar (Esc)',
          tLoading: 'A carregar…',
          image: { titleSrc: 'title', tError: 'Não foi possível carregar a imagem.' }
        });
      });
    }

    /* ---------- Formulários: envio único, validação de anexos, foco nas mensagens ---------- */
    document.querySelectorAll('form[data-submit-lock]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        if (form.dataset.submitting === '1') { e.preventDefault(); return; }
        if (form.querySelector('.ed-upload__list .is-invalid')) {
          e.preventDefault();
          form.querySelector('input[type=file]').focus();
          return;
        }
        form.dataset.submitting = '1';
        var btn = form.querySelector('[type=submit]');
        if (btn) {
          btn.dataset.label = btn.innerHTML;
          btn.disabled = true;
          btn.setAttribute('aria-busy', 'true');
          btn.innerHTML = 'A enviar… <i class="fa-light fa-spinner-third fa-spin" aria-hidden="true"></i>';
        }
      });
    });
    window.addEventListener('pageshow', function () {
      document.querySelectorAll('form[data-submit-lock]').forEach(function (form) {
        form.dataset.submitting = '';
        var btn = form.querySelector('[type=submit]');
        if (btn && btn.dataset.label) { btn.innerHTML = btn.dataset.label; btn.disabled = false; btn.removeAttribute('aria-busy'); }
      });
    });

    document.querySelectorAll('.ed-upload input[type=file]').forEach(function (input) {
      var list = input.parentNode.querySelector('.ed-upload__list');
      var maxFiles = parseInt(input.dataset.maxFiles || '3', 10);
      var maxKb = parseInt(input.dataset.maxKb || '10240', 10);
      var allowed = (input.dataset.extensions || '').toLowerCase().split(',').filter(Boolean);
      input.addEventListener('change', function () {
        if (!list) { return; }
        list.innerHTML = '';
        var files = Array.prototype.slice.call(input.files || []);
        if (files.length > maxFiles) { addItem('Seleccionou ' + files.length + ' ficheiros. O máximo é ' + maxFiles + '.', true); }
        files.forEach(function (file) {
          var ext = (file.name.split('.').pop() || '').toLowerCase();
          var sizeKb = file.size / 1024;
          var problem = '';
          if (allowed.length && allowed.indexOf(ext) === -1) { problem = 'formato não permitido'; }
          else if (sizeKb > maxKb) { problem = 'excede ' + Math.round(maxKb / 1024) + ' MB'; }
          var size = sizeKb > 1024 ? (sizeKb / 1024).toFixed(1) + ' MB' : Math.max(1, Math.round(sizeKb)) + ' KB';
          addItem(file.name + ' (' + size + ')' + (problem ? ' — ' + problem : ''), !!problem);
        });
      });
      function addItem(text, invalid) {
        var li = document.createElement('li');
        if (invalid) { li.className = 'is-invalid'; }
        li.innerHTML = '<i class="fa-light ' + (invalid ? 'fa-circle-exclamation' : 'fa-paperclip') + '" aria-hidden="true"></i>';
        li.appendChild(document.createTextNode(' ' + text));
        list.appendChild(li);
      }
    });

    var alertBox = document.querySelector('[data-focus]');
    if (alertBox) {
      alertBox.focus({ preventScroll: true });
      alertBox.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
    }
  });
})();

/* Perguntas frequentes: o template só reage ao clique; Enter/Espaço abrem a pergunta e o estado é anunciado (aria-expanded). */
(function ($) {
  'use strict';
  if (!$) { return; }
  $(function () {
    var $questions = $('.trucker__faq-question[role=button]');
    $questions.on('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); $(this).trigger('click'); }
    });
    $questions.on('click', function () {
      setTimeout(function () {
        $questions.each(function () {
          var $answer = $(this).next('.trucker__faq-answer');
          if ($answer.length) { $(this).attr('aria-expanded', $answer.is(':visible') ? 'true' : 'false'); }
        });
      }, 260);
    });
  });
})(window.jQuery);
