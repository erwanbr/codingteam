<table style="width: 100%;">
  <tr>
    <td style="width: 60%;vertical-align: top;">

      <table style="width: 100%;">
        <tr>
          <td>
            <table>
              <tr>
                <td style="width: 80px;">
                  <img src="<?=$logourl;?>" alt="<?=$_dbname;?>" style="width: 80px;height: 80px;margin-left: 10px;margin-right: 10px;margin-top: 10px;padding-right: 20px;" />
                </td>
                <td style="vertical-align: top;">
                  <h1><?=$_name;?></h1>

                  <a href="project/<?=$_dbname;?>/download" class="downloadbutton"><?=i18n('Download');?></a>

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
          <td style="vertical-align: top;">
            <div style="float: right;margin-left: 5px;">
              <a href="project/<?=$_dbname;?>/statistics">
                <span style="background-image: url('public/images/icons/stock/chart/stock_chart-edit-type.png');" class="button"><?=i18n('Statistics');?></span></a>
              <a href="project/<?=$_dbname;?>/roadmap">
                <span style="background-image: url('public/images/icons/categories/preferences-system.png');" class="button"><?=i18n('Roadmap');?></span></a>
              <a href="project/<?=$_dbname;?>/browse">
                <span style="background-image: url('public/images/icons/places/folder-remote.png');" class="button"><?=i18n('Source code');?></span></a>
              <? if ($donation): ?>
                <a href="https://www.paypal.com/cgi-bin/webscr?cmd=_donations&amp;business=<?=$donation['id'];?>&amp;item_name=<?=$_name;?>%20Donation&amp;no_shipping=1&amp;no_note=1&amp;tax=0&amp;currency_code=<?=$donation['cur'];?>&amp;bn=PP%2dDonationsBF&amp;charset=UTF%2d8">
                  <span style="background-image: url('public/images/icons/mimetypes/application-certificate.png');" class="button"><?=i18n('Make a donation');?></span></a>
              <? endif; ?>
            </div>
          </td>
        </tr>
      </table>

      <h2>
        <span class="feed" style="font-size: 0.65em;float: right;line-height: 3.5em;background-image: url('public/images/feed.png');font-weight: normal;">
          <?=$feed;?></span>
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

      <h2><?=i18n('Description of the project');?></h2>
      <?=$_text;?>

    </td>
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

      <h2><?=i18n('Tags');?></h2>

      <p>
        <? foreach ($_tags as $tag): ?>
          <a href="projects/browse/tags/<?=$tag[0];?>" class="ptag"><strong><?=$tag[1];?></strong></a> 
        <? endforeach; ?>
      </p>

      <h2><?=i18n('Get involved');?></h2>
      <ul class="actiontools">
        <li><a href="project/<?=$_dbname;?>/bugs/add" class="bugs"><?=i18n('Report a bug');?></a></li>
        <li><a href="project/<?=$_dbname;?>/forum/add" class="forum"><?=i18n('Post a new topic');?></a></li>
        <li><a href="project/<?=$_dbname;?>/i18n" class="translate"><?=i18n('Help translate');?></a></li>
        <li><a href="project/<?=$_dbname;?>/browse" class="sources"><?=i18n('Get the sources');?></a></li>
      </ul>

      <h2><?=i18n('Project administrators');?></h2>
      <table style="padding-left: 10px;width: 100%;" class="background_minor border_bottom border_left">
        <tr>
          <td style="width: 65%;" class="background_minor <?=$admin_css;?>"><a href="users/show/<?=$_username;?>"><?=$_username;?></a></td>
          <td class="background_minor <?=$admin_css;?>"><?=i18n('Project leader');?></td>
        </tr>
        <? foreach ($admins as $admin): ?>
          <tr>
            <td class="background_minor border_bottom_dotted"><a href="users/show/<?=$admin['nick'];?>"><?=$admin['nick'];?></a></td>
            <td class="background_minor border_bottom_dotted"><?=$admin['role'];?></td>
          </tr>
        <? endforeach; ?>
      </table>
    </td>
  </tr>
</table>