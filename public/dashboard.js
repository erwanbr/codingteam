// Dashboard: the timeline is updated as soon as a kind of event is chosen
document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  var form = document.querySelector('[data-db-filter]');
  if (!form)
    return;

  form.classList.add('db-auto');
  form.addEventListener('change', function () {
    form.classList.add('db-loading');
    form.submit();
  });
});
