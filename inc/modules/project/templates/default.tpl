<div class="ph">

  <header class="ph-hero">
    <img class="ph-logo" src="<?=$logourl;?>" alt="" />
    <div class="ph-id">
      <h1><?=$_name;?></h1>
      <?php if ($oneline !== ''): ?>
        <p class="ph-oneline"><?=$oneline;?></p>
      <?php endif; ?>
      <div class="ph-badges">
        <?php if ($version): ?>
          <span class="ph-badge ph-status ph-status-<?=$version['status'];?>"><i class="fas fa-circle"></i><?=$version['label'];?></span>
        <?php endif; ?>
        <a class="ph-badge" href="index/default/license/<?=$_license;?>"><i class="fas fa-balance-scale fa-fw"></i><?=$_license_name;?></a>
        <span class="ph-badge ph-category"><i class="fas fa-folder fa-fw"></i><?=$_categories;?></span>
      </div>
    </div>
    <div class="ph-cta">
      <?php if ($_feat_act['download']): ?>
        <a class="ph-btn ph-btn-primary" href="project/<?=$_dbname;?>/download"><i class="fas fa-download fa-fw"></i><?=i18n('Download');?><?php if ($version): ?> <span class="ph-btn-extra"><?=$version['name'];?></span><?php endif; ?></a>
      <?php endif; ?>
      <?php if ($_feat_act['browse']): ?>
        <a class="ph-btn" href="project/<?=$_dbname;?>/browse"><i class="fas fa-code fa-fw"></i><?=i18n('Source code');?></a>
      <?php endif; ?>
      <?php if (!empty($_website)): ?>
        <a class="ph-btn" href="<?=$_website;?>" rel="noopener"><i class="fas fa-globe fa-fw"></i><?=i18n('Website');?></a>
      <?php endif; ?>
    </div>
  </header>

  <ul class="ph-stats">
    <li>
      <i class="fas fa-download"></i>
      <strong><?=$_downloads;?></strong>
      <span><?=i18n('Downloads');?></span>
    </li>
    <li>
      <i class="fas fa-tag"></i>
      <strong><?=(($version) ? $version['name'] : '–');?></strong>
      <span><?=i18n('Latest version');?></span>
    </li>
    <?php if ($open_tasks !== FALSE): ?>
      <li>
        <a href="project/<?=$_dbname;?>/bugs/?nbbugs=30&amp;active=1&amp;waiting=1&amp;unconfirmed=1">
          <i class="fas fa-tasks"></i>
          <strong><?=$open_tasks;?></strong>
          <span><?=i18n('Open tasks');?></span>
        </a>
      </li>
    <?php endif; ?>
    <li>
      <i class="fas fa-users"></i>
      <strong><?=$members;?></strong>
      <span><?=(($members > 1) ? i18n('Members') : i18n('Member'));?></span>
    </li>
    <li>
      <i class="fas fa-calendar-alt"></i>
      <strong><?=$created;?></strong>
      <span><?=i18n('Created');?></span>
    </li>
  </ul>

  <div class="ph-layout">
    <div class="ph-main">

      <section class="ph-card ph-about">
        <h2><i class="fas fa-info-circle fa-fw"></i><?=i18n('About');?></h2>
        <div class="usertextcontent">
          <?=$_text;?>
        </div>
      </section>

      <?php if ($has_screenshots): ?>
        <section class="ph-card ph-screens">
          <h2><i class="fas fa-images fa-fw"></i><?=i18n('Screenshots');?></h2>
          <div class="ph-shots">
            <?php foreach ($screenshots as $version_shots): ?>
              <?php foreach ($version_shots[1] as $screenshot): ?>
                <a href="<?=$screenshot['image'];?>" title="<?=$screenshot['name'];?>"><img src="<?=$screenshot['image'];?>" alt="<?=$screenshot['name'];?>" loading="lazy" /></a>
              <?php endforeach; ?>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endif; ?>

      <?php if ($readme): ?>
        <section class="readme ph-readme" id="readme">
          <h2 class="readme_title">
            <i class="fas fa-book-open fa-fw"></i>
            <a href="<?=$readme['url'];?>"><?=$readme['name'];?></a>
          </h2>
          <div class="readme_content usertextcontent">
            <?=$readme['html'];?>
          </div>
        </section>
      <?php endif; ?>

    </div>
    <aside class="ph-side">

      <section class="ph-card ph-involved">
        <h2><i class="fas fa-hands-helping fa-fw"></i><?=i18n('Get involved');?></h2>
        <ul class="ph-actions">
          <?php if ($donation): ?>
            <li><a href="https://www.paypal.com/cgi-bin/webscr?cmd=_donations&amp;business=<?=$donation['id'];?>&amp;item_name=<?=$_name;?>%20Donation&amp;no_shipping=1&amp;no_note=1&amp;tax=0&amp;currency_code=<?=$donation['cur'];?>&amp;bn=PP%2dDonationsBF&amp;charset=UTF%2d8">
              <i class="fas fa-heart fa-fw"></i><?=i18n('Make a donation');?></a></li>
          <?php endif; ?>
          <?php if ($_feat_act['bugs']): ?>
            <li><a href="project/<?=$_dbname;?>/bugs/add"><i class="fas fa-bug fa-fw"></i><?=i18n('Report a bug');?></a></li>
          <?php endif; ?>
          <?php if ($_feat_act['forum']): ?>
            <li><a href="project/<?=$_dbname;?>/forum/add"><i class="fas fa-comments fa-fw"></i><?=i18n('Post a new topic');?></a></li>
          <?php endif; ?>
          <?php if ($_feat_act['i18n']): ?>
            <li><a href="project/<?=$_dbname;?>/i18n"><i class="fas fa-language fa-fw"></i><?=i18n('Help translate');?></a></li>
          <?php endif; ?>
          <?php if ($_feat_act['browse']): ?>
            <li><a href="project/<?=$_dbname;?>/browse"><i class="fas fa-terminal fa-fw"></i><?=i18n('Get the sources');?></a></li>
          <?php endif; ?>
        </ul>
      </section>

      <section class="ph-card ph-details">
        <h2><i class="fas fa-list-ul fa-fw"></i><?=i18n('Details');?></h2>
        <dl>
          <?php if (!empty($_languages)): ?>
            <dt><?=i18n('Language(s)');?></dt>
            <dd>
              <?php foreach ($_languages as $lang): ?>
                <a class="ph-chip" href="index/default/language/<?=$lang[0];?>"><?=$lang[1];?></a>
              <?php endforeach; ?>
            </dd>
          <?php endif; ?>
          <dt><?=i18n('Targeted system(s)');?></dt>
          <dd>
            <?php if (is_string($_systems)): ?>
              <a class="ph-chip" href="index/default/system/all"><?=$_systems;?></a>
            <?php else: ?>
              <?php foreach ($_systems as $system): ?>
                <a class="ph-chip" href="index/default/system/<?=$system[0];?>"><?=$system[1];?></a>
              <?php endforeach; ?>
            <?php endif; ?>
          </dd>
          <?php if (!empty($_translations)): ?>
            <dt><?=i18n('Available translation(s)');?></dt>
            <dd>
              <?php foreach ($_translations as $lang): ?>
                <a class="ph-chip" href="index/default/translation/<?=$lang[0];?>"><?=$lang[1];?></a>
              <?php endforeach; ?>
            </dd>
          <?php endif; ?>
          <?php if (!empty($_tags)): ?>
            <dt><?=i18n('Tags');?></dt>
            <dd>
              <?php foreach ($_tags as $tag): ?>
                <a class="ph-chip ph-tag" href="index/default/tags/<?=$tag[0];?>"><i class="fas fa-hashtag"></i><?=$tag[1];?></a>
              <?php endforeach; ?>
            </dd>
          <?php endif; ?>
          <?php if (!empty($_website)): ?>
            <dt><?=i18n('Website');?></dt>
            <dd><a class="ph-link" href="<?=$_website;?>" rel="noopener"><?=$_website;?></a></dd>
          <?php endif; ?>
        </dl>
      </section>

      <section class="ph-card ph-team">
        <h2><i class="fas fa-users fa-fw"></i><?=i18n('Project administrators');?></h2>
        <ul class="ph-people">
          <li><?=$_userprofile;?><span class="ph-role ph-role-leader"><?=i18n('Project leader');?></span></li>
          <?php foreach ($admins as $admin): ?>
            <li><?=$admin['user'];?><span class="ph-role"><?=$admin['role'];?></span></li>
          <?php endforeach; ?>
        </ul>

        <?php if (count($teams) > 0): ?>
          <h3><?=i18n('Related teams');?></h3>
          <ul class="ph-people">
            <?php foreach ($teams as $team): ?>
              <li><div class="simple-avatar"><img src="<?=$team['logo'];?>" alt="" /><a href="teams/show/<?=$team['dbname'];?>"><strong><?=$team['name'];?></strong></a></div></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>

      <div class="feed ph-feed">
        <?=$feed;?></div>

    </aside>
  </div>

</div>
