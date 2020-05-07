<h1><?=i18n('Tasks');?></h1>

<?php if ($is_projectadmin): ?>
  <?php if (is_string($form_error)): ?>
    <div class="box error"><?=$form_error;?></div>
  <?php endif; ?>
<?php endif; ?>

<p class="spacer" style="clear: both;height: 0px;">&nbsp;</p>

<ul class="prettylist_content buglist bugshow">
  <li class="prettylist_browsing">

    <?php if (in_array($bugpriority, array('blocker', 'critical'))): ?>
      <span class="date buglist_priority" style="background-color: #<?=$colors[$bugpriority];?>;">
        <i class="fas fa-exclamation-circle fa-fw"></i>
        <?=$_priority[$bugpriority];?>
      </span>
    <?php else: ?>
      <span class="date buglist_priority" style="background-color: #<?=$colors[$bugpriority];?>;">
        <?=$_priority[$bugpriority];?>
      </span>
    <?php endif; ?>

    <span class="date buglist_frquest">
      <?php if ($bugtype == 'featurerequest'): ?>
        <i class="fas fa-plus-circle fa-fw"></i>
        <?=i18n('Feature request');?>
      <?php elseif ($bugtype == 'bugreport'): ?>
        <i class="fas fa-bug fa-fw"></i>
        <?=i18n('Bug report');?>
      <?php endif; ?>
    </span>

    <a href="project/<?=$_dbname;?>/bugs/show/<?=$_bugid;?>" class="bug_name">
      <strong class="buglist_number">#<?=$_bugid;?></strong>
      <strong><?=$name;?></strong>
    </a><br />

    <?php if($version): ?>
      <span class="buglist_info buglist_version">
        <i class="fas fa-code-branch fa-fw"></i>
        <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;withversion=1&amp;version=<?=$version;?>"><?=$version;?></a>
      </span>
    <?php endif; ?>

    <?php if ($bugstatus == 'unconfirmed'): ?>
      <span class="buglist_info buglist_status">
        <i class="fas fa-question fa-fw"></i>
        <?=i18n('Unconfirmed');?>
      </span>
    <?php elseif ($bugstatus == 'resolved'): ?>
      <span class="buglist_info buglist_status_ok">
        <i class="fas fa-check-circle fa-fw"></i>
        <?=i18n('Resolved and closed');?>
      </span>
    <?php elseif ($bugstatus == 'rejected'): ?>
      <span class="buglist_info buglist_status_no">
        <i class="fas fa-ban fa-fw"></i>
        <?=i18n('Rejected');?>
      </span>
    <?php elseif (in_array($bugstatus, array('needinformations', 'needcontributors', 'needtests'))): ?>
      <span class="buglist_info buglist_status">
        <i class="fas fa-exclamation fa-fw"></i>
        <?=$_status[$bugstatus];?>
      </span>
    <?php elseif ($bugstatus == 'confirmed'): ?>
      <span class="buglist_info buglist_status">
        <i class="fas fa-thumbs-up fa-fw"></i>
        <?=$_status[$bugstatus];?>
      </span>
    <?php else: ?>
      <span class="buglist_info buglist_status">
        <i class="fas fa-spinner fa-fw"></i>
        <?=$_status[$bugstatus];?>
      </span>
    <?php endif; ?>
  </li>
</ul>

<div class="content_bug_main">

  <div class="bug_content_block">
    <div class="bug_content_block_user">
      <span class="date"><?=i18nDate($datetime, $this->lang);?></span>
      <?=$author_nick;?>
    </div>
    <div class="bug_content_block_txt usertextcontent">
      <?=$bug_msg;?>
    </div>
  </div>

  <?php $i=0; ?>
  <?php foreach ($h_log as $event): ?>

    <?php if ($event['answer']): ?>
      <div class="bug_content_block" id="a<?=$event['answer']['id'];?>">
        <div class="bug_content_block_title">
          <a href="project/<?=$_dbname;?>/bugs/show/<?=$_bugid;?>#a<?=$event['answer']['id'];?>">
              <strong><?=$event['answer']['name'];?></strong></a>
        </div>
        <div class="bug_content_block_user">
          <span class="date">
            <?=$event['answer']['date'];?>
          </span>
          <?=$event['answer']['user_infos'];?>
        </div>
        <div class="bug_content_block_txt usertextcontent">
          <?=$event['answer']['text'];?>

            <?php if ($is_projectadmin): ?>
              <form action="<?=getURLbyTags($this->page);?>" method="post">
                <input type="hidden" name="delete-answer" value="<?=$event['answer']['id'];?>" />
                <input type="submit" value="<?=i18n('Delete');?>" class="deleteminus"
                       onclick="javascript: return confirm('<?=i18n('Do you really want to delete this answer?');?>');" />
              </form>
            <?php endif; ?>
        </div>
      </div>
    <?php else: ?>
      <div class="bug_content_block" id="c<?=$i;?>">
        <div class="bug_content_block_title">
          <a href="project/<?=$_dbname;?>/bugs/show/<?=$_bugid;?>#c<?=$i;?>">
              <strong><?=i18n('Changes have been made to the ticket')?></strong></a>
        </div>
        <div class="bug_content_block_user">
          <span class="date"><?=$event['date'];?></span>
          <?=$event['nick'];?>
        </div>
        <div class="bug_content_block_txt usertextcontent">
            <ul>
              <?=$event['modifications']?>
            </ul>
        </div>
      </div>
    <?php endif; ?>

  <?php $i++; ?>
  <?php endforeach; ?>

</div>
<div class="content_bug_sidebar">
  <div>
    <strong class="title">
      <i class="fas fa-user-tie fa-fw"></i>&nbsp;
      <?=i18n('Assigned to');?></strong>
      <?=$assigned_nick;?>
  </div>
  <div>
    <strong class="title">
      <i class="fas fa-tags fa-fw"></i>&nbsp;
      <?=i18n('Tags');?></strong>
      <?php if (count($_tags) > 0): ?>
        <ul class="tags_list_wdg">
          <?php foreach ($_tags as $tag): ?>
            <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&tag=<?=$tag;?>"><?=$tag;?></a></li>
          <?php endforeach; ?>
        </ul>
        <p class="spacer">&nbsp;</p>
      <?php else: ?>
        <em><?=i18n('Not tagged yet.');?></em>
      <?php endif; ?>
  </div>
  <div>
    <strong class="title">
      <i class="fas fa-code-branch fa-fw"></i>&nbsp;
      <?=i18n('Version control');?></strong>
    <div class="_version">
      <?php if ($version): ?>
        <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;withversion=1&amp;version=<?=$version;?>"><?=$version;?></a>
      <?php endif; if ($milestone): ?>
        <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;withmilestone=1&amp;milestone=<?=$milestone;?>"><?=$milestone;?></a>
      <?php endif; ?>
      <?php if (!$version && !$milestone): ?>
        <em><?=i18n('Not versioned yet.');?></em>
      <?php endif; ?>
    </div>
  </div>
  <div>
    <strong class="title">
      <i class="fas fa-sitemap fa-fw"></i>&nbsp;
      <?=i18n('References');?></strong>
      <?php if (count($_references) > 0): ?>
        <ul class="iconlist">
          <?php foreach ($_references as $ref): ?>
            <li class="<?=$ref['type'];?>">
              <?php if ($ref['type'] == 'commit'): ?>
                <a href="project/<?=$_dbname;?>/browse/<?=$ref['prev_rev'];?>/<?=$ref['new_rev'];?>/"><?=$ref['text'];?></a>
              <?php else: ?>
                <a href="project/<?=$_dbname;?>/bugs/show/<?=$ref['id'];?>">#<?=$ref['id'];?> <?=$ref['text'];?></a>
              <?php endif; ?>
              <?=$ref['author'];?>
              <em><?=$ref['date'];?></em>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <em><?=i18n('Nothing referenced yet.');?></em>
      <?php endif; ?>
  </div>
  <div>
    <strong class="title">
      <i class="fas fa-paperclip fa-fw"></i>&nbsp;
      <?=i18n('Attachements');?></strong>
      <?php if (count($attachements) > 0): ?>
        <ul class="iconlist">
          <?php foreach ($attachements as $attach): ?>
            <li class="<?=$attach['type'];?>">
              <?=$attach['attach'];?>
              <?=$attach['nick'];?>
              <em><?=$attach['date'];?></em>
              <?php if ($is_projectadmin): ?>
                <form action="<?=getURLbyTags($this->page);?>" method="post">
                  <span>
                    <input type="hidden" name="delete-attachement-<?=$attach['type'];?>" value="<?=$attach['id'];?>" />
                    <input type="submit" value="<?=i18n('Delete');?>" class="deleteminus" onclick="javascript: return confirm('<?=i18n('Do you really want to delete this attachement?');?>');" />
                  </span>
                </form>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <em><?=i18n('Nothing clipped yed.');?></em>
      <?php endif; ?>
  </div>
  <?php if ($is_projectadmin): ?>
    <div>
      <form action="<?=getURLbyTags($this->page);?>" method="post">
        <strong class="title">
          <i class="fas fa-edit fa-fw"></i>&nbsp;
          <?=i18n('Edit this report');?></strong>

        <label><?=i18n('Type');?></label>
          <select name="type" style="width: 205px;margin: 0px;">
          <?php foreach ($_type as $key => $value): ?>
            <?php if ($key == $bugtype): ?>
              <option value="<?=$key;?>" selected="selected"><?=$value;?></option>
            <?php else: ?>
              <option value="<?=$key;?>"><?=$value;?></option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>

        <label><?=i18n('Status');?></label>
          <select name="status" style="width: 205px;margin: 0px;">
          <?php foreach ($_status as $key => $value): ?>
            <?php if ($key == $bugstatus): ?>
              <option value="<?=$key;?>" selected="selected"><?=$value;?></option>
            <?php else: ?>
              <option value="<?=$key;?>"><?=$value;?></option>
            <?php endif; ?>
          <?php endforeach;?>
        </select>

          <label><?=i18n('Priority');?></label>
          <select name="priority" style="width: 205px;margin: 0px;">
          <?php foreach ($_priority as $key => $value): ?>
            <?php if ($key == $bugpriority): ?>
              <option value="<?=$key;?>" selected="selected"><?=$value;?></option>
            <?php else: ?>
              <option value="<?=$key;?>"><?=$value;?></option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>

          <label><?=i18n('Version');?></label>
          <select name="version" style="width: 205px;margin: 0px;">
          <?php foreach ($versions as $key): ?>
            <?php if ($key['version'] == $adm_version): ?>
              <option value="<?=$key['version'];?>" selected="selected"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <?php else: ?>
              <option value="<?=$key['version'];?>"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>

          <label><?=i18n('Milestone');?></label>
          <select name="milestone" style="width: 205px;margin: 0px;">
          <?php foreach ($milestones as $key): ?>
            <?php if ($key['version'] == $adm_milestone): ?>
              <option value="<?=$key['version'];?>" selected="selected"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <?php else: ?>
              <option value="<?=$key['version'];?>"><?=$key['version'];?> (<?=$available_status[$key['status']];?>)</option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>

          <label><?=i18n('Assignment');?></label>
          <select name="assignto" style="width: 205px;margin: 0px;">
          <?php foreach ($_admins as $admin): ?>
            <?php if ($admin[0] == $curassign): ?>
              <option value="<?=$admin[0];?>" selected="selected"><?=$admin[1];?></option>
            <?php else: ?>
              <option value="<?=$admin[0];?>"><?=$admin[1];?></option>
            <?php endif; ?>
          <?php endforeach; ?>
        </select>

      <input class="submit" type="submit" value="<?=i18n('Edit');?>" />
      </form>
      <form action="<?=getURLbyTags($this->page);?>" method="post">
        <input type="hidden" name="delete" value="" />
        <input type="submit" class="delete" value="<?=i18n('Delete');?>"
               onclick="javascript: return confirm('<?=i18n('Do you really want to delete this ticket?');?>');" />
      </form>
      <p class="spacer">&nbsp;</p>
      <strong class="title">
        <i class="fas fa-tags fa-fw"></i>&nbsp;
        <?=i18n('Update tags');?></strong>

      <form action="<?=getURLbyTags($this->page);?>" method="post">
        <input type="text" name="tickets_tags_list" value="<?=$_tags_txt;?>" class="tags" placeholder="<?=i18n('Separated by a comma');?>" />
        <input type="submit" class="submit" value="<?=i18n('Update');?>" />
      </form>
    </div>
  <?php endif; ?>
</div>

<p class="spacer">&nbsp;</p>

<h2><?=i18n('Add an attachement');?></h2>

<?php if ($is_logged && $bugstatus != 'rejected'): ?>
  <form action="<?=getURLbyTags($this->page);?>" enctype="multipart/form-data" method="post" class="bugattach1">
    <div>
      <strong><?=i18n('Upload a file:');?></strong>
      <input type="file" name="upload" />
      <input type="submit" value="<?=i18n('Ok');?>" />
    </div>
  </form>

  <form action="<?=getURLbyTags($this->page);?>" method="post" class="bugattach2">
    <div>
      <strong><?=i18n('Enter a snippet id:');?></strong>
      <input type="text" name="pasteid" />
      <input type="submit" value="<?=i18n('Ok');?>" />
    </div>
  </form>
<?php endif; ?>

<p class="spacer">&nbsp;</p>

<h2><?=i18n('Post to this thread');?></h2>

<?php if (in_array($bugstatus, array('rejected', 'resolved'))): ?>
  <?php if ($bugstatus == 'rejected'): ?>
    <div class="background_important text_title">
      <strong><?=i18n('This bug has been rejected.');?></strong>
    </div>
  <?php elseif ($bugstatus == 'resolved'): ?>
    <div class="background_important text_title">
      <strong><?=i18n('This bug has been resolved.');?></strong>
    </div>
  <?php endif ;?>
  <p>
    <strong><?=i18n('This bug report has been closed by a developer.');?></strong><br />
    <?=i18n("Being resolved or rejected, this report has been closed by a developer, thus you may not need to add an answer.");?>
  </p>
<?php endif; ?>

<?php if (is_string($form_error)): ?>
  <div class="box error"><?=$form_error;?></div>
<?php endif; ?>

<form action="<?=getURLbyTags($this->page);?>" method="post" id="form">
  <div class="buganswer">
    <input type="hidden" name="answer" value="TRUE" />

    <input type="text" maxlength="255" name="title" value="<?=$form_title;?>" />

    <?=$textview;?>

    <?php if(!$is_logged): ?>
      <div style="margin: 20px;width: 400px;padding-left: 15px;" class="border_left">
        <strong><?=i18n('Captcha security:');?></strong>
        <?=i18n('In order to check you are not a robot, please answer to that simple question:');?>

        <div class="justify">
          <?=$captcha[0];?>
          &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

          <input type="text" style="width:40px;" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" />
          <input type="text" name="captcha_" value="<?=$captcha[1];?>" class="captcha" />
        </div>

        <br /><strong><?=i18n('Nickname:');?></strong>
        <input type="text" style="width: 98%;" maxlength="255" name="nickname" value="<?=$form_nick;?>" />
      </div>
    <?php endif; ?>

    <input class="submit" type="submit" value="<?=i18n('Send!');?>" />
  </div>
</form>
