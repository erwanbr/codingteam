<h1><?=i18n('Download');?></h1>

<div class="feed"><?=$feed;?></div>
  <?php if ($has_version): ?>

    <?php $vid = 0; ?>
    <?php foreach ($all_versions_array as $version => $downloads): ?>

      <?php if ($vid == 0): ?>
        <div class="prettylist_box">
          <h2 style="overflow: visible;"><?=i18n('Last available version: %(v)s', array('v' => $version));?>
            <span class="version_tag" style="background-color: #<?=$downloads[0]['color'];?>;">
              <strong/><?=$downloads[0]['state'];?></strong></span>
            <span class="download_tag">
              <i class="fas fa-download fa-fw"></i> <?=i18nNumber($downloads[2]['number'], $lang);?></span>
          </h2>

          <ul class="prettylist_content">
            <?php $i = 0; ?>
            <?php foreach ($downloads[1] as $v): ?>
              <li class="prettylist_browsing">
                <span class="date"><i class="fas fa-clock fa-fw"></i><?=$v['date'];?></span>
                <?php if ($v['size'] != '-'): ?>
                  <span class="date"><i class="fas fa-file-archive fa-fw"></i><?=$v['size'];?></span>
                <?php endif; ?>
                <span class="download"><i class="fas fa-download fa-fw"></i><?=$v['number'];?></span>

                <h4><a href="<?=$v['url'];?>"><?=$v['title'];?></a></h4>
                <?php if ($v['hash'] != '-'): ?>
                  <span class="second"><?=i18n('Hash (MD5): %(hash)s', array('hash' => '<em>'.$v['hash'].'</em>'));?></span>
                <?php endif; ?>
                <span class="desc"><?=$v['text'];?></span>
              </li>
              <?php $i ++; ?>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php elseif ($vid == 1): ?>
          <h2><?=i18n('Older versions available');?></h2>
      <?php endif; ?>

      <?php if ($vid > 0): ?>
        <div class="prettylist_box">
          <h2 style="overflow: visible;"><a href="project/<?=$_dbname;?>/download#null" onclick="javascript:hideorshow('<?=$version;?>');"><?=$version;?></a>
            <span class="version_tag" style="background-color: #<?=$downloads[0]['color'];?>;">
              <strong/><?=$downloads[0]['state'];?></strong></span>
            <span class="download_tag">
              <i class="fas fa-download fa-fw"></i> <?=i18nNumber($downloads[2]['number'], $lang);?></span>
          </h2>

          <ul class="prettylist_content" id="down<?=$version;?>">
            <?php $i = 0; ?>
            <?php foreach ($downloads[1] as $v): ?>
              <li class="prettylist_browsing">
                <span class="date"><i class="fas fa-clock fa-fw"></i><?=$v['date'];?></span>
                <?php if ($v['size'] != '-'): ?>
                  <span class="date"><i class="fas fa-file-archive fa-fw"></i><?=$v['size'];?></span>
                <?php endif; ?>
                <span class="download"><i class="fas fa-download fa-fw"></i><?=$v['number'];?></span>

                <h4><a href="<?=$v['url'];?>"><?=$v['title'];?></a></h4>
                <?php if ($v['hash'] != '-'): ?>
                  <span class="second"><?=i18n('Hash (MD5): %(hash)s', array('hash' => '<em>'.$v['hash'].'</em>'));?></span>
                <?php endif; ?>
                <span class="desc"><?=$v['text'];?></span>
              </li>
              <?php $i ++; ?>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php $vid ++; ?>
    <?php endforeach; ?>

  <?php else: ?>
    <em><?=i18n('This project has no version. You could not download it!');?></em>
  <?php endif; ?>

<script type="text/javascript">
function onload()
{
    var load_versions = new Array(<?=$versions_list;?>);
    load_versions.shift();

    for (var i=0; i<load_versions.length; i++)
    {
        var version = load_versions[i];
        document.getElementById('down' + version).style.display='none';
    }
}
window.onload = onload();

function hideorshow(version)
{
    formconf = document.getElementById('down' + version);

    if (formconf.style.display == 'none')
        formconf.style.display = 'block';
    else
        formconf.style.display = 'none';
}
</script>
