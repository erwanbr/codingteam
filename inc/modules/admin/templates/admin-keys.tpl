<?php require_once(CT_BASEDIR.'/inc/modules/admin/nav.php'); ?>
<div class="tk adm">
  <?=admin_crumbs(i18n('Configuration'));?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=i18n('Configuration');?></h1>
      <p><?=i18n('The settings of the forge, grouped by module. They apply as soon as they are saved.');?></p>
    </div>
  </header>

  <div class="tk-layout">
    <form action="<?=getURLByTags($this->page);?>" method="post" class="tk-main adm-keys">

      <div class="adm-toolbar">
        <label class="adm-search">
          <i class="fas fa-search"></i>
          <input type="search" placeholder="<?=i18n('Filter the settings');?>" aria-label="<?=i18n('Filter the settings');?>" data-adm-filter="1" />
        </label>
        <nav class="adm-jump" aria-label="<?=i18n('Groups');?>">
          <?php foreach ($keys as $group): ?>
            <a href="<?=getURLByTags($this->page);?>#keys-<?=$group['name'];?>"><?=$group['name'];?></a>
          <?php endforeach; ?>
        </nav>
      </div>

      <?php foreach ($keys as $group): ?>
        <section class="tk-card adm-group" id="keys-<?=$group['name'];?>">
          <h2><i class="fas fa-layer-group"></i><?=$group['name'];?><span class="tk-count"><?=count($group['keys']);?></span></h2>
          <div class="adm-settings">
            <?php foreach ($group['keys'] as $key): ?>
              <?php $bool = in_array($key['value'], array('true', 'false')); ?>
              <div class="adm-setting" data-adm-text="<?=htmlspecialchars(mb_strtolower($group['name'].' '.$key['field'].' '.strip_tags($key['text'])));?>">
                <label class="adm-setting-text" for="key-<?=$key['inputname'];?>">
                  <code><?=$key['field'];?></code>
                  <span><?=$key['text'];?></span>
                </label>
                <div class="adm-setting-value">
                  <?php if ($bool): ?>
                    <input type="hidden" name="key_<?=$key['inputname'];?>" value="false" />
                    <label class="adm-toggle">
                      <input type="checkbox" id="key-<?=$key['inputname'];?>" name="key_<?=$key['inputname'];?>" value="true"<?=(($key['value'] == 'true') ? ' checked="checked"' : '');?> />
                      <i></i>
                      <span class="adm-toggle-on"><?=i18n('Yes');?></span><span class="adm-toggle-off"><?=i18n('No');?></span>
                    </label>
                  <?php else: ?>
                    <input type="text" id="key-<?=$key['inputname'];?>" name="key_<?=$key['inputname'];?>" value="<?=$key['value'];?>" />
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      <?php endforeach; ?>

      <p class="adm-none" hidden="hidden" data-adm-none="1"><i class="fas fa-search"></i><?=i18n('No setting matches this filter.');?></p>

      <div class="fm-actions adm-actions">
        <p><?=i18n('The descriptions of the settings are in English only.');?></p>
        <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=i18n('Save the configuration');?></button>
      </div>
    </form>

    <aside class="tk-side">
      <?=admin_side_nav($this->page, $this->ct_db);?>
    </aside>
  </div>
</div>

<script type="text/javascript">
//<![CDATA[
(function () {
  var input = document.querySelector('[data-adm-filter]');
  if (!input)
    return;
  input.addEventListener('input', function () {
    var words = input.value.toLowerCase().trim();
    var shown = 0;
    document.querySelectorAll('section.adm-group').forEach(function (group) {
      var count = 0;
      group.querySelectorAll('[data-adm-text]').forEach(function (row) {
        var match = (words === '') || row.getAttribute('data-adm-text').indexOf(words) !== -1;
        row.hidden = !match;
        if (match)
          count++;
      });
      group.hidden = (count === 0);
      shown += count;
    });
    document.querySelector('[data-adm-none]').hidden = (shown > 0);
  });
  // Enter in the filter must not save the configuration
  input.addEventListener('keydown', function (event) {
    if (event.key === 'Enter')
      event.preventDefault();
  });
})();
//]]>
</script>
