// Home page statistics cards: counters that count up when the cards come
// into view, sparkline bars that show their month and value on hover, and
// only one card open at a time, closed by Escape or a click elsewhere.
// Everything works without this script.
(function () {
  'use strict';

  var box = document.getElementById('homestats');
  if (!box)
    return;

  var lang = document.documentElement.lang || undefined;
  var numberFormat, monthFormat;
  try {
    numberFormat = new Intl.NumberFormat(lang);
    monthFormat = new Intl.DateTimeFormat(lang, {month: 'long', year: 'numeric'});
  } catch (e) {
    numberFormat = new Intl.NumberFormat();
    monthFormat = new Intl.DateTimeFormat(undefined, {month: 'long', year: 'numeric'});
  }

  var cards = box.querySelectorAll('details.statcard');

  // One card open at a time (the name attribute does it in recent
  // browsers, this covers the others).
  cards.forEach(function (card) {
    card.addEventListener('toggle', function () {
      if (!card.open)
        return;
      cards.forEach(function (other) {
        if (other !== card && other.open)
          other.open = false;
      });
    });
  });

  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape')
      return;
    cards.forEach(function (card) {
      if (card.open) {
        card.open = false;
        card.querySelector('summary').focus();
      }
    });
  });

  // A click outside the open card closes it.
  document.addEventListener('click', function (event) {
    cards.forEach(function (card) {
      if (card.open && !card.contains(event.target))
        card.open = false;
    });
  });

  // Sparkline: show the hovered month in place of the 30-day trend.
  cards.forEach(function (card) {
    var trend = card.querySelector('.statcard_trend');
    var bars = card.querySelectorAll('svg.statcard_spark rect');
    if (!trend)
      return;
    var original = trend.textContent;

    bars.forEach(function (bar) {
      bar.addEventListener('mouseenter', function () {
        var parts = bar.getAttribute('data-month').split('-');
        var month = new Date(Number(parts[0]), Number(parts[1]) - 1, 1);
        trend.textContent = monthFormat.format(month) + ' : ' +
          numberFormat.format(Number(bar.getAttribute('data-count')));
      });
      bar.addEventListener('mouseleave', function () {
        trend.textContent = original;
      });
    });
  });

  // Counters count up from 0 the first time the cards are seen.
  var reduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduced || !('IntersectionObserver' in window) ||
      !('requestAnimationFrame' in window))
    return;

  var values = box.querySelectorAll('strong.statcard_value[data-count]');

  function countUp(element) {
    var target = Number(element.getAttribute('data-count'));
    var final = element.textContent;
    if (!(target > 0))
      return;

    var duration = 900;
    var start = null;

    function step(now) {
      if (start === null)
        start = now;
      var progress = Math.min(1, (now - start) / duration);
      var eased = 1 - Math.pow(1 - progress, 3);
      if (progress < 1) {
        element.textContent = numberFormat.format(Math.round(target * eased));
        window.requestAnimationFrame(step);
      } else {
        // Put back the number exactly as the server formatted it.
        element.textContent = final;
      }
    }

    element.textContent = numberFormat.format(0);
    window.requestAnimationFrame(step);
  }

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting)
        return;
      observer.unobserve(entry.target);
      countUp(entry.target);
    });
  }, {threshold: 0.5});

  values.forEach(function (value) {
    observer.observe(value);
  });
})();
