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
            <th colspan="4"><?=i18n('Features');?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="reportbox">

              <p><?=i18n('You can enable or disable the features you do not want to use for this project.');?></p>

              <p>&nbsp;</p>

              <h2><?=i18n('Features');?></h2>

              <form action="<?=getURLbyTags($this->page);?>" method="post">
                <input type="hidden" name="chk" value="fuckyeah" />

                <table style="width: 100%;">
                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/places/user-desktop.png" alt="default" /></td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="default" value="1" id="chk_default" checked="checked" disabled="disabled" />
                    </td>
                    <td class="border_bottom" colspan="2">
                      <label for="chk_default"><strong><?=i18n('Project');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('Homepage for your project.');?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;">&nbsp;</td>
                    <td class="border_bottom" style="width: 20px;">&nbsp;</td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="screenshots" value="1" id="chk_screenshots" <?=(($views['screenshots']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom">
                      <label for="chk_screenshots"><strong><?=i18n('Screenshots');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('Versioned screenshots of your project.');?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;">&nbsp;</td>
                    <td class="border_bottom" style="width: 20px;">&nbsp;</td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="statistics" value="1" id="chk_statistics" <?=(($views['statistics']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom">
                      <label for="chk_statistics"><strong><?=i18n('Statistics');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('Automatically generated statistics of the activity.');?></em>
                    </td>
                   </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/stock/form/stock_form-time-field.png" alt="timeline" /></td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="timeline" value="1" id="chk_timeline" <?=(($views['timeline']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom" colspan="2">
                      <label for="chk_timeline"><strong><?=i18n('Timeline');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('Gather all the recents done tasks in only one place.');?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/actions/go-bottom.png" alt="download" /></td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="download" value="1" id="chk_download" <?=(($views['download']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom" colspan="2">
                      <label for="chk_download"><strong><?=i18n('Download');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n("Download project releases.");?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/places/folder-remote.png" alt="code" /></td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="browse" value="1" id="chk_browse" <?=(($views['browse']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom" colspan="2">
                      <label for="chk_browse"><strong><?=i18n('Code');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('View and explore the versioned source code.');?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/categories/preferences-system.png" alt="tracker" /></td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="bugs" value="1" id="chk_bugs" <?=(($views['bugs']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom" colspan="2">
                      <label for="chk_bugs"><strong><?=i18n('Tracker');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('View, follow and submit new reports (bugs or features requests).');?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;">&nbsp;</td>
                    <td class="border_bottom" style="width: 20px;">&nbsp;</td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="roadmap" value="1" id="chk_roadmap" <?=(($views['roadmap']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom">
                      <label for="chk_roadmap"><strong><?=i18n('Roadmap');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('Automatically generated charts of the project progression.');?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/apps/preferences-desktop-locale.png" alt="i18n" /></td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="i18n" value="1" id="chk_i18n" <?=(($views['i18n']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom" colspan="2">
                      <label for="chk_i18n"><strong><?=i18n('Internationalization');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('Translate the project online.');?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/apps/accessories-dictionary.png" alt="doc" /></td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="doc" value="1" id="chk_doc" <?=(($views['doc']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom" colspan="2">
                      <label for="chk_doc"><strong><?=i18n('Documentation');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('Based on the wiki model, it provides documentation facilities.');?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/stock/generic/stock_news.png" alt="news" /></td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="news" value="1" id="chk_news" <?=(($views['news']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom" colspan="2">
                      <label for="chk_news"><strong><?=i18n('News');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('News facilities, to inform people of the project advancement.');?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/actions/mail-reply-all.png" alt="forum" /></td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="forum" value="1" id="chk_forum" <?=(($views['forum']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom" colspan="2">
                      <label for="chk_forum"><strong><?=i18n('Forum');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('Talk and debate with project users.');?></em>
                    </td>
                  </tr>

                  <tr style="height: 30px;">
                    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/apps/im-jabber.png" alt="chatrooms" /></td>
                    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
                      <input type="checkbox" name="jabber" value="1" id="chk_jabber" <?=(($views['jabber']) ? 'checked="checked"' : '');?> />
                    </td>
                    <td class="border_bottom" colspan="2">
                      <label for="chk_jabber"><strong><?=i18n('Chatrooms');?></strong></label>
                    </td>
                    <td class="border_bottom">
                      <em><?=i18n('Discuss online and instantly.');?></em>
                    </td>
                  </tr>

                  </tr>
                </table>

                <p><input type="submit" class="submit" value="<?=i18n('Update');?>" /></p>

              </form>
            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>