<table class="legends" style="float: right;">
  <tr>
    <td style="border: 1px #ccc solid;" class="legends_box progressbar_left"></td>
    <td style="padding-right: 30px;"><span style="font-size: 0.8em;"><?=i18n('Issues closed');?></span></td>

    <td style="border: 1px #ccc solid;" class="legends_box progressbar_right"></td>
    <td style="padding-right: 30px;"><span style="font-size: 0.8em;"><?=i18n('Issues still open');?></span></td>
  </tr>
</table>

<h1><?=i18n('Roadmap');?></h1>

<table style="width: 100%;margin-bottom: 20px;">
  <tr>
    <td style="width: 65%;vertical-align: top;padding-right: 30px;" class="border_right">
      <h2 id="milestones"><?=i18n('Milestone');?></h2>

      <div id="htab0">
      <?=$widget;?>
      </div>

    </td>
    <td style="vertical-align: top;padding-left: 15px;">
      <h3 style="margin-top: 0px;margin-bottom: 15px;padding-top: 15px;"><?=i18n('Overall progression');?></h3>

      <table style="width: 100%;">
        <tr>
          <td>
            <div>
              <div class="progressbar progressbar_left" style="width:<?=$global_closed;?>px;height: 10px;">&nbsp;</div>
              <div class="progressbar progressbar_right" style="width:<?=$global_open;?>px;height: 10px;">&nbsp;</div>
            </div>
          </td>
          <td style="width: 60px;">
            <span style="font-weight: bold;"><?=$global_percent;?>%</span>
          </td>
        </tr>
      </table>

      <h3 style="margin-top: 0px;margin-bottom: 15px;padding-top: 15px;"><?=i18n('Statistics');?></h3>

      <ul class="actiontools">
        <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30" style="background-image: url('public/images/icons/project-bug-all.png');"><?=i18n('%(all_bugs)s bugs filed', array('all_bugs' => '<strong>'.$all_bugs.'</strong>'));?></a></li>
        <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1" style="background-image: url('public/images/icons/project-bug-open.png');"><?=i18n('%(ope_bugs)s open bugs', array('ope_bugs' => '<strong>'.$ope_bugs.'</strong>'));?></a></li>
        <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;closed=1" style="background-image: url('public/images/icons/project-bug-close.png');"><?=i18n('%(res_bugs)s closed bugs', array('res_bugs' => '<strong>'.$res_bugs.'</strong>'));?></a></li>
        <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;withversion=1&amp;version=" style="background-image: url('public/images/icons/project-bug-orphan.png');"><?=i18n('%(unv_bugs)s unversioned bugs', array('unv_bugs' => '<strong>'.$unv_bugs.'</strong>'));?></a></li>
        <li><a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;onlyfeaturerequest=1&amp;active=1&amp;waiting=1&amp;unconfirmed=1" style="background-image: url('public/images/icons/project-bug-feature.png');"><?=i18n('%(fea_bugs)s opened feature requests', array('fea_bugs' => '<strong>'.$fea_bugs.'</strong>'));?></a></li>
      </ul>

      <h3 style="margin-top: 0px;margin-bottom: 15px;padding-top: 15px;"><?=i18n('Distribution');?></h3>

      <img src="svg/project/<?=$_dbname;?>/pie/<?=$stats_repart_total;?>/100x80/<?=$stats_repart;?>" alt="pie" />

      <h3 style="margin-top: 0px;margin-bottom: 15px;padding-top: 25px;"><?=i18n('Progression');?></h3>

      <table style="width: 100%;">
        <? $i=1; ?>
        <? foreach ($stats_dev_prog as $admin => $values): ?>
          <tr>
            <td style="width: 16px;vertical-align: center;line-height: 5px;">
              <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1&amp;assignedto=1&amp;assignedusers=<?=$values['id'];?>"><img src="public/images/icons/project-bug-show.png" alt="project bug" /></a>
            </td>
            <td style="font-size: 0.8em;">
              <?=$values['nickname'];?>
            </td>
            <td style="min-width: 85px;">
                <div class="progressbar progressbar_left" style="width:<?=floor($values['bar_closed'] * 0.8);?>px;height: 10px;">&nbsp;</div>
                <div class="progressbar progressbar_right" style="width:<?=floor($values['bar_open'] * 0.8);?>px;height: 10px;">&nbsp;</div>
                &nbsp;&nbsp;
                <span style="font-weight: bold;"><?=$values['bar_percent'];?>%</span>
            </td>
          </tr>
          <? $i++; ?>
        <? endforeach; ?>
      </table>

    </td>
  </tr>
</table>