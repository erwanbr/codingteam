    <h1><?=i18n('Search in CodingTeam');?></h1>

    <h2><?=i18n('%(nb)d results', array('nb' => sizeof($results)));?></h2>

    <table style="width: 100%;">
      <thead>
        <tr>
          <th colspan="2"><?=$in_array[$in];?></th>
        </tr>
      </thead>
      <tbody>
      <? if ($has_results): ?>
        <? for($i=0; $i<sizeof($results); $i++): ?>
        <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
        <tr>
          <td style="width: <?=$results[$i]['width'];?>%;background-image: url('<?=$results[$i]['image'];?>');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
            <a href="<?=$results[$i]['link'];?>" style="display: block;"><?=$results[$i]['name'];?></a>
          </td>
          <td class="<?=$cl;?>">
            <?=$results[$i]['text'];?>
          </td>
        </tr>
        <? endfor; ?>
      <? else: ?>
        <tr>
          <td colspan="2">&nbsp;<?=i18n('No results.');?></td>
        </tr>
      <? endif; ?>
      </tbody>
    </table>

    <? if ($external_search): ?>
    <p>&nbsp;</p>
    <h2><?=i18n('External results');?></h2>
    <table style="width: 100%;">
      <thead>
        <tr>
          <th colspan="2"><?=$in_array[$in];?></th>
        </tr>
      </thead>
      <tbody>
      <? foreach ($external_servers as $server): ?>
        <tr>
          <td colspan="2" class="background_title">
            <ul>
              <li><?=i18n('<strong>%(nb)d</strong> results from <strong>%(server)s</strong>:',
                          array('nb' => $server['nb'], 'server' => $server['name']));?></li>
            </ul>
          </td>
        </tr>
        <? if ($server['nb']): ?>
          <? for($i=0; $i<sizeof($server['results']); $i++): ?>
          <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
          <tr>
            <td style="width: 20%;background-image: url('<?=$server['results'][$i]['image'];?>');background-repeat: no-repeat;padding-left: 20px;" class="current-td">
              <a href="<?=$server['results'][$i]['link'];?>" style="display: block;"><?=$server['results'][$i]['name'];?></a>
            </td>
            <td class="<?=$cl;?>">
              <?=$server['results'][$i]['text'];?>
            </td>
          </tr>
          <? endfor; ?>
        <? else: ?>
          <tr>
            <td colspan="2">&nbsp;<?=i18n('No results.');?></td>
          </tr>
        <? endif; ?>
      <? endforeach; ?>
      </tbody>
    </table>
    <? endif; ?>

    <p>&nbsp;</p>
    <h2><?=i18n('Edit criterias');?></h2>
    <form action="<?=getURLbyTags($this->page);?>/" method="get">
      <table style="width: 72%;">
        <tr>
          <td style="width: 25%;" class="border_right"><strong><?=i18n('Search for:');?></strong></td>
          <td style="padding-left: 10px;"><input type="text" name="keyword" style="width: 95%" value="<?=((!empty($keyword)) ? htmlspecialchars($keyword) : '');?>" /></td>
         </tr>
         <tr>
          <td style="width: 25%;vertical-align: top;" class="border_right"><strong><?=i18n('As:');?></strong></td>
          <td style="padding-left: 10px;">
          <? foreach ($as_array as $key => $value): ?>
            <label><input type="radio" name="as" value="<?=$key;?>" <?=(($as == $key) ? ' checked="checked"' : '');?> />
              <?=$value;?></label><br />
          <? endforeach; ?>
          </td>
        </tr>
        <tr>
          <td style="width: 25%;vertical-align: top;" class="border_right"><strong><?=i18n('In:');?></strong></td>
          <td style="padding-left: 10px;">
            <select name="in" style="width: 95%;">
            <? foreach ($in_array as $key => $value): $ex = explode('-', $key); ?>
              <option value="<?=$key;?>" <?=(($in == $key) ? ' selected="selected"' : '');?>>
                <?=((isset($ex[1])) ? '&nbsp;&nbsp;' : '');?>
                <?=$value;?>
              </option>
            <? endforeach; ?>
            </select>
          </td>
        </tr>
        <tr>
          <td style="width: 25%;" class="border_right"><strong><?=i18n('Show by project:');?></strong></td>
          <td style="padding-left: 10px;"><input type="text" name="project" style="width: 50%;" value="<?=((!empty($project)) ? htmlspecialchars($project) : '');?>" />
          <strong><?=i18n('version: ');?></strong><input type="text" name="version" style="width: 20%;" value="<?=((!empty($version)) ? htmlspecialchars($version) : '');?>" /></td>
        </tr>
        <tr>
          <td style="width: 25%;" class="border_right"><strong><?=i18n('Results number:');?></strong></td>
          <td style="padding-left: 10px;padding-bottom: 10px;" class="border_bottom"">
            <select name="max">
              <option value="20" <?=( (isset($_GET['max']) && $_GET['max'] == 20) ? ' selected="selected"' : '');?>>20</option>
              <option value="40" <?=( (isset($_GET['max']) && $_GET['max'] == 40) ? ' selected="selected"' : '');?>>40</option>
              <option value="60" <?=( (isset($_GET['max']) && $_GET['max'] == 60) ? ' selected="selected"' : '');?>>60</option>
              <option value="80" <?=( (isset($_GET['max']) && $_GET['max'] == 80) ? ' selected="selected"' : '');?>>80</option>
              <option value="100" <?=( (isset($_GET['max']) && $_GET['max'] == 100) ? ' selected="selected"' : '');?>>100</option>
              <option value="120" <?=( (isset($_GET['max']) && $_GET['max'] == 120) ? ' selected="selected"' : '');?>>120</option>
            </select>
          </td>
        </tr>
      </table>
      <p>
        <input type="submit" class="submit" value="<?=i18n('Search');?>" style="width: 150px;" />
      </p>
    </form>