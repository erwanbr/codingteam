    <h1><?=i18n('Documentation');?></h1>
    <h2><a href="project/<?=$_dbname;?>/doc/<?=$pagename;?>"><?=$pagename;?></a></h2>

    <div class="wiki-menu">
      <a href="project/<?=$_dbname;?>/doc/edit/<?=$pagename;?>">
        <span style="background-image: url('public/images/icons/actions/gtk-edit.png');" class="button"><?=i18n('Edit this page');?></span></a>

      <a href="project/<?=$_dbname;?>/doc/log/<?=$pagename;?>">
        <span style="background-image: url('public/images/icons/apps/logviewer.png');" class="button"><?=i18n('Revision history');?></span></a>

      <? if ($wikimenu): ?>
        <div style="font-size: 0.8em;margin-top: 10px;">
          <h3><?=i18n('Page menu');?></h3>
          <ul>
            <?=$wikimenu;?>
          </ul>
        </div>
      <? endif; ?>
    </div>

    <div style="min-height: 100px;">
      <? if (!$islatest): ?>
        <div class="border_left border_right border_top border_bottom background_important" style="width: 60%;margin: 10px;padding: 10px;">
          <?=i18n('Warning: The page you are currently viewing is not the last revision. To view the current version, %(link)s.', 
             array('link' => '<a href="project/'.$_dbname.'/doc/'.$pagename.'">'.i18n('click here').'</a>'));?>
        </div>
      <? endif; ?>

      <?=$content;?>

      <? if (!$islatest): ?>
        <br />
        <textarea cols="100" rows="20" style="margin-top: 20px;width: 98%;"><?=$contentsource;?></textarea>
      <? endif; ?>
    </div>

    <div style="margin-top: 10px;" class="border_top">&nbsp;</div>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed_page;?></div>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed_global;?></div>