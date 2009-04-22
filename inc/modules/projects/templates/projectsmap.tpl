    <h1><?=i18n('Projects map');?></h1>
    <h2 id="category"><?=i18n('Category');?></h2>

    <ul>
      <? foreach ($categories as $key => $value): ?>
        <li style="float: left;width: 30%;">
          <a href="projects/browse/category/<?=$key;?>"><?=$value;?></a></li>
      <? endforeach; ?>
    </ul>

    <div style="clear: left;height: 5px;">&nbsp;</div>

    <h2 id="system"><?=i18n('System');?></h2>
    <ul>
      <? foreach ($systems as $key => $value): ?>
        <li style="float: left;width: 30%;">
          <a href="projects/browse/system/<?=$key;?>"><?=$value;?></a></li>
      <? endforeach; ?>
    </ul>

    <div style="clear: left;height: 5px;">&nbsp;</div>

    <h2 id="license"><?=i18n('License');?></h2>
    <ul>
      <? foreach ($licenses as $key => $value): ?>
        <li style="float: left;width: 30%;">
          <a href="projects/browse/license/<?=$key;?>"><?=$value;?></a></li>
      <? endforeach; ?>
    </ul>

    <div style="clear: left;height: 5px;">&nbsp;</div>

    <h2 id="language"><?=i18n('Language');?></h2>
    <ul>
      <? foreach ($languages as $key => $value): ?>
        <li style="float: left;width: 15%;">
          <a href="projects/browse/language/<?=$key;?>"><?=$value;?></a></li>
      <? endforeach; ?>
    </ul>

    <div style="clear: left;height: 5px;">&nbsp;</div>

    <h2 id="translation"><?=i18n('Translation');?></h2>
    <ul>
      <? foreach ($translation as $key => $value): ?>
        <li style="float: left;width: 15%;">
          <a href="projects/browse/translation/<?=$key;?>"><?=$value;?></a></li>
      <? endforeach; ?>
    </ul>