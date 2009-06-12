    <h1><?=i18n('Bug tracking');?></h1>
    <p><a href="project/<?=$_dbname;?>/bugs/add"><?=i18n('» Click here to report a bug on this project.');?></a></p>

    <h2><?=i18n('Latest bugs');?></h2>

    <table style="width: 100%;margin-bottom: 5px;" class="border_bottom">
      <thead>
        <tr>
          <th style="width: 5%;"><?=i18n('ID');?></th>
          <th><?=i18n('Name');?></th>
          <th style="width: 10%;"><?=i18n('Priority');?></th>
          <th style="width: 10%;"><?=i18n('Status');?></th>
        </tr>
      </thead>
      <tbody>
        <? for($i=0; $i<sizeof($bugs); $i++): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="center <?=$cl;?>" style="font-weight: bold;">
              <a href="project/<?=$_dbname;?>/bugs/show/<?=$bugs[$i]['id'];?>">#<?=$bugs[$i]['id'];?></a></td>
            <td class="<?=$cl;?>" style="padding: 5px;">
              <? if ($bugs[$i]['type'] == 'featurerequest'): ?>
                <img src="public/images/request.png" title="<?=i18n('Feature request');?>" alt="<?=i18n('Feature request');?>" style="float: right;padding-left: 5px;" />
              <? endif; ?>

              <? if ($bugs[$i]['has_attachements']): ?>
                <img src="public/images/package.png" title="<?=i18n('Attachement');?>" alt="<?=i18n('Attachement');?>" style="float: right;padding-left: 5px;" />
              <? endif; ?>

              <? if ($bugs[$i]['status'] == 'unconfirmed'): ?>
                <img src="public/images/li.png" title="<?=i18n('Unconfirmed');?>" alt="<?=i18n('Unconfirmed');?>" style="float: right;padding-left: 5px;" />
              <? elseif ($bugs[$i]['status'] == 'resolved'): ?>
                <img src="public/images/valid.png" title="<?=i18n('Resolved and closed');?>" alt="<?=i18n('Resolved and closed');?>" style="float: right;padding-left: 5px;" />
              <? endif; ?>

              <? if (in_array($bugs[$i]['priority'], array('blocker', 'critical'))): ?>
                <img src="public/images/important.png" title="<?=$_priority[$bugs[$i]['priority']];?>" alt="<?=$_priority[$bugs[$i]['priority']];?>" style="float: right;padding-left: 5px;" />
              <? endif; ?>

              <a href="project/<?=$_dbname;?>/bugs/show/<?=$bugs[$i]['id'];?>" style="display: block;"><?=$bugs[$i]['title'];?></a>
            </td>

            <td style="color: #<?=$_colors[$bugs[$i]['priority']];?>;" class="center <?=$cl;?>">
              <?=$_priority[$bugs[$i]['priority']];?></td>

            <td style="color: <?=$bugs[$i]['status_color'];?>;" class="center <?=$cl;?>">
              <?=$_status[$bugs[$i]['status']];?></td>
          </tr>
        <? endfor; ?>
      </tbody>
    </table>

    <div class="feed" style="background-image: url('public/images/feed.png');">
      <?=$feed;?></div>

    <h2><?=i18n('Show by version');?></h2>

    <table style="padding-left: 10px;padding-top: 5px;margin-bottom: 30px;width: 100%;">
      <? foreach ($versions as $version): ?>
        <tr>
          <td class="border_bottom_dotted" style="width: 2%;background: #<?=$version['bg'];?>;" title="<?=$version['st'];?>">&nbsp;</td>
          <td class="border_bottom_dotted" style="width: 15%;"><strong><?=$version['vn'];?></strong></td>
          <td class="border_bottom_dotted" style="width: 63%;">
            <a href="project/<?=$_dbname;?>/bugs/version/<?=$version['vn'];?>"><?=i18n('view only active bugs');?></a> -
            <a href="project/<?=$_dbname;?>/bugs/version/<?=$version['vn'];?>/forceclosed"><?=i18n('view all bugs (including closed)');?></a>
          </td>
          <td class="border_bottom_dotted" style="width: 20%;"><?=$version['tx'];?></td>
        </tr>
      <? endforeach; ?>
    </table>