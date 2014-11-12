<h1><?=i18n('Dashboard for %(nick)s', array('nick' => $nick));?></h1>

<table style="width: 100%;margin-top: 10px;">
  <tr>
    <td style="vertical-align: top;width: 22%;">

      <table style="width: 100%;margin-bottom: 20px;">
        <thead>
          <tr>
            <th colspan="4"><?=i18n('My account');?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <ul class="actiontools">
                <li><a href="users/show/<?=$nick;?>" style="background-image: url('public/images/icons/user-profile.png');"><?=i18n('User profile');?></a></li>
                <li><a href="users/messages" style="background-image: url('public/images/icons/mail_24.png');background-size: 16px 16px;"><?=i18n('Messages');?></a></li>
                <li><a href="users/briefcase" style="background-image: url('public/images/icons/user-briefcase.png');"><?=i18n('Briefcase');?></a></li>
                <li><a href="users/register/<?=$nick;?>" style="background-image: url('public/images/icons/user-profileedit.png');"><?=i18n('Edit profile');?></a></li>
                <li><a href="projects/add" style="background-image: url('public/images/icons/user-projectadd.png');"><?=i18n('Add a project');?></a></li>
                <li><a href="team/create" style="background-image: url('public/images/icons/user-teamcreate.png');"><?=i18n('Create a team');?></a></li>
              </ul>
            </td>
          </tr>
        </tbody>
      </table>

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
                <td style="width: 65%;">
                  <a href="dashboard/edit/<?=$project['dbname'];?>" title="<?=i18n('Edit this project');?>"><img src="public/images/icons/edit.png" alt="edit" /></a>
                  <a href="project/<?=$project['dbname'];?>"><strong><?=$project['lname'];?></strong></a>
                </td>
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
                <td style="width: 65%;">
                  <a href="dashboard/edit/<?=$project['dbname'];?>" title="<?=i18n('Edit this project');?>"><img src="public/images/icons/edit.png" alt="edit" /></a>
                  <a href="project/<?=$project['dbname'];?>"><strong><?=$project['lname'];?></strong></a>
                </td>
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
            <th colspan="4"><?=i18n('My teams');?></th>
          </tr>
        </thead>
        <tfoot>
          <tr>
            <td colspan="4">
              <?=i18n('%(nb)d teams', array('nb' => count($teams)));?>
            </td>
          </tr>
        </tfoot>
        <tbody>
          <? if (count($teams) > 0): ?>
            <? foreach ($teams as $team): ?>
              <tr>
                <td style="width: 65%;">
                  <a href="teams/create/<?=$team['dbname'];?>" title="<?=i18n('Edit this team');?>"><img src="public/images/icons/edit.png" alt="edit" /></a>
                  <a href="teams/show/<?=$team['dbname'];?>"><strong><?=$team['name'];?></strong></a>
                </td>
              </tr>
            <? endforeach; ?>
          <? else: ?>
            <tr>
              <td colspan="4">
                <em><?=i18n('There are no teams.');?></em>
              </td>
            </tr>
          <? endif; ?>
        </tbody>
      </table>

      <h4><?=i18n('Configure this timeline');?></h4>
      
      <form action="<?=getURLbyTags($this->page);?>/" method="get">
        <p>
          <label><input type="checkbox" name="forum" value="1" <?=(($tfeeds['forum']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Forum');?></label><br />
          <label><input type="checkbox" name="forum-answers" value="1" <?=(($tfeeds['forum-answers']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Forum answers');?></label><br />
          <label><input type="checkbox" name="download" value="1" <?=(($tfeeds['download']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Download');?></label><br />
          <label><input type="checkbox" name="news" value="1" <?=(($tfeeds['news']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('News');?></label><br />
          <label><input type="checkbox" name="bugs" value="1" <?=(($tfeeds['bugs']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Bugs');?></label><br />
          <label><input type="checkbox" name="bugs-updates" value="1" <?=(($tfeeds['bugs-updates']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Bugs updates');?></label><br />
          <label><input type="checkbox" name="doc" value="1" <?=(($tfeeds['doc']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Documentation');?></label><br />
          <label><input type="checkbox" name="code" value="1" <?=(($tfeeds['code']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Code');?></label><br />
          <label><input type="checkbox" name="i18n" value="1" <?=(($tfeeds['i18n']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Internationalization');?></label><br />
        </p>
        <p>
          <input type="submit" value="<?=i18n('Update');?>" class="submit" />
        </p>
      </form>

      <hr />

      <div class="feed"><?=$feed;?></div>

    </td>
    <td style="vertical-align: top;width: 68%;">

      <table style="width: 100%;">
        <thead>
          <tr>
            <th colspan="4"><?=i18n('Personal timeline');?></th>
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
                      <em><?=$item['time'];?></em>
                      <span class="title"><?=i18n('%(title)s by %(nick)s in %(type)s', array('title' => $item['title'], 'nick' => $item['nick'], 'type' => $item['type']));?></span>
                      <a href="project/<?=$item['prj_dbname'];?>" style="float: right;" class="project"><strong><?=$item['prj_name'];?></strong><br /><img src="<?=$item['prj_logo'];?>" alt="logo" /></a>
                      <span class="content"><?=$item['text'];?></span>
                      <br /><span class="text_minus"><?=$item['idate'];?></span><?=$item['author'];?>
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