// Downloads: point the main button of the recommended release to the file
// for the visitor's system, and show the release given in the address.
(function () {
  'use strict';

  function system() {
    var ua = (navigator.userAgentData && navigator.userAgentData.platform) || navigator.platform || navigator.userAgent || '';
    ua = ua.toLowerCase();
    if (ua.indexOf('android') !== -1)
      return 'android';
    if (ua.indexOf('win') !== -1)
      return 'windows';
    if (ua.indexOf('mac') !== -1)
      return 'mac';
    if (ua.indexOf('linux') !== -1 || ua.indexOf('x11') !== -1)
      return 'linux';
    return '';
  }

  document.addEventListener('DOMContentLoaded', function () {
    var os = system();
    var release = document.querySelector('.dl-release-recommended');
    if (os && release) {
      var file = release.querySelector('.dl-file[data-kind="' + os + '"]');
      var button = release.querySelector('.dl-main-btn');
      if (file && button) {
        var link = file.querySelector('a.dl-file-name');
        button.setAttribute('href', link.getAttribute('href'));
        button.querySelector('.dl-main-name').textContent = link.textContent;
        var size = file.getAttribute('data-size');
        button.querySelector('.dl-main-size').textContent = size || '';
        file.classList.add('dl-file-yours');
      }
    }

    var focus = document.querySelector('.dl-release-focus');
    if (focus)
      focus.scrollIntoView({block: 'start'});
  });
})();
