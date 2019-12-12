<h1><?=i18n('Roadmap');?></h1>

<div class="content_left_main">
  <?=$widget;?>

  <div class="spacer">&nbsp;</div>
</div>


<div class="content_sidebar">
  <h3><?=i18n('Overall progression');?></h3>
  <div class="progressbar" style="height: 10px;">
    <div class="progressbar_left" style="width:<?=$global_closed;?>px;">&nbsp;</div>
    <div class="progressbar_right" style="width:<?=$global_open;?>px;">&nbsp;</div>
  </div>
  <span style="margin-top: -2px;padding-left: 5px;float: right;"><strong><?=$global_percent;?>%</strong></span>

  <div class="spacer">&nbsp;</div><div class="spacer">&nbsp;</div>

  <h3><?=i18n('Statistics');?></h3>
  <ul class="actiontools">
    <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30"><i class="fas fa-tasks fa-fw"></i><?=i18n('%(all_bugs)s bugs filed', array('all_bugs' => '<strong>'.$all_bugs.'</strong>'));?></a></li>
    <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1"><i class="fas fa-folder-open fa-fw"></i><?=i18n('%(ope_bugs)s open bugs', array('ope_bugs' => '<strong>'.$ope_bugs.'</strong>'));?></a></li>
    <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;closed=1"><i class="fas fa-folder fa-fw"></i><?=i18n('%(res_bugs)s closed bugs', array('res_bugs' => '<strong>'.$res_bugs.'</strong>'));?></a></li>
    <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;withversion=1&amp;version="><i class="fas fa-exclamation fa-fw"></i><?=i18n('%(unv_bugs)s unversioned bugs', array('unv_bugs' => '<strong>'.$unv_bugs.'</strong>'));?></a></li>
    <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;onlyfeaturerequest=1&amp;active=1&amp;waiting=1&amp;unconfirmed=1"><i class="fas fa-question-circle fa-fw"></i><?=i18n('%(fea_bugs)s opened feature requests', array('fea_bugs' => '<strong>'.$fea_bugs.'</strong>'));?></a></li>
  </ul>

  <div class="spacer">&nbsp;</div>

  <h3><?=i18n('Distribution');?></h3>

<canvas id="doughnut-chart" width="100" height="100"></canvas>
<script type="text/javascript">
function getRandomColor() {
    var letters = '0123456789ABCDEF'.split('');
    var color = '#';
    for (var i = 0; i < 6; i++ ) {
        color += letters[Math.floor(Math.random() * 16)];
    }
    return color;
}

new Chart(document.getElementById("doughnut-chart"), {
    type: 'doughnut',
    data: {
      labels: [<?php foreach ($stats_repart_array as $key => $value): ?>
                 "<?=$key;?>",
               <?php endforeach; ?>
              ],
      datasets: [
        {
          data: [<?php foreach ($stats_repart_array as $key => $value): ?>
                   "<?=$value;?>",
                 <?php endforeach; ?>
                ],
          backgroundColor: [<?php foreach ($stats_repart_array as $key => $value): ?>
                 getRandomColor(),
               <?php endforeach; ?>
               ]
        }
      ]
    }
});
</script>

  <div class="spacer">&nbsp;</div>

  <h3><?=i18n('Progression');?></h3>

  <table style="width: 100%;">
    <?php $i=1; ?>
    <?php foreach ($stats_dev_prog as $admin => $values): ?>
      <tr>
        <td style="width: 16px;vertical-align: center;line-height: 5px;">
          <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1&amp;assignedto=1&amp;assignedusers=<?=$values['id'];?>"><img src="public/images/icons/project-bug-show.png" alt="project bug" /></a>
        </td>
        <td style="font-size: 0.8em;">
          <?=$values['nickname'];?>
        </td>
        <td style="min-width: 85px;">
            <div class="progressbar" style="height: 10px;">
              <div class="progressbar_left" style="width:<?=floor($values['bar_closed'] * 0.8);?>px;">&nbsp;</div>
              <div class="progressbar_right" style="width:<?=floor($values['bar_open'] * 0.8);?>px;">&nbsp;</div>
            </div>
            &nbsp;&nbsp;
            <span style="font-weight: bold;"><?=$values['bar_percent'];?>%</span>
        </td>
      </tr>
      <?php $i++; ?>
    <?php endforeach; ?>
  </table>

</div>
