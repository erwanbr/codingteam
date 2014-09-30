<h1><?=i18n('Tags cloud');?></h1>

<p class="spacer">&nbsp;</p>

<? foreach($tags as $tag): ?>
  <a href="projects/browse/tags/<?=$tag['urlname'];?>" style="font-size: <?=$tag['size'];?>em;" title="<?=$tag['value'];?>"><?=$tag['name'];?></a> 
<? endforeach; ?>