    <h1><?=i18n('Fortunes');?></h1>
    <p><a href="jabber/fortunes/add"><?=i18n('Add a new fortune');?></a></p>

    <? if ($feed): ?>
      <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed;?></div>
    <? endif; ?>

    <h2><?=i18n('Browsing %(n)d fortunes', array('n' => $nbfortunes));?></h2>

    <? foreach ($fortunes as $fortune): ?>
      <div class="fortune">
        <div class="vote">
          <a href="jabber/fortunes/vote/<?=$fortune['id']?>/bad" onclick="vote_fortune('<?=$fortune['id']?>', 'bad'); return false;" rel="nofollow">
            <img src="public/images/icons/actions/list-remove.png" alt="-" style="width: 8px;" /></a>
          <span id="score-<?=$fortune['id']?>"><?=$fortune['score'];?></span>
          <a href="jabber/fortunes/vote/<?=$fortune['id']?>/good" onclick="vote_fortune('<?=$fortune['id']?>', 'good'); return false;" rel="nofollow">
            <img src="public/images/icons/actions/list-add.png" alt="+" style="width: 8px;" /></a>
        </div>

        <h1><a href="jabber/fortunes/show/<?=$fortune['id'];?>">
          <?=i18n('Show this fortune');?></a></h1>

        <p><?=$fortune['text'];?></p>

        <? if ($admin_logged): ?>
          <form action="<?=getURLbyTags($this->page);?>" method="post">
            <p style="padding: 0; margin: 0;">
              <input type="hidden" name="delete-fortune" value="<?=$fortune['id'];?>" />
              <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin: 0;"
                     onclick="javascript: return confirm('<?=i18n('Do you really want to delete this fortune?');?>');" />
            </p>
          </form>
        <? endif; ?>
      </div>
    <? endforeach; ?>

    <table style="width: 100%;">
      <tfoot>
        <tr>
          <td style="width: 80%;"><?=$pagination['list'];?></td>
          <td style="text-align: right;"><?=$pagination['infos'];?></td>
        </tr>
      </tfoot>
      <tbody><tr><td>&nbsp;</td></tr></tbody>
    </table>