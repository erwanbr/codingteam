<h1 style="margin-bottom: 10px;"><?=i18n('User profile of %(nick)s.', array('nick' => $nick));?></h1>

<?php if ($level == 'deleted'): ?>
  <?=i18n('This user has been deleted.'); ?>
<?php else: ?>
  <div style="width: 50%;float: left;padding-bottom: 20px;padding-right: 30px;">
    <?=$infos;?></div>

  <ul>
    <li><a href="search/?keyword=<?=$nick;?>&amp;as=author&amp;in=projects-bugs">
      <?=i18n('Show bugs reports from this user');?></a></li>
    <li><a href="search/?keyword=<?=$nick;?>&amp;as=author&amp;in=projects-doc">
      <?=i18n('Show documentation from this user');?></a></li>
    <li><a href="search/?keyword=<?=$nick;?>&amp;as=author&amp;in=projects-forum">
      <?=i18n('Show messages from this user');?></a></li>
    <li><a href="search/?keyword=<?=$nick;?>&amp;as=author&amp;in=projects-news">
      <?=i18n('Show news from this user');?></a></li>
    <li><a href="search/?keyword=<?=$nick;?>&amp;as=author&amp;in=notepad">
      <?=i18n('Show notepad entries from this user');?></a></li>
  </ul>

  <h2 style="clear: left;"><?=i18n('Projects');?></h2>
  <table style="width: 100%;">
    <thead>
      <tr>
        <th colspan="2"><?=i18n('Project name');?></th>
        <th style="width: 15%;" class="center"><?=i18n('Registered');?></th>
        <th style="width: 10%;" class="center"><?=i18n('Popularity');?></th>
        <th style="width: 15%;" class="center"><?=i18n('Downloads');?></th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($projects as $project): ?>
      <tr>
        <td class="center" rowspan="2" style="width: 45px;"><img src="<?=$project['logourl'];?>" alt="<?=$project['dbname'];?>" style="width: 42px;height: 42px;" /></td>
        <td class="background_table_second"><a href="project/<?=$project['dbname'];?>"><strong><?=$project['name'];?></strong></a> (<?=$project['role'];?>)</td>
        <td class="background_table_second center"><?=$project['date'];?></td>
        <td class="background_table_second center"><strong><?=$project['popularity'];?>%</strong></td>
        <td class="background_table_second center"><strong><?=$project['downloads'];?></strong></td>
      </tr>
      <tr>
        <td colspan="3"><?=$project['text'];?>&nbsp;</td>
        <td class="center"><a href="project/<?=$project['dbname'];?>/download"><strong><?=i18n('Download');?></strong></a></td>
      </tr>
      <tr>
        <td colspan="4">
        <ul><li><?=i18n('Filed in: ').$project['category'];?></li></ul></td>
        <?php if (!empty($construct['website'])): ?>
          <td class="center"><a href="<?=$construct['website'];?>"><strong><?=i18n('Website');?></strong></a></td>
        <?php else: ?>
          <td>&nbsp;</td>
        <?php endif; ?>
      </tr>
      <tr>
        <td style="height: 15px;">&nbsp;</td>
      </tr>
    <?php endforeach; ?>
    </tobdy>
  </table>
<?php endif; ?>