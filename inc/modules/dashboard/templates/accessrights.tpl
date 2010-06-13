<h1><?=i18n('Dashboard for %(nick)s', array('nick' => $nick));?></h1>

<h2><a href="dashboard"><?=i18n('Dashboard');?></a> → <a href="dashboard/edit/<?=$_dbname;?>"><?=$prjname;?></a></h2>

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
              <a href="dashboard/versions/<?=$_dbname;?>"><strong><?=i18n('Versions, milestones');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/accessrights.png" alt="ar" style="float: left;padding-right: 5px;" />
              <a href="dashboard/accessrights/<?=$_dbname;?>"><strong><?=i18n('Access rights');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/functionalities.png" alt="func" style="float: left;padding-right: 5px;" />
              <a href="dashboard/features/<?=$_dbname;?>"><strong><?=i18n('Features');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-bottom: 10px;" class="border_bottom">
              <img src="public/images/dashboard/briefcase.png" alt="func" style="float: left;padding-right: 5px;" />
              <a href="dashboard/briefcase/<?=$_dbname;?>"><strong><?=i18n('Briefcase');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-top: 10px;">
              <img src="public/images/dashboard/downloads.png" alt="dwl" style="float: left;padding-right: 5px;" />
              <a href="dashboard/downloads/<?=$_dbname;?>"><strong><?=i18n('Downloads');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/i18n.png" alt="i18n" style="float: left;padding-right: 5px;" />
              <a href="dashboard/i18n/<?=$_dbname;?>"><strong><?=i18n('Internationalization');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/news.png" alt="news" style="float: left;padding-right: 5px;" />
              <a href="dashboard/news/<?=$_dbname;?>"><strong><?=i18n('News');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/jabber.png" alt="xmpp" style="float: left;padding-right: 5px;" />
              <a href="dashboard/chatrooms/<?=$_dbname;?>"><strong><?=i18n('Chatrooms');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-bottom: 10px;" class="border_bottom">
              <img src="public/images/dashboard/screenshot.png" alt="shot" style="float: left;padding-right: 5px;" />
              <a href="dashboard/screenshots/<?=$_dbname;?>"><strong><?=i18n('Screenshots');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;padding-top: 10px;">
              <img src="public/images/dashboard/edit.png" alt="edit" style="float: left;padding-right: 5px;" />
              <a href="projects/add/<?=$_dbname;?>"><strong><?=i18n('Edit the project');?></strong>
              </a>
            </td>
          </tr>

          <tr>
            <td style="width: 65%;">
              <img src="public/images/dashboard/delete.png" alt="delete" style="float: left;padding-right: 5px;" />
              <a href="projects/delete/<?=$_dbname;?>"><strong><?=i18n('Delete the project');?></strong>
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
            <th colspan="4"><?=( ($_view == 'list') ? i18n('Access rights') : i18n('Edit rights for %(n)s', array('n' => $nick)) );?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="reportbox">
              <? if ($_view == 'list'): ?>
                <p>
                  <?=i18n('You project is currently %(st)s.', array('st' => '<strong>'.$_state.'</strong>'));?>
                </p>

                <p>&nbsp;</p>

                <h2><?=i18n('Project administrators');?></h2>

                <table style="width: 100%;">
                  <tr>
                    <td class="background_minor <?=$admin_css;?>"><a href="users/show/<?=$_username;?>"><?=$_username;?></a></td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 16px;">
                      <img src="public/images/accessrights/project.png" class="powersbuttons" alt="project" title="<?=$_access['project'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/commit.png" class="powersbuttons" alt="commit" title="<?=$_access['commit'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/version.png" class="powersbuttons" alt="version" title="<?=$_access['version'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/download.png" class="powersbuttons" alt="download" title="<?=$_access['download'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/bug-full.png" class="powersbuttons" alt="bug-full" title="<?=$_access['bug-full'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/translate.png" class="powersbuttons" alt="translate" title="<?=$_access['translate'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/translate-reset.png" class="powersbuttons" alt="translate-reset" title="<?=$_access['translate-reset'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/news-full.png" class="powersbuttons" alt="news-full" title="<?=$_access['news-full'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/forum-full.png" class="powersbuttons" alt="forum-full" title="<?=$_access['forum-full'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/chatroom.png" class="powersbuttons" alt="chatroom" title="<?=$_access['chatroom'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/screenshot.png" class="powersbuttons" alt="screenshot" title="<?=$_access['screenshot'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/accessright.png" class="powersbuttons" alt="accessright" title="<?=$_access['accessright'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/feature.png" class="powersbuttons" alt="feature" title="<?=$_access['feature'];?>" />
                    </td>
                    <td class="background_minor <?=$admin_css;?>" style="width: 18px;">
                      <img src="public/images/accessrights/briefcase.png" class="powersbuttons" alt="briefcase" title="<?=$_access['briefcase'];?>" />
                    </td>
                    <td style="width: 15%;" class="background_minor <?=$admin_css;?> center"><?=i18n('Project leader');?></td>
                    <td style="width: 10%;" class="background_minor <?=$admin_css;?> center"><strong><?=i18n('Initiator');?></strong></td>
                  </tr>
                  <? foreach ($admins as $admin): ?>
                    <tr>
                      <td class="background_minor border_bottom_dotted"><a href="users/show/<?=$admin['nick'];?>"><?=$admin['nick'];?></a></td>

                      <? foreach($admin['pws'] as $key => $value): ?>
                        <? if (mb_substr($key, mb_strlen($key)-5, mb_strlen($key)) != 'basic'): ?>
                        <td class="background_minor <?=$admin_css;?>" style="width: 16px;">
                          <? $keybis = mb_substr($key, 0, mb_strlen($key)-5).'-basic'; ?>
                          <? if ($value): ?>
                            <img src="public/images/accessrights/<?=$key;?>.png" class="powersbuttons" alt="<?=$key;?>" title="<?=$_access[$key];?>" />
                          <? elseif (mb_substr($key, mb_strlen($key)-5, 5) == '-full' && $admin['pws'][$keybis]): ?>
                            <img src="public/images/accessrights/<?=$keybis;?>.png" class="powersbuttons" alt="<?=$keybis;?>" title="<?=$_access[$keybis];?>" />
                          <? else: ?>
                            <img src="public/images/accessrights/no.png" class="powersbuttons" />
                          <? endif; ?>
                        </td>
                        <? endif; ?>
                      <? endforeach; ?>

                      <td class="background_minor border_bottom_dotted center"><?=$admin['role'];?></td>
                      <td class="background_minor border_bottom_dotted">
                        <div style="display:block;width:50px;margin-left:auto;margin-right:auto;">
                          <form action="<?=getURLbyTags($this->page);?>/" method="get">
                            <p style="padding:0;margin:0;float:left;padding-right:5px;">
                              <input type="hidden" name="edit" value="<?=$admin['nick'];?>" />
                              <input type="image" src="public/images/icons/actions/gtk-edit.png" style="margin:0;" />
                            </p>
                          </form>
                          <form action="<?=getURLbyTags($this->page);?>" method="post">
                            <p style="padding:0;margin:0;">
                              <input type="hidden" name="delete-admin" value="<?=$admin['nick'];?>" />
                              <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;" />
                            </p>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <? endforeach; ?>
                </table>

                <p>&nbsp;</p>

                <h2><?=i18n('Add an administrator');?></h2>

                <form action="<?=getURLbyTags($this->page);?>" method="post">
                  <table style="width: 60%;">
                    <tr>
                      <td>
                        <strong><?=i18n('Nickname: ');?></strong><br />&nbsp;
                        <input type="text" name="nickname" style="margin-bottom: 5px;width: 200px;" />
                      </td>
                      <td>
                        <strong><?=i18n('Role: ');?></strong><br />&nbsp;
                        <select name="role" style="margin-bottom: 5px;width: 205px;margin-right: 40px;" onchange="javascript:change_role_powers();" id="rolesetter">
                          <? foreach ($working as $key => $value): ?>
                            <option value="<?=$key;?>"><?=$value;?></option>
                          <? endforeach; ?>
                        </select>
                      </td>
                      <td>
                        &nbsp;<br />&nbsp;
                        <input style="width: 200px;" class="submit" type="submit" value="<?=i18n('Add this admin');?>" />
                      </td>
                    </tr>
                  </table>

                  <div class="timelineconf" style="width: 65em;">
                    <p>
                      <strong><?=i18n('Granted powers:');?></strong><br />

                      <label><input type="checkbox" id="adm_chk_project" name="project" checked="checked" />&nbsp;<?=i18n('Edit/delete the project');?></label>
                      <label><input type="checkbox" id="adm_chk_commit" name="commit" checked="checked" />&nbsp;<?=i18n('Code commits');?></label>
                      <label><input type="checkbox" id="adm_chk_version" name="version" checked="checked" />&nbsp;<?=i18n('Add/edit/delete a version');?></label>
                      <label><input type="checkbox" id="adm_chk_download" name="download" checked="checked" />&nbsp;<?=i18n('Add/edit/delete a download');?></label>
                      <label><input type="radio" id="adm_chk_bug_f" name="bug" value="full" checked="checked" />&nbsp;<?=i18n('Edit/delete a bug report');?></label>
                      <label><input type="radio" id="adm_chk_bug_b" name="bug" value="basic" />&nbsp;<?=i18n('Edit a bug report');?></label>
                      <label><input type="checkbox" id="adm_chk_translate" name="translate" checked="checked" />&nbsp;<?=i18n('Import/export translation files');?></label>
                      <label><input type="checkbox" id="adm_chk_translatereset" name="translate-reset" checked="checked" />&nbsp;<?=i18n('Delete all translated files');?></label>
                      <label><input type="radio" id="adm_chk_news_f" name="news" value="full" checked="checked" />&nbsp;<?=i18n('Add/edit/delete a news');?></label>
                      <label><input type="radio" id="adm_chk_news_b" name="news" value="basic" />&nbsp;<?=i18n('Add/edit a news');?></label>
                      <label><input type="radio" id="adm_chk_forum_f" name="forum" value="full" checked="checked" />&nbsp;<?=i18n('Edit/close/delete a topic');?></label>
                      <label><input type="radio" id="adm_chk_forum_b" name="forum" value="basic" />&nbsp;<?=i18n('Edit a topic');?></label>
                      <label><input type="checkbox" id="adm_chk_chatroom" name="chatroom" checked="checked" />&nbsp;<?=i18n('Add/delete a chatroom');?></label>
                      <label><input type="checkbox" id="adm_chk_screenshot" name="screenshot" checked="checked" />&nbsp;<?=i18n('Add/delete a screenshot');?></label>
                      <label><input type="checkbox" id="adm_chk_accessright" name="accessright" checked="checked" />&nbsp;<?=i18n('Add/edit/delete access rights');?></label>
                      <label><input type="checkbox" id="adm_chk_feature" name="feature" checked="checked" />&nbsp;<?=i18n('Enable/disable features');?></label>
                      <label><input type="checkbox" id="adm_chk_briefcase" name="briefcase" checked="checked" />&nbsp;<?=i18n('Add/delete a file (briefcase)');?></label>
                    </p>
                  </div>
                </form>
              <? else: ?>
                <script type="text/javascript">
                  var powers = <?=$_js_powers;?>
                </script>

                <form action="" method="post">
                  <p>
                    <input type="hidden" name="edit-admin" value="1" />
                    <strong><?=i18n('Role: ');?></strong><br />&nbsp;
                    <input type="hidden" name="role_bis" value="<?=$_role_bis;?>" />
                    <select name="role" style="margin-bottom: 5px;width: 205px;margin-right: 40px;" onchange="javascript:change_role_powers();" id="rolesetter">
                      <option value="cur"><?=i18n('Current rights');?></option>
                      <option disabled="disabled" class="center">–</option>
                      <? foreach ($working as $key => $value): ?>
                        <option value="<?=$key;?>"><?=$value;?></option>
                      <? endforeach; ?>
                    </select>
                  <p>

                  <div class="timelineconf" style="width: 65em;">
                    <p>
                      <strong><?=i18n('Granted powers:');?></strong><br />

                      <label><input type="checkbox" id="adm_chk_project" name="project" <?=(($_frm_powers['project']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Edit/delete the project');?></label>
                      <label><input type="checkbox" id="adm_chk_commit" name="commit" <?=(($_frm_powers['commit']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Code commits');?></label>
                      <label><input type="checkbox" id="adm_chk_version" name="version" <?=(($_frm_powers['version']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Add/edit/delete a version');?></label>
                      <label><input type="checkbox" id="adm_chk_download" name="download" <?=(($_frm_powers['download']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Add/edit/delete a download');?></label>
                      <label><input type="radio" id="adm_chk_bug_f" name="bug" value="full" <?=(($_frm_powers['bug-full']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Edit/delete a bug report');?></label>
                      <label><input type="radio" id="adm_chk_bug_b" name="bug" value="basic" <?=(($_frm_powers['bug-basic']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Edit a bug report');?></label>
                      <label><input type="checkbox" id="adm_chk_translate" name="translate" <?=(($_frm_powers['translate']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Import/export translation files');?></label>
                      <label><input type="checkbox" id="adm_chk_translatereset" name="translate-reset" <?=(($_frm_powers['translate-reset']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Delete all translated files');?></label>
                      <label><input type="radio" id="adm_chk_news_f" name="news" value="full" <?=(($_frm_powers['news-full']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Add/edit/delete a news');?></label>
                      <label><input type="radio" id="adm_chk_news_b" name="news" value="basic" <?=(($_frm_powers['news-basic']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Add/edit a news');?></label>
                      <label><input type="radio" id="adm_chk_forum_f" name="forum" value="full" <?=(($_frm_powers['forum-full']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Edit/close/delete a topic');?></label>
                      <label><input type="radio" id="adm_chk_forum_b" name="forum" value="basic" <?=(($_frm_powers['forum-basic']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Edit a topic');?></label>
                      <label><input type="checkbox" id="adm_chk_chatroom" name="chatroom" <?=(($_frm_powers['chatroom']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Add/delete a chatroom');?></label>
                      <label><input type="checkbox" id="adm_chk_screenshot" name="screenshot" <?=(($_frm_powers['screenshot']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Add/delete a screenshot');?></label>
                      <label><input type="checkbox" id="adm_chk_accessright" name="accessright" <?=(($_frm_powers['accessright']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Add/edit/delete access rights');?></label>
                      <label><input type="checkbox" id="adm_chk_feature" name="feature" <?=(($_frm_powers['feature']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Enable/disable features');?></label>
                      <label><input type="checkbox" id="adm_chk_briefcase" name="briefcase" <?=(($_frm_powers['briefcase']) ? 'checked="checked"' : '');?> />&nbsp;<?=i18n('Add/delete a file (briefcase)');?></label>
                    </p>
                  </div>

                  <p>
                    <input style="width: 200px;" class="submit" type="submit" value="<?=i18n('Edit this admin');?>" />
                  </p>
                </form>

                <p>&nbsp;</p>

                <h2><?=i18n('Current rights');?></h2>

                <table style="width: 100%;">
                  <? foreach($_powers as $power): ?>
                    <tr>
                      <td class="background_minor border_bottom_dotted" style="width: 16px;">
                        <img src="public/images/accessrights/<?=$power;?>.png" class="powersbuttons" alt="<?=$power;?>'" title="<?=$_access[$power];?>"/>
                      </td>
                      <td class="background_minor border_bottom_dotted">
                        <em><?=$_access[$power];?></em>
                      </td>
                    </tr>
                  <? endforeach; ?>
                </table>
              <? endif; ?>
            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>