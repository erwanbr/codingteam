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
            <th colspan="4"><?=i18n('Internationalization');?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="reportbox">
              <? if(is_string($form_error)): ?>
                <div class="box error"><?=$form_error;?></div>
              <? endif; ?>

              <table style="width: 100%;">
                <tr>
                  <td style="width: 50%;vertical-align: top;">
                    <h2><?=i18n('Import a gettext translation model (.pot)');?></h2>
                    <p><?=i18n('Import the strings you want to translate. If you import a new .pot, texts will be updated.');?></p>
                    <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">
                      <p>
                        <input type="hidden" name="type" value="import-pot" />
                        <strong><?=i18n('Base lang: ');?></strong><br />&nbsp;
                        <select name="lang" style="margin-bottom: 8px;width: 205px;">
                          <? foreach ($langs as $key => $value): ?>
                            <option value="<?=$key;?>"><?=$value;?></option>
                          <? endforeach; ?>
                        </select><br />

                        <strong><?=i18n('File: ');?></strong><br />&nbsp;
                        <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />

                        <input class="submit" type="submit" value="<?=i18n('Import');?>" />
                      </p>
                    </form>
                  </td>
                  <td style="width: 50%;vertical-align: top;">
                    <h2><?=i18n('Import a gettext translation file (.po)');?></h2>
                    <p><?=i18n('Import a language translation file if exists.');?></p>
                    <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">
                      <p>
                        <input type="hidden" name="type" value="import-po" />
                        <strong><?=i18n('Lang: ');?></strong><br />&nbsp;
                        <select name="lang" style="margin-bottom: 8px;width: 205px;">
                          <? foreach ($langs as $key => $value): ?>
                            <option value="<?=$key;?>"><?=$value;?></option>
                          <? endforeach; ?>
                        </select><br />

                        <strong><?=i18n('File: ');?></strong><br />&nbsp;
                        <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />

                        <input class="submit" type="submit" value="<?=i18n('Import');?>" />
                      </p>
                    </form>
                  </td>
                </tr>
              </table>

              <p>&nbsp;</p>
              <h2><?=i18n('Export a gettext translation file (.po)');?></h2>
              <form action="<?=getURLbyTags($this->page);?>" method="post" />
                <p>
                  <input type="hidden" name="type" value="export-po" />
                  <strong><?=i18n('Lang: ');?></strong><br />&nbsp;
                  <select name="lang" style="margin-bottom: 8px;width: 205px;">
                    <? foreach ($exportlangs as $key => $value): ?>
                      <option value="<?=$key;?>"><?=$value;?></option>
                    <? endforeach; ?>
                  </select><br />

                  <input class="submit" type="submit" value="<?=i18n('Export');?>" />
                </p>
              </form>

              <p>&nbsp;</p>
              <h2><?=i18n('Maintenance');?></h2>
              <p><?=i18n('You should not do that everyday.');?></p>
              <form action="<?=getURLbyTags($this->page);?>" method="post" />
                <p>
                  <input type="hidden" name="type" value="clear-db" />
                  <input class="submit" type="submit" value="<?=i18n('Clear database');?>" onclick="javascript: return confirm('<?=i18n('Do you really want to delete all the strings and the translated texts ?');?>');" />
                </p>
              </form>
            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>