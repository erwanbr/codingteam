<?php require_once(CT_BASEDIR.'/inc/modules/dashboard/nav.php'); ?>
<div class="tk adm pm">
  <?php if ($_view == 'list'): ?>
    <?=pm_crumbs($dbname, $prjname, i18n('Access rights'));?>

    <header class="tk-head">
      <div class="tk-head-title">
        <h1><?=i18n('Access rights');?></h1>
        <p><?=i18n('The members who manage the project, and what each of them can do.');?></p>
      </div>
    </header>
  <?php else: ?>
    <nav class="tk-crumbs">
      <a href="dashboard"><?=i18n('Dashboard');?></a><span class="tk-crumbs-sep">/</span>
      <a href="dashboard/edit/<?=$dbname;?>"><?=$prjname;?></a><span class="tk-crumbs-sep">/</span>
      <a href="dashboard/accessrights/<?=$dbname;?>"><?=i18n('Access rights');?></a><span class="tk-crumbs-sep">/</span>
      <span><?=$nick;?></span>
    </nav>

    <header class="tk-head">
      <div class="tk-head-title">
        <h1><?=i18n('Edit rights for %(n)s', array('n' => $nick));?></h1>
        <p><?=i18n('Pick a role to apply its usual powers, then adjust them one by one.');?></p>
      </div>
      <div class="tk-head-actions">
        <a class="tk-btn" href="dashboard/accessrights/<?=$dbname;?>"><i class="fas fa-arrow-left"></i><?=i18n('All the administrators');?></a>
      </div>
    </header>
  <?php endif; ?>

  <?php if (is_string($form_error)): ?>
    <div class="adm-notice adm-notice-error" role="alert"><i class="fas fa-exclamation-circle"></i><span><?=$form_error;?></span></div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <?php if ($_view == 'list'): ?>
        <div class="adm-notice <?=($is_private ? 'adm-notice-warn' : 'adm-notice-ok');?>">
          <i class="fas <?=($is_private ? 'fa-lock' : 'fa-globe-europe');?>"></i>
          <span><?=i18n('You project is currently %(st)s.', array('st' => '<strong>'.$_state.'</strong>'));?>
            <?php if ($is_private): ?><?=i18n('Only the administrators below can see it.');?><?php endif; ?></span>
        </div>

        <section class="tk-card">
          <h2><i class="fas fa-user-shield"></i><?=i18n('Project administrators');?><span class="tk-count"><?=(count($admins) + 1);?></span></h2>
          <div class="adm-rows pm-admins">
            <?php list($icons, $nb, $all) = pm_power_summary(NULL, $_access); ?>
            <div class="adm-row pm-admin">
              <span class="pm-admin-who">
                <a href="users/show/<?=$_username;?>"><strong>@<?=$_username;?></strong></a>
                <span class="pm-admin-role"><?=i18n('Project leader');?></span>
              </span>
              <?=$icons;?>
              <span class="adm-pill adm-pill-blue"><i class="fas fa-star"></i><?=i18n('Initiator');?></span>
            </div>
            <?php foreach ($admins as $admin): ?>
              <?php list($icons, $nb, $all) = pm_power_summary($admin['pws'], $_access); ?>
              <div class="adm-row pm-admin">
                <span class="pm-admin-who">
                  <a href="users/show/<?=$admin['nick'];?>"><strong>@<?=$admin['nick'];?></strong></a>
                  <span class="pm-admin-role"><?=$admin['role'];?> · <?=i18n('%(n)s of %(t)s powers', array('n' => $nb, 't' => $all));?></span>
                </span>
                <?=$icons;?>
                <span class="pm-admin-actions">
                  <a class="tk-btn tk-btn-small" href="dashboard/accessrights/<?=$dbname;?>/?edit=<?=urlencode($admin['nick']);?>"><i class="fas fa-pen"></i><?=i18n('Edit');?></a>
                  <form action="<?=getURLbyTags($this->page);?>" method="post"
                        onsubmit="return confirm('<?=addslashes(i18n('Remove %(n)s from the administrators of the project?', array('n' => $admin['nick'])));?>');">
                    <input type="hidden" name="delete-admin" value="<?=$admin['nick'];?>" />
                    <button type="submit" class="ms-icon-btn adm-danger" title="<?=i18n('Remove');?>" aria-label="<?=i18n('Remove');?>"><i class="fas fa-user-minus"></i></button>
                  </form>
                </span>
              </div>
            <?php endforeach; ?>
          </div>
        </section>

        <form action="<?=getURLbyTags($this->page);?>" method="post" class="tk-card pm-add">
          <h2><i class="fas fa-user-plus"></i><?=i18n('Add an administrator');?></h2>
          <div class="pm-add-row">
            <label class="fm-field">
              <span class="fm-label"><?=i18n('Member');?></span>
              <input type="text" name="nickname" required="required" list="ctuseraccounts" autocomplete="off" placeholder="<?=i18n('Their nickname');?>" class="adm-input" />
              <datalist id="ctuseraccounts">
                <?php foreach($_ctuserslist as $user): ?>
                  <option value="<?=$user;?>"></option>
                <?php endforeach; ?>
              </datalist>
            </label>
            <label class="fm-field">
              <span class="fm-label"><?=i18n('Role');?></span>
              <select name="role" class="adm-input" onchange="change_role_powers();" id="rolesetter">
                <?php foreach ($working as $key => $value): ?>
                  <option value="<?=$key;?>"><?=$value;?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-user-plus"></i><?=i18n('Add this admin');?></button>
          </div>
          <h3 class="pm-subtitle"><?=i18n('Granted powers');?></h3>
          <?=pm_power_fields();?>
        </form>
      <?php else: ?>
        <script type="text/javascript">
          var powers = <?=$_js_powers;?>;
        </script>

        <form action="" method="post" class="tk-card pm-add">
          <input type="hidden" name="edit-admin" value="1" />
          <input type="hidden" name="role_bis" value="<?=$_role_bis;?>" />
          <h2><i class="fas fa-user-cog"></i><?=i18n('Role and powers');?></h2>
          <label class="fm-field pm-role-field">
            <span class="fm-label"><?=i18n('Role');?></span>
            <select name="role" class="adm-input" onchange="change_role_powers();" id="rolesetter">
              <option value="cur"><?=i18n('Current rights');?></option>
              <option disabled="disabled">–</option>
              <?php foreach ($working as $key => $value): ?>
                <option value="<?=$key;?>"><?=$value;?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <h3 class="pm-subtitle"><?=i18n('Granted powers');?></h3>
          <?=pm_power_fields($_frm_powers);?>
          <div class="fm-actions">
            <a class="tk-btn" href="dashboard/accessrights/<?=$dbname;?>"><?=i18n('Cancel');?></a>
            <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=i18n('Edit this admin');?></button>
          </div>
        </form>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <?php if ($_view != 'list'): ?>
        <section class="tk-card pm-current">
          <h2><i class="fas fa-key"></i><?=i18n('Current rights');?></h2>
          <?php if ($_powers): ?>
            <ul>
              <?php $pm_icons = pm_power_icons(); ?>
              <?php foreach($_powers as $power): ?>
                <li><i class="<?=$pm_icons[preg_replace('/-(full|basic)$/', '', $power)];?> fa-fw"></i><?=$_access[$power];?></li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="pm-lead"><?=i18n('No power yet.');?></p>
          <?php endif; ?>
        </section>
      <?php endif; ?>
      <?=pm_side_nav($dbname, $prjname, 'accessrights');?>
    </aside>
  </div>
</div>
