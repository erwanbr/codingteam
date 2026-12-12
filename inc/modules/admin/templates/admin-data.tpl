<?php require_once(CT_BASEDIR.'/inc/modules/admin/nav.php'); ?>
<?php $adm_sets = array('categories' => array(i18n('Categories'), 'fas fa-tags', i18n('The categories a project can be filed in.')),
                        'i18n' => array(i18n('Translations'), 'fas fa-language', i18n('The human languages a project can be translated into.')),
                        'languages' => array(i18n('Languages'), 'fas fa-code', i18n('The programming languages a project can be written in.')),
                        'licenses' => array(i18n('Licenses'), 'fas fa-balance-scale', i18n('The licenses a project can be published under.'))); ?>
<div class="tk adm">
  <?=admin_crumbs(($home) ? i18n('Data') : $what_name, ($home) ? NULL : array('admin/admin/data', i18n('Data')));?>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=(($home) ? i18n('Data') : $what_name);?></h1>
      <p><?=(($home) ? i18n('The lists offered to the members when they describe their projects.') : $what_text);?></p>
    </div>
  </header>


  <div class="tk-layout">
<?php if ($home): ?>
    <div class="tk-main">
      <div class="adm-notice adm-notice-warn"><i class="fas fa-exclamation-triangle"></i><span><strong><?=i18n('Warning! These values are a critical part of your forge.');?></strong> <?=i18n('Edit them with caution.');?></span></div>
      <div class="adm-cards">
        <?php foreach ($adm_sets as $key => $set): ?>
          <a href="admin/admin/data/<?=$key;?>" class="adm-card">
            <span class="adm-module-icon"><i class="<?=$set[1];?>"></i></span>
            <strong><?=$set[0];?></strong>
            <span><?=$set[2];?></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
<?php else: ?>
    <form action="<?=getURLByTags($this->page);?>" method="post" class="tk-main">
      <div class="adm-notice adm-notice-warn"><i class="fas fa-exclamation-triangle"></i><span><strong><?=i18n('Warning! These values are a critical part of your forge.');?></strong> <?=i18n('Edit them with caution.');?></span></div>
      <section class="tk-card adm-data">
        <div class="adm-data-head">
          <h2><i class="fas fa-list"></i><?=i18n('Entries');?><span class="tk-count"><?=count($array);?></span></h2>
          <label class="adm-search">
            <i class="fas fa-search"></i>
            <input type="search" placeholder="<?=i18n('Filter');?>" aria-label="<?=i18n('Filter');?>" data-adm-filter="1" />
          </label>
        </div>
        <div class="adm-data-cols" aria-hidden="true"><span><?=i18n('Key');?></span><span><?=i18n('Value');?></span><span></span></div>
        <div class="adm-data-rows">
          <?php $i = 0; ?>
          <?php foreach ($array as $key => $value): ?>
            <div class="adm-data-row" data-adm-text="<?=htmlspecialchars(mb_strtolower($key.' '.$value));?>">
              <input type="text" class="adm-input adm-mono" name="key_<?=$i;?>" value="<?=$key;?>" aria-label="<?=i18n('Key');?>" />
              <input type="text" class="adm-input" name="value_<?=$i;?>" value="<?=$value;?>" aria-label="<?=i18n('Value');?>" />
              <label class="adm-delete" title="<?=i18n('Delete');?>">
                <input type="checkbox" name="delete_<?=$i;?>" aria-label="<?=i18n('Delete');?>" />
                <i class="far fa-trash-alt"></i><i class="fas fa-undo"></i>
              </label>
            </div>
            <?php $i++; ?>
          <?php endforeach; ?>
        </div>
        <p class="adm-none" hidden="hidden" data-adm-none="1"><i class="fas fa-search"></i><?=i18n('No entry matches this filter.');?></p>

        <div class="adm-data-add">
          <h3><i class="fas fa-plus"></i><?=i18n('Add a new entry:');?></h3>
          <div class="adm-data-row">
            <input type="text" class="adm-input adm-mono" name="key_add" value="" placeholder="<?=i18n('Key');?>" aria-label="<?=i18n('Key');?>" />
            <input type="text" class="adm-input" name="value_add" value="" placeholder="<?=i18n('Value');?>" aria-label="<?=i18n('Value');?>" />
            <span></span>
          </div>
        </div>
      </section>

      <div class="fm-actions">
        <p><?=i18n('Entries marked for deletion are removed when you save.');?></p>
        <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-check"></i><?=i18n('Save the list');?></button>
      </div>
    </form>
<?php endif; ?>

    <aside class="tk-side">
      <?=admin_side_nav($this->page, $this->ct_db);?>
    </aside>
  </div>
</div>

<?php if (!$home): ?>
<script type="text/javascript">
//<![CDATA[
(function () {
  var input = document.querySelector('[data-adm-filter]');
  input.addEventListener('input', function () {
    var words = input.value.toLowerCase().trim();
    var shown = 0;
    document.querySelectorAll('div.adm-data-rows [data-adm-text]').forEach(function (row) {
      var match = (words === '') || row.getAttribute('data-adm-text').indexOf(words) !== -1;
      row.hidden = !match;
      if (match)
        shown++;
    });
    document.querySelector('[data-adm-none]').hidden = (shown > 0);
  });
  input.addEventListener('keydown', function (event) {
    if (event.key === 'Enter')
      event.preventDefault();
  });
})();
//]]>
</script>
<?php endif; ?>
