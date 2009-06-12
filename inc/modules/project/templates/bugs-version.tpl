    <h1><?=i18n('Bug tracking');?></h1>
    <p><a href="project/<?=$_dbname;?>/bugs/add/version:<?=$_version;?>"><?=i18n('» Click here to report a bug on this project.');?></a></p>

    <h2>
      <span style="font-size: 0.60em;float: right;line-height: 3.5em;">
        <? if ($showclosed): ?>
          <a href="project/<?=$_dbname;?>/bugs/version/<?=$_version;?>"><?=i18n('view only active bugs');?></a>
        <? else: ?>
          <a href="project/<?=$_dbname;?>/bugs/version/<?=$_version;?>/forceclosed"><?=i18n('view all bugs (including closed)');?></a>
        <? endif; ?>
      </span>
      <?=i18n('Bugs in %(what)s %(version)s', array('what' => $what, 'version' => $_version));?>
    </h2>

    <table style="width: 100%;">
      <thead>
        <tr>
          <th style="width: 5%;" <?=(($orderby == 'id') ? 'class="current-th"' : '');?>>
            <a href="project/<?=$_dbname;?>/bugs/version/<?=$_version;?><?=(($showclosed) ? '/forceclosed' : '');?>/id:asc">
              <img src="public/images/sort-asc.gif" alt="sort" /></a>

            <a href="project/<?=$_dbname;?>/bugs/version/<?=$_version;?><?=(($showclosed) ? '/forceclosed' : '');?>/id:desc">
              <img src="public/images/sort-desc.gif" alt="sort" /></a>

            <?=i18n('ID');?>
          </th>

          <th <?=(($orderby == 'name') ? 'class="current-th"' : '');?>>
            <a href="project/<?=$_dbname;?>/bugs/version/<?=$_version;?><?=(($showclosed) ? '/forceclosed' : '');?>/name:asc">
              <img src="public/images/sort-asc.gif" alt="sort" /></a>

            <a href="project/<?=$_dbname;?>/bugs/version/<?=$_version;?><?=(($showclosed) ? '/forceclosed' : '');?>/name:desc">
              <img src="public/images/sort-desc.gif" alt="sort" /></a>

            <?=i18n('Name');?>
          </th>

          <th style="width: 10%;" <?=(($orderby == 'priority') ? 'class="current-th"' : '');?>>
            <a href="project/<?=$_dbname;?>/bugs/version/<?=$_version;?><?=(($showclosed) ? '/forceclosed' : '');?>/priority:asc">
              <img src="public/images/sort-asc.gif" alt="sort" /></a>

            <a href="project/<?=$_dbname;?>/bugs/version/<?=$_version;?><?=(($showclosed) ? '/forceclosed' : '');?>/priority:desc">
              <img src="public/images/sort-desc.gif" alt="sort" /></a>

            <?=i18n('Priority');?>
          </th>

          <th style="width: 10%;" <?=(($orderby == 'status') ? 'class="current-th"' : '');?>>
            <a href="project/<?=$_dbname;?>/bugs/version/<?=$_version;?><?=(($showclosed) ? '/forceclosed' : '');?>/status:asc">
              <img src="public/images/sort-asc.gif" alt="sort" /></a>

            <a href="project/<?=$_dbname;?>/bugs/version/<?=$_version;?><?=(($showclosed) ? '/forceclosed' : '');?>/status:desc">
              <img src="public/images/sort-desc.gif" alt="sort" /></a>

            <?=i18n('Status');?>
          </th>
        </tr>
      </thead>
      <tfoot>
        <tr>
          <td colspan="3">
            <?=$pagination['links'];?>
          &nbsp;</td>
          <td style="text-align: right;">
            <?=$pagination['infos'];?>
          </td>
        </tr>
      </tfoot>
      <tbody>
        <? for($i=0; $i<sizeof($bugs); $i++): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td class="center <?=$cl;?>" style="font-weight: bold;">
              <a href="project/<?=$_dbname;?>/bugs/show/<?=$bugs[$i]['id'];?>">#<?=$bugs[$i]['id'];?></a>
            </td>
            <td style="padding: 5px;" class="<?=$cl;?>">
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

              <a href="project/<?=$_dbname;?>/bugs/show/<?=$bugs[$i]['id'];?>" style="display: block;"><?=$bugs[$i]['name'];?></a>
            </td>
            <td style="color: #<?=$bugs[$i]['pr_color'];?>;" class="center <?=$cl;?>">
              <?=$_priority[$bugs[$i]['priority']];?>
            </td>
            <td style="color: #<?=$bugs[$i]['st_color'];?>;" class="center <?=$cl;?>">
              <?=$_status[$bugs[$i]['status']];?>
            </td>
          </tr>
        <? endfor; ?>
      </tbody>
    </table>