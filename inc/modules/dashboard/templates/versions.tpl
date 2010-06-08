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
            <th colspan="4"><?=i18n('Versions, milestones');?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="reportbox">

              <? if ($has_versions): ?>

                <p><?=i18n('Versions and milestones have to be created in order to add versioned content on your project (releases, screenshots…).');?></p>

                <p>&nbsp;</p>

                <h2><?=i18n('Current versions');?></h2>

                <table style="width: 100%;">
                  <thead>
                    <tr>
                      <th class="current-th"><?=i18n('Version');?></th>
                      <th><?=i18n('Status');?></th>
                      <th><?=i18n('Position');?></th>
                      <th>&nbsp;</th>
                    </tr>
                  </thead>
                  <tbody>
                  <? $i = 0; ?>
                  <? foreach ($adm_versions as $version): ?>
                    <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
                    <form action="<?=getURLbyTags($this->page);?>" method="post">
                      <tr>
                        <td class="<?=$cl;?>"><strong><?=$version['version'];?></strong></td>
                        <td style="width: 160px;background-color: #<?=$colors[$version['status']];?>;" class="center">
                          <input type="hidden" name="version-currentname" value="<?=$version['version'];?>" />
                          <select name="status" style="width: 150px;">
                            <? foreach ($available_status as $key => $value): ?>
                              <option value="<?=$key;?>" <?=(($key == $version['status']) ? 'selected="selected"' : '');?>><?=$value;?></option>
                            <? endforeach; ?>
                          </select>
                        </td>
                        <td class="<?=$cl;?> center" style="width: 100px;">
                          <input type="text" name="posid" value="<?=$version['posid'];?>" style="width: 25px;" />
                        </td>
                        <td class="<?=$cl;?> center" style="width: 150px;">
                          <input type="submit" value="<?=i18n('Edit');?>" style="font-weight: bold;" class="submit"/>
                          <input type="submit" value="<?=i18n('Delete');?>" name="delete" class="submit"
                            onclick="javascript: return confirm('<?=i18n('Do you really want to delete this version?\n'.
                            'In CodingTeam, a lot of content depends on a version, so, if you delete a linked version, '.
                            'some of your content will be broken.');?>');" />
                        </td>
                      </tr>
                    </form>
                    <? $i ++; ?>
                  <? endforeach; ?>
                  </tbody>
                </table>
              <? endif; ?>

          <p>&nbsp;</p>

          <h2><?=i18n('Add a version');?></h2>
          <form action="<?=getURLbyTags($this->page);?>" method="post">
            <table style="width: 60%;">
              <tr>
                <td>
                  <strong><?=i18n('Version: ');?></strong><br />&nbsp;
                  <input type="text" name="version" maxlength="15" style="margin-bottom: 5px;width: 200px;" />
                </td>
                <td>
                  <strong><?=i18n('Status: ');?></strong><br />&nbsp;
                  <select name="status" style="margin-bottom: 5px;width: 205px;margin-right: 40px;">
                    <? foreach ($available_status as $key => $value): ?>
                      <option value="<?=$key;?>"><?=$value;?></option>
                    <? endforeach; ?>
                  </select>
                </td>
                <td>
                  &nbsp;<br />&nbsp;
                  <input style="width: 200px;" class="submit" type="submit" value="<?=i18n('Add this version');?>" />
                </td>
              </tr>
            </table>
          </form>

            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>