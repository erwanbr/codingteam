<h1><?=i18n('Versions/Features');?></h1>

<table style="width: 100%;">
<tr>
<td style="width: 60%;vertical-align: top;">

<h2><?=i18n('Versions');?></h2>

        <? if ($has_versions): ?>

          <? foreach ($adm_versions as $version): ?>
            <form action="<?=getURLbyTags($this->page);?>" method="post">
              <table style="width: 100%;">
                <tr>
                  <td style="width: 25%;"><?=$version['version'];?></td>
                  <td style="width: 25%;">
                    <input type="hidden" name="version-currentname" value="<?=$version['version'];?>" />
                    <select name="status" style="width: 150px;">
                      <? foreach ($available_status as $key => $value): ?>
                        <option value="<?=$key;?>" <?=(($key == $version['status']) ? 'selected="selected"' : '');?>><?=$value;?></option>
                      <? endforeach; ?>
                    </select>
                  </td>
                  <td>
                    <input type="text" name="posid" value="<?=$version['posid'];?>" style="width: 25px;" />
                  </td>
                  <td>
                    <input type="submit" value="<?=i18n('Edit');?>" style="font-weight: bold;" class="submit"/>
                    <input type="submit" value="<?=i18n('Delete');?>" name="delete" class="submit"
                      onclick="javascript: return confirm('<?=i18n('Do you really want to delete this version?\n'.
                      'In CodingTeam, a lot of content depends on a version, so, if you delete a linked version, '.
                      'some of your content will be broken.');?>');" />
                  </td>
                </tr>
              </table>
            </form>
          <? endforeach; ?>
        <? endif; ?>


    <h3><?=i18n('Add a version');?></h3>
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
<td style="width: 40%;vertical-align: top;">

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

  <tr style="height: 30px;">
    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/stock/form/stock_form-time-field.png" alt="timeline" /></td>
    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
      <input type="checkbox" name="timeline" value="1" id="chk_timeline" <?=(($views['timeline']) ? 'checked="checked"' : '');?> />
    </td>
    <td class="border_bottom" colspan="2">
      <label for="chk_timeline"><strong><?=i18n('Timeline');?></strong></label>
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
  </tr>

  <tr style="height: 30px;">
    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/places/folder-remote.png" alt="code" /></td>
    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
      <input type="checkbox" name="browse" value="1" id="chk_browse" <?=(($views['browse']) ? 'checked="checked"' : '');?> />
    </td>
    <td class="border_bottom" colspan="2">
      <label for="chk_browse"><strong><?=i18n('Code');?></strong></label>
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
  </tr>

  <tr style="height: 30px;">
    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/apps/preferences-desktop-locale.png" alt="i18n" /></td>
    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
      <input type="checkbox" name="i18n" value="1" id="chk_i18n" <?=(($views['i18n']) ? 'checked="checked"' : '');?> />
    </td>
    <td class="border_bottom" colspan="2">
      <label for="chk_i18n"><strong><?=i18n('Internationalization');?></strong></label>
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
  </tr>

  <tr style="height: 30px;">
    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/stock/generic/stock_news.png" alt="news" /></td>
    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
      <input type="checkbox" name="news" value="1" id="chk_news" <?=(($views['news']) ? 'checked="checked"' : '');?> />
    </td>
    <td class="border_bottom" colspan="2">
      <label for="chk_news"><strong><?=i18n('News');?></strong></label>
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
  </tr>

  <tr style="height: 30px;">
    <td class="border_bottom" style="width: 20px;"><img src="public/images/icons/apps/im-jabber.png" alt="chatrooms" /></td>
    <td class="border_bottom center" style="width: 15px;vertical-align: top;">
      <input type="checkbox" name="jabber" value="1" id="chk_jabber" <?=(($views['jabber']) ? 'checked="checked"' : '');?> />
    </td>
    <td class="border_bottom" colspan="2">
      <label for="chk_jabber"><strong><?=i18n('Chatrooms');?></strong></label>
    </td>
  </tr>

  </tr>
</table>

<p><input type="submit" class="submit" value="<?=i18n('Update');?>" /></p>

</form>

</td>
</tr>
</table>