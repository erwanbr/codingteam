<div class="tk bc" data-bc-max="<?=$max_upload;?>" data-bc-quota="<?=$quota_bytes;?>" data-bc-used="<?=$size_bytes;?>"
     data-bc-msg-large="<?=i18n('This file is too large: the limit is %(max)s.', array('max' => $max_upload_h));?>"
     data-bc-msg-quota="<?=i18n('Your quota is exceeded.');?>"
     data-bc-msg-failed="<?=i18n('Error when trying to upload file.');?>"
     data-bc-msg-copied="<?=i18n('Link copied');?>"
     data-bc-msg-delete="<?=i18n('Do you really want to delete this file?');?>">
  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Briefcase');?></h1>
      <p><?=i18n('Send a file, then share its link: anyone who has the link can download it.');?></p>
    </div>
  </header>

  <div class="tk-layout">
    <div class="tk-main">
      <form class="bc-drop" method="post" action="users/briefcase" enctype="multipart/form-data" data-bc-form="1">
        <input type="file" name="file_upload" id="bc-input" class="bc-input" multiple="multiple" />
        <label for="bc-input" class="bc-drop-zone">
          <span class="bc-drop-icon"><i class="fas fa-cloud-upload-alt"></i></span>
          <strong class="bc-drop-title"><?=i18n('Drop your files here');?></strong>
          <span class="bc-drop-or"><?=i18n('or');?> <span class="tk-btn tk-btn-primary"><i class="fas fa-plus"></i><?=i18n('Choose files');?></span></span>
          <small><?=i18n('Up to %(max)s a file · %(free)s free', array('max' => $max_upload_h, 'free' => $free));?></small>
        </label>
        <noscript><p class="bc-noscript"><button type="submit" class="tk-btn tk-btn-primary"><?=i18n('Upload');?></button></p></noscript>
      </form>

      <?php if (is_string($form_error)): ?>
        <p class="tr-notice tr-notice-warn bc-error"><i class="fas fa-exclamation-circle"></i><?=$form_error;?></p>
      <?php endif; ?>

      <ul class="bc-uploads" aria-live="polite"></ul>

      <section class="tk-card bc-files-card">
        <h2><i class="far fa-folder-open"></i><?=i18n('Your files');?> <span class="tk-count" data-bc-count="1"><?=$nb;?></span>
          <?php if ($nb > 5): ?>
            <input type="search" class="bc-filter" placeholder="<?=i18n('Filter');?>" aria-label="<?=i18n('Filter');?>" data-bc-filter="1" />
          <?php endif; ?>
        </h2>

        <ul class="bc-files" data-bc-files="1">
          <?php foreach ($files as $f): ?>
            <li class="bc-file" data-bc-name="<?=mb_strtolower($f['name']);?>">
              <a class="bc-thumb bc-kind-<?=$f['kind'];?>" href="<?=$f['link'];?>" target="_blank" rel="noopener">
                <?php if ($f['image']): ?><img src="<?=$f['link'];?>" alt="" loading="lazy" /><?php else: ?><i class="<?=$f['icon'];?>"></i><?php endif; ?>
              </a>
              <div class="bc-file-body">
                <a class="bc-file-name" href="<?=$f['link'];?>" target="_blank" rel="noopener"><?=$f['name'];?></a>
                <span class="bc-file-meta"><?php if ($f['ext'] !== ''): ?><span class="bc-ext"><?=$f['ext'];?></span><?php endif; ?><?=$f['size'];?> · <time title="<?=$f['full'];?>"><?=$f['date'];?></time></span>
              </div>
              <div class="bc-file-actions">
                <button type="button" class="tk-btn tk-btn-small bc-copy" data-bc-copy="<?=$f['url'];?>" title="<?=i18n('Copy the link');?>"><i class="fas fa-link"></i><span class="tk-hide-sm"><?=i18n('Copy the link');?></span></button>
                <a class="ms-icon-btn" href="<?=$f['link'];?>" download="download" title="<?=i18n('Download');?>" aria-label="<?=i18n('Download');?>"><i class="fas fa-download"></i></a>
                <form method="post" action="users/briefcase" data-bc-delete="1">
                  <input type="hidden" name="delete-file" value="<?=$f['name'];?>" />
                  <button type="submit" class="ms-icon-btn bc-delete" title="<?=i18n('Delete');?>" aria-label="<?=i18n('Delete');?>"><i class="far fa-trash-alt"></i></button>
                </form>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
        <div class="tk-empty bc-empty"<?=(($nb > 0) ? ' hidden="hidden"' : '');?>>
          <i class="far fa-paper-plane"></i>
          <p><?=i18n('Nothing shared yet. Your files will be listed here with their link.');?></p>
        </div>
        <p class="bc-no-match" hidden="hidden"><?=i18n('No file matches your filter.');?></p>
      </section>
    </div>

    <aside class="tk-side">
      <section class="tk-card bc-quota">
        <h2><i class="fas fa-hdd"></i><?=i18n('Storage');?></h2>
        <p class="bc-quota-figures"><strong data-bc-used-h="1"><?=$used;?></strong> <?=i18n('of %(quota)s', array('quota' => $quota));?></p>
        <div class="bc-meter<?=(($percent >= 90) ? ' bc-meter-full' : '');?>" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?=$percent;?>"><span style="width: <?=$percent;?>%;"></span></div>
        <p class="bc-quota-sub"><?=i18n('%(nb)s files · %(free)s free', array('nb' => $nb, 'free' => $free));?></p>
      </section>

      <section class="tk-card">
        <h2><i class="far fa-lightbulb"></i><?=i18n('How it works');?></h2>
        <ol class="bc-steps">
          <li><?=i18n('Send one or several files.');?></li>
          <li><?=i18n('Copy the link of a file and give it to whoever needs it: an account is not needed to download it.');?></li>
          <li><?=i18n('Delete the file when it is not needed anymore, to free some space.');?></li>
        </ol>
      </section>
    </aside>
  </div>
</div>
