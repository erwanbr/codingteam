<table style="width: 100%;margin:0;">
  <tr>
    <td style="width: 57%;vertical-align: top;padding:0;">

      <table style="width: 100%;margin:0;">
        <tr>
          <td style="padding:0;">
            <table style="margin:0;">
              <tr>
                <td style="width: 80px;">
                  <img src="<?=$logourl;?>" alt="<?=$_dbname;?>" style="width: 80px;height: 80px;margin-left: 10px;margin-right: 10px;padding-right: 20px;" />
                </td>
                <td style="vertical-align: top;">
                  <h1><?=$_name;?></h1>

                  <? if ($_feat_act['download']): ?>
                    <a href="project/<?=$_dbname;?>/download" class="downloadbutton">
                      <img src="public/images/icons/download_10.png" alt="download" />
                      <?=i18n('Download');?></a>
                  <? endif; ?>

                  <div>
                    <? if ($laststable): ?>
                      <?=i18n('Latest stable version: %(version)s', array('version' =>
                      '<a href="project/'.$_dbname.'/bugs/?nbbugs=30&withversion=1&version='.$laststable[0]['version'].'">'.$laststable[0]['version'].'</a>'));?>
                    <? endif; ?>

                    <? if ($laststable && $lastdev): ?>
                      <br />
                    <? elseif (!$laststable && !$lastdev): ?>
                      <?=i18n('No versions found!');?>
                    <? endif; ?>

                    <? if ($lastdev): ?>
                      <?=i18n('Latest development version: %(version)s', array('version' =>
                      '<a href="project/'.$_dbname.'/bugs/?nbbugs=30&withversion=1&version='.$lastdev[0]['version'].'">'.$lastdev[0]['version'].'</a>'));?>
                    <? endif; ?>
                  </div>

                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>

      <p class="spacer">&nbsp;</p>

      <div class="feed" style="float: right;">
        <?=$feed;?></div>

      <h2 style="clear: both;">
        <?=i18n('Project informations');?>
      </h2>

      <table style="width: 100%;">
        <tr>
          <td style="width: 40%;vertical-align: top;">
            <p>
              <strong><?=i18n('Project initiator: ');?></strong><br />
              <span style="display: block;padding-left: 10px;padding-top: 5px;"><?=$_user_infos;?></span>
            </p>
          </td>
          <td style="width: 30%;vertical-align: top;">
            <p>
              <strong><?=i18n('Popularity: ');?></strong><br />
              <?=$_popcon_pop;?>%
              <span class="text_special">#<?=$_popcon_pos;?></span>
            </p>
          </td>
          <td style="width: 30%;vertical-align: top;">
            <p>
              <strong><?=i18n('Overall downloads number: ');?></strong><br />
              <?=$_downloads;?>
            </p>
          </td>
        </tr>
        <tr>
          <td style="width: 40%;vertical-align: top;">
            <p>
              <strong><?=i18n('License: ');?></strong><br />
              <a href="projects/browse/license/<?=$_license;?>"><?=$_license_name;?></a>
            </p>
          </td>
          <td style="width: 30%;vertical-align: top;">
            <p>
              <strong><?=i18n('Category: ');?></strong><br />
              <?=$_categories;?>
            </p>
          </td>
          <td style="width: 30%;vertical-align: top;">
            <p>
              <strong><?=i18n('Added: ');?></strong><br />
              <?=$_date;?>
            </p>
          </td>
        </tr>
      </table>

      <p class="spacer">&nbsp;</p>

      <h2><?=i18n('Description of the project');?></h2>
      <?=$_text;?>

      <? if ($has_screenshots): ?>
        <p class="spacer">&nbsp;</p>

        <h2><?=i18n('Screenshots');?></h2>

        <? foreach ($screenshots as $version): ?>
          <? foreach ($version[1] as $screenshot): ?>
            <div class="screenshot-box">
              <a href="<?=$screenshot['image'];?>" title="<?=$screenshot['name'];?>"><img src="<?=$screenshot['image'];?>" alt="<?=$screenshot['name'];?>" /></a>
              <strong title="<?=$screenshot['name'];?>"><?=$screenshot['name'];?></strong>
            </div>
          <? endforeach; ?>
        <? endforeach; ?>
      <? endif; ?>

    </td>
    <td style="width: 3%;">&nbsp;</td>
    <td style="width: 40%;vertical-align: top;">
      <h2 style="margin-top: 0px;"><?=i18n('Technical specifications');?></h2>

      <p>
        <strong><?=i18n('Language(s): ');?></strong><br />
        <? $i = 1; ?>
        <? foreach ($_languages as $lang): ?>
          <a href="projects/browse/language/<?=$lang[0];?>"><?=$lang[1];?></a><? if ($i != count($_languages)): ?>,<? endif; ?>
          <? $i ++; ?>
        <? endforeach; ?>
      </p>

      <p>
        <strong><?=i18n('Available translation(s): ');?></strong><br />
        <? $i = 1; ?>
        <? foreach ($_translations as $lang): ?>
          <a href="projects/browse/translation/<?=$lang[0];?>"><?=$lang[1];?></a><? if ($i != count($_translations)): ?>,<? endif; ?>
          <? $i ++; ?>
        <? endforeach; ?>
      </p>

      <p>
        <strong><?=i18n('Targeted system(s): ');?></strong><br />
        <? if (is_string($_systems)): ?>
          <a href="projects/browse/system/all"><?=$_systems;?></a>
        <? else: ?>
          <? $i = 1; ?>
          <? foreach ($_systems as $system): ?>
            <a href="projects/browse/system/<?=$system[0];?>"><?=$system[1];?></a><? if ($i != count($_systems)): ?>,<? endif; ?>
            <? $i ++; ?>
          <? endforeach; ?>
        <? endif; ?>
      </p>

      <p class="spacer">&nbsp;</p>

      <h2><?=i18n('Tags');?></h2>

      <div class="tags">
        <? foreach ($_tags as $tag): ?>
          <p><a href="projects/browse/tags/<?=$tag[0];?>"><span><?=$tag[1];?></span></a></p>
        <? endforeach; ?>
      </div>

      <p class="spacer">&nbsp;</p>

      <h2><?=i18n('Get involved');?></h2>
      <ul class="actiontools">
        <? if ($donation): ?>
          <li><a href="https://www.paypal.com/cgi-bin/webscr?cmd=_donations&amp;business=<?=$donation['id'];?>&amp;item_name=<?=$_name;?>%20Donation&amp;no_shipping=1&amp;no_note=1&amp;tax=0&amp;currency_code=<?=$donation['cur'];?>&amp;bn=PP%2dDonationsBF&amp;charset=UTF%2d8" style="background-image: url('public/images/icons/project-donate.png');">
            <?=i18n('Make a donation');?></a></li>
        <? endif; ?>
        <? if ($_feat_act['bugs']): ?>
          <li><a href="project/<?=$_dbname;?>/bugs/add" style="background-image: url('public/images/icons/project-bug.png');"><?=i18n('Report a bug');?></a></li>
        <? endif; ?>
        <? if ($_feat_act['forum']): ?>
          <li><a href="project/<?=$_dbname;?>/forum/add" style="background-image: url('public/images/icons/project-forum.png');"><?=i18n('Post a new topic');?></a></li>
        <? endif; ?>
        <? if ($_feat_act['i18n']): ?>
          <li><a href="project/<?=$_dbname;?>/i18n" style="background-image: url('public/images/icons/project-i18n.png');"><?=i18n('Help translate');?></a></li>
        <? endif; ?>
        <? if ($_feat_act['browse']): ?>
          <li><a href="project/<?=$_dbname;?>/browse" style="background-image: url('public/images/icons/project-code.png');"><?=i18n('Get the sources');?></a></li>
        <? endif; ?>
      </ul>

      <? if (count($teams) > 0): ?>
        <p class="spacer">&nbsp;</p>

        <h2><?=i18n('Related teams');?></h2>
        <table style="padding-left: 10px;width: 100%;">

        <? foreach ($teams as $team): ?>
          <tr>
            <td><div class="simple-avatar"><img src="<?=$team['logo'];?>" alt="<?=$team['dbname'];?>" /><a href="teams/show/<?=$team['dbname'];?>"><strong><?=$team['name'];?></strong></a></div></td>
          </tr>
        <? endforeach; ?>
        </table>
      <? endif; ?>

      <p class="spacer">&nbsp;</p>

      <h2><?=i18n('Project administrators');?></h2>
      <table style="padding-left: 10px;width: 100%;">
        <tr>
          <td style="width: 65%;"><?=$_userprofile;?></td>
          <td><?=i18n('Project leader');?></td>
        </tr>
        <? foreach ($admins as $admin): ?>
          <tr>
            <td><?=$admin['user'];?></td>
            <td><?=$admin['role'];?></td>
          </tr>
        <? endforeach; ?>
      </table>
    </td>
  </tr>
</table>