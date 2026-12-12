// Documentation: create a page and compare two revisions
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-dc-new]').forEach(function (form) {
      form.addEventListener('submit', function (event) {
        var input = form.querySelector('input[name="page"]');
        if (!input.checkValidity())
          return;
        event.preventDefault();
        window.location.href = form.getAttribute('data-dc-new') + encodeURIComponent(input.value);
      });
    });

    document.querySelectorAll('form[data-dc-compare]').forEach(function (form) {
      var update = function () {
        var old = form.querySelector('input[name="old"]:checked');
        var recent = form.querySelector('input[name="new"]:checked');
        // A revision can only be compared with an older one
        form.querySelectorAll('input[name="old"]').forEach(function (input) {
          input.closest('li').classList.toggle('dc-rev-selected', input === old || (recent && input.value === recent.value));
        });
      };
      form.addEventListener('change', update);
      update();

      form.addEventListener('submit', function (event) {
        event.preventDefault();
        var old = form.querySelector('input[name="old"]:checked');
        var recent = form.querySelector('input[name="new"]:checked');
        if (!old || !recent)
          return;
        var a = Number(old.value), b = Number(recent.value);
        if (a === b)
          return;
        window.location.href = form.getAttribute('data-dc-compare') + ':' + Math.min(a, b) + ':' + Math.max(a, b);
      });
    });
  });
})();
