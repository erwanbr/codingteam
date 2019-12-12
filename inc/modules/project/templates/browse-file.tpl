<h1><?=i18n('Browse the code');?></h1>

<?php foreach ($tags as $key => $value): ?> <?php endforeach; ?>

<table style="width: 80%;margin-left: auto;margin-right: auto;" class="border_left border_right border_top border_bottom">
  <thead>
    <tr>
      <th colspan="2">
        <span style="float: right;"><a href="project/<?=$dbname;?>/browse/log<?=$value;?>"><?=i18n('Revision log');?></a></span>
        <?=i18n('Information on the revision');?>
      </th>
      <th><?=i18n('Clone the sources');?></th>
    </tr>
  </thead>
  <tbody>
    <tr class="background_table_first">
      <td style="width: 20%;vertical-align: top;">
        <?=i18n('Revision %(rev)s', array('rev' => '<strong>'.$rev.'</strong>'));?><br />
        <?=$l_author;?>

        <p class="spacer">&nbsp;</p>

        <?php if ($rev > 0): ?>
          <a href="project/<?=$dbname;?>/browse/diff/<?=($rev - 1);?>/<?=$rev;?><?=$value;?>" style="background-image: url('public/images/icons/project-code-diff.png');background-repeat: no-repeat;min-height: 16px;display: block;padding-left: 20px;"><?=i18n('Show the differences');?></a>
        <?php endif; ?>

        <form action="<?=getURLByTags($this->page);?>/" method="get">
          <div>
            <input type="text" style="width: 2.0em;" name="rev" value="<?=((strlen($rev) == 40) ? mb_substr($rev, 0, 7) : $rev);?>" />
            <input type="submit" class="submit" value="<?=i18n('Change revision');?>" />
          </div>
        </form>
      </td>
      <td style="width: 40%;vertical-align: top;padding: 10px;" class="background_title">
        <?php if ($rev > 0): ?>
          <?=$l_msg;?>
        <?php else: ?>
          -
        <?php endif; ?>
      </td>
      <td style="width: 40%;vertical-align: top;">
        <?=i18n('You can get the sources via %(scm)s.', array('scm' => '<strong>'.$_scm_type.'</strong>'));?><br />
        <img src="public/images/icons/code.png" alt="code" style="float: left;padding-top: 6px;margin-right: 3px;" /><input type="text" value="<?=$_scm_url;?>" style="width: 90%;" readonly="readonly" />

        <p class="spacer">&nbsp;</p>

        <a href="project/<?=$dbname;?>/browse/download<?=$value;?><?=$linkr;?>" style="background-image: url('public/images/icons/project-download.png');background-repeat: no-repeat;min-height: 16px;display: block;padding-left: 20px;"><?=i18n('Download this file');?></a>
      </td>
    </tr>
  </tbody>
</table>

<p class="spacer">&nbsp;</p>

<div class="fstree">
  <ul>
    <li class="dir">
      <a href="project/<?=$dbname;?>/browse<?=$linkr;?>">/</a>
    </li>
    <?php foreach ($tags as $key => $value): ?>
      <?php ((end($tags) == $value) ? $cl = 'file current' : $cl = 'dir'); ?>
      <li class="<?=$cl;?>">
        <a href="project/<?=$dbname;?>/browse<?=$value;?><?=$linkr;?>"><?=$key;?></a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>

<?php if (!$is_binary): ?>
  <?=$code;?>
<?php elseif ($is_binary && !isset($message)): ?>
  <img src="<?=$img;?>" alt="<?=$value;?>" style="max-width: 100%;" />
<?php else: ?>
  <?=$message;?>
<?php endif; ?>