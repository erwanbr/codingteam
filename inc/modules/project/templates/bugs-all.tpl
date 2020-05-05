<h1><?=i18n('Tasks');?></h1>

<form method="get" action="<?=getURLbyTags($this->page);?>/">
  <div class="bugsfilter">
    <input type="hidden" name="fancyitems" value="30" />

    <div class="bugsfilterbar"><div class="bar">
      <input type="text" name="keywords" value="" class="keywords" placeholder="<?=i18n('Keywords');?>" />

      <select name="status[]" multiple="multiple" id="selectstatus" size="1">
        <option value="active"><?=i18n('Active');?></option>
        <option value="closed"><?=i18n('Closed');?></option>
        <option value="waiting"><?=i18n('Waiting');?></option>
        <option value="unconfirmed"><?=i18n('Unconfirmed');?></option>
      </select>
      <script type="text/javascript">
        document.multiselect('#selectstatus');
        document.getElementById('selectstatus_input').placeholder = "<?=i18n('Status');?>";
      </script>

      <select name="priority[]" multiple="multiple" id="selectpriority" size="1">
        <option value="blocker"><?=i18n('Blocker');?></option>
        <option value="critical"><?=i18n('Critical');?></option>
        <option value="major"><?=i18n('Major');?></option>
        <option value="normal"><?=i18n('Normal');?></option>
        <option value="minor"><?=i18n('Minor');?></option>
        <option value="trivial"><?=i18n('Trivial');?></option>
      </select>
      <script type="text/javascript">
        document.multiselect('#selectpriority');
        document.getElementById('selectpriority_input').placeholder = "<?=i18n('Priority');?>";
      </script>

      <select name="type[]" multiple="multiple" id="selectkind" size="1">
        <option value="bugreport"><?=i18n('Bug');?></option>
        <option value="featurerequest"><?=i18n('Feature request');?></option>
      </select>
      <script type="text/javascript">
        document.multiselect('#selectkind');
        document.getElementById('selectkind_input').placeholder = "<?=i18n('Type');?>";
      </script>

      <select name="version[]" multiple="multiple" id="selectversion" size="1">
        <?php foreach ($versions as $version): ?>
          <option value="version:<?=$version['version'];?>">version:<?=$version['version'];?></option>
          <option value="milestone:<?=$version['version'];?>">milestone:<?=$version['version'];?></option>
        <?php endforeach; ?>
      </select>
      <script type="text/javascript">
        document.multiselect('#selectversion');
        document.getElementById('selectversion_input').placeholder = "<?=i18n('Versions');?>";
      </script>

      <select name="assign[]" multiple="multiple" id="selectassign" size="1">
          <option value="0"><?=i18n('Not assigned yet');?></option>
        <?php foreach ($adminslist as $key => $value): ?>
          <option value="<?=$key;?>"><?=$value;?></option>
        <?php endforeach; ?>
      </select>
      <script type="text/javascript">
        document.multiselect('#selectassign');
        document.getElementById('selectassign_input').placeholder = "<?=i18n('Assigned to');?>";
      </script>
    </div></div>

    <div class="bugsfilterbtn">
      <button type="submit">
        <i class="fas fa-check-circle fa-fw"></i>
        <?=i18n('Filter');?></button>
      <div id="bugsor"><span><?=i18n('or');?></span></div>
      <div class="bugspreselect">
        <select id="jscboxurl" name="sel" onChange="window.location=document.getElementById('jscboxurl').value">
          <option value="" <?=((!$filter_used) ? 'selected="selected"' : '');?> disabled="disabled"><?=i18n('Apply a pre-selected filter');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?order=id:desc" <?=(($filter_used == 'a') ? 'selected="selected"' : '');?>><?=i18n('Most recents reports');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?nbbugs=30&active=1&waiting=1&unconfirmed=1" <?=(($filter_used == 'b') ? 'selected="selected"' : '');?>><?=i18n('All opened reports');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?nbbugs=30&onlyfeaturerequest=1&active=1&waiting=1&unconfirmed=1" <?=(($filter_used == 'c') ? 'selected="selected"' : '');?>><?=i18n('Opened feature requests only');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?nbbugs=30&onlybug=1&active=1&waiting=1&unconfirmed=1" <?=(($filter_used == 'd') ? 'selected="selected"' : '');?>><?=i18n('Opened bugs only');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?nbbugs=30&active=1&waiting=1&unconfirmed=1&assignedtome=1" <?=(($filter_used == 'e') ? 'selected="selected"' : '');?>><?=i18n('Opened reports assigned to me');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?order=status:desc&nbbugs=30&active=1&waiting=1&unconfirmed=1&assignedtome=1" <?=(($filter_used == 'f') ? 'selected="selected"' : '');?>><?=i18n('Opened reports assigned to me (by status)');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?nbbugs=30&active=1&waiting=1&unconfirmed=1&notassign=1" <?=(($filter_used == 'g') ? 'selected="selected"' : '');?>><?=i18n('Opened and unassigned reports');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?order=version:desc&nbbugs=30&active=1&waiting=1&unconfirmed=1&notassign=1" <?=(($filter_used == 'h') ? 'selected="selected"' : '');?>><?=i18n('Opened and unassigned reports (by version)');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?nbbugs=30&active=1&waiting=1&unconfirmed=1&blocker=1&critical=1&major=1" <?=(($filter_used == 'i') ? 'selected="selected"' : '');?>><?=i18n('Opened important (blocker, critical or major) reports');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?order=version:desc&nbbugs=30&active=1&waiting=1&unconfirmed=1&blocker=1&critical=1&major=1" <?=(($filter_used == 'j') ? 'selected="selected"' : '');?>><?=i18n('Opened important (blocker, critical or major) reports (by version)');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?nbbugs=30&active=1&waiting=1&unconfirmed=1&withversion=1&version=" <?=(($filter_used == 'k') ? 'selected="selected"' : '');?>><?=i18n('Opened reports without version');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?nbbugs=30&active=1&waiting=1&unconfirmed=1&withmilestone=1&milestone=" <?=(($filter_used == 'l') ? 'selected="selected"' : '');?>><?=i18n('Opened reports without milestone');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?nbbugs=30&onlyfeaturerequest=1&active=1&waiting=1&unconfirmed=1&withmilestone=1&milestone=" <?=(($filter_used == 'm') ? 'selected="selected"' : '');?>><?=i18n('Opened feature requests without milestone');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?order=version:desc&nbbugs=30&onlyfeaturerequest=1&active=1&waiting=1&unconfirmed=1&withmilestone=1&milestone=" <?=(($filter_used == 'n') ? 'selected="selected"' : '');?>><?=i18n('Opened feature requests without milestone (by version)');?></option>
          <option value="project/<?=$_dbname;?>/bugs/?order=status:asc&nbbugs=30&closed=1" <?=(($filter_used == 'o') ? 'selected="selected"' : '');?>><?=i18n('Closed reports (by status)');?></option>
        </select>
      </div>
    </div>

  </div>
</form>


<p class="spacer">&nbsp;</p>

<h2><?=$countinginfos;?></h2>

  <ul class="prettylist_order">
    <li><a href="project/<?=$_dbname;?>/bugs/?order=id:desc<?=$linkstr;?>" <?=(($orderby == 'id') ? 'class="current"' : '');?>>Date</a></li>
    <li><a href="project/<?=$_dbname;?>/bugs/?order=priority:asc<?=$linkstr;?>" <?=(($orderby == 'priority') ? 'class="current"' : '');?>>Priority</a></li>
    <li><a href="project/<?=$_dbname;?>/bugs/?order=status:asc<?=$linkstr;?>" <?=(($orderby == 'status') ? 'class="current"' : '');?>>Status</a></li>
    <li><a href="project/<?=$_dbname;?>/bugs/?order=version:desc<?=$linkstr;?>" <?=(($orderby == 'version') ? 'class="current"' : '');?>>Version</a></li>
  </ul>

  <ul class="prettylist_content buglist">
    <?php for($i=0; $i<sizeof($bugs); $i++): ?>
    <?php (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
      <li class="prettylist_browsing">

        <?php if (in_array($bugs[$i]['priority'], array('blocker', 'critical'))): ?>
          <span class="date buglist_priority" style="background-color: #<?=$bugs[$i]['pr_color'];?>;">
            <i class="fas fa-exclamation-circle fa-fw"></i>
            <?=$_priority[$bugs[$i]['priority']];?>
          </span>
        <?php else: ?>
          <span class="date buglist_priority" style="background-color: #<?=$bugs[$i]['pr_color'];?>;">
            <?=$_priority[$bugs[$i]['priority']];?>
          </span>
        <?php endif; ?>

        <?php if ($bugs[$i]['type'] == 'featurerequest'): ?>
          <span class="date buglist_frquest">
            <i class="fas fa-plus-circle fa-fw"></i>
            <?=i18n('Feature request');?>
          </span>
        <?php endif; ?>

        <?php if ($bugs[$i]['has_attachements']): ?>
          <span class="date buglist_attach">
            <i class="fas fa-file-alt fa-fw"></i>
            <?=i18n('Attachement');?>
          </span>
        <?php endif; ?>

        <a href="project/<?=$_dbname;?>/bugs/show/<?=$bugs[$i]['id'];?>" style="display: block;">
          <strong class="buglist_number">#<?=$bugs[$i]['id'];?></strong>
          <strong><?=$bugs[$i]['name'];?></strong>
        </a><br />

        <?php if(!empty($bugs[$i]['version'])): ?>
          <span class="buglist_info buglist_version">
            <i class="fas fa-code-branch fa-fw"></i>
            <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;withversion=1&amp;version=<?=$bugs[$i]['version'];?>"><?=$bugs[$i]['version'];?></a>
          </span>
        <?php endif; ?>

        <?php if ($bugs[$i]['status'] == 'unconfirmed'): ?>
          <span class="buglist_info buglist_status">
            <i class="fas fa-question fa-fw"></i>
            <?=i18n('Unconfirmed');?>
          </span>
        <?php elseif ($bugs[$i]['status'] == 'resolved'): ?>
          <span class="buglist_info buglist_status_ok">
            <i class="fas fa-check-circle fa-fw"></i>
            <?=i18n('Resolved and closed');?>
          </span>
        <?php elseif ($bugs[$i]['status'] == 'rejected'): ?>
          <span class="buglist_info buglist_status_no" style="color: #<?=$bugs[$i]['st_color'];?>;">
            <i class="fas fa-ban fa-fw"></i>
            <?=i18n('Rejected');?>
          </span>
        <?php elseif (in_array($bugs[$i]['status'], array('needinformations', 'needcontributors', 'needtests'))): ?>
          <span class="buglist_info buglist_status">
            <i class="fas fa-exclamation fa-fw"></i>
            <?=$_status[$bugs[$i]['status']];?>
          </span>
        <?php elseif ($bugs[$i]['status'] == 'confirmed'): ?>
          <span class="buglist_info buglist_status">
            <i class="fas fa-thumbs-up fa-fw"></i>
            <?=$_status[$bugs[$i]['status']];?>
          </span>
        <?php else: ?>
          <span class="buglist_info buglist_status">
            <i class="fas fa-spinner fa-fw"></i>
            <?=$_status[$bugs[$i]['status']];?>
          </span>
        <?php endif; ?>

      </li>
    <?php endfor; ?>
  </ul>

<p class="spacer">&nbsp;</p>

<div class="pagination_box">
  <div class="pagination_list">
  <?=$pagination['links'];?>
  </div>
  <div class="pagination_infos">
    <?=$pagination['infos'];?>
  </div>
</div>
