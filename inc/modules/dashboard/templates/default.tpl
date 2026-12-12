<h1><?=i18n('Dashboard for %(nick)s', array('nick' => $nick));?></h1>

<div class="dashboard-layout">
  <aside class="dashboard-side">

      <table style="width: 100%;margin-bottom: 20px;">
        <thead>
          <tr>
            <th><?=i18n('My account');?></th>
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
                <li><a href="teams/create" style="background-image: url('public/images/icons/user-teamcreate.png');"><?=i18n('Create a team');?></a></li>
              </ul>
            </td>
          </tr>
        </tbody>
      </table>

      <table style="width: 100%;margin-bottom: 20px;">
        <thead>
          <tr>
            <th><?=i18n('My projects');?></th>
          </tr>
        </thead>
        <tfoot>
          <tr>
            <td>
              <?=i18n('%(nb)d projects', array('nb' => count($own_projects)));?>
            </td>
          </tr>
        </tfoot>
        <tbody>
          <?php if (count($own_projects) > 0): ?>
            <?php foreach ($own_projects as $project): ?>
              <tr>
                <td style="width: 65%;">
                  <a href="dashboard/edit/<?=$project['dbname'];?>" title="<?=i18n('Edit this project');?>"><img src="public/images/icons/edit.png" alt="edit" /></a>
                  <a href="project/<?=$project['dbname'];?>"><strong><?=$project['lname'];?></strong></a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td>
                <em><?=i18n('There are no projects.');?></em>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>

      <table style="width: 100%;margin-bottom: 20px;">
        <thead>
          <tr>
            <th><?=i18n('Projects in which I contribute');?></th>
          </tr>
        </thead>
        <tfoot>
          <tr>
            <td>
              <?=i18n('%(nb)d projects', array('nb' => count($contrib_projects)));?>
            </td>
          </tr>
        </tfoot>
        <tbody>
          <?php if (count($contrib_projects) > 0): ?>
            <?php foreach ($contrib_projects as $project): ?>
              <tr>
                <td style="width: 65%;">
                  <a href="dashboard/edit/<?=$project['dbname'];?>" title="<?=i18n('Edit this project');?>"><img src="public/images/icons/edit.png" alt="edit" /></a>
                  <a href="project/<?=$project['dbname'];?>"><strong><?=$project['lname'];?></strong></a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td>
                <em><?=i18n('There are no projects.');?></em>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>

      <table style="width: 100%;margin-bottom: 20px;">
        <thead>
          <tr>
            <th><?=i18n('My teams');?></th>
          </tr>
        </thead>
        <tfoot>
          <tr>
            <td>
              <?=i18n('%(nb)d teams', array('nb' => count($teams)));?>
            </td>
          </tr>
        </tfoot>
        <tbody>
          <?php if (count($teams) > 0): ?>
            <?php foreach ($teams as $team): ?>
              <tr>
                <td style="width: 65%;">
                  <a href="teams/create/<?=$team['dbname'];?>" title="<?=i18n('Edit this team');?>"><img src="public/images/icons/edit.png" alt="edit" /></a>
                  <a href="teams/show/<?=$team['dbname'];?>"><strong><?=$team['name'];?></strong></a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td>
                <em><?=i18n('There are no teams.');?></em>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>

      <h4><?=i18n('Configure this timeline');?></h4>

      <form action="<?=getURLbyTags($this->page);?>/" method="get">
        <div class="tl-chips">
          <?php foreach (array('forum' => 'Forum', 'forum-answers' => 'Forum answers',
                               'download' => 'Download', 'news' => 'News',
                               'bugs' => 'Bugs', 'bugs-updates' => 'Bugs updates',
                               'doc' => 'Documentation', 'code' => 'Code',
                               'i18n' => 'Internationalization') as $tkey => $tname): ?>
            <label class="tl-chip"><input type="checkbox" name="<?=$tkey;?>" value="1" <?=(($tfeeds[$tkey]) ? 'checked="checked"' : '');?> /><?=i18n($tname);?></label>
          <?php endforeach; ?>
        </div>
        <p>
          <input type="submit" value="<?=i18n('Update');?>" class="submit" />
        </p>
      </form>

      <hr />

      <div class="feed"><?=$feed;?></div>

  </aside>
  <div class="dashboard-main">

<?php $tl_icons = array('download' => 'fa-download', 'bugs' => 'fa-bug',
                         'news' => 'fa-newspaper', 'doc' => 'fa-book',
                         'browse' => 'fa-code', 'forum' => 'fa-comments',
                         'i18n' => 'fa-globe-africa'); ?>
      <div class="tl-board">
        <h2 class="tl-board-title"><i class="fas fa-stream fa-fw"></i><?=i18n('Personal timeline');?></h2>
        <?php foreach ($timeline as $output): ?>
          <section class="tl-day">
            <h2><span><?=$output[0];?></span><small><?=((count($output[1]) == 1) ? i18n('1 event') : i18n('%(nb)d events', array('nb' => count($output[1]))));?></small></h2>
            <ul class="timeline">
              <?php foreach ($output[1] as $item): ?>
                <li class="t-<?=$item['_type'];?>">
                  <span class="tl-dot" aria-hidden="true"><i class="fas <?=$tl_icons[$item['_type']] ?? 'fa-circle';?> fa-fw"></i></span>
                  <div class="tl-card">
                    <div class="tl-head">
                      <a href="project/<?=$item['prj_dbname'];?>" class="tl-project"><img src="<?=$item['prj_logo'];?>" alt="" /><span><?=$item['prj_name'];?></span></a>
                      <time class="tl-time" title="<?=$item['idate'];?>"><?=mb_substr($item['time'], 0, 5);?></time>
                    </div>
                    <span class="title"><?=i18n('%(title)s by %(nick)s in %(type)s', array('title' => '<strong>'.$item['title'].'</strong>', 'nick' => $item['nick'], 'type' => $item['type']));?></span>
                    <?php if (trim($item['text']) !== ''): ?><p class="content"><?=$item['text'];?></p><?php endif; ?>
                    <div class="tl-foot"><?=$item['author'];?><span class="text_minus"><?=$item['idate'];?></span></div>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>
        <?php endforeach; ?>
      </div>

  </div>
</div>