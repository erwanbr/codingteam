<?php require_once(__DIR__.'/tickets-ui.php'); ?>
<?php $here = getURLbyTags($this->page); ?>
<div class="tk tk-ticket">

  <nav class="tk-crumbs" aria-label="<?=i18n('Path');?>">
    <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1"><i class="fas fa-list-ul"></i><?=i18n('Tasks');?></a>
    <?php if ($milestone): ?>
      <i class="fas fa-chevron-right tk-crumbs-sep"></i>
      <a href="project/<?=$_dbname;?>/board/<?=rawurlencode(html_entity_decode($milestone));?>"><i class="fas fa-flag"></i><?=$milestone;?></a>
    <?php endif; ?>
  </nav>

  <header class="tk-ticket-head">
    <div class="tk-ticket-title">
      <h1><?=$name;?> <span class="tk-ticket-id">#<?=$_bugid;?></span></h1>
      <div class="tk-ticket-sub">
        <?=tk_status($bugstatus, TRUE);?>
        <span><?=i18n('%(who)s opened this ticket %(when)s', array('who' => '<strong>'.$author_name.'</strong>', 'when' => '<time title="'.strip_tags($date_abs).'">'.mb_strtolower(rtrim($date_rel, '.')).'</time>'));?>
          · <?=(($nb_answers == 1) ? i18n('1 comment') : i18n('%(nb)d comments', array('nb' => $nb_answers)));?></span>
      </div>
    </div>
    <div class="tk-head-actions">
      <?php if ($is_projectadmin): ?>
        <a class="tk-btn" href="<?=$here;?>#tk-edit"><i class="fas fa-pen"></i><?=i18n('Edit');?></a>
      <?php endif; ?>
      <a class="tk-btn tk-btn-primary" href="project/<?=$_dbname;?>/bugs/add"><i class="fas fa-plus"></i><?=i18n('New ticket');?></a>
    </div>
  </header>

  <?php if ($is_projectadmin && is_string($form_error)): ?>
    <div class="box error"><?=$form_error;?></div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <div class="tk-timeline">
        <article class="tk-post tk-post-first">
          <header class="tk-post-head">
            <?=$author_nick;?>
            <time title="<?=strip_tags($date_abs);?>"><?=$date_rel;?></time>
            <span class="tk-badge-author"><?=i18n('Author');?></span>
          </header>
          <div class="tk-post-body usertextcontent"><?=$bug_msg;?></div>
        </article>

        <?php $i = 0; ?>
        <?php foreach ($h_log as $event): ?>
          <?php if ($event['answer']): ?>
            <article class="tk-post" id="a<?=$event['answer']['id'];?>">
              <header class="tk-post-head">
                <?=$event['answer']['user_infos'];?>
                <a class="tk-post-date" href="<?=$here;?>#a<?=$event['answer']['id'];?>" title="<?=strip_tags($event['answer']['date']);?>"><?=$event['answer']['date_rel'];?></a>
                <?php if ($event['answer']['is_author']): ?><span class="tk-badge-author"><?=i18n('Author');?></span><?php endif; ?>
                <?php if ($is_projectadmin): ?>
                  <form action="<?=$here;?>" method="post" class="tk-post-tools">
                    <input type="hidden" name="delete-answer" value="<?=$event['answer']['id'];?>" />
                    <button type="submit" title="<?=i18n('Delete');?>" aria-label="<?=i18n('Delete');?>" onclick="return confirm('<?=i18n('Do you really want to delete this answer?');?>');"><i class="fas fa-trash-alt"></i></button>
                  </form>
                <?php endif; ?>
              </header>
              <?php if ($event['answer']['name'] !== ''): ?>
                <h3 class="tk-post-title"><?=$event['answer']['name'];?></h3>
              <?php endif; ?>
              <div class="tk-post-body usertextcontent"><?=$event['answer']['text'];?></div>
            </article>
          <?php else: ?>
            <div class="tk-event" id="c<?=$i;?>">
              <span class="tk-event-icon"><i class="<?=$event['icon'];?>"></i></span>
              <div class="tk-event-body">
                <?=$event['nick'];?>
                <ul class="tk-event-changes"><?=$event['modifications'];?></ul>
                <a class="tk-post-date" href="<?=$here;?>#c<?=$i;?>" title="<?=strip_tags($event['date']);?>"><?=mb_strtolower(rtrim($event['date_rel'], '.'));?></a>
              </div>
            </div>
          <?php endif; ?>
          <?php $i++; ?>
        <?php endforeach; ?>

        <?php if ($is_closed): ?>
          <div class="tk-event tk-event-closed">
            <span class="tk-event-icon"><?=tk_status_icon($bugstatus);?></span>
            <div class="tk-event-body">
              <strong><?=(($bugstatus == 'rejected') ? i18n('This bug has been rejected.') : i18n('This bug has been resolved.'));?></strong>
              <span class="tk-muted"><?=i18n('Being resolved or rejected, this report has been closed by a developer, thus you may not need to add an answer.');?></span>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <section class="tk-reply" id="reply">
        <h2><i class="far fa-comment"></i><?=i18n('Add a comment');?></h2>
        <?php if (is_string($form_error)): ?>
          <div class="box error"><?=$form_error;?></div>
        <?php endif; ?>
        <form action="<?=$here;?>" method="post" id="form">
          <input type="hidden" name="answer" value="TRUE" />
          <input type="hidden" name="title" value="<?=$form_title;?>" />
          <?=$textview;?>
          <?php if (!$is_logged): ?>
            <div class="fo-guest">
              <label>
                <span><?=i18n('Nickname:');?></span>
                <input type="text" maxlength="255" name="nickname" value="<?=$form_nick;?>" />
              </label>
              <div class="fo-captcha">
                <span><?=i18n('In order to check you are not a robot, please answer to that simple question:');?></span>
                <span class="fo-captcha-q"><?=$captcha[0];?>
                  <input type="text" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" size="4" />
                  <input type="text" name="captcha_" value="<?=$captcha[1];?>" class="captcha" />
                </span>
              </div>
            </div>
          <?php endif; ?>
          <div class="tk-form-actions">
            <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-paper-plane"></i><?=i18n('Comment');?></button>
          </div>
        </form>
      </section>
    </div>

    <aside class="tk-side tk-meta">
      <section>
        <h3><?=i18n('Assignee');?></h3>
        <?php if ($assigned_nick): ?>
          <?=$assigned_nick;?>
        <?php else: ?>
          <span class="tk-muted"><?=i18n('Not assigned yet.');?></span>
        <?php endif; ?>
      </section>

      <section>
        <h3><?=i18n('Labels');?></h3>
        <div class="tk-tags">
          <?=tk_type($bugtype);?>
          <?=tk_priority($bugpriority);?>
          <?=tk_tags($_tags, $_dbname);?>
        </div>
      </section>

      <section>
        <h3><?=i18n('Milestone');?></h3>
        <?php if ($milestone): ?>
          <?=tk_milestone($milestone, $_dbname);?>
        <?php else: ?>
          <span class="tk-muted"><?=i18n('No milestone');?></span>
        <?php endif; ?>
        <?php if ($version): ?>
          <p class="tk-meta-line"><?=i18n('Affects %(version)s', array('version' => tk_milestone($version, $_dbname, 'version')));?></p>
        <?php endif; ?>
      </section>

      <section>
        <h3><?=i18n('References');?></h3>
        <?php if (count($_references) > 0): ?>
          <ul class="tk-refs">
            <?php foreach ($_references as $ref): ?>
              <li>
                <?php if ($ref['type'] == 'commit'): ?>
                  <i class="fas fa-code-branch tk-faint"></i>
                  <a href="project/<?=$_dbname;?>/browse/<?=$ref['prev_rev'];?>/<?=$ref['new_rev'];?>/"><?=$ref['text'];?></a>
                <?php else: ?>
                  <?=tk_status_icon($ref['status']);?>
                  <a href="project/<?=$_dbname;?>/bugs/show/<?=$ref['id'];?>"><span class="tk-id">#<?=$ref['id'];?></span> <?=$ref['text'];?></a>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <span class="tk-muted"><?=i18n('Nothing referenced yet.');?></span>
        <?php endif; ?>
      </section>

      <section>
        <h3><?=i18n('Attachements');?></h3>
        <?php if (count($attachements) > 0): ?>
          <ul class="tk-attach">
            <?php foreach ($attachements as $attach): ?>
              <li>
                <i class="fas <?=(($attach['type'] == 'paste') ? 'fa-code' : 'fa-file-alt');?> tk-faint"></i>
                <?=$attach['attach'];?>
                <?php if ($is_projectadmin): ?>
                  <form action="<?=$here;?>" method="post" class="tk-post-tools">
                    <input type="hidden" name="delete-attachement-<?=$attach['type'];?>" value="<?=$attach['id'];?>" />
                    <button type="submit" title="<?=i18n('Delete');?>" aria-label="<?=i18n('Delete');?>" onclick="return confirm('<?=i18n('Do you really want to delete this attachement?');?>');"><i class="fas fa-times"></i></button>
                  </form>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <span class="tk-muted"><?=i18n('Nothing clipped yed.');?></span>
        <?php endif; ?>
        <?php if ($is_logged && $bugstatus != 'rejected'): ?>
          <details class="tk-attach-add">
            <summary><i class="fas fa-paperclip"></i><?=i18n('Add an attachement');?></summary>
            <form action="<?=$here;?>" enctype="multipart/form-data" method="post">
              <label><?=i18n('Upload a file:');?></label>
              <div class="tk-inline-form">
                <input type="file" name="upload" />
                <button type="submit" class="tk-btn tk-btn-small"><?=i18n('Ok');?></button>
              </div>
            </form>
            <form action="<?=$here;?>" method="post">
              <label><?=i18n('Enter a snippet id:');?></label>
              <div class="tk-inline-form">
                <input type="text" name="pasteid" inputmode="numeric" />
                <button type="submit" class="tk-btn tk-btn-small"><?=i18n('Ok');?></button>
              </div>
            </form>
          </details>
        <?php endif; ?>
      </section>

      <section>
        <h3><?=i18n('Notifications');?></h3>
        <p class="tk-meta-line"><i class="fas fa-rss tk-faint"></i> <?=$feed;?></p>
      </section>

    </aside>

    <?php if ($is_projectadmin): ?>
      <aside class="tk-edit" id="tk-edit">
        <h3><i class="fas fa-pen"></i><?=i18n('Edit this report');?></h3>
        <form action="<?=$here;?>" method="post" class="tk-edit-form">
          <label><span><?=i18n('Status');?></span>
            <select name="status">
              <?php foreach ($_status as $key => $value): ?>
                <option value="<?=$key;?>"<?=(($key == $bugstatus) ? ' selected="selected"' : '');?>><?=$value;?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label><span><?=i18n('Assignment');?></span>
            <select name="assignto">
              <?php foreach ($_admins as $admin): ?>
                <option value="<?=$admin[0];?>"<?=(($admin[0] == $curassign) ? ' selected="selected"' : '');?>><?=$admin[1];?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label><span><?=i18n('Type');?></span>
            <select name="type">
              <?php foreach ($_type as $key => $value): ?>
                <option value="<?=$key;?>"<?=(($key == $bugtype) ? ' selected="selected"' : '');?>><?=$value;?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label><span><?=i18n('Priority');?></span>
            <select name="priority">
              <?php foreach ($_priority as $key => $value): ?>
                <option value="<?=$key;?>"<?=(($key == $bugpriority) ? ' selected="selected"' : '');?>><?=$value;?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label><span><?=i18n('Milestone');?></span>
            <select name="milestone">
              <?php foreach ($milestones as $key): ?>
                <option value="<?=$key['version'];?>"<?=(($key['version'] == $adm_milestone) ? ' selected="selected"' : '');?>><?=(($key['status'] == 'none') ? i18n('No milestone') : $key['version'].' ('.$available_status[$key['status']].')');?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label><span><?=i18n('Version');?></span>
            <select name="version">
              <?php foreach ($versions as $key): ?>
                <option value="<?=$key['version'];?>"<?=(($key['version'] == $adm_version) ? ' selected="selected"' : '');?>><?=(($key['status'] == 'nonebis') ? i18n('No version') : $key['version'].' ('.$available_status[$key['status']].')');?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <button type="submit" class="tk-btn tk-btn-primary"><?=i18n('Save');?></button>
        </form>

        <form action="<?=$here;?>" method="post" class="tk-edit-form">
          <label><span><?=i18n('Update tags');?></span>
            <div class="tk-inline-form">
              <input type="text" name="tickets_tags_list" value="<?=$_tags_txt;?>" placeholder="<?=i18n('Separated by a comma');?>" />
              <button type="submit" class="tk-btn tk-btn-small"><?=i18n('Update');?></button>
            </div>
          </label>
        </form>

        <form action="<?=$here;?>" method="post">
          <input type="hidden" name="delete" value="" />
          <button type="submit" class="tk-btn tk-btn-danger" onclick="return confirm('<?=i18n('Do you really want to delete this ticket?');?>');"><i class="fas fa-trash-alt"></i><?=i18n('Delete this ticket');?></button>
        </form>
      </aside>
    <?php endif; ?>
  </div>
</div>
