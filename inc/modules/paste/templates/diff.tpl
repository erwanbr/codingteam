<div class="tk ps">
  <nav class="tk-crumbs">
    <a href="paste"><?=i18n('Snippets');?></a><span class="tk-crumbs-sep">/</span>
    <a href="paste/show/<?=$second_id;?>"><?=$title;?></a><span class="tk-crumbs-sep">/</span><span><?=i18n('Differences');?></span>
  </nav>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=$title;?></h1>
      <p><?=$infos;?></p>
    </div>
    <div class="tk-head-actions">
      <span class="adm-pill adm-pill-on">+<?=$added;?></span>
      <span class="adm-pill adm-pill-off">−<?=$removed;?></span>
    </div>
  </header>

  <section class="ps-code ps-diff">
    <div class="ps-code-bar">
      <a href="paste/show/<?=$first_id;?>"><i class="fas fa-minus"></i><?=$first_title;?></a>
      <i class="fas fa-long-arrow-alt-right"></i>
      <a href="paste/show/<?=$second_id;?>"><i class="fas fa-plus"></i><?=$title;?></a>
    </div>
    <div class="ps-diff-body"><?=$diff;?></div>
  </section>
</div>
