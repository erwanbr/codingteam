<h1><?=i18n('Bug tracking');?></h1>

<?php if ($is_projectadmin): ?>
  <?php if (is_string($form_error)): ?>
    <div class="box error"><?=$form_error;?></div>
  <?php endif; ?>
<?php endif; ?>

<div class="feed" style="font-weight: normal;float: right;"><?=$feed;?></div>

<p class="spacer" style="clear: both;height: 0px;">&nbsp;</p>

<table style="margin-top: 20px;width: 100%;" class="border_top border_bottom border_left border_right">
<?php if ($is_projectadmin): ?>
  <form action="<?=getURLbyTags($this->page);?>" method="post">
<?php endif; ?>
  <thead>
    <tr>
      <th colspan="4" style="padding: 5px;font-size: 1.1em;"><a href="project/<?=$_dbname;?>/bugs/show/<?=$_bugid;?>">#<?=$_bugid;?></a> – <?=$name;?></th>
    </tr>
  </thead>
  <tbody>
  <tr>
    <td style="padding-left: 5px;width: 17%;" class="background_title text_title"><?=i18n('Date added:');?></td>
    <td style="padding-left: 5px;width: 33%;" class="background_title"><?=i18nDate($datetime, $this->lang);?></td>

    <td style="padding-left: 5px;width: 17%;" class="background_title text_title"><?=i18n('Type:');?></td>
    <td style="padding-left: 5px;width: 33%;" class="background_title">
      <?php if ($is_projectadmin): ?>
        <select name="type" style="width: 205px;margin: 0px;">
          <?php foreach ($_type as $key => $value): ?>
            <?php if ($key == $bugtype): ?>
              <option value="<?=$key;?>" selected="selected"><?=$value;?></option>
            <?php else: ?>
              <option value="<?=$key;?>"><?=$value;?></option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>
      <?php else: ?>
        <?=$_type[$bugtype];?>
      <?php endif; ?>
    </td>
  </tr>
  <tr>
    <td style="padding-left: 5px;" class="background_title text_title"><?=i18n('Status:');?></td>
    <td style="padding-left: 5px;font-weight: bold;" class="background_title">
      <?php if ($is_projectadmin): ?>
        <select name="status" style="width: 205px;margin: 0px;">
          <?php foreach ($_status as $key => $value): ?>
            <?php if ($key == $bugstatus): ?>
              <option value="<?=$key;?>" selected="selected"><?=$value;?></option>
            <?php else: ?>
              <option value="<?=$key;?>"><?=$value;?></option>
            <?php endif; ?>
          <?php endforeach;?>
        </select>
      <?php else: ?>
        <?=$_status[$bugstatus];?>
      <?php endif; ?>
    </td>

    <td style="padding-left: 5px;" class="background_title text_title"><?=i18n('Priority:');?></td>
    <td style="padding-left: 5px;font-weight: bold;color: #<?=$colors[$bugpriority];?>;" class="background_title">
      <?php if ($is_projectadmin): ?>
        <select name="priority" style="width: 205px;margin: 0px;">
          <?php foreach ($_priority as $key => $value): ?>
            <?php if ($key == $bugpriority): ?>
              <option value="<?=$key;?>" selected="selected"><?=$value;?></option>
            <?php else: ?>
              <option value="<?=$key;?>"><?=$value;?></option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>
        &#x25CF;
      <?php else: ?>
        <?=$_priority[$bugpriority];?>
      <?php endif; ?>
    </td>
  </tr>
  <tr>
    <td style="padding-left: 5px;" class="background_title text_title"><?=i18n('Affected version:');?></td>
    <td style="padding-left: 5px;" class="background_title">
      <?php if ($is_projectadmin): ?>
        <select name="version" style="width: 205px;margin: 0px;">
          <?php foreach ($versions as $key): ?>
            <?php if ($key['version'] == $adm_version): ?>
              <option value="<?=$key['version'];?>" selected="selected"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <?php else: ?>
              <option value="<?=$key['version'];?>"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>
      <?php else: ?>
        <?=(!empty($version) ? '<a href="project/'.$_dbname.'/bugs/?nbbugs=30&amp;withversion=1&amp;version='.$version.'">'.$version.'</a>' : '<em>n/a</em>');?>
      <?php endif; ?>
    </td>
    <td style="padding-left: 5px;" class="background_title text_title"><?=i18n('Milestone:');?></td>
    <td style="padding-left: 5px;" class="background_title">
      <?php if ($is_projectadmin): ?>
        <select name="milestone" style="width: 205px;margin: 0px;">
          <?php foreach ($milestones as $key): ?>
            <?php if ($key['version'] == $adm_milestone): ?>
              <option value="<?=$key['version'];?>" selected="selected"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <?php else: ?>
              <option value="<?=$key['version'];?>"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>
      <?php else: ?>
        <?=(!empty($milestone) ? '<a href="project/'.$_dbname.'/roadmap">'.$milestone.'</a>' : '<em>n/a</em>');?>
      <?php endif; ?>
    </td>
  </tr>
  <tr>
    <td style="padding-left: 5px;" class="background_title text_title"><?=i18n('Reported by:');?></td>
    <td style="padding-left: 5px;" class="background_title"><?=$author_nick;?></td>

    <td style="padding-left: 5px;" class="background_title text_title"><?=i18n('Assigned to:');?></td>
    <td style="padding-left: 5px;" class="background_title">
      <?php if ($is_projectadmin): ?>
        <select name="assignto" style="width: 205px;margin: 0px;">
          <?php foreach ($_admins as $admin): ?>
            <?php if ($admin[0] == $curassign): ?>
              <option value="<?=$admin[0];?>" selected="selected"><?=$admin[1];?></option>
            <?php else: ?>
              <option value="<?=$admin[0];?>"><?=$admin[1];?></option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>
      <?php else: ?>
        <?=$assigned_nick;?>
      <?php endif; ?>
    </td>
  </tr>
<?php if ($is_projectadmin): ?>
  <tr>
    <td style="padding-left: 5px;" class="background_title text_title"><?=i18n('Save changes:');?></td>
    <td style="padding-left: 5px;" class="background_title">
      <input class="submit" type="submit" value="<?=i18n('Edit this report');?>" style="margin: 0px;" />
    </td>
    </form>
    <td style="padding-left: 5px;" class="background_title text_title"><?=i18n('Delete report:');?></td>
    <td style="padding-left: 5px;" class="background_title">
      <form action="<?=getURLbyTags($this->page);?>" method="post">
        <p style="padding:0;margin:0;">
          <input type="hidden" name="delete" value="" />
          <input type="submit" class="submit" value="<?=i18n('Delete');?>"
           onclick="javascript: return confirm('<?=i18n('Do you really want to delete this bug report?');?>');" style="margin: 0px;" />
        </p>
      </form>
    </td>
  </tr>
<?php endif; ?>
  <tr>
    <td colspan="4" class="border_top_light">
      <div style="display: table;table-layout: fixed;width: 100%;padding: 10px;">
        <div style="display: table-row;">
          <div style="display: table-cell;"><?=$bug_msg;?></div>
        </div>
      </div>
    </td>
  </tr>
  <?php if (count($attachements) == 0 && $bugstatus == 'rejected'): ?>
  <?php else: ?>
  <tr>
    <td style="padding-left: 5px;width: 17%;vertical-align: top;" class="background_title text_title"><?=i18n('Attachements:');?></td>
    <td style="padding: 0;padding-left: 5px;width: 33%;vertical-align: top;" class="border_top_light" colspan="3">
      <table style="width: 100%;margin: 0;">
        <tr>
          <td style="width: 60%;vertical-align: top;padding-right: 10px;padding-top: 0px;">
            <table class="bugs-attachements" style="width: 100%;margin: 0;">
              <?php foreach ($attachements as $attach): ?>
                <tr>
                  <td class="logo <?=$attach['cl'];?>" style="width: 16px;"><img src="<?=$attach['icon'];?>" alt="attachement" /></td>
                  <td class="<?=$attach['cl'];?>">
                    <?=i18n('%(attach)s by %(nick)s', array('attach' => $attach['attach'], 'nick' => $attach['nick']));?><br />
                    <span class="text_minus"><?=i18n('Added on %(date)s', array('date' => '<em>'.$attach['date'].'</em>'));?></span>
                  </td>

                  <?php if ($is_projectadmin): ?>
                    <td class="delete <?=$attach['cl'];?>" style="width: 20px;">
                      <form action="<?=getURLbyTags($this->page);?>" method="post">
                        <p style="padding:0;margin:0;">
                          <input type="hidden" name="delete-attachement-<?=$attach['type'];?>" value="<?=$attach['id'];?>" />
                          <input type="image" src="public/images/icons/delete.png" style="margin: 0;float: right;"
                           onclick="javascript: return confirm('<?=i18n('Do you really want to delete this attachement?');?>');" />
                        </p>
                      </form>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            </table>
          </td>
          <td style="width: 50%;vertical-align: top;padding-left: 10px;font-size: 0.90em;" class="border_left">
            <?php if ($is_logged && $bugstatus != 'rejected'): ?>
              <form action="<?=getURLbyTags($this->page);?>" enctype="multipart/form-data" method="post">
                <p style="margin: 0;">
                  <strong><?=i18n('Add a file:');?></strong><br />
                  <input type="file" name="upload" style="margin-right: 10px;" />
                  <input type="submit" class="submit" value="<?=i18n('Ok');?>" />
                </p>
              </form>

              <form action="<?=getURLbyTags($this->page);?>" method="post">
                <p style="margin-top: 10px;">
                  <strong><?=i18n('Add a paste:');?></strong><br />
                  <?=i18n('Enter the paste id: ');?><input type="text" name="pasteid" style="margin-right: 10px;width: 40px;" />
                  <input type="submit" class="submit" value="<?=i18n('Ok');?>" />
                </p>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      </table>
    </td>
  </tr>
  <?php endif; ?>
</tbody>
</table>


<?php foreach ($h_log as $event): ?>

  <?php if ($event['answer']): ?>
    <table style="width: 100%;margin-top: 20px;" class="border_top border_bottom border_left border_right" id="a<?=$event['answer']['id'];?>">
      <tr>
        <td style="padding-left: 10px;width: 100%;height: 30px;" class="background_important" colspan="2">
          <a href="project/<?=$_dbname;?>/bugs/show/<?=$_bugid;?>#a<?=$event['answer']['id'];?>">
            <strong><?=$event['answer']['name'];?></strong></a> - <em><?=$event['answer']['date'];?></em>
        </td>
      </tr>
      <tr>
        <td style="padding-left: 5px;width: 25%;vertical-align: top;" class="border_right">
          <?=$event['answer']['user_infos'];?>

          <?php if ($is_projectadmin): ?>
            <form action="<?=getURLbyTags($this->page);?>" method="post">
              <p style="margin-top: 10px;margin-left: 2px;">
                <input type="hidden" name="delete-answer" value="<?=$event['answer']['id'];?>" />
                <input type="image" src="public/images/icons/delete.png" style="margin:0;"
                 onclick="javascript: return confirm('<?=i18n('Do you really want to delete this answer?');?>');" />
              </p>
            </form>
          <?php endif; ?>
        </td>
        <td style="padding-left: 5px;width: 75%;vertical-align: top;">
          <div style="display: table;table-layout: fixed;width: 100%;">
            <div style="display: table-row;">
              <div style="display: table-cell;"><?=$event['answer']['text'];?></div>
            </div>
          </div>
        </td>
      </tr>
    </table>
  <?php else: ?>
    <table style="width: 100%;margin-top: 20px;" class="border_top border_bottom border_left border_right">
      <tr>
        <td style="padding-left: 10px;width: 100%;height: 30px;" class="background_important" colspan="2">
          <strong><?=$event['nick'];?></strong> <?=i18n('edited this bug')?> - <em><?=$event['date'];?></em>
        </td>
      </tr>
      <tr>
        <td style="padding-left: 20px;width: 75%;vertical-align: top;">
          <ul>
            <?=$event['modifications']?>
          </ul>
        </td>
      </tr>
    </table>
  <?php endif; ?>

<?php endforeach; ?>

<?php if ($bugstatus == 'rejected'): ?>
  <table style="width: 100%;margin-top: 20px;" class="border_top border_bottom border_left border_right">
    <tr>
      <td style="padding-left: 10px;width: 100%;height: 30px;" class="background_important text_title" colspan="2">
        <strong><?=i18n('This bug has been rejected.');?></strong>
      </td>
    </tr>
  </table>
<?php elseif ($bugstatus == 'resolved'): ?>
  <table style="width: 100%;margin-top: 20px;" class="border_top border_bottom border_left border_right">
    <tr>
      <td style="padding-left: 10px;width: 100%;height: 30px;" class="background_important text_title" colspan="2">
        <strong><?=i18n('This bug has been resolved.');?></strong>
      </td>
    </tr>
  </table>
<?php endif ;?>

<table style="width: 100%;margin-top: 20px;" class="border_top border_bottom border_left border_right">
  <tr>
    <td style="padding-left: 10px;width: 100%;height: 30px;" class="background_important text_title" colspan="2">
      <strong><?=i18n('Post to this thread');?></strong>
    </td>
  </tr>
  <tr>
    <td style="padding-left: 5px;width: 100%;vertical-align: top;">
      <?php if (in_array($bugstatus, array('rejected', 'resolved'))): ?>

        <p>
          <strong><?=i18n('This bug report has been closed by a developer.');?></strong><br />
          <?=i18n("Being resolved or rejected, this report has been closed by a developer, thus you may not need to add an answer (even if you can do it anyway).");?>
        </p>

        <script type="text/javascript">
          document.write("<p class=\"text_title\" onclick=\"javascript:hideorshow();\" style=\"cursor: pointer;\"><?=i18n('Click here to post to this thread');?></p>");
        </script>

        <noscript><hr /></noscript>
      <?php endif; ?>

      <div<?=((in_array($bugstatus, array('rejected', 'resolved'))) ? ' id="formconf"' : '');?>>
        <?php if (is_string($form_error)): ?>
          <div class="box error"><?=$form_error;?></div>
        <?php endif; ?>

        <form action="<?=getURLbyTags($this->page);?>" method="post" id="form">
          <p>
            <input type="hidden" name="answer" value="TRUE" />

            <strong><?=i18n('Title:');?></strong><br />
            <input type="text" style="width:200px;" maxlength="255" name="title" value="<?=$form_title;?>" /><br /><br />

            <strong><?=i18n('Message:');?></strong><br />
            <?=$textview;?><br /><br />

            <?php if(!$is_logged): ?>
              <div style="margin: 20px;width: 400px;padding-left: 15px;" class="border_left">
                <strong><?=i18n('Captcha security:');?></strong><br />
                <?=i18n('In order to check you are not a robot, please answer to that simple question:');?><br />

                <div class="justify">
                  <?=$captcha[0];?>
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                  <input type="text" style="width:40px;" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" />
                  <input type="text" name="captcha_" value="<?=$captcha[1];?>" class="captcha" />
                </div>

                <br /><strong><?=i18n('Nickname:');?></strong><br />
                <input type="text" style="width: 98%;" maxlength="255" name="nickname" value="<?=$form_nick;?>" />
              </div>
            <?php endif; ?>

            <input class="submit" type="submit" value="<?=i18n('Send!');?>" />
          </p>
        </form>
      </div>
    </td>
  </tr>
</table>