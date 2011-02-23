<table style="width: 100%;">
  <tr>
    <td style="width: 60%;vertical-align: top;">

      <table>
        <tr>
          <td style="width: 80px;vertical-align: top;">
            <img src="<?=$logourl;?>" alt="<?=$_dbname;?>" style="width: 80px;height: 80px;margin-left: 10px;margin-right: 10px;padding-right: 20px;" />
          </td>
          <td style="vertical-align: top;">
            <h1><?=$_name;?></h1>

            <div style="padding-left: 10px;">
              <?=$_text;?>
            </div>
          </td>
        </tr>
      </table>

      <h2><?=i18n('Team informations');?></h2>

      <table style="width: 100%;">
        <tr>
          <td style="width: 40%;vertical-align: top;">
            <p>
              <strong><?=i18n('Team leader:');?></strong><br />
              <span style="display: block;padding-left: 10px;padding-top: 5px;"><?=$_leader_infos;?></span>
            </p>
          </td>
          <td style="width: 40%;vertical-align: top;">
            <p>
              <strong><?=i18n('Team initiator:');?></strong><br />
              <span style="display: block;padding-left: 10px;padding-top: 5px;"><?=$_initiator_infos;?></span>
            </p>
          </td>
          <td style="width: 20%;vertical-align: top;">
            <p>
              <strong><?=i18n('Added:');?></strong><br />
              <?=$_date;?>
            </p>
          </td>
        </tr>
      </table>

      <h2><?=i18n('Team members');?></h2>
      <? foreach($members as $member): ?>
        <?=$member;?>
      <? endforeach; ?>

    </td>
    <td style="width: 40%;vertical-align: top;">
      <h2 style="margin-top: 0px;"><?=i18n('Statistics');?></h2>

      <table style="width: 100%;">
        <tr>
          <td style="width: 16px;">
            <img src="public/images/icons/stock/data/stock_lock.png" alt="rule" />
          </td>
          <td>
            <?=i18n('This team is %(status)s', array('status' => $status));?>
          </td>
        </tr>
        <tr>
          <td style="width: 16px;">
            <img src="public/images/icons/stock/generic/stock_people.png" alt="rule" />
          </td>
          <td>
            <?=i18n('Members: %(nb)s', array('nb' => $numbers));?>
          </td>
        </tr>
      </table>

      <h2><?=i18n('Related projects');?></h2>

      <p>project, project</p>
<!-- if loggued/public ? not really necessary.. -->
      <h2><?=i18n('Get involved');?></h2>
      <ul class="actiontools">
        <li><a href="project/<?=$_dbname;?>/bugs/add" class="bugs"><?=i18n('Join team');?></a></li>
      </ul>
    </td>
  </tr>
</table>