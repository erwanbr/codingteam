    <h1><?=i18n('News');?></h1>
    <? if (is_string($admlink)): ?>
      <a href="project/<?=$_dbname;?>/news/add"><?=i18n('Add a new post');?></a>
    <? endif; ?>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed;?></div>

    <? foreach ($news as $item): ?>
      <div class="project-news-sum">
        <h2><a href="<?=$item['link'];?>"><?=$item['title'];?></a></h2>

        <div class="content">
          <?=$item['text'];?>

          <p class="infos">
            <?=$item['infos'];?>
          </p>
        </div>
      </div>
    <? endforeach; ?>

    <table style="width: 100%;">
      <tfoot>
        <tr>
          <td style="width: 80%;">
            <?=$pagination['pages'];?>
          </td>
          <td style="text-align: right;">
            <?=$pagination['infos'];?>
          </td>
        </tr>
      </tfoot>
      <tbody><tr><td>&nbsp;</td></tr></tbody>
    </table>