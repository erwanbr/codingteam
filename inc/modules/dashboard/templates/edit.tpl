<h1><?=i18n('Dashboard for %(nick)s', array('nick' => $nick));?></h1>

<p class="spacer">&nbsp;</p>

<h2><?=i18n('Dashboard');?> → <?=$prjname;?></h2>

<table style="width: 100%;">
  <tr>
    <td style="vertical-align: top;width: 22%;">

      <table style="width: 100%;margin-bottom: 20px;">
        <thead>
          <tr>
            <th colspan="4"><?=i18n('Administration');?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td style="width: 65%;">
              <img src="public/images/icons/project-versions.png" alt="vm" style="float: left;padding-right: 5px;" />
              <a href="dashboard/versions/<?=$dbname;?>"><strong><?=i18n('Versions, milestones');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/icons/accessrights.png" alt="ar" style="float: left;padding-right: 5px;" />
              <a href="dashboard/accessrights/<?=$dbname;?>"><strong><?=i18n('Access rights');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/icons/settings.png" alt="func" style="float: left;padding-right: 5px;" />
              <a href="dashboard/features/<?=$dbname;?>"><strong><?=i18n('Features');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-bottom: 10px;" class="border_bottom">
              <img src="public/images/icons/user-briefcase.png" alt="func" style="float: left;padding-right: 5px;" />
              <a href="dashboard/briefcase/<?=$dbname;?>"><strong><?=i18n('Briefcase');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-top: 10px;">
              <img src="public/images/icons/project-download.png" alt="dwl" style="float: left;padding-right: 5px;" />
              <a href="dashboard/downloads/<?=$dbname;?>"><strong><?=i18n('Downloads');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/icons/project-i18n.png" alt="i18n" style="float: left;padding-right: 5px;" />
              <a href="dashboard/i18n/<?=$dbname;?>"><strong><?=i18n('Internationalization');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/icons/project-news.png" alt="news" style="float: left;padding-right: 5px;" />
              <a href="dashboard/news/<?=$dbname;?>"><strong><?=i18n('News');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-bottom: 10px;" class="border_bottom">
              <img src="public/images/icons/picture.png" alt="shot" style="float: left;padding-right: 5px;" />
              <a href="dashboard/screenshots/<?=$dbname;?>"><strong><?=i18n('Screenshots');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-top: 10px;">
              <img src="public/images/icons/user-projectadd.png" alt="edit" style="float: left;padding-right: 5px;" />
              <a href="projects/add/<?=$dbname;?>"><strong><?=i18n('Edit the project');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/icons/delete.png" alt="delete" style="float: left;padding-right: 5px;" />
              <a href="projects/delete/<?=$dbname;?>"><strong><?=i18n('Delete the project');?></strong>
              </a>
            </td>
          </tr>
        </tbody>
      </table>

    </td>
    <td style="vertical-align: top;width: 68%;">
      <table style="width: 100%;">
        <thead>
          <tr>
            <th colspan="4"><?=i18n('Overview');?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td style="width: 60px;">
              <img src="<?=$logourl;?>" alt="<?=$dbname;?>" style="width: 60px;padding-right: 5px;" />
            </td>
            <td style="width: 200px;">
              <h1 style="overflow: hidden;"><a href="project/<?=$dbname;?>"><?=$prjname;?></a></h1>
            </td>
            <td>
              <?=$desc;?>
            </td>
          </tr>
          <tr>
            <td colspan="3" style="vertical-align: top;">
              <div class="tags" style="width: 500px;display: block;margin-left: auto;margin-right: auto;">
                <?php foreach ($_tags as $tag): ?>
                  <p><a href="projects/browse/tags/<?=$tag[0];?>" class="ptag"><span><?=$tag[1];?></span></a></p>
                <?php endforeach; ?>
              </div>

              <hr />

              <div style="width: 460px;margin-left: auto;margin-right: auto;display: block;">
                <object data="svg/project/<?=$dbname;?>/contributors" width="450" height="270" type="image/svg+xml" class="chart" style="padding-right: 0px;margin-right: 0px;"></object>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>