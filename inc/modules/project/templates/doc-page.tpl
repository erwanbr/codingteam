<h1><?=i18n('Documentation');?></h1>

<h2 class="wiki"><a href="project/<?=$_dbname;?>/doc/<?=$pagename;?>"><?=$pagename;?></a></h2>

<div class="wiki-menu">
  <a href="project/<?=$_dbname;?>/doc/edit/<?=$pagename;?>" style="background-image: url('public/images/icons/edit.png');height: 18px;display: block;" class="button"><?=i18n('Edit this page');?></a>
  <a href="project/<?=$_dbname;?>/doc/log/<?=$pagename;?>" style="background-image: url('public/images/icons/content.png');height: 18px;display: block;" class="button"><?=i18n('Revision history');?></a>

  <?php if ($wikimenu): ?>
    <div style="font-size: 0.8em;margin-top: 10px;">
      <h3><?=i18n('Page menu');?></h3>
      <ul>
        <?=$wikimenu;?>
      </ul>
    </div>
  <?php endif; ?>
</div>

<div style="min-height: 100px;">
  <?php if (!$islatest): ?>
    <div class="border_left border_right border_top border_bottom background_important" style="width: 60%;margin: 10px;padding: 10px;">
      <?=i18n('Warning: The page you are currently viewing is not the last revision. To view the current version, %(link)s.', 
         array('link' => '<a href="project/'.$_dbname.'/doc/'.$pagename.'">'.i18n('click here').'</a>'));?>
    </div>
  <?php endif; ?>

  <div style="padding: 0px 5px 20px 5px;"><?=$content;?></div>

  <?php if (!$islatest): ?>
    <br />
    <textarea cols="100" rows="20" style="margin-top: 20px;width: 98%;"><?=$contentsource;?></textarea>
  <?php endif; ?>
</div>

<div style="margin-top: 10px;" class="border_top">&nbsp;</div>

<div class="feed">
  <?=$feed_page;?>
  <br />
  <?=$feed_global;?>
</div>