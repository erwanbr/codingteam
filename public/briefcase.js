// Briefcase: send files with a progress bar, copy their links, delete them
(function () {
  'use strict';

  var escape = function (text) {
    var div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  };

  var humanSize = function (size) {
    var units = ['B', 'kB', 'MB', 'GB'];
    var i = 0;
    while (size > 1024 && i < units.length - 1) {
      size /= 1024;
      i++;
    }
    return Math.round(size) + ' ' + units[i];
  };

  var copy = function (text, done) {
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text).then(done);
      return;
    }
    var area = document.createElement('textarea');
    area.value = text;
    area.style.position = 'fixed';
    area.style.opacity = '0';
    document.body.appendChild(area);
    area.select();
    document.execCommand('copy');
    area.remove();
    done();
  };

  var flash = function (button, text) {
    var label = button.querySelector('span');
    var icon = button.querySelector('i');
    var old = label ? label.textContent : '';
    button.classList.add('bc-copied');
    if (label)
      label.textContent = text;
    if (icon)
      icon.className = 'fas fa-check';
    button.setAttribute('title', text);
    setTimeout(function () {
      button.classList.remove('bc-copied');
      if (label)
        label.textContent = old;
      if (icon)
        icon.className = 'fas fa-link';
    }, 1800);
  };

  document.addEventListener('DOMContentLoaded', function () {
    var root = document.querySelector('.bc');
    if (!root)
      return;

    var form = root.querySelector('[data-bc-form]');
    var input = document.getElementById('bc-input');
    var zone = root.querySelector('.bc-drop-zone');
    var uploads = root.querySelector('.bc-uploads');
    var max = Number(root.getAttribute('data-bc-max'));
    var quota = Number(root.getAttribute('data-bc-quota'));
    var used = Number(root.getAttribute('data-bc-used'));
    var msg = function (key) { return root.getAttribute('data-bc-msg-' + key); };

    // Copy a link
    root.addEventListener('click', function (event) {
      var button = event.target.closest('[data-bc-copy]');
      if (!button)
        return;
      copy(button.getAttribute('data-bc-copy'), function () { flash(button, msg('copied')); });
    });

    // Send the files one by one
    var queue = [];
    var running = false;
    var failures = 0;
    var sent = 0;

    var next = function () {
      if (queue.length === 0) {
        running = false;
        if (sent > 0 && failures === 0)
          setTimeout(function () { window.location.reload(); }, 900);
        return;
      }
      running = true;
      var job = queue.shift();
      var data = new FormData();
      var token = form.querySelector('input[name="ct_csrf_token"]');
      if (token)
        data.append('ct_csrf_token', token.value);
      data.append('file_upload', job.file);

      var request = new XMLHttpRequest();
      request.open('POST', form.getAttribute('action'));
      request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
      request.upload.addEventListener('progress', function (event) {
        if (event.lengthComputable)
          job.progress(event.loaded / event.total);
      });
      request.onload = function () {
        var answer = null;
        try {
          answer = JSON.parse(request.responseText);
        } catch (e) {
          answer = null;
        }
        if (answer && answer.ok) {
          sent++;
          job.done(answer.link);
        } else {
          failures++;
          used -= job.file.size;
          job.fail(answer && answer.error ? answer.error : msg('failed'));
        }
        next();
      };
      request.onerror = function () {
        failures++;
        used -= job.file.size;
        job.fail(msg('failed'));
        next();
      };
      request.send(data);
    };

    var add = function (files) {
      Array.prototype.forEach.call(files, function (file) {
        var row = document.createElement('li');
        row.className = 'bc-upload';
        row.innerHTML = '<span class="bc-upload-icon"><i class="fas fa-file-upload"></i></span>' +
          '<div class="bc-upload-body"><span class="bc-upload-name">' + escape(file.name) + '</span>' +
          '<span class="bc-upload-meta">' + humanSize(file.size) + '</span>' +
          '<span class="bc-progress"><span></span></span></div><span class="bc-upload-state"></span>';
        uploads.appendChild(row);
        var bar = row.querySelector('.bc-progress span');
        var state = row.querySelector('.bc-upload-state');
        var job = {
          file: file,
          progress: function (ratio) {
            bar.style.width = Math.round(ratio * 100) + '%';
            state.textContent = Math.round(ratio * 100) + ' %';
          },
          done: function (link) {
            row.classList.add('bc-upload-ok');
            bar.style.width = '100%';
            state.innerHTML = '<i class="fas fa-check-circle"></i>';
            var copyButton = document.createElement('button');
            copyButton.type = 'button';
            copyButton.className = 'tk-btn tk-btn-small';
            copyButton.setAttribute('data-bc-copy', link);
            copyButton.innerHTML = '<i class="fas fa-link"></i><span>' + escape(root.querySelector('.bc-copy span') ? root.querySelector('.bc-copy span').textContent : 'Copy') + '</span>';
            row.appendChild(copyButton);
          },
          fail: function (error) {
            row.classList.add('bc-upload-ko');
            state.innerHTML = '<i class="fas fa-exclamation-circle"></i>';
            row.querySelector('.bc-upload-meta').textContent = error;
          }
        };

        if (file.size > max)
          job.fail(msg('large'));
        else if (used + file.size > quota)
          job.fail(msg('quota'));
        else {
          used += file.size;
          queue.push(job);
        }
      });
      if (!running)
        next();
    };

    input.addEventListener('change', function () {
      add(input.files);
      input.value = '';
    });

    // Drag and drop on the whole page
    var depth = 0;
    document.addEventListener('dragenter', function (event) {
      if (!event.dataTransfer || Array.prototype.indexOf.call(event.dataTransfer.types, 'Files') === -1)
        return;
      depth++;
      zone.classList.add('bc-over');
    });
    document.addEventListener('dragleave', function () {
      depth = Math.max(0, depth - 1);
      if (depth === 0)
        zone.classList.remove('bc-over');
    });
    document.addEventListener('dragover', function (event) {
      if (event.dataTransfer && Array.prototype.indexOf.call(event.dataTransfer.types, 'Files') !== -1)
        event.preventDefault();
    });
    document.addEventListener('drop', function (event) {
      if (!event.dataTransfer || event.dataTransfer.files.length === 0)
        return;
      event.preventDefault();
      depth = 0;
      zone.classList.remove('bc-over');
      add(event.dataTransfer.files);
    });

    // Delete without reloading the page
    root.querySelectorAll('[data-bc-delete]').forEach(function (deleteForm) {
      deleteForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!window.confirm(msg('delete')))
          return;
        var item = deleteForm.closest('.bc-file');
        item.classList.add('bc-removing');
        var request = new XMLHttpRequest();
        request.open('POST', deleteForm.getAttribute('action'));
        request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        request.onload = function () {
          if (request.status !== 200) {
            deleteForm.submit();
            return;
          }
          setTimeout(function () { window.location.reload(); }, 250);
        };
        request.onerror = function () { deleteForm.submit(); };
        request.send(new FormData(deleteForm));
      });
    });

    // Filter the files
    var filter = root.querySelector('[data-bc-filter]');
    if (filter) {
      var none = root.querySelector('.bc-no-match');
      filter.addEventListener('input', function () {
        var q = filter.value.trim().toLowerCase();
        var shown = 0;
        root.querySelectorAll('.bc-file').forEach(function (item) {
          var match = item.getAttribute('data-bc-name').indexOf(q) !== -1;
          item.hidden = !match;
          if (match)
            shown++;
        });
        none.hidden = shown > 0;
      });
    }
  });
})();
