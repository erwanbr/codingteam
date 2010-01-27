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
      <? if ($_is_projectadmin): ?>
        <td style="width: 10%;" class="background_minor <?=$admin_css;?>">&nbsp;</td>
      <? endif; ?>
    </tr>
    <? foreach ($admins as $admin): ?>
      <tr>
        <td class="background_minor <?=$admin['css'];?>"><a href="users/show/<?=$admin['nick'];?>"><?=$admin['nick'];?></a></td>
        <td class="background_minor <?=$admin['css'];?>"><?=$admin['role'];?></td>
        <? if ($_is_projectadmin): ?>
          <td class="background_minor <?=$admin['css'];?>">
            <form action="<?=getURLbyTags($this->page);?>" method="post">
              <p style="padding:0;margin:0;">
                <input type="hidden" name="delete-admin" value="<?=$admin['nick'];?>" />
                <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;" />
              </p>
            </form>
          </td>
        <? endif; ?>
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
    <li><strong><?=i18n('Project administration:');?></strong>
      <a href="projects/add/<?=$_dbname;?>"><?=i18n('Edit');?></a> -
      <a href="projects/delete/<?=$_dbname;?>"><?=i18n('Delete');?></a>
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

<? if ($_is_projectadmin): ?>
  <div class="adminbox">
    <? if (is_string($form_error)): ?>
      <em><?=$form_error;?></em>
    <? endif; ?>

    <? if ($has_versions): ?>
      <h3><?=i18n('Versions');?></h3>

      <? foreach ($adm_versions as $version): ?>
        <form action="<?=getURLbyTags($this->page);?>" method="post">
          <table style="width: 60%;">
            <tr>
              <td style="width: 20%;"><?=$version['version'];?></td>
              <td style="width: 200px;">
                <input type="hidden" name="version-currentname" value="<?=$version['version'];?>" />
                <select name="status" style="width: 150px;">
                  <? foreach ($available_status as $key => $value): ?>
                    <option value="<?=$key;?>" <?=(($key == $version['status']) ? 'selected="selected"' : '');?>><?=$value;?></option>
                  <? endforeach; ?>
                </select>
              </td>
              <td style="width: 75px;">
                <input type="text" name="posid" value="<?=$version['posid'];?>" style="width: 25px;" />
              </td>
              <td>
                <input type="submit" value="<?=i18n('Edit');?>" style="font-weight: bold;" class="submit"/>
                <input type="submit" value="<?=i18n('Delete');?>" name="delete" class="submit"
                  onclick="javascript: return confirm('<?=i18n('Do you really want to delete this version?\n'.
                  'In CodingTeam, a lot of content depends on a version, so, if you delete a linked version, '.
                  'some of your content will be broken.');?>');" />
              </td>
            </tr>
          </table>
        </form>
      <? endforeach; ?>
    <? endif; ?>

    <h3><?=i18n('Add a version');?></h3>
    <form action="<?=getURLbyTags($this->page);?>" method="post">
      <table style="width: 60%;">
        <tr>
          <td>
            <strong><?=i18n('Version: ');?></strong><br />&nbsp;
            <input type="text" name="version" maxlength="15" style="margin-bottom: 5px;width: 200px;" />
          </td>
          <td>
            <strong><?=i18n('Status: ');?></strong><br />&nbsp;
            <select name="status" style="margin-bottom: 5px;width: 205px;margin-right: 40px;">
              <? foreach ($available_status as $key => $value): ?>
                <option value="<?=$key;?>"><?=$value;?></option>
              <? endforeach; ?>
            </select>
          </td>
          <td>
            &nbsp;<br />&nbsp;
            <input style="width: 200px;" class="submit" type="submit" value="<?=i18n('Add this version');?>" />
          </td>
        </tr>
      </table>
    </form>

    <h3><?=i18n('Add an administrator');?></h3>
    <form action="<?=getURLbyTags($this->page);?>" method="post">
      <table style="width: 60%;">
        <tr>
          <td>
            <strong><?=i18n('Nickname: ');?></strong><br />&nbsp;
            <input type="text" name="nickname" style="margin-bottom: 5px;width: 200px;" />
          </td>
          <td>
            <strong><?=i18n('Role: ');?></strong><br />&nbsp;
            <select name="role" style="margin-bottom: 5px;width: 205px;margin-right: 40px;" onchange="javascript:change_role_powers();" id="rolesetter">
              <? foreach ($working as $key => $value): ?>
                <option value="<?=$key;?>"><?=$value;?></option>
              <? endforeach; ?>
            </select>
          </td>
          <td>
            &nbsp;<br />&nbsp;
            <input style="width: 200px;" class="submit" type="submit" value="<?=i18n('Add this admin');?>" />
          </td>
        </tr>
      </table>

      <div class="timelineconf" style="width: 65em;">
        <p>
          <strong><?=i18n('Granted powers:');?></strong><br />

          <label><input type="checkbox" id="adm_chk_project" name="project" checked="checked" />&nbsp;<?=i18n('Edit/delete the project');?></label>
          <label><input type="checkbox" id="adm_chk_commit" name="commit" checked="checked" />&nbsp;<?=i18n('Code commits');?></label>
          <label><input type="checkbox" id="adm_chk_version" name="version" checked="checked" />&nbsp;<?=i18n('Add/edit/delete a version');?></label>
          <label><input type="checkbox" id="adm_chk_download" name="download" checked="checked" />&nbsp;<?=i18n('Add/edit/delete a download');?></label>
          <label><input type="radio" id="adm_chk_bug_f" name="bug" value="full" checked="checked" />&nbsp;<?=i18n('Edit/delete a bug report');?></label>
          <label><input type="radio" id="adm_chk_bug_b" name="bug" value="basic" />&nbsp;<?=i18n('Edit a bug report');?></label>
          <label><input type="checkbox" id="adm_chk_translate" name="translate" checked="checked" />&nbsp;<?=i18n('Import/export translation files');?></label>
          <label><input type="checkbox" id="adm_chk_translatereset" name="translate-reset" checked="checked" />&nbsp;<?=i18n('Delete all translated files');?></label>
          <label><input type="radio" id="adm_chk_news_f" name="news" value="full" checked="checked" />&nbsp;<?=i18n('Add/edit/delete a news');?></label>
          <label><input type="radio" id="adm_chk_news_b" name="news" value="basic" />&nbsp;<?=i18n('Add/edit a news');?></label>
          <label><input type="radio" id="adm_chk_forum_f" name="forum" value="full" checked="checked" />&nbsp;<?=i18n('Edit/close/delete a topic');?></label>
          <label><input type="radio" id="adm_chk_forum_b" name="forum" value="basic" />&nbsp;<?=i18n('Edit a topic');?></label>
          <label><input type="checkbox" id="adm_chk_chatroom" name="chatroom" checked="checked" />&nbsp;<?=i18n('Add/delete a chatroom');?></label>
          <label><input type="checkbox" id="adm_chk_screenshot" name="screenshot" checked="checked" />&nbsp;<?=i18n('Add/delete a screenshot');?></label>
        </p>
      </div>
    </form>
  </div>
<? endif; ?>

<h2><?=i18n('Description of the project');?></h2>
<?=$_text;?>