    <h1><?=i18n('News');?></h1>
    <? if (is_string($admlink)): ?>
      <a href="project/<?=$_dbname;?>/news/add"><?=i18n('Add a new post');?></a>
    <? endif; ?>

    <div class="project-news-sum">
      <h2><a href="<?=$link;?>"><?=$title;?></a></h2>

      <div class="content">
        <?=$text;?>

        <p class="infos">
          <?=$infos;?>
          <?=$more;?>
        </p>
      </div>
    </div>