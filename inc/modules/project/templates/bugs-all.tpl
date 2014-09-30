<h1><?=i18n('Bug tracking');?></h1>

<div class="evidence">
  <h4>
    <span style="font-size: 0.80em;float: right;line-height: 2em;padding-right: 10px;">
      <form>
        <select id="jscboxurl" name="sel" onChange="window.location=document.getElementById('jscboxurl').value" style="padding:0;margin:0;">
          <option value="" <?=((!$filter_used) ? 'selected="selected"' : '');?> disabled="disabled"><?=i18n('Apply a pre-selected filter');?></option>
          <option disabled="disabled" class="center">–</option>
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
      </form>
    </span>
    <span onclick="javascript:hideorshow();" style="display: block;cursor: pointer;">
      <?=i18n('Filter these bugs');?>
    </span>
  </h4>
  <form method="get" action="<?=getURLbyTags($this->page);?>/">
    <div id="formconf">
      <table style="width: 100%;" class="border_top border_bottom border_left border_right">
        <tr>
          <td style="width: 50%;vertical-align: top;" class="border_all_light">
            <?=i18n('Number of visible bugs:');?>
            <input type="text" name="nbbugs" value="<?=((!is_null($filter['nbbugs'])) ? $filter['nbbugs'] : '100');?>" size="4" />
          </td>
          <td style="vertical-align: top;" class="border_all_light">
            <strong><?=i18n('By type:');?></strong><br />
            <label><input type="checkbox" name="onlybug" value="1" <?=((isset($filter['onlybug'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Bugs');?></label>
            <label><input type="checkbox" name="onlyfeaturerequest" value="1" <?=((isset($filter['onlyfeaturerequest'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Feature requests');?></label>
          </td>
        </tr>
        <tr>
          <td style="vertical-align: top;" class="border_all_light">
            <strong><?=i18n('By status:');?></strong><br />
            <label><input type="checkbox" name="active" value="1" <?=((isset($filter['active'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Active bugs');?></label>
            <label><input type="checkbox" name="closed" value="1" <?=((isset($filter['closed'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Closed bugs');?></label>
            <label><input type="checkbox" name="waiting" value="1" <?=((isset($filter['waiting'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Waiting bugs');?></label>
            <label><input type="checkbox" name="unconfirmed" value="1" <?=((isset($filter['unconfirmed'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Unconfirmed bugs');?></label>
          </td>
          <td style="vertical-align: top;" class="border_all_light">
            <strong><?=i18n('By assigning:');?></strong><br />
            <label><input type="checkbox" name="assignedtome" value="1" <?=((isset($filter['assignedtome'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Assigned to me');?></label>
            <label><input type="checkbox" name="notassign" value="1" <?=((isset($filter['notassign'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Show bugs not assigned');?></label>

            <label><input type="checkbox" name="assignedto" value="1" <?=((isset($filter['assignedto'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Assigned to:');?></label>
            <select name="assignedusers" style="width: 150px;">
              <? foreach ($adminslist as $key => $value): ?>
                <option <?=((isset($filter['assignedusers']) && $key == $filter['assignedusers']) ? 'selected="selected"' : '');?> value="<?=$key;?>" >&nbsp;<?=$value;?></option>
              <? endforeach; ?>
            </select>
          </td>
        </tr>
        <tr>
          <td style="vertical-align: top;" class="border_all_light">
            <strong><?=i18n('By priority:');?></strong><br />
            <label><input type="checkbox" name="blocker" value="1" <?=((isset($filter['blocker'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Blocker');?></label>
            <label><input type="checkbox" name="critical" value="1" <?=((isset($filter['critical'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Critical');?></label>
            <label><input type="checkbox" name="major" value="1" <?=((isset($filter['major'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Major');?></label>
            <label><input type="checkbox" name="normal" value="1" <?=((isset($filter['normal'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Normal');?></label>
            <label><input type="checkbox" name="minor" value="1" <?=((isset($filter['minor'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Minor');?></label>
            <label><input type="checkbox" name="trivial" value="1" <?=((isset($filter['trivial'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Trivial');?></label>
          </td>
          <td style="vertical-align: top;" class="border_all_light">
            <strong><?=i18n('By keywords:');?></strong><br />
            <label><input type="checkbox" name="withtitle" value="1" <?=((isset($filter['withtitle'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Title:');?></label>
            <input type="text" name="title" value="<?=((isset($filter['title'])) ? htmlspecialchars($filter['title']) : '');?>" /><br />

            <label><input type="checkbox" name="withtext" value="1" <?=((isset($filter['withtext'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Text:');?></label>
            <input type="text" name="text" value="<?=((isset($filter['text'])) ? htmlspecialchars($filter['text']) : '');?>" />
          </td>
        </tr>
        <? if(!empty($versions)): ?>
          <tr>
            <td style="vertical-align: top;" class="border_all_light">
              <strong><?=i18n('Version:');?></strong><br />
              <label><input type="checkbox" name="withversion" value="1" <?=((isset($filter['withversion'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Show only version:');?></label>
              <select name="version">
                <option <?=((isset($filter['version']) && '' == $filter['version']) ? 'selected="selected"' : '');?> value=""><?=_('No version')?></option>
                <option disabled="disabled" class="center">–</option>
                <? foreach ($versions as $version): ?>
                  <option <?=((isset($filter['version']) && $version['version'] == $filter['version']) ? 'selected="selected"' : '');?> value="<?=$version['version'];?>">&nbsp;<?=$version['version'];?></option>
                <? endforeach; ?>
              </select>
            </td>
            <td style="vertical-align: top;" class="border_all_light">
              <strong><?=i18n('Milestone:');?></strong><br />
              <label><input type="checkbox" name="withmilestone" value="1" <?=((isset($filter['withmilestone'])) ? 'checked="checked"' : '');?> >&nbsp;<?=i18n('Show only milestone:');?></label>
              <select name="milestone">
                <option <?=((isset($filter['milestone']) && '' == $filter['milestone']) ? 'selected="selected"' : '');?> value=""><?=_('No milestone')?></option>
                <option disabled="disabled" class="center">–</option>
                <? foreach ($versions as $version) : ?>
                  <option <?=((isset($filter['milestone']) && $version['version'] == $filter['milestone']) ? 'selected="selected"' : '');?> value="<?=$version['version'];?>">&nbsp;<?=$version['version'];?></option>
                <? endforeach; ?>
              </select>
            </td>
          </tr>
        <? endif; ?>
      </table>

      <p>
        <input type="submit" value="<?=i18n('Update');?>" class="submit" />
      </p>
    </div>
  </form>
</div>

<p><a href="project/<?=$_dbname;?>/bugs/add"><?=i18n('» Click here to report a bug on this project.');?></a></p>

<h2><?=i18n('All reported bugs');?></h2>

<table style="width: 100%;">
  <thead>
    <tr>
      <th style="width: 7%;" <?=(($orderby == 'id') ? 'class="current-th"' : '');?>>
        <a href="project/<?=$_dbname;?>/bugs/?order=id:asc<?=$linkstr;?>">
          <img src="public/images/icons/sort-asc.png" alt="sort" /></a>

        <a href="project/<?=$_dbname;?>/bugs/?order=id:desc<?=$linkstr;?>">
          <img src="public/images/icons/sort-desc.png" alt="sort" /></a>

        <?=i18n('ID');?>
      </th>

      <th <?=(($orderby == 'name') ? 'class="current-th"' : '');?>>
        <a href="project/<?=$_dbname;?>/bugs/?order=name:asc<?=$linkstr;?>">
          <img src="public/images/icons/sort-asc.png" alt="sort" /></a>

        <a href="project/<?=$_dbname;?>/bugs/?order=name:desc<?=$linkstr;?>">
          <img src="public/images/icons/sort-desc.png" alt="sort" /></a>

        <?=i18n('Name');?>
      </th>

      <th style="width: 13%;" <?=(($orderby == 'priority') ? 'class="current-th"' : '');?>>
        <a href="project/<?=$_dbname;?>/bugs/?order=priority:asc<?=$linkstr;?>">
          <img src="public/images/icons/sort-asc.png" alt="sort" /></a>

        <a href="project/<?=$_dbname;?>/bugs/?order=priority:desc<?=$linkstr;?>">
          <img src="public/images/icons/sort-desc.png" alt="sort" /></a>

        <?=i18n('Priority');?>
      </th>

      <th style="width: 13%;" <?=(($orderby == 'status') ? 'class="current-th"' : '');?>>
        <a href="project/<?=$_dbname;?>/bugs/?order=status:asc<?=$linkstr;?>">
          <img src="public/images/icons/sort-asc.png" alt="sort" /></a>

        <a href="project/<?=$_dbname;?>/bugs/?order=status:desc<?=$linkstr;?>">
          <img src="public/images/icons/sort-desc.png" alt="sort" /></a>

        <?=i18n('Status');?>
      </th>

      <th style="width: 13%;" <?=(($orderby == 'version') ? 'class="current-th"' : '');?>>
        <a href="project/<?=$_dbname;?>/bugs/?order=version:asc<?=$linkstr;?>">
          <img src="public/images/icons/sort-asc.png" alt="sort" /></a>

        <a href="project/<?=$_dbname;?>/bugs/?order=version:desc<?=$linkstr;?>">
          <img src="public/images/icons/sort-desc.png" alt="sort" /></a>

        <?=i18n('Version');?>
      </th>
    </tr>
  </thead>
  <tfoot>
    <tr>
      <td colspan="4">
        <?=$pagination['links'];?>
      </td>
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
            <img src="public/images/important.png" title="<?=$_priority[$bugs[$i]['priority']];?>" alt="<?=$bugs[$i]['priority'];?>" style="float: right;padding-left: 5px;" />
          <? endif; ?>

          <a href="project/<?=$_dbname;?>/bugs/show/<?=$bugs[$i]['id'];?>" style="display: block;"><?=$bugs[$i]['name'];?></a>
        </td>
        <td style="color: #<?=$bugs[$i]['pr_color'];?>;" class="center <?=$cl;?>">
          <?=$_priority[$bugs[$i]['priority']];?>
        </td>
        <td style="color: #<?=$bugs[$i]['st_color'];?>;" class="center <?=$cl;?>">
          <?=$_status[$bugs[$i]['status']];?>
        </td>
        <td style="color: #<?=$bugs[$i]['st_color'];?>;" class="center <?=$cl;?>">
            <?=( (!empty($bugs[$i]['version'])) ? '<a href="project/'.$_dbname.'/bugs/?nbbugs=30&amp;withversion=1&amp;version='.$bugs[$i]['version'].'">'.$bugs[$i]['version'].'</a>' : 'n/a' );?>
        </td>
      </tr>
    <? endfor; ?>
  </tbody>
</table>