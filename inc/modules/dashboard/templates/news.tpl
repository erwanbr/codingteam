<?php require_once(CT_BASEDIR.'/inc/modules/dashboard/nav.php'); ?>
<?php $pm_edit = ($_view != 'default'); ?>
<div class="tk adm pm">
  <?php if ($pm_edit): ?>
    <nav class="tk-crumbs">
      <a href="dashboard"><?=i18n('Dashboard');?></a><span class="tk-crumbs-sep">/</span>
      <a href="dashboard/edit/<?=$dbname;?>"><?=$prjname;?></a><span class="tk-crumbs-sep">/</span>
      <a href="dashboard/news/<?=$dbname;?>"><?=i18n('News');?></a><span class="tk-crumbs-sep">/</span>
      <span><?=$name;?></span>
    </nav>
    <header class="tk-head">
      <div class="tk-head-title">
        <h1><?=i18n('Edit %(name)s', array('name' => $name));?></h1>
      </div>
      <div class="tk-head-actions">
        <a class="tk-btn" href="dashboard/news/<?=$dbname;?>"><i class="fas fa-arrow-left"></i><?=i18n('All the news');?></a>
      </div>
    </header>
  <?php else: ?>
    <?=pm_crumbs($dbname, $prjname, i18n('News'));?>
    <header class="tk-head">
      <div class="tk-head-title">
        <h1><?=i18n('News');?></h1>
        <p><?=i18n('Tell the users what is new.');?></p>
      </div>
      <div class="tk-head-actions">
        <a class="tk-btn tk-btn-primary" href="dashboard/news/<?=$dbname;?>#pm-write"><i class="fas fa-pen"></i><?=i18n('Write a post');?></a>
      </div>
    </header>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <?php if (!$pm_edit): ?>
        <section class="tk-card">
          <h2><i class="fas fa-newspaper"></i><?=i18n('Posts');?><span class="tk-count"><?=count($news);?></span></h2>
          <?php if ($news): ?>
            <div class="adm-rows">
              <?php foreach ($news as $v): ?>
                <div class="adm-row pm-download">
                  <span class="adm-module-icon"><i class="far fa-newspaper"></i></span>
                  <span class="pm-feature-text">
                    <a href="<?=$v['link'];?>"><strong><?=$v['title'];?></strong></a>
                    <small><?=$v['date'];?> · <a href="users/show/<?=$v['author'];?>">@<?=$v['author'];?></a></small>
                  </span>
                  <span class="pm-admin-actions">
                    <a class="ms-icon-btn" href="dashboard/news/<?=$dbname;?>/?edit=<?=$v['id'];?>" title="<?=i18n('Edit');?>" aria-label="<?=i18n('Edit');?>"><i class="fas fa-pen"></i></a>
                    <form action="<?=getURLbyTags($this->page);?>" method="post" onsubmit="return confirm('<?=i18n('Do you really want to delete this post?');?>');">
                      <input type="hidden" name="id" value="<?=$v['id'];?>" />
                      <input type="hidden" name="delete-post" value="valid" />
                      <button type="submit" class="ms-icon-btn adm-danger" title="<?=i18n('Delete');?>" aria-label="<?=i18n('Delete');?>"><i class="far fa-trash-alt"></i></button>
                    </form>
                  </span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="tk-empty"><i class="fas fa-newspaper"></i><p><?=i18n('No post yet.');?></p></div>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <form action="" method="post" id="form" class="tk-card pm-add">
        <h2 id="pm-write"><i class="fas fa-pen"></i><?=($pm_edit ? i18n('Post') : i18n('Add a new post'));?></h2>
        <label class="fm-field">
          <span class="fm-label"><?=i18n('Title');?></span>
          <input type="text" maxlength="255" name="title" value="<?=$title;?>" required="required" class="adm-input" />
        </label>
        <div class="fm-field">
          <span class="fm-label"><?=i18n('Content');?></span>
          <?=$textview;?>
        </div>
        <div class="fm-actions">
          <?php if ($pm_edit): ?><a class="tk-btn" href="dashboard/news/<?=$dbname;?>"><?=i18n('Cancel');?></a><?php endif; ?>
          <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=($pm_edit ? i18n('Save the post') : i18n('Publish the post'));?></button>
        </div>
      </form>
    </div>

    <aside class="tk-side">
      <?=pm_side_nav($dbname, $prjname, 'news');?>
    </aside>
  </div>
</div>
