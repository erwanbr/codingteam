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
            <th colspan="4"><?=i18n('Chatrooms');?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="reportbox">

              <table style="width: 100%;">
                <tbody>
                <? $i = 0; ?>
                <? foreach ($rooms as $v): ?>
                  <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
                  <tr>
                    <td class="border_bottom_dotted <?=$cl;?>"><strong><?=$v['jid'];?></strong></td>
                    <td class="border_bottom_dotted <?=$cl;?> center" style="width: 50px;">
                      <div style="display:block;width:50px;margin-left:auto;margin-right:auto;">
                        <form action="<?=getURLbyTags($this->page);?>" method="post">
                          <p style="padding:0;margin:0;">
                            <input type="hidden" name="jid" value="<?=$v['jid'];?>" />
                            <input type="hidden" name="delete-chatroom" value="valid" />
                            <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;"
                              onclick="javascript: return confirm('<?=i18n('Do you really want to delete this chatroom?');?>');" />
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

              <h2><?=i18n('Add a room');?></h2>

              <form action="<?=getURLbyTags($this->page);?>" method="post" enctype="multipart/form-data">
                <p>
                  <strong><?=i18n('Jabber ID: ');?></strong>&nbsp;
                  <input type="text" name="jid" style="width: 200px;" />@<?=$mucserver;?><br /><br />
                  <input class="submit" type="submit" value="<?=i18n('Add this room');?>" />
                </p>
              </form>
            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>