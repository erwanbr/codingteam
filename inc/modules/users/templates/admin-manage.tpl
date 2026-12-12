<?php require_once(CT_BASEDIR.'/inc/modules/admin/nav.php'); ?>
<?php $adm_levels = array('administrator' => array(i18n('Administrator'), 'adm-pill-blue', 'fas fa-shield-alt'),
                          'member' => array(i18n('Member'), 'adm-pill-off', 'far fa-user'),
                          'banned' => array(i18n('Banned'), 'adm-pill-warn', 'fas fa-ban'),
                          'deleted' => array(i18n('Deleted'), 'adm-pill-red', 'fas fa-user-slash')); ?>
<div class="tk adm">
  <?=admin_crumbs(i18n('Members'));?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Members');?></h1>
      <p><?=(($form_nick !== '') ? i18n('%(nb)d members whose nickname contains “%(filter)s”', array('nb' => $users_total, 'filter' => $form_nick)) : i18n('%(nb)d members, the newest first', array('nb' => $users_total)));?></p>
    </div>
  </header>

  <?php if ($users_changed): ?>
    <div class="adm-notice adm-notice-ok" role="status"><i class="fas fa-check-circle"></i><span><?=i18n('The level of the member has been changed.');?></span></div>
  <?php endif; ?>

  <div class="tk-layout">
    <div class="tk-main">
      <form action="<?=getURLbyTags($this->page);?>" method="post" class="adm-toolbar adm-toolbar-static">
        <label class="adm-search">
          <i class="fas fa-search"></i>
          <input type="search" name="nickfilter" value="<?=$form_nick;?>" list="ctuseraccounts" autocomplete="off" placeholder="<?=i18n('Find a member by nickname');?>" aria-label="<?=i18n('Nickname filter:');?>" />
        </label>
        <datalist id="ctuseraccounts">
          <?php foreach($_ctuserslist as $user): ?>
            <option value="<?=$user;?>" />
          <?php endforeach; ?>
        </datalist>
        <button type="submit" class="tk-btn"><?=i18n('Search');?></button>
        <?php if ($form_nick !== ''): ?>
          <a href="admin/users/manage" class="tk-btn"><i class="fas fa-times"></i><?=i18n('All the members');?></a>
        <?php endif; ?>
      </form>

      <?php if (count($users) == 0): ?>
        <div class="tk-empty"><i class="fas fa-user-slash"></i><p><?=i18n('No member found.');?></p></div>
      <?php else: ?>
        <div class="adm-members">
          <?php foreach ($users as $user): ?>
            <?php $lvl = isset($adm_levels[$user['level']]) ? $adm_levels[$user['level']] : array($user['level'], 'adm-pill-off', 'far fa-user'); ?>
            <article class="adm-member<?=(($user['level'] == 'deleted') ? ' adm-member-dead' : '');?>">
              <a href="users/show/<?=$user['nickname'];?>" class="adm-member-id">
                <img src="<?=$user['avatar'];?>" alt="" />
                <span>
                  <strong><?=(($user['fullname'] !== '') ? $user['fullname'] : '@'.$user['nickname']);?></strong>
                  <small>@<?=$user['nickname'];?><?=(($user['email'] !== '') ? ' · '.$user['email'] : '');?></small>
                </span>
              </a>
              <div class="adm-member-meta">
                <span class="adm-pill <?=$lvl[1];?>"><i class="<?=$lvl[2];?>"></i><?=$lvl[0];?></span>
                <small title="<?=i18n('Registered');?> · <?=$user['date_full'];?>"><i class="far fa-calendar"></i> <?=$user['date'];?></small>
              </div>
              <?php if ($user['level'] == 'deleted'): ?>
                <div class="adm-member-actions"><span class="adm-locked"><i class="fas fa-lock"></i><?=i18n('dead account');?></span></div>
              <?php else: ?>
                <form action="<?=getURLbyTags($this->page);?>" method="post" class="adm-member-actions" data-adm-level="1">
                  <input type="hidden" name="user-id" value="<?=$user['id'];?>" />
                  <select name="level" class="adm-input" aria-label="<?=i18n('Level of %(nick)s', array('nick' => $user['nickname']));?>" data-adm-current="<?=$user['level'];?>">
                    <option value="administrator"<?=(($user['level'] == 'administrator') ? ' selected="selected"' : '');?>><?=i18n('Administrator');?></option>
                    <option value="member"<?=(($user['level'] == 'member') ? ' selected="selected"' : '');?>><?=i18n('Member');?></option>
                    <option value="banned"<?=(($user['level'] == 'banned') ? ' selected="selected"' : '');?>><?=i18n('Banned');?></option>
                    <option value="deleted"<?=(($user['level'] == 'deleted') ? ' selected="selected"' : '');?>><?=i18n('Deleted');?></option>
                  </select>
                  <button type="submit" class="tk-btn tk-btn-small" disabled="disabled"><?=i18n('Change');?></button>
                  <details class="adm-more">
                    <summary class="ms-icon-btn" title="<?=i18n('More');?>" aria-label="<?=i18n('More');?>"><i class="fas fa-ellipsis-h"></i></summary>
                    <div class="adm-more-panel">
                      <a href="users/register/<?=$user['nickname'];?>"><i class="fas fa-user-edit fa-fw"></i><?=i18n('Edit the profile');?></a>
                      <a href="users/show/<?=$user['nickname'];?>"><i class="far fa-id-badge fa-fw"></i><?=i18n('See the profile');?></a>
                      <div class="adm-more-key"><span><?=i18n('Personal key');?></span><code><?=$user['keyid'];?></code></div>
                    </div>
                  </details>
                </form>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="adm-pages">
          <div class="adm-pages-list"><?=$pagination_list;?></div>
          <span><?=$pagination_infos;?></span>
        </div>
      <?php endif; ?>
    </div>

    <aside class="tk-side">
      <?=admin_side_nav($this->page, $this->ct_db);?>
    </aside>
  </div>
</div>

<script type="text/javascript">
//<![CDATA[
(function () {
  var warnings = {
    administrator: '<?=addslashes(i18n('An administrator can do everything. Do not forget that.'));?>',
    deleted: '<?=addslashes(i18n('You are about to delete an user. This action is unrecoverable and the profile will be deleted.'));?>'
  };
  document.querySelectorAll('form[data-adm-level]').forEach(function (form) {
    var select = form.querySelector('select');
    var button = form.querySelector('button');
    select.addEventListener('change', function () {
      button.disabled = (select.value === select.getAttribute('data-adm-current'));
      button.classList.toggle('tk-btn-primary', !button.disabled);
    });
    form.addEventListener('submit', function (event) {
      var warning = warnings[select.value];
      if (warning && !window.confirm(warning))
        event.preventDefault();
    });
  });
})();
//]]>
</script>
