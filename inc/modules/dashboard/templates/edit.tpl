<h1><?=i18n('Dashboard for %(nick)s', array('nick' => $nick));?></h1>

<h2><a href="dashboard"><?=i18n('Dashboard');?></a> → <a href="dashboard/edit/<?=$dbname;?>"><?=$prjname;?></a></h2>

<table style="width: 100%;">
  <tr>
    <td style="vertical-align: top;width: 22%;">

      <table style="width: 100%;margin-bottom: 20px;">
        <thead>
          <tr>
            <th colspan="4"><?=i18n('Administration');?></th>
          </tr>
        </thead>
        <tfoot>
          <tr>
          </tr>
        </tfoot>
        <tbody>
          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/versions.png" alt="vm" style="float: left;padding-right: 5px;" />
              <a href="dashboard/versions/<?=$dbname;?>"><strong><?=i18n('Versions, milestones');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/accessrights.png" alt="ar" style="float: left;padding-right: 5px;" />
              <a href="dashboard/accessrights/<?=$dbname;?>"><strong><?=i18n('Access rights');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/functionalities.png" alt="func" style="float: left;padding-right: 5px;" />
              <a href="dashboard/features/<?=$dbname;?>"><strong><?=i18n('Features');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-bottom: 10px;" class="border_bottom">
              <img src="public/images/dashboard/briefcase.png" alt="func" style="float: left;padding-right: 5px;" />
              <a href="dashboard/briefcase/<?=$dbname;?>"><strong><?=i18n('Briefcase');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-top: 10px;">
              <img src="public/images/dashboard/downloads.png" alt="dwl" style="float: left;padding-right: 5px;" />
              <a href="dashboard/downloads/<?=$dbname;?>"><strong><?=i18n('Downloads');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/i18n.png" alt="i18n" style="float: left;padding-right: 5px;" />
              <a href="dashboard/i18n/<?=$dbname;?>"><strong><?=i18n('Internationalization');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/news.png" alt="news" style="float: left;padding-right: 5px;" />
              <a href="dashboard/news/<?=$dbname;?>"><strong><?=i18n('News');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/jabber.png" alt="xmpp" style="float: left;padding-right: 5px;" />
              <a href="dashboard/chatrooms/<?=$dbname;?>"><strong><?=i18n('Chatrooms');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-bottom: 10px;" class="border_bottom">
              <img src="public/images/dashboard/screenshot.png" alt="shot" style="float: left;padding-right: 5px;" />
              <a href="dashboard/screenshots/<?=$dbname;?>"><strong><?=i18n('Screenshots');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-top: 10px;">
              <img src="public/images/dashboard/edit.png" alt="edit" style="float: left;padding-right: 5px;" />
              <a href="projects/add/<?=$dbname;?>"><strong><?=i18n('Edit the project');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/delete.png" alt="delete" style="float: left;padding-right: 5px;" />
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
            <td class="reportbox">

              <table>
                <tr>
                  <td style="width: 60px;">
                    <img src="<?=$logourl;?>" alt="<?=$dbname;?>" style="width: 60px;padding-right: 5px;" />
                  </td>
                  <td>
                    <h1 style="overflow: hidden;"><a href="project/<?=$dbname;?>"><?=$prjname;?></a></h1>
                  </td>
                </tr>
              </table>

              <table style="width: 100%;">
              <thead>
                <tr>
                  <th colspan="4"><?=i18n('Informations');?></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="padding: 10px;vertical-align: top;width: 120px;" class="current-td"><?=i18n('Downloads');?></td>
                  <td style="padding: 5px;vertical-align: top;width: 80px;"><strong><?=$_downloads;?></strong></td>
                  <td rowspan="3" style="vertical-align: top;" class="background_normal">
                    <?=$desc;?>

                    <p>
                      <? foreach ($_tags as $tag): ?>
                        <a href="projects/browse/tags/<?=$tag[0];?>" class="ptag"><strong><?=$tag[1];?></strong></a> 
                      <? endforeach; ?>
                    </p>

                    <hr />

                    <div style="width: 460px;margin-left: auto;margin-right: auto;display: block;">
                      <object data="svg/project/<?=$dbname;?>/contributors" width="450" height="270" type="image/svg+xml" class="chart" style="padding-right: 0px;margin-right: 0px;"></object>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td style="padding: 10px;vertical-align: top;" class="current-td"><?=i18n('Popularity');?></td>
                  <td style="padding: 5px;vertical-align: top;">
                    <strong><?=$_popcon_pop;?></strong>
                    <span class="text_special">#<?=$_popcon_pos;?></span>
                  </td>
                </tr>
                <tr>
                  <td style="height: 300px;" class="current-td">&nbsp;</td>
                  <td>&nbsp;</td>
                </tr>
              </tbody>
            </table>
            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>