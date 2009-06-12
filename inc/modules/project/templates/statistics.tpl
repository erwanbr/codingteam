    <h1><?=i18n('Statistics');?></h1>
        
    <h2><?=i18n('Tracker');?></h2>
    <object data="svg/project/<?=$_dbname;?>/bugs" width="450" height="270" type="image/svg+xml" class="chart"></object>
    <p><?=i18n('This chart show reported bugs and open bugs for each version registered by the project.');?></p>
    <ul>
      <li><a href="svg/project/<?=$_dbname;?>/bugs"><strong><?=i18n('View and download the SVG');?></strong></a></li>
      <li><a href="project/<?=$_dbname;?>/roadmap"><?=i18n('Go to the Roadmap');?></a></li>
    </ul>

    <p style="clear: left;height: 20px;">&nbsp;</p>

    <h2><?=i18n('Contributors');?></h2>
    <object data="svg/project/<?=$_dbname;?>/contributors" width="450" height="270" type="image/svg+xml" class="chart"></object>
    <p><?=i18n('A list of contributors with the number of commits they did.');?></p>
    <ul>
      <li><a href="svg/project/<?=$_dbname;?>/contributors"><strong><?=i18n('View and download the SVG');?></strong></a></li>
      <li><a href="project/<?=$_dbname;?>/browse"><?=i18n('Go to code browsing');?></a></li>
    </ul>

    <p style="clear: left;height: 20px;">&nbsp;</p>

    <h2><?=i18n('History');?></h2>
    <object data="svg/project/<?=$_dbname;?>/history" width="450" height="270" type="image/svg+xml" class="chart"></object>
    <p><?=i18n('The list of months, with the evolution of commits number.');?></p>
    <ul>
      <li><a href="svg/project/<?=$_dbname;?>/history"><strong><?=i18n('View and download the SVG');?></strong></a></li>
      <li><a href="project/<?=$_dbname;?>/browse"><?=i18n('Go to code browsing');?></a></li>
    </ul>

    <p style="clear: left;">&nbsp;</p>