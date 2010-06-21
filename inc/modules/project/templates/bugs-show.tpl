<h1><?=i18n('Bug tracking');?></h1>
<p><a href="project/<?=$_dbname;?>/bugs/add"><?=i18n('» Click here to report a bug on this project.');?></a></p>

<table style="margin-top: 20px;width: 100%;" class="border_top border_bottom border_left border_right">
  <tr>
    <td style="padding-left: 10px;height: 30px;" class="background_important text_title" colspan="4">
      <?=i18n('Bug report #%(bugid)d', array('bugid' => $_bugid));?></td>
  </tr>
  <tr>
    <td style="padding-left: 5px;width: 20%;" class="background_title text_title"><?=i18n('Title:');?></td>
    <td style="padding-left: 5px;width: 80%;" colspan="3">
      <a href="project/<?=$_dbname;?>/bugs/show/<?=$_bugid;?>"><?=$name;?></a></td>
  </tr>
  <tr>
    <td style="padding-left: 5px;width: 20%;" class="background_title text_title"><?=i18n('Date added:');?></td>
    <td style="padding-left: 5px;width: 30%;"><?=i18nDate($datetime, $this->lang);?></td>

    <td style="padding-left: 5px;width: 20%;" class="background_title text_title"><?=i18n('Type:');?></td>
    <td style="padding-left: 5px;width: 30%;"><?=$_type[$bugtype];?></td>
  </tr>
  <tr>
    <td style="padding-left: 5px;width: 20%;" class="background_title text_title"><?=i18n('Status:');?></td>
    <td style="padding-left: 5px;width: 30%;font-weight: bold;"><?=$_status[$bugstatus];?></td>

    <td style="padding-left: 5px;width: 20%;" class="background_title text_title"><?=i18n('Priority:');?></td>
    <td style="padding-left: 5px;width: 30%;font-weight: bold;color: #<?=$colors[$bugpriority];?>;"><?=$_priority[$bugpriority];?></td>
  </tr>
  <tr>
    <td style="padding-left: 5px;width: 20%;" class="background_title text_title"><?=i18n('Affected version:');?></td>
    <td style="padding-left: 5px;width: 30%;"><?=(!empty($version) ? '<a href="project/'.$_dbname.'/bugs/all?nbbugs=30&amp;withversion=1&amp;version='.$version.'">'.$version.'</a>' : '<em>n/a</em>');?></td>

    <td style="padding-left: 5px;width: 20%;" class="background_title text_title"><?=i18n('Milestone:');?></td>
    <td style="padding-left: 5px;width: 30%;"><?=(!empty($milestone) ? '<a href="project/'.$_dbname.'/roadmap">'.$milestone.'</a>' : '<em>n/a</em>');?></td>
  </tr>
  <tr>
    <td style="padding-left: 5px;width: 20%;" class="background_title text_title"><?=i18n('Reported by:');?></td>
    <td style="padding-left: 5px;width: 30%;"><?=$author_nick;?></td>

    <td style="padding-left: 5px;width: 20%;" class="background_title text_title"><?=i18n('Assigned to:');?></td>
    <td style="padding-left: 5px;width: 30%;"><?=$assigned_nick;?></td>
  </tr>
  <tr>
    <td style="padding-left: 5px;width: 20%;vertical-align: top;" class="background_title text_title"><?=i18n('History:');?></td>
    <td style="padding-left: 5px;width: 30%;padding-top: 8px;font-size: 0.80em;vertical-align: top;" class="border_top_light">
      <ul>
        <li style="padding-left: 5px;" class="border_left"><span style="font-size: 1.0em;" class="text_normal">
          <?=$h_create;?></span>
        </li>

        <? foreach ($h_log as $item): ?>
          <?=$item;?>
        <? endforeach; ?>
      </ul>

      <div class="feed" style="background-image: url('public/images/feed.png');">
        <?=$feed;?></div>
    </td>

    <td style="padding-left: 5px;width: 20%;vertical-align: top;" class="background_title text_title"><?=i18n('Attachements:');?></td>
    <td style="padding-left: 5px;width: 30%;font-size: 0.80em;vertical-align: top;" class="border_top_light">
      <? if ($is_logged && $bugstatus != 'rejected'): ?>
        <form action="<?=getURLbyTags($this->page);?>" enctype="multipart/form-data" method="post">
          <p>
            <strong><?=i18n('Add a file:');?></strong><br />
            <input type="file" name="upload" style="margin-right: 10px;" />
            <input type="submit" class="submit" value="<?=i18n('Ok');?>" />
          </p>
        </form>

        <form action="<?=getURLbyTags($this->page);?>" method="post">
          <p style="margin-top: 5px;padding-bottom: 10px;" class="border_bottom">
            <strong><?=i18n('Add a paste:');?></strong><br />
            <?=i18n('Enter the paste id: ');?><input type="text" name="pasteid" style="margin-right: 10px;width: 40px;" />
            <input type="submit" class="submit" value="<?=i18n('Ok');?>" />
          </p>
        </form>
      <? endif; ?>

      <table class="bugs-attachements">
        <? foreach ($attachements as $attach): ?>
          <tr>
            <td class="logo <?=$attach['cl'];?>"><img src="<?=$attach['icon'];?>" alt="attachement" /></td>
            <td class="<?=$attach['cl'];?>">
              <?=i18n('%(attach)s by %(nick)s', array('attach' => $attach['attach'], 'nick' => $attach['nick']));?><br />
              <?=i18n('Added on %(date)s', array('date' => '<em>'.$attach['date'].'</em>'));?>
            </td>

            <? if ($is_projectadmin): ?>
              <td class="delete <?=$attach['cl'];?>">
                <form action="<?=getURLbyTags($this->page);?>" method="post">
                  <p style="padding:0;margin:0;">
                    <input type="hidden" name="delete-attachement-<?=$attach['type'];?>" value="<?=$attach['id'];?>" />
                    <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin: 0;float: right;"
                     onclick="javascript: return confirm('<?=i18n('Do you really want to delete this attachement?');?>');" />
                  </p>
                </form>
              </td>
            <? endif; ?>
          </tr>
        <? endforeach; ?>
      </table>
    </td>
  </tr>
  <tr>
    <td colspan="4" class="border_top_light">
      <div style="display: table;table-layout: fixed;width: 100%;">
        <div style="display: table-row;">
          <div style="display: table-cell;"><?=$bug_msg;?></div>
        </div>
      </div>
    </td>
  </tr>
</table>

<? if ($is_projectadmin): ?>
  <div class="adminbox">
    <h3><?=i18n('Edit this report informations');?></h3>
    
    <? if (is_string($form_error)): ?>
      <em><?=$form_error;?></em>
    <? endif; ?>

    <form action="<?=getURLbyTags($this->page);?>" method="post">
      <p style="position: absolute;margin-top: 0px;">
        <strong><?=i18n('Type:');?></strong><br />
        <select name="type" style="margin-bottom: 5px;width: 205px;">
          <? foreach ($_type as $key => $value): ?>
            <? if ($key == $bugtype): ?>
              <option value="<?=$key;?>" selected="selected"><?=$value;?></option>
            <? else: ?>
              <option value="<?=$key;?>"><?=$value;?></option>
            <? endif; ?>
          <? endforeach; ?>
        </select><br />

        <strong><?=i18n('Status:');?></strong><br />
        <select name="status" style="margin-bottom: 5px;width: 205px;">
          <? foreach ($_status as $key => $value): ?>
            <? if ($key == $bugstatus): ?>
              <option value="<?=$key;?>" selected="selected"><?=$value;?></option>
            <? else: ?>
              <option value="<?=$key;?>"><?=$value;?></option>
            <? endif; ?>
          <? endforeach;?>
        </select><br />

        <strong><?=i18n('Version:');?></strong><br />
        <select name="version" style="margin-bottom: 5px;width: 205px;">
          <? foreach ($versions as $key): ?>
            <? if ($key['version'] == $adm_version): ?>
              <option value="<?=$key['version'];?>" selected="selected"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <? else: ?>
              <option value="<?=$key['version'];?>"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <? endif; ?>
          <? endforeach; ?>
        </select>
      </p>
      <p style="position: relative;margin-left: 300px;">
        <strong><?=i18n('Assign to:');?></strong><br />
        <select name="assignto" style="margin-bottom: 5px;width: 205px;">
          <? foreach ($_admins as $admin): ?>
            <? if ($admin[0] == $curassign): ?>
              <option value="<?=$admin[0];?>" selected="selected"><?=$admin[1];?></option>
            <? else: ?>
              <option value="<?=$admin[0];?>"><?=$admin[1];?></option>
            <? endif; ?>
          <? endforeach; ?>
        </select><br />

        <strong><?=i18n('Priority:');?></strong><br />
        <select name="priority" style="margin-bottom: 5px;width: 205px;">
          <? foreach ($_priority as $key => $value): ?>
            <? if ($key == $bugpriority): ?>
              <option value="<?=$key;?>" selected="selected"><?=$value;?></option>
            <? else: ?>
              <option value="<?=$key;?>"><?=$value;?></option>
            <? endif; ?>
          <? endforeach; ?>
        </select><br />

        <strong><?=i18n('Milestone:');?></strong><br />
        <select name="milestone" style="margin-bottom: 5px;width: 205px;">
          <? foreach ($milestones as $key): ?>
            <? if ($key['version'] == $adm_milestone): ?>
              <option value="<?=$key['version'];?>" selected="selected"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <? else: ?>
              <option value="<?=$key['version'];?>"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <? endif; ?>
          <? endforeach; ?>
        </select>
      </p>
      <p>
        <input class="submit" type="submit" value="<?=i18n('Edit this report');?>" />
      </p>
    </form>

    <h3><?=i18n('Delete this bug report');?></h3>
    <form action="<?=getURLbyTags($this->page);?>" method="post">
      <p style="padding:0;margin:0;">
        <input type="hidden" name="delete" value="" />
        <input type="submit" class="submit" value="<?=i18n('Delete');?>"
         onclick="javascript: return confirm('<?=i18n('Do you really want to delete this bug report?');?>');" />
      </p>
    </form>
  </div>
<? endif; ?>

<? foreach ($answers as $answer): ?>
  <table style="width: 100%;margin-top: 20px;" class="border_top border_bottom border_left border_right" id="a<?=$answer['id'];?>">
    <tr>
      <td style="padding-left: 10px;width: 100%;height: 30px;" class="background_important" colspan="2">
        <a href="project/<?=$_dbname;?>/bugs/show/<?=$_bugid;?>#a<?=$answer['id'];?>">
          <strong><?=$answer['name'];?></strong></a> - <em><?=$answer['date'];?></em>
      </td>
    </tr>
    <tr>
      <td style="padding-left: 5px;width: 25%;vertical-align: top;" class="border_right">
        <?=$answer['user_infos'];?>

        <? if ($is_projectadmin): ?>
          <form action="<?=getURLbyTags($this->page);?>" method="post">
            <p style="padding:0;margin:0;">
              <input type="hidden" name="delete-answer" value="<?=$answer['id'];?>" />
              <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;"
               onclick="javascript: return confirm('<?=i18n('Do you really want to delete this answer?');?>');" />
            </p>
          </form>
        <? endif; ?>
      </td>
      <td style="padding-left: 5px;width: 75%;vertical-align: top;">
        <div style="display: table;table-layout: fixed;width: 100%;">
          <div style="display: table-row;">
            <div style="display: table-cell;"><?=$answer['text'];?></div>
          </div>
        </div>
      </td>
    </tr>
  </table>
<? endforeach; ?>

<? if ($bugstatus == 'rejected'): ?>
  <table style="width: 100%;margin-top: 20px;" class="border_top border_bottom border_left border_right">
    <tr>
      <td style="padding-left: 10px;width: 100%;height: 30px;" class="background_important text_title" colspan="2">
        <strong><?=i18n('This bug has been rejected.');?></strong>
      </td>
    </tr>
  </table>
<? elseif ($bugstatus == 'resolved'): ?>
  <table style="width: 100%;margin-top: 20px;" class="border_top border_bottom border_left border_right">
    <tr>
      <td style="padding-left: 10px;width: 100%;height: 30px;" class="background_important text_title" colspan="2">
        <strong><?=i18n('This bug has been resolved.');?></strong>
      </td>
    </tr>
  </table>
<? endif ;?>

<table style="width: 100%;margin-top: 20px;" class="border_top border_bottom border_left border_right">
  <tr>
    <td style="padding-left: 10px;width: 100%;height: 30px;" class="background_important text_title" colspan="2">
      <strong><?=i18n('Post to this thread');?></strong>
    </td>
  </tr>
  <tr>
    <td style="padding-left: 5px;width: 100%;vertical-align: top;">
      <? if (in_array($bugstatus, array('rejected', 'resolved'))): ?>

        <p>
          <strong><?=i18n('This bug report has been closed by a developer.');?></strong><br />
          <?=i18n("Being resolved or rejected, this report has been closed by a developer, thus you may not need to add an answer (even if you can do it anyway).");?>
        </p>

        <script type="text/javascript">
          document.write("<p class=\"text_title\" onclick=\"javascript:hideorshow();\" style=\"cursor: pointer;\"><?=i18n('Click here to post to this thread');?></p>");
        </script>

        <noscript><hr /></noscript>
      <? endif; ?>

      <div<?=((in_array($bugstatus, array('rejected', 'resolved'))) ? ' id="formconf"' : '');?>>
        <? if (is_string($form_error)): ?>
          <div class="box error"><?=$form_error;?></div>
        <? endif; ?>

        <form action="<?=getURLbyTags($this->page);?>" method="post" id="form">
          <p>
            <input type="hidden" name="answer" value="TRUE" />

            <strong><?=i18n('Title:');?></strong><br />
            <input type="text" style="width:200px;" maxlength="255" name="title" value="<?=$form_title;?>" /><br /><br />

            <strong><?=i18n('Message:');?></strong><br />
            <?=$textview;?><br /><br />

            <? if(!$is_logged): ?>
              <div style="margin: 20px;width: 280px;padding-left: 15px;" class="border_left">
                <strong><?=i18n('Captcha security:');?></strong><br />
                <?=i18n('In order to check you are not a robot, please answer to that simple question:');?><br />

                <div class="justify">
                  <?=$captcha[0];?> + <?=$captcha[1];?>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                  <input type="text" style="width:40px;" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" />
                  <input type="text" name="captcha_" value="<?=$captcha[2];?>" class="captcha" />
                </div>

                <br /><strong><?=i18n('Nickname:');?></strong><br />
                <input type="text" style="width: 98%;" maxlength="255" name="nickname" value="<?=$form_nick;?>" />
              </div>
            <? endif; ?>

            <input class="submit" type="submit" value="<?=i18n('Send!');?>" />
          </p>
        </form>
      </div>
    </td>
  </tr>
</table>