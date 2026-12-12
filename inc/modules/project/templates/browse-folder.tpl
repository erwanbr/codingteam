<?php include(__DIR__.'/browse-header.tpl'); ?>

<div class="cb-box">
  <?php include(__DIR__.'/browse-commit.tpl'); ?>

  <table class="cb-files">
    <thead class="cb-sr">
      <tr>
        <th><?=i18n('File name');?></th>
        <th><?=i18n('Revision');?></th>
        <th><?=i18n('Author');?></th>
        <th><?=i18n('Date');?></th>
      </tr>
    </thead>
    <tbody>
      <?php if ($parent): ?>
        <tr class="cb-parent">
          <td colspan="4"><a href="<?=$parent;?>" title="<?=i18n('Parent directory');?>"><i class="fas fa-level-up-alt fa-fw"></i>..</a></td>
        </tr>
      <?php endif; ?>
      <?php if (!$content): ?>
        <tr>
          <td colspan="4" class="cb-empty"><i class="far fa-folder-open"></i><?=i18n('This directory is empty or not exist at this revision.');?></td>
        </tr>
      <?php else: ?>
        <?php foreach ($ls as $item): ?>
          <tr class="cb-<?=$item['type'];?>">
            <td class="cb-name">
              <a href="<?=$item['url'];?>"><i class="fas <?=$item['icon'];?> fa-fw"></i><span><?=$item['name'];?></span></a>
            </td>
            <td class="cb-rev-cell"><a href="<?=$item['log'];?>" class="cb-rev-pill" title="<?=i18n('History');?>"><?=$item['rev_short'];?></a></td>
            <td class="cb-author"><?=$item['author'];?></td>
            <td class="cb-date"><span title="<?=$item['date'];?>"><?=$item['date_rel'];?></span></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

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
