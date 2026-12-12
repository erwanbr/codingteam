<?php $topic_url = 'project/'.$_dbname.'/forum/show/'.$_post_id; ?>
<div class="fo fo-thread">

  <nav class="fo-crumbs" aria-label="<?=i18n('Path');?>">
    <a href="project/<?=$_dbname;?>/forum"><i class="fas fa-comments"></i><?=i18n('Discussions');?></a>
    <i class="fas fa-chevron-right fo-crumbs-sep"></i>
    <a class="fo-flair fo-flair-<?=$_post_cat;?>" href="project/<?=$_dbname;?>/forum/category/<?=$_post_cat;?>"><i class="fas <?=$cat_icon;?>"></i><?=$_post_cat_h;?></a>
  </nav>

  <header class="fo-thread-head">
    <h1>
      <?php if (!$_post_isopen): ?><span class="fo-closed-badge"><i class="fas fa-lock"></i><?=i18n('Closed');?></span><?php endif; ?>
      <?=$_post_title;?>
    </h1>
    <div class="fo-thread-actions">
      <?php if ($reply): ?>
        <a class="fo-btn fo-btn-primary" href="<?=$topic_url;?>#reply"><i class="fas fa-reply"></i><?=i18n('Reply');?></a>
      <?php endif; ?>
      <a class="fo-btn" href="project/<?=$_dbname;?>/forum/add/<?=$_post_cat;?>"><i class="fas fa-plus"></i><?=i18n('New topic');?></a>
      <?php if ($is_logged): ?>
        <details class="fo-mod">
          <summary class="fo-btn fo-btn-icon" title="<?=i18n('Moderation');?>" aria-label="<?=i18n('Moderation');?>"><i class="fas fa-shield-alt"></i></summary>
          <form class="fo-mod-panel" action="<?=getURLbyTags($this->page);?>" method="post">
            <input type="hidden" name="postid" value="<?=$_post_id;?>" />
            <button type="submit" name="toggleclose" value="1"><i class="fas <?=(($_post_isopen) ? 'fa-lock' : 'fa-lock-open');?> fa-fw"></i><?=(($_post_isopen) ? i18n('Close this topic') : i18n('Reopen this topic'));?></button>
            <button type="submit" name="delete" value="1" class="fo-danger" onclick="return confirm('<?=i18n('Do you really want to delete this topic?');?>');"><i class="fas fa-trash-alt fa-fw"></i><?=i18n('Delete this topic');?></button>
          </form>
        </details>
      <?php endif; ?>
    </div>
  </header>

  <?php if ($show_topic): ?>
    <article class="fo-post fo-post-first">
      <header class="fo-post-head">
        <?=$stopic_user;?>
        <span class="fo-badge-op"><?=i18n('Author');?></span>
        <time class="fo-post-date" title="<?=strip_tags($stopic_date);?>"><?=$stopic_date_rel;?></time>
        <span class="fo-post-tools">
          <?php if ($can_edit): ?>
            <a href="project/<?=$_dbname;?>/forum/add/<?=$_post_id;?>" title="<?=i18n('Edit');?>" aria-label="<?=i18n('Edit');?>"><i class="fas fa-pen"></i></a>
          <?php endif; ?>
        </span>
      </header>
      <div class="fo-post-body usertextcontent"><?=$stopic_text;?></div>
    </article>
  <?php endif; ?>

  <h2 class="fo-answers-title">
    <i class="far fa-comments"></i>
    <?=(($nb_answers == 1) ? i18n('1 answer') : i18n('%(nb)d answers', array('nb' => $nb_answers)));?>
  </h2>

  <?php if ($nb_answers == 0): ?>
    <p class="fo-no-answer"><?=i18n('No answer yet.');?></p>
  <?php endif; ?>

  <?php foreach ($answers as $answer): ?>
    <article class="fo-post<?=(($answer['is_op']) ? ' fo-post-by-op' : '');?>" id="answer<?=$answer['id'];?>">
      <header class="fo-post-head">
        <?=$answer['user'];?>
        <?php if ($answer['is_op']): ?><span class="fo-badge-op"><?=i18n('Author');?></span><?php endif; ?>
        <time class="fo-post-date" title="<?=strip_tags($answer['date']);?>"><?=$answer['date_rel'];?></time>
        <span class="fo-post-tools">
          <a href="<?=getURLbyTags($this->page);?>#answer<?=$answer['id'];?>" title="<?=i18n('Link to this answer');?>" aria-label="<?=i18n('Link to this answer');?>"><i class="fas fa-link"></i></a>
          <?php if ($answer['can_edit']): ?>
            <a href="project/<?=$_dbname;?>/forum/answer/<?=$_post_id;?>/<?=$answer['id'];?>" title="<?=i18n('Edit');?>" aria-label="<?=i18n('Edit');?>"><i class="fas fa-pen"></i></a>
          <?php endif; ?>
          <?php if ($is_logged): ?>
            <form action="<?=getURLbyTags($this->page);?>" method="post">
              <input type="hidden" name="parentpostid" value="<?=$_post_id;?>" />
              <input type="hidden" name="postid" value="<?=$answer['id'];?>" />
              <button type="submit" name="deleteanswer" value="1" title="<?=i18n('Delete');?>" aria-label="<?=i18n('Delete');?>" onclick="return confirm('<?=i18n('Do you really want to delete this answer?');?>');"><i class="fas fa-trash-alt"></i></button>
            </form>
          <?php endif; ?>
        </span>
      </header>
      <div class="fo-post-body usertextcontent"><?=$answer['text'];?></div>
    </article>
  <?php endforeach; ?>

  <?php if (trim(strip_tags($pagination['links'])) !== ''): ?>
    <div class="fo-pagination">
      <span class="fo-pagination-links"><?=$pagination['links'];?></span>
      <span class="text_minus"><?=$pagination['infos'];?></span>
    </div>
  <?php endif; ?>

  <section class="fo-reply" id="reply">
    <?php if ($reply): ?>
      <h2><i class="fas fa-reply"></i><?=i18n('Your answer');?></h2>
      <form action="project/<?=$_dbname;?>/forum/answer/<?=$_post_id;?>" method="post" id="form">
        <?=$reply['textview'];?>
        <?php if (!$reply['is_logged']): ?>
          <div class="fo-guest">
            <label>
              <span><?=i18n('Nickname:');?></span>
              <input type="text" maxlength="255" name="nickname" value="" />
            </label>
            <div class="fo-captcha">
              <span><?=i18n('In order to check you are not a robot, please answer to that simple question:');?></span>
              <span class="fo-captcha-q"><?=$reply['captcha'][0];?>
                <input type="text" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" size="4" />
                <input type="text" name="captcha_" value="<?=$reply['captcha'][1];?>" class="captcha" />
              </span>
            </div>
          </div>
        <?php endif; ?>
        <div class="fo-form-actions">
          <button type="submit" class="fo-btn fo-btn-primary"><i class="fas fa-paper-plane"></i><?=i18n('Post a reply');?></button>
        </div>
      </form>
    <?php else: ?>
      <p class="fo-closed-note"><i class="fas fa-lock"></i><?=i18n('This topic is closed: nobody can answer it any more.');?></p>
    <?php endif; ?>
  </section>
</div>
