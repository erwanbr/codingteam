<table class="legends" style="float: right;">
  <tr>
    <td style="background: #FFDAB9;" class="legends_box"></td>
    <td style="padding-right: 30px;"><span style="font-size: 0.8em;"><?=i18n('Issues still open');?></span></td>

    <td style="background: #C1FFC1;" class="legends_box"></td>
    <td style="padding-right: 30px;"><span style="font-size: 0.8em;"><?=i18n('Issues closed');?></span></td>
  </tr>
</table>

<h1><?=i18n('Roadmap');?></h1>

<table style="width: 100%;margin-bottom: 20px;">
  <tr>
    <td style="width: 80%;vertical-align: top;padding-right: 30px;" class="border_right">
      <script type="text/javascript">
        document.write("<h2 class=\"tablinks\">");
        document.write("  <a href=\"project/<?=$_dbname;?>/roadmap#milestones\" onclick=\"javascript:toggle_show('htab', 'milestones');\" id=\"htablink0\" class=\"current\"><?=i18n('Milestones');?></a>");
        <? $i=1; ?>
        <? foreach ($admins as $admin): ?>
          document.write("  <a href=\"project/<?=$_dbname;?>/roadmap#<?=$admin;?>\" onclick=\"javascript:toggle_show('htab', '<?=$admin;?>');\" id=\"htablink<?=$i;?>\" style=\"font-size: 0.7em;\"><?=$admin;?></a>");
          <? $i++; ?>
        <? endforeach; ?>
        document.write("</h2>");
      </script>

      <noscript>
        <h2 id="milestones"><?=i18n('Milestone');?></h2>
      </noscript>

      <div id="htab0">
      <?=$widget;?>
      </div>

      <? $i=1; ?>
      <? foreach ($admins as $admin): ?>
        <noscript>
          <h2 id="<?=$admin;?>"><?=$admin;?></h2>
        </noscript>

        <div id="htab<?=$i;?>">
          <?=$widgets[$admin];?>
        </div>

        <? $i++; ?>
      <? endforeach; ?>

      <script type="text/javascript">
        var pages = new Array('milestones', <?=$listadm;?>);
        start_notepad('htab', pages);
      </script>
    </td>
    <td style="vertical-align: top;padding-left: 15px;">
      <h3 style="margin-top: 0px;margin-bottom: 15px;padding-top: 15px;"><?=i18n('Overall progression');?></h3>

      <table style="width: 100%;">
        <tr>
          <td>
            <div>
              <div class="progressbar progressbar_left" style="background: #C1FFC1;width:<?=$global_closed;?>px;height: 10px;">&nbsp;</div>
              <div class="progressbar progressbar_right" style="background: #FFDAB9;width:<?=$global_open;?>px;height: 10px;">&nbsp;</div>
            </div>
          </td>
          <td style="width: 60px;">
            <span style="font-weight: bold;"><?=$global_percent;?>%</span>
          </td>
        </tr>
      </table>

      <h3 style="margin-top: 0px;margin-bottom: 15px;padding-top: 15px;"><?=i18n('Statistics');?></h3>

      <table style="width: 100%;">
        <tr>
          <td style="width: 16px;padding-right: 10px;">
            <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30"><img src="public/images/icons/stock/data/stock_data-sources-hand.png" alt="icon" /></a>
          </td>
          <td style="vertical-align: top;"><?=i18n('%(all_bugs)s bugs filed', array('all_bugs' => '<strong>'.$all_bugs.'</strong>'));?></td>
        </tr>
        <tr>
          <td style="width: 16px;padding-right: 10px;">
            <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1"><img src="public/images/icons/stock/data/stock_data-sources-new.png" alt="icon" /></a>
          </td>
          <td style="vertical-align: top;"><?=i18n('%(ope_bugs)s open bugs', array('ope_bugs' => '<strong>'.$ope_bugs.'</strong>'));?></td>
        </tr>
        <tr>
          <td style="width: 16px;padding-right: 10px;">
            <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;closed=1"><img src="public/images/icons/stock/data/stock_data-sources-delete.png" alt="icon" /></a>
          </td>
          <td style="vertical-align: top;"><?=i18n('%(res_bugs)s closed bugs', array('res_bugs' => '<strong>'.$res_bugs.'</strong>'));?></td>
        </tr>
        <tr>
          <td style="width: 16px;padding-right: 10px;">
            <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;withversion=1&amp;version="><img src="public/images/icons/stock/data/stock_database.png" alt="icon" /></a>
          </td>
          <td style="vertical-align: top;"><?=i18n('%(unv_bugs)s unversioned bugs', array('unv_bugs' => '<strong>'.$unv_bugs.'</strong>'));?></td>
        </tr>
      </table>

      <h3 style="margin-top: 0px;margin-bottom: 15px;padding-top: 15px;"><?=i18n('Distribution');?></h3>

      <img src="svg/project/<?=$_dbname;?>/pie/<?=$stats_repart_total;?>/100x80/<?=$stats_repart;?>" alt="pie" />

      <h3 style="margin-top: 0px;margin-bottom: 15px;padding-top: 25px;"><?=i18n('Progression');?></h3>

      <table style="width: 100%;">
        <? foreach ($stats_dev_prog as $admin => $values): ?>
          <tr>
            <td>
              <a href="users/show/<?=$admin;?>"><span style="font-size: 0.8em;"><?=$admin;?></span></a>
            </td>
            <td style="min-width: 105px;">
              <div>
                <div class="progressbar progressbar_left" style="background: #C1FFC1;width:<?=$values['bar_closed'];?>px;height: 10px;">&nbsp;</div>
                <div class="progressbar progressbar_right" style="background: #FFDAB9;width:<?=$values['bar_open'];?>px;height: 10px;">&nbsp;</div>
              </div>
            </td>
            <td style="width: 5%;">
              <div>
                <span style="font-weight: bold;"><?=$values['bar_percent'];?>%</span>
              </div>
            </td>
          </tr>
        <? endforeach; ?>
      </table>

    </td>
  </tr>
</table>