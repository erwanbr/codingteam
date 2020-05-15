<h1><?=i18n('Board');?></h1>

<div class="bugsfilter">
  <div class="bugsfilterbtn">
    <h2 class="leftheader"><?=i18n('Milestone: %(v)s', array('v' => '<u>' . $milestone . '</u>'));?>
      <span class="version_tag">
        <i class="fas fa-info-circle boardstatus" style="background-color: #<?=$milestone_color;?>;"></i>
        <strong/><?=$milestone_state;?></strong></span>
      <span class="version_tag">
        <i class="fas fa-tasks fa-fw"></i>
        <?=i18n('%(tickets)d tickets', array('tickets' => $milestone_tickets));?></span>
    </h2>
    <div id="bugsor"><span><?=i18n('or');?></span></div>
    <div class="bugspreselect">
      <select id="jscboxurl" name="sel" onChange="window.location=document.getElementById('jscboxurl').value">
        <option disabled="disabled" selected="selected"><?=i18n('Select another milestone');?></option>
        <?php $i = 0; ?>
        <?php foreach ($milestones as $mil): ?>
          <option value="project/<?=$_dbname;?>/board<?=(($i > 0) ? '/'.$mil : '');?>"><?=$mil;?></option>
          <?php $i ++; ?>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
</div>

<p class="spacer">&nbsp;</p>

<a href="<?=$link_str;?>" class="bugs_board_nofilter"><?=i18n('Everything');?></a>
<!--
<span class="bugs_board_filter"><?=i18n('Filter by tag:');?></span>
-->
<ul class="tags_list_wdg">
  <?php foreach($_all_tags as $tag): ?>
    <li><a href="<?=$link_str;?>/tag:<?=$tag;?>" <?=(($specified_tag == $tag) ? 'class="current"' : '');?>><?=$tag;?></a></li>
  <?php endforeach; ?>
</ul>

<p class="spacer">&nbsp;</p>

<table class="taskboard">
  <thead>
    <tr>
      <th><?=i18n('To do');?></th>
      <th><?=i18n('Work in progress');?></th>
      <th><?=i18n('Done');?></th>
    </tr>
  </thead>
  <tbody>
    <tr valign="top">
    <?php foreach(array('todo', 'workinprogress', 'done') as $state): ?>
      <td><ul class="prettylist_content buglist">
        <?php foreach($tickets[$state] as $ticket): ?>
          <li class="prettylist_browsing">
            <?php if (in_array($ticket['priority'], array('blocker', 'critical'))): ?>
              <span class="date buglist_priority" style="background-color: #<?=$ticket['pr_color'];?>;">
                <i class="fas fa-exclamation-circle fa-fw"></i>
                <?=$ticket['priority'];?>
              </span>
            <?php else: ?>
              <span class="date buglist_priority" style="background-color: #<?=$ticket['pr_color'];?>;">
                <?=$ticket['priority'];?>
              </span>
            <?php endif; ?>
<!--
            <?php if ($ticket['type'] == 'featurerequest'): ?>
              <span class="date buglist_frquest">
                <i class="fas fa-plus-circle fa-fw"></i>
                <?=i18n('Feature request');?>
              </span>
            <?php endif; ?>

            <?php if ($ticket['has_attachements']): ?>
              <span class="date buglist_attach">
                <i class="fas fa-file-alt fa-fw"></i>
                <?=i18n('Attachement');?>
              </span>
            <?php endif; ?>
-->
            <a href="project/<?=$_dbname;?>/bugs/show/<?=$ticket['id'];?>" style="display: block;line-height: 2.0em;">
              <strong class="buglist_number">#<?=$ticket['id'];?></strong>
              <strong><?=$ticket['name'];?></strong>
            </a><br />
<!--
            <?php if(!empty($ticket['version'])): ?>
              <span class="buglist_info buglist_version">
                <i class="fas fa-code-branch fa-fw"></i>
                <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;withversion=1&amp;version=<?=$ticket['version'];?>"><?=$ticket['version'];?></a>
              </span>
            <?php endif; ?>
-->
            <?php if ($ticket['_status'] == 'unconfirmed'): ?>
              <span class="buglist_info buglist_status">
                <i class="fas fa-question fa-fw"></i>
                <?=i18n('Unconfirmed');?>
              </span>
            <?php elseif ($ticket['_status'] == 'resolved'): ?>
              <span class="buglist_info buglist_status_ok">
                <i class="fas fa-check-circle fa-fw"></i>
                <?=i18n('Resolved and closed');?>
              </span>
            <?php elseif ($ticket['_status'] == 'rejected'): ?>
              <span class="buglist_info buglist_status_no" style="color: #<?=$ticket['st_color'];?>;">
                <i class="fas fa-ban fa-fw"></i>
                <?=i18n('Rejected');?>
              </span>
            <?php elseif (in_array($ticket['_status'], array('needinformations', 'needcontributors', 'needtests'))): ?>
              <span class="buglist_info buglist_status">
                <i class="fas fa-exclamation fa-fw"></i>
                <?=$ticket['status'];?>
              </span>
            <?php elseif ($ticket['_status'] == 'confirmed'): ?>
              <span class="buglist_info buglist_status">
                <i class="fas fa-thumbs-up fa-fw"></i>
                <?=$ticket['status'];?>
              </span>
            <?php else: ?>
              <span class="buglist_info buglist_status">
                <i class="fas fa-spinner fa-fw"></i>
                <?=$ticket['status'];?>
              </span>
            <?php endif; ?>

            <span style="float: right;">
              <?php if ($ticket['assign_to'] != FALSE): ?>
                <?=$ticket['assign_to'];?>
              <?php endif; ?>
            </span>

          </li>
        <?php endforeach; ?>
      </ul></td>
    <?php endforeach; ?>
    </tr>
  </tbody>
</table>
