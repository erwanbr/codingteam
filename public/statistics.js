// Statistics: the activity chart (Chart.js 2.9)
(function () {
  'use strict';

  // The categorical palette, in a fixed order: commits, tickets, topics,
  // documentation edits
  var COLORS = ['#257de0', '#f47230', '#00b894', '#f2a600'];

  document.addEventListener('DOMContentLoaded', function () {
    var canvas = document.getElementById('st-activity-chart');
    var source = document.getElementById('st-activity-data');
    if (!canvas || !source || typeof Chart === 'undefined')
      return;

    var data = JSON.parse(source.textContent);
    var style = getComputedStyle(document.getElementById('page') || document.body);
    var text = style.color || '#444';
    Chart.defaults.global.defaultFontFamily = style.fontFamily;

    var slice = function (range) {
      var start = (range > 0) ? Math.max(0, data.labels.length - range) : 0;
      return {
        labels: data.labels.slice(start),
        titles: data.titles.slice(start),
        datasets: data.series.map(function (serie, i) {
          return {
            label: serie.label,
            data: serie.data.slice(start),
            backgroundColor: COLORS[i],
            hoverBackgroundColor: COLORS[i],
            borderColor: getComputedStyle(document.body).backgroundColor || '#ffffff',
            borderWidth: 1,
            barPercentage: 0.8,
            maxBarThickness: 40,
            categoryPercentage: 0.9
          };
        })
      };
    };

    var initial = data.labels.length > 12 ? 12 : 0;
    var current = slice(initial);

    var chart = new Chart(canvas, {
      type: 'bar',
      data: { labels: current.labels, datasets: current.datasets },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: { duration: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300 },
        legend: { display: false },
        scales: {
          xAxes: [{
            stacked: true,
            gridLines: { display: false },
            ticks: { fontColor: text, autoSkip: true, maxRotation: 0, autoSkipPadding: 8 }
          }],
          yAxes: [{
            stacked: true,
            gridLines: { color: 'rgba(0, 0, 0, 0.06)', zeroLineColor: 'rgba(0, 0, 0, 0.15)', drawBorder: false },
            ticks: { fontColor: text, beginAtZero: true, precision: 0, maxTicksLimit: 5,
                     callback: function (value) { return Math.round(value) === value ? value : null; } }
          }]
        },
        tooltips: {
          mode: 'index',
          intersect: false,
          backgroundColor: 'rgba(20, 20, 20, 0.9)',
          xPadding: 10,
          yPadding: 8,
          callbacks: {
            title: function (items) { return current.titles[items[0].index]; },
            footer: function (items) {
              var sum = 0;
              items.forEach(function (item) { sum += Number(item.yLabel); });
              return '= ' + sum;
            }
          }
        },
        hover: { mode: 'index', intersect: false }
      }
    });

    document.querySelectorAll('[data-st-range]').forEach(function (button) {
      button.addEventListener('click', function () {
        document.querySelectorAll('[data-st-range]').forEach(function (b) {
          b.classList.toggle('st-range-on', b === button);
        });
        current = slice(Number(button.getAttribute('data-st-range')));
        chart.data.labels = current.labels;
        current.datasets.forEach(function (set, i) { chart.data.datasets[i].data = set.data; });
        chart.update();
      });
    });
  });
})();

// Statistics: the years of the table and the other contributors
document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  document.querySelectorAll('#page button.st-year-toggle').forEach(function (button) {
    button.addEventListener('click', function () {
      var open = button.closest('tbody').classList.toggle('st-open');
      button.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  var more = document.querySelector('#page button.st-people-toggle');
  if (more) {
    more.setAttribute('aria-expanded', 'false');
    more.addEventListener('click', function () {
      var open = more.getAttribute('aria-expanded') != 'true';
      document.querySelectorAll('#page li.st-people-more').forEach(function (li) { li.hidden = !open; });
      more.setAttribute('aria-expanded', open ? 'true' : 'false');
      more.querySelector('span').textContent = more.getAttribute(open ? 'data-less' : 'data-more');
    });
  }
});
