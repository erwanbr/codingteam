<h1><?=i18n('Browse the code');?></h1>

<ul class="actiontools" style="width: 250px;float: right;">
  <li><a href="project/<?=$dbname;?>/browse/downloaddiff/<?=$prev_rev;?>/<?=$next_rev;?><?=$path;?>" style="background-image: url('public/images/icons/project-code-diff.png');"><?=i18n('Download a patch');?></a></li>
</ul>

<p class="spacer" style="clear: both;">&nbsp;</p>

<table style="width: 95%;margin-left: auto;margin-right: auto;margin-top: 10px;" class="border_left border_right border_top border_bottom">
  <thead>
    <tr>
      <th colspan="2"><?=i18n('Differences between %(prev)s and %(next)s on %(path)s.', array('prev' => $prev_rev, 'next' => $next_rev, 'path' => $path));?></th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td style="padding: 10px;"><?=i18n('Number of edited files:');?></td>
      <td style="padding: 10px;">
        <strong><?=$nb;?></strong>
        <?=i18n('(%(a)d added, %(d)d deleted and %(m)d modified)', array('a' => count($sum[0]), 'd' => count($sum[1]), 'm' => count($sum[2])));?>
      </td>
    </tr>
    <?php if ($is_commit): ?>
    <tr>
      <td style="padding-left: 10px;width: 20%;vertical-align: top;">
        <?=i18n('Revision %(rev)s', array('rev' => '<strong>'.$rev.'</strong>'));?><br />
        <?=$c_author;?>
        <p><em><?=$c_date;?></em></p>
      </td>
      <td style="vertical-align: top;padding: 10px;" class="background_title"><?=$c_msg;?></td>
    </tr>
    <?php endif; ?>
    <tr>
      <td colspan="2">
        <table style="width: 100%;">
          <thead>
            <tr>
              <th style="width: 33%;"><?=i18n('Added file(s)');?></th>
              <th style="width: 33%;"><?=i18n('Deleted file(s)');?></th>
              <th style="width: 33%;"><?=i18n('Modified file(s)');?></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td style="vertical-align: top;">
                <ul>
                  <?php foreach($sum[0] as $item): ?>
                    <li><a href="project/<?=$dbname;?>/browse<?=$item;?>/?rev=<?=$next_rev;?>"><?=$item;?></a></li>
                  <?php endforeach; ?>
                </ul>
              </td>
              <td style="vertical-align: top;">
                <ul>
                  <?php foreach($sum[1] as $item): ?>
                    <li><a href="project/<?=$dbname;?>/browse<?=$item;?>/?rev=<?=$prev_rev;?>"><?=$item;?></a></li>
                  <?php endforeach; ?>
                </ul>
              </td>
              <td style="vertical-align: top;">
                <ul>
                  <?php $i = 0; ?>
                  <?php foreach($sum[2] as $item): ?>
                    <?php $i ++; ?>
                    <li class="modifiedfiles">
                      <a href="project/<?=$dbname;?>/browse<?=$item;?>/?rev=<?=$next_rev;?>"><?=$item;?></a>
                      <span class="anchor"><a href="<?=getURLByTags($this->page);?>#file<?=$i;?>">↓</a></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </td>
            </tr>
          </tbody>
        </table>
      </td>
    </tr>
  </tbody>
</table>

<?php $i = 0; ?>
<?php foreach($sum[2] as $item): ?>
  <?php if (isset($diff[$item])): ?>
  <?php $i ++; ?>
    <p>&nbsp;</p>
    <div class="fstree">
      <ul>
        <li class="dir" id="file<?=$i;?>">
          <a href="project/<?=$dbname;?>/browse/?rev=<?=$next_rev;?>">/</a>
        </li>
        <?php foreach ($tags[$item] as $key => $value): ?>
          <?php ((end($tags[$item]) == $value) ? $cl = 'current' : $cl = ''); ?>
          <li class="<?=((end($tags[$item]) == $value) ? 'file' : 'dir');?> <?=$cl;?>">
            <a href="project/<?=$dbname;?>/browse<?=$value;?>/?rev=<?=$next_rev;?>"><?=$key;?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <table style="width: 100%;overflow: auto;display: block;">
      <thead>
        <tr>
          <th style="width: 3%;"><?=i18n('Old');?></th>
          <th style="width: 3%;"><?=i18n('New');?></th>
          <th><?=i18n('Code');?></th>
        </tr>
      </thead>
      <tbody class="sourcecode_area">
        <?=$diff[$item];?>
      </tbody>
    </table>
  <?php endif; ?>
<?php endforeach; ?>