<div class="content_left_main">

  <h1><?=$_name;?></h1>

  <div class="bigtext">
    <?=$_text;?>
  </div>

  <p class="spacer">&nbsp;</p>

  <h2>
    <?=i18n('Project informations');?>
  </h2>

  <table style="width: 100%;margin: 0px;">
    <tr>
      <td style="width: 34%;vertical-align: top;">
        <p>
          <strong><?=i18n('Project initiator: ');?></strong><br />
          <span style="display: block;padding-left: 10px;padding-top: 5px;"><?=$_user_infos;?></span>
        </p>
      </td>
      <td style="width: 33%;vertical-align: top;">
        <p>
          <strong><?=i18n('Category: ');?></strong><br />
          <?=$_categories;?>
        </p>
      </td>
      <td style="width: 33%;vertical-align: top;">
        <p>
          <strong><?=i18n('Added: ');?></strong><br />
          <?=$_date;?>
        </p>
      </td>
    </tr>
    <tr>
      <td style="width: 34%;vertical-align: top;">
        <p>
          <strong><?=i18n('Language(s): ');?></strong><br />
          <?php $i = 1; ?>
          <?php foreach ($_languages as $lang): ?>
            <a href="index/default/language/<?=$lang[0];?>"><?=$lang[1];?></a><?php if ($i != count($_languages)): ?>,<?php endif; ?>
            <?php $i ++; ?>
          <?php endforeach; ?>
        </p>
      </td>
      <td style="width: 33%;vertical-align: top;">
        <p>
          <strong><?=i18n('Available translation(s): ');?></strong><br />
          <?php $i = 1; ?>
          <?php foreach ($_translations as $lang): ?>
            <a href="index/default/translation/<?=$lang[0];?>"><?=$lang[1];?></a><?php if ($i != count($_translations)): ?>,<?php endif; ?>
            <?php $i ++; ?>
          <?php endforeach; ?>
        </p>
      </td>
      <td style="width: 33%;vertical-align: top;">
        <p>
          <strong><?=i18n('Targeted system(s): ');?></strong><br />
          <?php if (is_string($_systems)): ?>
            <a href="index/default/system/all"><?=$_systems;?></a>
          <?php else: ?>
            <?php $i = 1; ?>
            <?php foreach ($_systems as $system): ?>
              <a href="index/default/system/<?=$system[0];?>"><?=$system[1];?></a><?php if ($i != count($_systems)): ?>,<?php endif; ?>
              <?php $i ++; ?>
            <?php endforeach; ?>
          <?php endif; ?>
        </p>
      </td>
    </tr>
    <tr>
      <td style="width: 34%;vertical-align: top;">
        <p>
          <strong><?=i18n('License: ');?></strong><br />
          <a href="index/default/license/<?=$_license;?>"><?=$_license_name;?></a>
        </p>
      </td>
      <td style="width: 66%;vertical-align: top;" colspan="2">
        <p><strong><?=i18n('Tags:');?></strong></p>
        <div class="tags">
          <?php foreach ($_tags as $tag): ?>
            <p><a href="index/default/tags/<?=$tag[0];?>"><i class="fas fa-tag fa-fw"></i><span><?=$tag[1];?></span></a></p>
          <?php endforeach; ?>
        </div>
      </td>
    </tr>
    <tr>
      <td style="width: 34%;vertical-align: top;">
        <p>
          <strong><?=i18n('Overall downloads number: ');?></strong><br />
          <?=$_downloads;?>
        </p>
      </td>
      <td style="width: 66%;vertical-align: top;" colspan="2" rowspan="2">
        <?php if ($has_screenshots): ?>
          <p><strong><?=i18n('Screenshots: ');?></strong></p>
          <p class="spacer">&nbsp;</p>

          <?php foreach ($screenshots as $version): ?>
            <?php foreach ($version[1] as $screenshot): ?>
              <div class="screenshot-box">
                <a href="<?=$screenshot['image'];?>" title="<?=$screenshot['name'];?>"><img src="<?=$screenshot['image'];?>" alt="<?=$screenshot['name'];?>" /></a>
              </div>
            <?php endforeach; ?>
          <?php endforeach; ?>
        <?php endif; ?>
      </td>
    </tr>
    <tr>
      <td style="width: 34%;vertical-align: top;">
        <?php if (!empty($_website)): ?>
          <p>
            <strong><?=i18n('Website: ');?></strong><br />
            <a href="<?=$_website;?>"><?=$_website;?></a>
          </p>
        <?php endif; ?>
      </td>
    </tr>
  </table>

</div>
<div class="content_sidebar">

  <h2 style="margin-top: -5px;"><?=i18n('Get involved');?></h2>
  <ul class="actiontools">
    <?php if ($donation): ?>
      <li><a href="https://www.paypal.com/cgi-bin/webscr?cmd=_donations&amp;business=<?=$donation['id'];?>&amp;item_name=<?=$_name;?>%20Donation&amp;no_shipping=1&amp;no_note=1&amp;tax=0&amp;currency_code=<?=$donation['cur'];?>&amp;bn=PP%2dDonationsBF&amp;charset=UTF%2d8">
        <i class="fas fa-credit-card fa-fw"></i><?=i18n('Make a donation');?></a></li>
    <?php endif; ?>
    <?php if ($_feat_act['bugs']): ?>
      <li><a href="project/<?=$_dbname;?>/bugs/add"><i class="fas fa-bug fa-fw"></i><?=i18n('Report a bug');?></a></li>
    <?php endif; ?>
    <?php if ($_feat_act['forum']): ?>
      <li><a href="project/<?=$_dbname;?>/forum/add"><i class="fas fa-comments fa-fw"></i><?=i18n('Post a new topic');?></a></li>
    <?php endif; ?>
    <?php if ($_feat_act['i18n']): ?>
      <li><a href="project/<?=$_dbname;?>/i18n"><i class="fas fa-globe-africa fa-fw"></i><?=i18n('Help translate');?></a></li>
    <?php endif; ?>
    <?php if ($_feat_act['browse']): ?>
      <li><a href="project/<?=$_dbname;?>/browse"><i class="fas fa-terminal fa-fw"></i><?=i18n('Get the sources');?></a></li>
    <?php endif; ?>
  </ul>

  <?php if (count($teams) > 0): ?>
    <p class="spacer">&nbsp;</p>

    <h2><?=i18n('Related teams');?></h2>
    <table style="width: 100%;">

    <?php foreach ($teams as $team): ?>
      <tr>
        <td><div class="simple-avatar"><img src="<?=$team['logo'];?>" alt="<?=$team['dbname'];?>" /><a href="teams/show/<?=$team['dbname'];?>"><strong><?=$team['name'];?></strong></a></div></td>
      </tr>
    <?php endforeach; ?>
    </table>
  <?php endif; ?>

  <p class="spacer">&nbsp;</p>

  <h2><?=i18n('Project administrators');?></h2>
  <table style="width: 100%;">
    <tr>
      <td style="width: 65%;"><?=$_userprofile;?></td>
      <td><?=i18n('Project leader');?></td>
    </tr>
    <?php foreach ($admins as $admin): ?>
      <tr>
        <td><?=$admin['user'];?></td>
        <td><?=$admin['role'];?></td>
      </tr>
    <?php endforeach; ?>
  </table>

  <p class="spacer" style="height: 25px;">&nbsp;</p>

  <div class="feed">
    <?=$feed;?></div>

</div>

<p class="spacer">&nbsp;</p>

<?php if ($readme): ?>
  <section class="readme" id="readme">
    <h2 class="readme_title">
      <i class="fas fa-book-open fa-fw"></i>
      <a href="<?=$readme['url'];?>"><?=$readme['name'];?></a>
    </h2>
    <div class="readme_content usertextcontent">
      <?=$readme['html'];?>
    </div>
  </section>
<?php endif; ?>
