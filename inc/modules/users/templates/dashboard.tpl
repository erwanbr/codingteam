<h1><?=i18n('Dashboard for %(nick)s', array('nick' => $nick));?></h1>


<h2><?=i18n('Personal timeline');?></h2>

<table style="width: 100%;">
  <tr>
    <td style="vertical-align: top;width: 32%;">

      <table style="width: 100%;margin-bottom: 20px;">
        <thead>
          <tr>
            <th colspan="4"><?=i18n('My projects');?></th>
          </tr>
        </thead>
        <tfoot>
          <tr>
            <td colspan="4">
              <?=i18n('%(nb)d projects', array('nb' => count($own_projects)));?>
            </td>
          </tr>
        </tfoot>
        <tbody>
          <? if (count($own_projects) > 0): ?>
            <? foreach ($own_projects as $project): ?>
              <tr>
                <td style="width: 65%;"><a href="project/<?=$project['dbname'];?>"><?=$project['lname'];?></a></td>
                <td><span class="text_special"><?=$project['popularity'];?>%</span></td>
                <td><strong><?=$project['downloads'];?></strong></td>
                <td><a href="project/<?=$project['dbname'];?>/timeline">»</a></td>
              </tr>
            <? endforeach; ?>
          <? else: ?>
            <tr>
              <td colspan="4">
                <em><?=i18n('There are no projects.');?></em>
              </td>
            </tr>
          <? endif; ?>
        </tbody>
      </table>

      <table style="width: 100%;margin-bottom: 20px;">
        <thead>
          <tr>
            <th colspan="4"><?=i18n('Projects in which I contribute');?></th>
          </tr>
        </thead>
        <tfoot>
          <tr>
            <td colspan="4">
              <?=i18n('%(nb)d projects', array('nb' => count($contrib_projects)));?>
            </td>
          </tr>
        </tfoot>
        <tbody>
          <? if (count($contrib_projects) > 0): ?>
            <? foreach ($contrib_projects as $project): ?>
              <tr>
                <td style="width: 65%;"><a href="project/<?=$project['dbname'];?>"><?=$project['lname'];?></a></td>
                <td><span class="text_special"><?=$project['popularity'];?>%</span></td>
                <td><strong><?=$project['downloads'];?></strong></td>
                <td><a href="project/<?=$project['dbname'];?>/timeline">»</a></td>
              </tr>
            <? endforeach; ?>
          <? else: ?>
            <tr>
              <td colspan="4">
                <em><?=i18n('There are no projects.');?></em>
              </td>
            </tr>
          <? endif; ?>
        </tbody>
      </table>

      <hr />

      <h4><?=i18n('Configure this timeline');?></h4>

      <div class="evidence" style="width: 100%;">
        <form action="<?=getURLbyTags($this->page);?>/" method="get">
          <p>
            <label><input type="checkbox" name="forum" value="1" <?=(($tfeeds['forum']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Forum');?></label>
            <label><input type="checkbox" name="forum-answers" value="1" <?=(($tfeeds['forum-answers']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Forum answers');?></label>
            <label><input type="checkbox" name="download" value="1" <?=(($tfeeds['download']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Download');?></label>
            <label><input type="checkbox" name="news" value="1" <?=(($tfeeds['news']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('News');?></label>
            <label><input type="checkbox" name="bugs" value="1" <?=(($tfeeds['bugs']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Bugs');?></label>
            <label><input type="checkbox" name="bugs-updates" value="1" <?=(($tfeeds['bugs-updates']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Bugs updates');?></label>
            <label><input type="checkbox" name="doc" value="1" <?=(($tfeeds['doc']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Documentation');?></label>
            <label><input type="checkbox" name="code" value="1" <?=(($tfeeds['code']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Code');?></label>
            <label><input type="checkbox" name="i18n" value="1" <?=(($tfeeds['i18n']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Internationalization');?></label>
          </p>
          <p>
            <input type="submit" value="<?=i18n('Update');?>" class="submit" />
          </p>
        </form>
      </div>

      <hr />

      <div class="feed" style="background-image: url('public/images/feed.png');">
        <?=$feed;?></div>

    </td>
    <td style="vertical-align: top;width: 68%;">

      <table style="width: 100%;">
        <thead>
          <tr>
            <th colspan="4"><?=i18n('Report');?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="reportbox">
              <? foreach ($timeline as $output): ?>
                <h2><?=$output[0];?></h2>
                <ul class="timeline">
                  <? foreach ($output[1] as $item): ?>
                    <li class="t-<?=$item['_type'];?>">
                      <a href="project/<?=$item['prj_dbname'];?>" style="float: right;"><span class="text_important"><?=$item['prj_name'];?></a>
                      <em><?=$item['time'];?></em>
                      <?=i18n('%(title)s by %(nick)s in %(type)s', array('title' => $item['title'], 'nick' => $item['nick'], 'type' => $item['type']));?>
                      <br /><span style="font-style: italic;" class="text_normal"><?=$item['text'];?></span>
                    </li>
                  <? endforeach; ?>
                </ul>
              <? endforeach; ?>
            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>