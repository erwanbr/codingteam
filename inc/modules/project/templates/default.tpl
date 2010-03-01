<div style="float: right;padding-left: 5px;margin-left: 5px;padding-right: 5px;width: 40%;" class="background_minor border_bottom border_left">
  <a href="api/project/<?=$_dbname;?>">
    <span style="background-image: url('public/images/icons/mimetypes/text-html.png');" class="button"><?=i18n('OpenForge API');?></span></a>
  <? if ($donation): ?>
    <a href="https://www.paypal.com/cgi-bin/webscr?cmd=_donations&amp;business=<?=$donation['id'];?>&amp;item_name=<?=$_name;?>%20Donation&amp;no_shipping=1&amp;no_note=1&amp;tax=0&amp;currency_code=<?=$donation['cur'];?>&amp;bn=PP%2dDonationsBF&amp;charset=UTF%2d8">
      <span style="background-image: url('public/images/icons/mimetypes/application-certificate.png');" class="button"><?=i18n('Make a donation');?></span></a>
  <? endif; ?>
  <hr />
  <strong><?=i18n('Project administrators');?></strong>
  <table style="padding-left: 10px;width: 100%;">
    <tr>
      <td style="width: 65%;" class="background_minor <?=$admin_css;?>"><a href="users/show/<?=$_username;?>"><?=$_username;?></a></td>
      <td class="background_minor <?=$admin_css;?>"><?=i18n('Project leader');?></td>
    </tr>
    <? foreach ($admins as $admin): ?>
      <tr>
        <td class="background_minor border_bottom_dotted"><a href="users/show/<?=$admin['nick'];?>"><?=$admin['nick'];?></a></td>
        <td class="background_minor border_bottom_dotted"><?=$admin['role'];?></td>
      </tr>
    <? endforeach; ?>
  </table>
</div>

<h1><?=$_name;?></h1>
<a href="<?=$logourl;?>">
  <img src="<?=$logourl;?>" alt="<?=$_dbname;?>" style="float: left;width: 80px;height: 80px;margin: 10px;padding-right: 20px;" /></a>

<ul>
  <li><?=i18n('Project initiator: ');?><a href="users/show/<?=$_username;?>"><strong><?=$_username;?></strong></a></li>
  <li><?=i18n('Added: ');?><strong><?=$_date;?></strong></li>
  <li><?=i18n('Category: ').$_categories;?></li>
  <li><?=i18n('License: ');?><a href="projects/browse/license/<?=$_license;?>"><strong><?=$_license_name;?></strong></a></li>
  <li><?=i18n('Overall downloads number: ');?><strong><?=$_downloads;?></strong></li>
</ul>

<h2><?=i18n('Technical specifications');?></h2>
<div class="toolbuttons">
  <a href="project/<?=$_dbname;?>/bugs/add" class="tbugs"><?=i18n('Report a bug');?></a>
  <a href="project/<?=$_dbname;?>/forum/add" class="tforum"><?=i18n('Post a new topic');?></a>
</div>

<ul>
  <li><?=i18n('Language(s): ');?>
    <? foreach ($_languages as $lang): ?>
      <a href="projects/browse/language/<?=$lang[0];?>"><strong><?=$lang[1];?></strong></a> 
    <? endforeach; ?>
  </li>

  <li><?=i18n('Available translation(s): ');?>
    <? foreach ($_translations as $lang): ?>
      <a href="projects/browse/translation/<?=$lang[0];?>"><strong><?=$lang[1];?></strong></a> 
    <? endforeach; ?>
  </li>

  <li><?=i18n('Targeted system(s): ');?>
    <? if (is_string($_systems)): ?>
      <a href="projects/browse/system/all"><strong><?=$_systems;?></strong></a>
    <? else: ?>
      <? foreach ($_systems as $system): ?>
        <a href="projects/browse/system/<?=$system[0];?>"><strong><?=$system[1];?></strong></a> 
      <? endforeach; ?>
    <? endif; ?>
  </li>

  <li><?=i18n('Tag(s): ');?>
    <? foreach ($_tags as $tag): ?>
      <a href="projects/browse/tags/<?=$tag[0];?>" class="ptag"><strong><?=$tag[1];?></strong></a> 
    <? endforeach; ?>
  </li>

  <li><?=i18n('Popularity: ');?>
    <strong><?=$_popcon_pop;?>%</strong>
    <span class="text_special">#<?=$_popcon_pos;?></span>
  </li>

  <? if ($_is_projectadmin): ?>
    <li>
      <strong><?=i18n('Project administration:');?></strong>
      <a href="project/<?=$_dbname;?>/admin"><?=i18n('Versions/Features');?></a> -
      <a href="project/<?=$_dbname;?>/accessrights"><?=i18n('Access rights');?></a> -
      <a href="projects/add/<?=$_dbname;?>"><?=i18n('Edit the project');?></a> -
      <a href="projects/delete/<?=$_dbname;?>"><?=i18n('Delete the project');?></a>
    </li>
  <? endif; ?>
</ul>

<div class="center">
  <? if ($laststable): ?>
    <?=i18n('Latest stable version: %(version)s', array('version' =>
    '<a href="project/'.$_dbname.'/bugs/all?nbbugs=30&withversion=1&version='.$laststable[0]['version'].'"><strong>'.$laststable[0]['version'].'</strong></a>'));?>
  <? endif; ?>

  <? if ($laststable && $lastdev): ?>
     - 
  <? elseif (!$laststable && !$lastdev): ?>
    <?=i18n('No versions found!');?>
  <? endif; ?>

  <? if ($lastdev): ?>
    <?=i18n('Latest development version: %(version)s', array('version' =>
    '<a href="project/'.$_dbname.'/bugs/all?nbbugs=30&withversion=1&version='.$lastdev[0]['version'].'"><strong>'.$lastdev[0]['version'].'</strong></a>'));?>
  <? endif; ?>
</div>

<h2><?=i18n('Description of the project');?></h2>
<?=$_text;?>