<h1><?=i18n('Board');?></h1>

<div class="content_left">
  <h2><?=$milestone;?>
    <span class="version_tag" style="background-color: #<?=$milestone_color;?>;">
      <strong/><?=$milestone_state;?></strong></span>
    <span class="download_tag">
      <i class="fas fa-ticket-alt fa-fw"></i> <?=$milestone_tickets;?></span>
  </h2>
</div>
<div class="content_right">
  <form class="selectlink">
    <label><?=i18n('Select another milestone:');?></label>
    <select id="jscboxurl" name="sel" onChange="window.location=document.getElementById('jscboxurl').value">
      <?php $i = 0; ?>
      <?php foreach ($milestones as $mil): ?>
        <option value="project/<?=$_dbname;?>/board<?=(($i > 0) ? '/'.$mil : '');?>" <?=(($milestone == $mil) ? 'selected="seleced"' : '');?>><?=$mil;?></option>
        <?php $i ++; ?>
      <?php endforeach; ?>
    </select>
  </form>
</div>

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
      <td>
        <?php foreach($tickets[$state] as $ticket): ?>
          <div class="board_ticket confirmed">

            <a href="project/<?=$_dbname;?>/bugs/show/<?=$ticket['id'];?>">#<?=$ticket['id'];?></a>

            <h5><?=$ticket['title'];?></h5>

            <span><?=$ticket['priority'];?> <i class="fas fa-circle fa-fw" style="color: #<?=$ticket['priority_color'];?>;"></i></span>
            <span class="left"><?=$ticket['status'];?></span>

            <div class="spacer">&nbsp;</div>
            <em><?=$ticket['date'];?></em>
            </div>
          <?php endforeach; ?>
        </td>
    <?php endforeach; ?>
    </tr>
  </tbody>
</table>
