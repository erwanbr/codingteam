<?php
$ms_avatar = function ($member, $size = '') {
    return '<img class="ms-avatar'.$size.'" src="'.$member['avatar'].'" alt="" />';
};
$ms_pane = ($view == 'default') ? 'list' : 'main';
?>
<div class="ms ms-pane-<?=$ms_pane;?>" data-ms-view="<?=$view;?>" data-ms-new="<?=i18n('New messages: show them');?>">
  <aside class="ms-side" aria-label="<?=i18n('Conversations');?>">
    <header class="ms-side-head">
      <h1><?=i18n('Messages');?><?php if ($unread_total > 0): ?> <span class="ms-badge" title="<?=i18n('Unread messages');?>"><?=$unread_total;?></span><?php endif; ?></h1>
      <div class="ms-side-actions">
        <?php if ($unread_total > 0): ?>
          <form method="post" action="users/messages">
            <button type="submit" name="readall" value="1" class="ms-icon-btn" title="<?=i18n('Mark everything as read');?>" aria-label="<?=i18n('Mark everything as read');?>"><i class="fas fa-check-double"></i></button>
          </form>
        <?php endif; ?>
        <a class="tk-btn tk-btn-primary tk-btn-small" href="users/messages/new"><i class="fas fa-pen"></i><?=i18n('New');?></a>
      </div>
    </header>

    <?php if ($has_conversations): ?>
      <form class="ms-search" method="get" action="users/messages/" role="search">
        <i class="fas fa-search"></i>
        <input type="search" name="q" value="<?=$q;?>" placeholder="<?=i18n('Search the conversations');?>" aria-label="<?=i18n('Search the conversations');?>" data-ms-filter="1" />
      </form>
    <?php endif; ?>

    <?php if (count($conversations) > 0): ?>
      <ul class="ms-list">
        <?php foreach ($conversations as $c): ?>
          <li data-ms-text="<?=mb_strtolower($c['other']['nick'].' '.$c['other']['name'].' '.$c['subject'].' '.$c['snippet']);?>">
            <a class="ms-item<?=(($c['unread'] > 0) ? ' ms-unread' : '');?><?=(($c['current']) ? ' ms-current' : '');?>" href="<?=$c['url'];?>"<?=(($c['current']) ? ' aria-current="page"' : '');?>>
              <?=$ms_avatar($c['other']);?>
              <span class="ms-item-body">
                <span class="ms-item-top">
                  <strong class="ms-item-who"><?=$c['other']['nick'];?></strong>
                  <time title="<?=$c['title'];?>"><?=$c['date'];?></time>
                </span>
                <span class="ms-item-subject"><?=$c['subject'];?></span>
                <span class="ms-item-bottom">
                  <span class="ms-item-snippet"><?php if ($c['mine']): ?><span class="ms-you"><?=i18n('You:');?></span> <?php endif; ?><?=$c['snippet'];?></span>
                  <?php if ($c['unread'] > 0): ?><span class="ms-badge"><?=$c['unread'];?></span><?php endif; ?>
                </span>
              </span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="ms-no-match" hidden="hidden"><?=i18n('No conversation matches your search.');?></p>
    <?php elseif ($has_conversations): ?>
      <p class="ms-no-match"><?=i18n('No conversation matches your search.');?> <a href="users/messages"><?=i18n('See all the conversations');?></a></p>
    <?php else: ?>
      <div class="ms-side-empty">
        <i class="far fa-comments"></i>
        <p><?=i18n('No conversation yet.');?></p>
      </div>
    <?php endif; ?>
  </aside>

  <section class="ms-main">
    <?php if ($view == 'default'): ?>
      <div class="ms-placeholder">
        <span class="ms-placeholder-icon"><i class="far fa-paper-plane"></i></span>
        <h2><?=(($has_conversations) ? i18n('Choose a conversation') : i18n('Your messages'));?></h2>
        <p><?=i18n('Write privately to any member of the forge: a question about a project, a thank you, an idea.');?></p>
        <a class="tk-btn tk-btn-primary" href="users/messages/new"><i class="fas fa-pen"></i><?=i18n('Write a message');?></a>
      </div>

    <?php elseif ($view == 'show'): ?>
      <header class="ms-thread-head">
        <a class="ms-icon-btn ms-back" href="users/messages" title="<?=i18n('Back to the conversations');?>" aria-label="<?=i18n('Back to the conversations');?>"><i class="fas fa-arrow-left"></i></a>
        <a href="users/show/<?=$other['nick'];?>" class="ms-thread-who"><?=$ms_avatar($other, ' ms-avatar-lg');?></a>
        <div class="ms-thread-title">
          <h2><?=$subject;?></h2>
          <p><a href="users/show/<?=$other['nick'];?>"><?=$other['nick'];?></a><?php if ($other['name'] !== ''): ?> · <?=$other['name'];?><?php endif; ?></p>
        </div>
        <?php if ($other['active']): ?>
          <a class="ms-icon-btn" href="users/messages/new/<?=$other['nick'];?>" title="<?=i18n('New conversation with %(nick)s', array('nick' => $other['nick']));?>" aria-label="<?=i18n('New conversation with %(nick)s', array('nick' => $other['nick']));?>"><i class="fas fa-plus"></i></a>
        <?php endif; ?>
      </header>

      <div class="ms-thread" id="ms-thread" tabindex="-1">
        <?php $ms_new_shown = FALSE; ?>
        <?php foreach ($days as $day => $items): ?>
          <div class="ms-day"><span><?=$day;?></span></div>
          <?php foreach ($items as $k => $m): ?>
            <?php if ($m['new'] && !$ms_new_shown): $ms_new_shown = TRUE; ?>
              <div class="ms-new-divider" id="ms-new"><span><?=i18n('New messages');?></span></div>
            <?php endif; ?>
            <div class="ms-msg <?=(($m['mine']) ? 'ms-mine' : 'ms-theirs');?><?=(($m['first']) ? ' ms-first' : '');?>" id="<?=$m['anchor'];?>">
              <?php if (!$m['mine']): ?>
                <span class="ms-msg-avatar"><?=(($m['first']) ? $ms_avatar($other) : '');?></span>
              <?php endif; ?>
              <div class="ms-bubble">
                <div class="ms-bubble-text usertextcontent"><?=$m['html'];?></div>
                <time class="ms-time" title="<?=$m['date'];?>"><?=$m['time'];?></time>
              </div>
            </div>
            <?php if ($seen_at && $seen_at[0] == $day && $seen_at[1] == $k): ?>
              <p class="ms-seen"><?=(($m['seen']) ? '<i class="fas fa-check-double"></i>'.i18n('Seen') : '<i class="fas fa-check"></i>'.i18n('Sent'));?></p>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </div>

      <?php if ($other['active']): ?>
        <form class="ms-composer" method="post" action="users/messages/show/<?=$pid;?>">
          <?php if (is_string($form_error)): ?><p class="ms-error"><i class="fas fa-exclamation-circle"></i><?=$form_error;?></p><?php endif; ?>
          <div class="ms-composer-row">
            <textarea name="text" rows="1" placeholder="<?=i18n('Write to %(nick)s…', array('nick' => $other['nick']));?>" aria-label="<?=i18n('Your message');?>" data-ms-autogrow="1" required="required"><?=$draft;?></textarea>
            <button type="submit" class="ms-send" title="<?=i18n('Send');?> (Ctrl+Enter)" aria-label="<?=i18n('Send');?>"><i class="fas fa-paper-plane"></i></button>
          </div>
          <p class="ms-hint"><?=i18n('Markdown is supported. Ctrl+Enter sends the message.');?></p>
        </form>
      <?php else: ?>
        <p class="ms-closed"><i class="fas fa-user-slash"></i><?=i18n('%(nick)s can not receive messages anymore.', array('nick' => $other['nick']));?></p>
      <?php endif; ?>

    <?php else: ?>
      <header class="ms-thread-head">
        <a class="ms-icon-btn ms-back" href="users/messages" title="<?=i18n('Back to the conversations');?>" aria-label="<?=i18n('Back to the conversations');?>"><i class="fas fa-arrow-left"></i></a>
        <div class="ms-thread-title">
          <h2><?=i18n('New message');?></h2>
          <p><?=i18n('Only you and the member you write to can read it.');?></p>
        </div>
      </header>

      <form class="ms-new" method="post" action="users/messages/new">
        <?php if (is_string($form_error)): ?><p class="ms-error"><i class="fas fa-exclamation-circle"></i><?=$form_error;?></p><?php endif; ?>

        <label class="ms-field ms-to">
          <span><?=i18n('To');?></span>
          <span class="ms-to-input">
            <?php if ($recipient): ?><?=$ms_avatar($recipient);?><?php else: ?><i class="fas fa-at"></i><?php endif; ?>
            <input type="text" name="nickname" value="<?=$form_nickname;?>" list="ms-members" autocomplete="off" spellcheck="false" placeholder="<?=i18n('Nickname of the member');?>" required="required"<?=(($form_nickname === '') ? ' autofocus="autofocus"' : '');?> />
          </span>
          <datalist id="ms-members">
            <?php foreach ($members as $nick): ?><option value="<?=$nick;?>"></option><?php endforeach; ?>
          </datalist>
        </label>

        <label class="ms-field">
          <span><?=i18n('Subject');?></span>
          <input type="text" name="subject" value="<?=$form_subject;?>" maxlength="200" placeholder="<?=i18n('What is it about?');?>" required="required"<?=(($form_nickname !== '' && $form_subject === '') ? ' autofocus="autofocus"' : '');?> />
        </label>

        <label class="ms-field ms-field-grow">
          <span><?=i18n('Message');?></span>
          <textarea name="text" rows="8" data-ms-autogrow="1" required="required" placeholder="<?=i18n('Your message');?>"><?=$form_message;?></textarea>
          <small class="ms-hint"><?=i18n('Markdown is supported. Ctrl+Enter sends the message.');?></small>
        </label>

        <div class="tk-form-actions">
          <a class="tk-btn" href="users/messages"><?=i18n('Cancel');?></a>
          <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-paper-plane"></i><?=i18n('Send');?></button>
        </div>
      </form>
    <?php endif; ?>
  </section>
</div>
