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
            <th colspan="4"><?=i18n('Briefcase');?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="reportbox">

              <p><?=i18n('This is a project briefcase to upload files for this project. Files can be used anywhere (eg: documentation).');?></p>

              <p>&nbsp;</p>

              <h2><?=i18n('Upload a file');?></h2>

              <? if (is_string($form_error)): ?>
                <div class="box error"><?=$form_error;?></div>
              <? endif; ?>

              <form action="<?=getURLByTags($this->page);?>" method="post" enctype="multipart/form-data">
                <p>
                  <input name="file_upload" type="file" style="margin-right: 20px;" />
                  <input type="submit" value="<?=i18n('Upload');?>" />
                </p>
              </form>

              <p>&nbsp;</p>

              <h2><?=i18n('Your files…');?></h2>
              <p><?=i18n('You are using <strong>%(s)d</strong> Mo on <strong>%(q)d</strong> Mo (%(f)d files).', array('s' => $size, 'q' => $quota, 'f' => $nb));?></p>

              <table style="width: 100%;">
                <thead>
                  <tr>
                    <th colspan="2"><?=i18n('File name');?></th>
                    <th style="width: 10%;"><?=i18n('Size');?></th>
                    <th style="width: 10%;" class="current-th"><?=i18n('Options');?></th>
                  </tr>
                </thead>
                <tbody>
                <? for($i=0; $i<sizeof($files); $i++): ?>
                <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
                  <tr>
                    <td class="<?=$cl;?>" style="width: 16px;"><img src="public/images/icons/places/file.png" alt="file" /></td>
                    <td class="<?=$cl;?>"><a href="<?=$files[$i][2];?>"><?=$files[$i][1];?></a></td>
                    <td class="<?=$cl;?> center"><?=$files[$i][0];?></td>
                    <td class="<?=$cl;?> center current-td">
                      <form action="<?=getURLbyTags($this->page);?>" method="post">
                        <p style="padding:0;margin:0;">
                          <input type="hidden" name="delete-file" value="<?=$files[$i][1];?>" />
                          <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;"
                           onclick="javascript: return confirm('<?=i18n('Do you really want to delete this file?');?>');" />
                        </p>
                      </form>
                    </td>
                  </tr>
                <? endfor; ?>
                </tbody>
              </table>

            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>