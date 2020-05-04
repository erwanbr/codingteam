<h1><?=i18n('Documentation');?></h1>

<?php if (!$islatest): ?>
  <div class="information_box">
    <?=i18n('Warning: The page you are currently viewing is not the last revision. To view the current version, %(link)s.', 
       array('link' => '<a href="project/'.$_dbname.'/doc/'.$pagename.'">'.i18n('click here').'</a>'));?>
  </div>
<?php endif; ?>

<h2 class="wiki"><a href="project/<?=$_dbname;?>/doc/<?=$pagename;?>"><?=$pagename;?></a></h2>

<div class="wiki-menu">
  <?php if ($wikimenu): ?>
    <ul>
      <?=$wikimenu;?>
    </ul>
  <?php endif; ?>
  <ul class="actiontools">
    <li><a href="project/<?=$_dbname;?>/doc/edit/<?=$pagename;?>"><i class="fas fa-edit fa-fw"></i><?=i18n('Edit this page');?></a></li>
    <li><a href="project/<?=$_dbname;?>/doc/log/<?=$pagename;?>"><i class="fas fa-history fa-fw"></i><?=i18n('Revision history');?></a></li>
  </ul>
  <div class="feed">
    <?=$feed_page;?>
    <br />
    <?=$feed_global;?>
  </div>
  </div>

<div class="usertextcontent">
  <?=$content;?>

  <?php if (!$islatest): ?>
    <br />
    <textarea cols="100" rows="20" style="margin-top: 20px;width: 98%;"><?=$contentsource;?></textarea>
  <?php endif; ?>
</div>


