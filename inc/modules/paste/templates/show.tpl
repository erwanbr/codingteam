<?php if ($paste_exists): ?>
<div class="tk ps">
  <nav class="tk-crumbs">
    <a href="paste"><?=i18n('Snippets');?></a><span class="tk-crumbs-sep">/</span><span><?=$title;?></span>
  </nav>

  <header class="tk-head ps-head">
    <div class="tk-head-title">
      <h1><?=$title;?></h1>
      <p class="ps-byline">
        <img src="<?=$author_avatar;?>" alt="" />
        <?php if ($author_link): ?><a href="<?=$author_link;?>">@<?=$author_nick;?></a><?php else: ?><span>@<?=$author_nick;?></span><?php endif; ?>
        <span class="ps-dot">·</span><span title="<?=$date;?>"><?=$date_short;?></span>
        <?php if ($expires): ?>
          <span class="ps-dot">·</span><span class="adm-pill adm-pill-warn"><i class="far fa-clock"></i><?=i18n('Expires on %(date)s', array('date' => $expires));?></span>
        <?php endif; ?>
      </p>
    </div>
    <div class="tk-head-actions">
      <a href="paste/new/<?=$id.(($pid != 0) ? '/'.$pid : '');?>" class="tk-btn"><i class="fas fa-code-branch"></i><?=i18n('New revision');?></a>
      <a href="paste/download/<?=$id;?>" class="tk-btn"><i class="fas fa-download"></i><?=i18n('Download');?></a>
    </div>
  </header>

  <div class="tk-layout">
    <div class="tk-main">
      <section class="ps-code">
        <div class="ps-code-bar">
          <span class="ps-lang ps-lang-<?=$lang_key;?>"><?=$lang_name;?></span>
          <span><?=i18n('%(n)d lines', array('n' => $lines));?></span>
          <span><?=$size;?></span>
          <span class="ps-code-actions">
            <button type="button" class="tk-btn tk-btn-small" data-ps-copy="1" data-done="<?=i18n('Copied');?>"><i class="far fa-copy"></i><span><?=i18n('Copy');?></span></button>
          </span>
        </div>
        <?=$code;?>
      </section>
    </div>

    <aside class="tk-side">
      <?php if ($has_parent || count($children) > 0): ?>
        <section class="tk-card">
          <h2><i class="fas fa-code-branch"></i><?=i18n('Revisions');?></h2>
          <ol class="ps-revs">
            <?php if ($has_parent): ?>
              <li<?=(!array_filter($children, function ($c) use ($id) { return $c['id'] == $id; }) ? ' class="tk-current"' : '');?>>
                <a href="<?=$parent_link;?>"><?=$parent_title;?></a>
                <small><?=i18n('Original');?> · <a href="<?=$parent_down;?>"><?=i18n('Download');?></a></small>
              </li>
            <?php endif; ?>
            <?php foreach ($children as $child): ?>
              <li<?=(($child['id'] == $id) ? ' class="tk-current"' : '');?>>
                <a href="paste/show/<?=$child['id'];?>"><?=$child['title'];?></a>
                <small>
                  <a href="paste/download/<?=$child['id'];?>"><?=i18n('Download');?></a>
                  <?php if ($precedent): ?> · <a href="paste/diff/<?=$precedent;?>"><?=i18n('Differences');?></a><?php endif; ?>
                </small>
              </li>
            <?php endforeach; ?>
          </ol>
        </section>
      <?php endif; ?>

      <section class="tk-card">
        <h2><i class="fas fa-share-alt"></i><?=i18n('Share');?></h2>
        <div class="ps-share">
          <input type="text" readonly="readonly" value="<?=CT_BASEURL;?>paste/show/<?=$id;?>" class="adm-input" onfocus="this.select();" aria-label="<?=i18n('Address of the snippet');?>" />
        </div>
        <p class="ps-side-hint"><?=i18n('A link to one line: click its number.');?></p>
      </section>

      <?php if ($is_admin): ?>
        <form action="<?=getURLbyTags($this->page);?>" method="post" class="tk-card ps-danger" data-confirm="<?=htmlspecialchars(i18n('Delete this paste'));?> ?" onsubmit="return confirm(this.dataset.confirm);">
          <input type="hidden" name="delete-paste" value="<?=$id;?>" />
          <h2><i class="fas fa-shield-alt"></i><?=i18n('Administration');?></h2>
          <button type="submit" class="tk-btn"><i class="far fa-trash-alt"></i><?=i18n('Delete this paste');?></button>
        </form>
      <?php endif; ?>
    </aside>
  </div>
</div>

<script type="text/javascript">
//<![CDATA[
(function () {
  var source = document.querySelector('section.ps-code div.code');
  var copy = document.querySelector('[data-ps-copy]');
  if (!source)
    return;

  copy.addEventListener('click', function () {
    var lines = Array.prototype.map.call(source.querySelectorAll('span.line'), function (line) {
      return line.textContent.replace(/\n$/, '');
    });
    navigator.clipboard.writeText(lines.join('\n')).then(function () {
      var label = copy.querySelector('span'), text = label.textContent;
      label.textContent = copy.dataset.done;
      copy.classList.add('tk-btn-primary');
      setTimeout(function () { label.textContent = text; copy.classList.remove('tk-btn-primary'); }, 1600);
    });
  });
})();
//]]>
</script>
<?php else: ?>
<div class="tk ps">
  <section class="tk-card">
    <div class="tk-empty">
      <i class="fas fa-ghost"></i>
      <p><?=i18n('Error: paste not found.');?></p>
      <p><a href="paste" class="tk-btn"><?=i18n('Back to the snippets');?></a></p>
    </div>
  </section>
</div>
<?php endif; ?>
