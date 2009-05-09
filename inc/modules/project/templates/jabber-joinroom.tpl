    <h1><?=i18n('Jabber');?></h1>
    <h2><?=i18n('You are currently speaking on %(jabberid)s room', array('jabberid' => $jabberid));?></h2>

    <? if ($need_nickname): ?>
      <form action="<?=getURLByTags($this->page);?>" method="post">
        <p>
          <strong><?=i18n('Nickname:');?></strong>&nbsp;
          <input type="text" name="nickname" /><br />
          <input type="submit" class="submit" value="<?=i18n('Join the room!');?>" />
        </p>
      </form>
    <? else: ?>
      <iframe src ="inc/libs/muckl/muckl.html<?=$args;?>" width="100%" scrolling="no" height="500px"></iframe>
    <? endif; ?>