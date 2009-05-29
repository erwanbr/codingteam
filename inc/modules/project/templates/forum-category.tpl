    <h1><?=i18n('Forum');?></h1>
    <a href="project/<?=$_dbname;?>/forum/add/<?=$category;?>"><?=i18n('Post a new topic');?></a>

    <h2><?=$category_human;?></h2>

    <table style="width: 100%;">
      <thead>
        <tr>
          <th><?=i18n('Subject');?></th>
          <th style="width: 20%;" class="center"><?=i18n('Author');?></th>
          <th style="width: 15%;" class="center"><?=i18n('Answers');?></th>
          <th style="width: 20%;" class="center"><?=i18n('Latest post');?></th>
        </tr>
      </thead>
      <tfoot>
        <tr>
          <td colspan="3"><?=$pagination['links'];?></td>
          <td style="text-align: right;" colspan="3"><?=$pagination['infos'];?></td>
        </tr>
      </tfoot>
      <tbody>
        <? if (sizeof($topics) > 0): ?>
          <? for($i=0; $i<sizeof($topics); $i++): ?>
          <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
            <tr>
              <td class="<?=$cl;?>">
                <a href="project/<?=$_dbname;?>/forum/show/<?=$topics[$i]['id'];?>">
                  <? if (!$topics[$i]['is_open']): ?>
                    <span style="text-decoration: line-through;font-weight: bold;"><?=$topics[$i]['title'];?></span>
                  <? else: ?>
                    <strong><?=$topics[$i]['title'];?></strong>
                  <? endif; ?>
                </a><br />
                <span class="text_normal" style="font-style: italic;">
                  <?=$topics[$i]['date'];?><?=$topics[$i]['pages'];?>
                </span>
              </td>
              <td class="center <?=$cl;?>"><?=$topics[$i]['nick'];?></td>
              <td class="center <?=$cl;?>" style="font-weight: bold;"><?=$topics[$i]['answers'];?></td>
              <td class="<?=$cl;?>" style="font-size: 0.8em;">
                <a href="<?=$topics[$i]['latest'][0];?>" style=""><em><?=$topics[$i]['latest'][1];?></em></a> -
                <?=$topics[$i]['latest'][2];?>
              </td>
            </tr>
          <? endfor; ?>
        <? else: ?>
          <tr>
            <td>
              <em><?=i18n('No subjects found.');?></em>
            </td>
          </tr>
        <? endif; ?>
      </tbody>
    </table>