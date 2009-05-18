    <h1><?=i18n('Browse the code');?></h1>

    <table style="width: 95%;margin-left: auto;margin-right: auto;margin-top: 10px;" class="border_left border_right border_top border_bottom">
      <thead>
        <tr>
          <th colspan="2"><?=i18n('Differences between %(prev)d and %(next)d on %(path)s.', array('prev' => $prev_rev, 'next' => $next_rev, 'path' => $path));?></th>
        </tr>
      </thead>
      <tbody>
        <tr class="background_table_first">
          <td style="width: 23%;"><?=i18n('Number of edited files:');?></td>
          <td>
            <strong><?=$nb;?></strong>
            <?=i18n('(%(a)d added, %(d)d deleted and %(m)d modified)', array('a' => count($sum[0]), 'd' => count($sum[1]), 'm' => count($sum[2])));?>
          </td>
        </tr>
        <? if ($is_commit): ?>
        <tr class="background_table_second">
          <td style="width: 23%;"><?=i18n('Author:');?></td>
          <td><a href="users/show/<?=$c_author;?>"><?=$c_author;?></a></td>
        </tr>
        <tr class="background_table_first">
          <td style="width: 23%;"><?=i18n('Log message:');?></td>
          <td><?=$c_msg;?></td>
        </tr>
        <tr class="background_table_second">
          <td style="width: 23%;"><?=i18n('Date:');?></td>
          <td><?=$c_date;?></td>
        </tr>
        <? endif; ?>
        <tr>
          <td colspan="2"><hr /></td>
        </tr>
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
                      <? foreach($sum[0] as $item): ?>
                        <li><a href="project/<?=$dbname;?>/browse<?=$item;?>/?rev=<?=$next_rev;?>"><?=$item;?></a></li>
                      <? endforeach; ?>
                    </ul>
                  </td>
                  <td style="vertical-align: top;">
                    <ul>
                      <? foreach($sum[1] as $item): ?>
                        <li><a href="project/<?=$dbname;?>/browse<?=$item;?>/?rev=<?=$prev_rev;?>"><?=$item;?></a></li>
                      <? endforeach; ?>
                    </ul>
                  </td>
                  <td style="vertical-align: top;">
                    <ul>
                      <? $i = 0; ?>
                      <? foreach($sum[2] as $item): ?>
                        <? $i ++; ?>
                        <li class="modifiedfiles">
                          <a href="project/<?=$dbname;?>/browse<?=$item;?>/?rev=<?=$next_rev;?>"><?=$item;?></a>
                          <span class="anchor"><a href="<?=getURLByTags($this->page);?>#file<?=$i;?>">↓</a></span>
                        </li>
                      <? endforeach; ?>
                    </ul>
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>
      </tbody>
    </table>

    <? $i = 0; ?>
    <? foreach($sum[2] as $item): ?>
      <? if (isset($diff[$item])): ?>
      <? $i ++; ?>
        <p>&nbsp;</p>
        <div class="fstree">
          <ul>
            <li class="dir" id="file<?=$i;?>">
              <a href="project/<?=$dbname;?>/browse/?rev=<?=$next_rev;?>">/</a>
            </li>
            <? foreach ($tags[$item] as $key => $value): ?>
              <? ((end($tags[$item]) == $value) ? $cl = 'current' : $cl = ''); ?>
              <li class="<?=((end($tags[$item]) == $value) ? 'file' : 'dir');?> <?=$cl;?>">
                <a href="project/<?=$dbname;?>/browse<?=$value;?>/?rev=<?=$next_rev;?>"><?=$key;?></a>
              </li>
            <? endforeach; ?>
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
          <tbody>
            <?=$diff[$item];?>
          </tbody>
        </table>
      <? endif; ?>
    <? endforeach; ?>