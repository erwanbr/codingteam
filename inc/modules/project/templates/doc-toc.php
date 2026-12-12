<ol class="dc-toc-list">
  <?php foreach ($toc as $t): ?>
    <li><a href="<?=$base.$pagename;?>#<?=$t['anchor'];?>"><?=$t['title'];?></a>
      <?php if (count($t['subs']) > 0): ?>
        <ol>
          <?php foreach ($t['subs'] as $sub): ?>
            <li><a href="<?=$base.$pagename;?>#<?=$sub['anchor'];?>"><?=$sub['title'];?></a></li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
    </li>
  <?php endforeach; ?>
</ol>
