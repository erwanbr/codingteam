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
            <th colspan="4"><?=i18n('Screenshots');?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="reportbox">

              <table style="width: 100%;">
                <tbody>
                <? $i = 0; ?>
                <? foreach ($screenshots as $v): ?>
                  <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
                  <tr>
                    <td class="border_bottom_dotted <?=$cl;?> center" style="width: 60px;"><a href="<?=$v['image'];?>"><img src="<?=$v['image'];?>" alt="screenshot" style="width: 50px;" /></a></td>
                    <td class="border_bottom_dotted <?=$cl;?>" style="width: 60%;"><strong><?=$v['name'];?></strong></td>
                    <td class="border_bottom_dotted <?=$cl;?> center" style="width: 20%;background-color: #<?=$v['color'];?>;"><?=$v['version'];?></td>
                    <td class="border_bottom_dotted <?=$cl;?>">
                      <div style="display:block;width:50px;margin-left:auto;margin-right:auto;">
                        <form action="<?=getURLbyTags($this->page);?>" method="post">
                          <p style="padding:0;margin:0;">
                            <input type="hidden" name="id" value="<?=$v['id'];?>" />
                            <input type="hidden" name="delete-screenshot" value="valid" />
                            <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;"
                              onclick="javascript: return confirm('<?=i18n('Do you really want to delete this screenshot?');?>');" />
                          </p>
                        </form>
                      </div>
                    </td>
                  </tr>
                  <? $i ++; ?>
                <? endforeach; ?>
                </tbody>
              </table>

              <p>&nbsp;</p>

              <h2><?=i18n('Add a screenshot');?></h2>

              <? if (!$has_versions): ?>
                <p><?=i18n(' This project has no version. You could not add a screenshot! ');?></p>
              <? else: ?>
                <? if (is_string($form_error)): ?>
                  <div class="box error"><?=$form_error;?></div>
                <? endif; ?>
              
                <? if (is_string($form_info)): ?>
                  <div class="box info"><?=$form_info;?></div>
                <? endif; ?>

                <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">
                  <table style="width: 100%;">
                    <tr>
                      <td>
                        <strong><?=i18n('Name: ');?><span style="color: red;">&nbsp;*</span></strong><br />&nbsp;
                        <input type="text" name="name" style="margin-bottom: 5px;width: 200px;" /><br />

                        <strong><?=i18n('Version: ');?><span style="color: red;">&nbsp;*</span></strong><br />&nbsp;
                        <select name="version" style="margin-bottom: 8px;width: 205px;margin-right: 40px;">
                          <? foreach ($versions as $key => $value): ?>
                            <option value="<?=$key;?>"><?=$value;?></option>
                          <? endforeach; ?>
                        </select>
                      </td>
                      <td>
                        <strong><?=i18n('File');?><span style="color: red;">&nbsp;*</span></strong>
                        <span style="display: block;padding: 5px;margin-left: 10px;" class="border_left_dotted">
                          <label><input type="radio" name="file" value="upload" checked="checked" /><strong>&nbsp;<?=('By upload:');?></strong></label><br />
                          <input name="file_upload" type="file" style="margin-bottom: 5px;width: 200px;" /><br />
 
                          <label><input type="radio" name="file" value="url" /><strong>&nbsp;<?=('By URL:');?></strong></label><br />
                          <input name="file_url" type="text" style="margin-bottom: 5px;width: 200px;" />
                        </span>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <input style="width: 200px;margin-top: 10px;" class="submit" type="submit" value="<?=i18n('Add this picture');?>" />
                      </td>
                    </tr>
                  </table>
                </form>
              <? endif; ?>
            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>