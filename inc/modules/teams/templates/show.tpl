<h1><?=$_name;?></h1>

<table style="width: 100%;">
  <tr>
    <td style="width: 70%;vertical-align: top;padding-right: 20px;">

      <table style="width: 100%;margin-bottom: 15px;">
        <tr>
          <td style="width: 150px;vertical-align: top;" rowspan="2">
            <img src="<?=$logourl;?>" alt="<?=$_dbname;?>" style="width: 100px;height: 100px;" />
          </td>
          <td style="width: 170px;vertical-align: top;" rowspan="2">
            <p>
              <strong><?=i18n('Team leader:');?></strong><br />
              <span style="display: block;padding-left: 10px;padding-top: 5px;"><?=$_leader_infos;?></span>
            </p>
          </td>
          <td style="vertical-align: top;height: 50px;">
            <p>
              <strong><?=i18n('Added:');?></strong><br />
              <?=$_date;?>
            </p>
          </td>
        </tr>
        <tr>
          <td style="vertical-align: top;">
            <? if ($ml_activated): ?>
              <strong><?=i18n('Mailing list:');?></strong><br />
              <img src="public/images/icons/email.png" alt="ml" style="float: left;padding-right: 5px;" /><a href="mailto:<?=$ml_address;?>"><?=$ml_address;?></a><br /><br />
            <? endif; ?>

            <? if (!empty($xmpp_chatroom)): ?>
              <strong><?=i18n('XMPP chatroom:');?></strong><br />
              <img src="public/images/icons/xmpp.png" alt="ml" style="float: left;padding-right: 5px;" /><a href="xmpp:<?=$xmpp_chatroom;?>?join"><?=$xmpp_chatroom;?></a>
            <? endif; ?>
          </td>
        </tr>
      </table>

      <h2><?=i18n('Team informations');?></h2>

      <?=$_text;?>

      <p class="spacer">&nbsp;</p>

      <h2><?=i18n('Team members');?></h2>

      <p class="spacer">&nbsp;</p>

      <? foreach($members as $member): ?>
        <?=$member;?>
      <? endforeach; ?>

    </td>
    <td style="vertical-align: top;">
      <h2 style="margin-top: 0px;"><?=i18n('Statistics');?></h2>

      <table style="width: 100%;margin-top: 0px;">
        <tr>
          <td style="width: 16px;">
            <img src="public/images/icons/glasses.png" alt="rule" />
          </td>
          <td>
            <?=i18n('This team is %(status)s.', array('status' => $status));?>
          </td>
        </tr>
        <tr>
          <td style="width: 16px;">
            <img src="public/images/icons/teams.png" alt="rule" />
          </td>
          <td>
            <?=i18n('Members: %(nb)s', array('nb' => $numbers));?>
          </td>
        </tr>
      </table>

      <? if (count($related_projects) > 0): ?>
        <p class="spacer">&nbsp;</p>

        <h2><?=i18n('Related projects');?></h2>

        <ul class="actiontools">
          <? foreach ($related_projects as $project): ?>
            <li><a href="project/<?=$project['dbname'];?>" style="background-image: url('<?=$project['logo'];?>');background-size: 16px 16px;"><?=$project['name'];?></a></li>
          <? endforeach; ?>
        </ul>
      <? endif; ?>


      <? if ($_user_is_logged): ?>
        <p class="spacer">&nbsp;</p>

        <h2><?=i18n('Get involved');?></h2>

        <? if ($_user_in_team): ?>
          <? if ($ml_activated): ?>
            <form action="<?=getURLbyTags($this->page);?>" method="post">
              <p style="margin: 0;padding: 0;">
                <input type="hidden" name="mailinglist" value="on-off" />
                <input type="submit" class="actionbutton" value="<?=((!$_user_ml) ? i18n('Receive emails from mailing list') : i18n("Don't receive emails from mailing list"));?>" style="background-image: url('public/images/icons/switch-<?=((!$_user_ml) ? 'on' : 'off');?>.png');" />
              </p>
            </form>
          <? endif; ?>

          <form action="<?=getURLbyTags($this->page);?>" method="post">
            <p style="margin: 0;padding: 0;">
              <input type="hidden" name="quit" value="ok" />
              <input type="submit" class="actionbutton" value="<?=i18n('Quit team');?>" style="background-image: url('public/images/icons/user-logout.png');" />
            </p>
          </form>
          <? if ($_user_is_leader): ?>
            <hr />

            <h4><?=i18n('Managing your team');?></h4>

            <a href="teams/create/<?=$_dbname;?>"><strong><?=i18n('Edit the team');?><strong></a>

            <form action="<?=getURLbyTags($this->page);?>" method="post">
              <p style="margin: 0;padding: 0;">
                <input type="hidden" name="removeaccounts" value="ok" />
                <select name="account" style="width: 120px;">
                  <? foreach ($members_arr as $key => $value): ?>
                    <option value="<?=$key;?>"><?=$value;?></option>
                  <? endforeach; ?>
                </select>
                <input type="submit" class="submit" value="<?=i18n('Delete');?>" />
              </p>
            </form>

            <form action="<?=getURLbyTags($this->page);?>" method="post">
              <p style="margin: 0;padding: 0;">
                <input type="hidden" name="addaccount" value="ok" />
                <input type="text" name="account" list="ctuseraccounts" autocomplete="off" style="width: 120px;" />
                <datalist id="ctuseraccounts">
                  <? foreach($_ctuserslist as $user): ?>
                    <option value="<?=$user;?>">
                  <? endforeach; ?>
                </datalist>
                <input type="submit" class="submit" value="<?=i18n('Add');?>" />
              </p>
            </form>

          <? endif; ?>
        <? else: ?>
          <? if ($_team_rule == 'public'): ?>
            <form action="<?=getURLbyTags($this->page);?>" method="post">
              <p style="margin: 0;padding: 0;">
                <input type="hidden" name="join" value="ok" />
                <input type="submit" class="actionbutton" value="<?=i18n('Join team');?>" style="background-image: url('public/images/icons/join.png');" />
              </p>
            </form>
          <? endif; ?>
        <? endif; ?>
      <? endif; ?>
    </td>
  </tr>
</table>