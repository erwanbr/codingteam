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
            <th colspan="4"><?=( ($_view == 'default') ? i18n('News') : i18n('Edit %(name)s', array('name' => $name)) );?></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="reportbox">

              <? if ($_view == 'default'): ?>
                <table style="width: 100%;">
                  <thead>
                    <tr>
                      <th class="current-th"><?=i18n('Title');?></th>
                      <th><?=i18n('Author');?></th>
                      <th><?=i18n('Date');?></th>
                      <th>&nbsp;</th>
                    </tr>
                  </thead>
                  <tbody>
                  <? $i = 0; ?>
                  <? foreach ($news as $v): ?>
                    <? (($i & 1) ? $cl = 'background_table_second' : $cl = 'background_table_first'); ?>
                    <tr>
                      <td class="border_bottom_dotted <?=$cl;?>" style="width: 60%;"><a href="<?=$v['link'];?>"><strong><?=$v['title'];?></strong></a></td>
                      <td class="border_bottom_dotted <?=$cl;?> center" style="width: 20%;"><a href="users/show/<?=$v['author'];?>"><?=$v['author'];?></a></td>
                      <td class="border_bottom_dotted <?=$cl;?> center" style="width: 20%;"><?=$v['date'];?></td>
                      <td class="border_bottom_dotted <?=$cl;?>">
                        <div style="display:block;width:50px;margin-left:auto;margin-right:auto;">
                          <form action="<?=getURLbyTags($this->page);?>/" method="get">
                            <p style="padding:0;margin:0;float:left;padding-right:5px;">
                              <input type="hidden" name="edit" value="<?=$v['id'];?>" />
                              <input type="image" src="public/images/icons/actions/gtk-edit.png" style="margin:0;" />
                            </p>
                          </form>
                          <form action="<?=getURLbyTags($this->page);?>" method="post">
                            <p style="padding:0;margin:0;">
                              <input type="hidden" name="id" value="<?=$v['id'];?>" />
                              <input type="hidden" name="delete-post" value="valid" />
                              <input type="image" src="public/images/icons/actions/edit-delete.png" style="margin:0;"
                                onclick="javascript: return confirm('<?=i18n('Do you really want to delete this post?');?>');" />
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

                <h2><?=i18n('Add a new post');?></h2>
              <? endif; ?>

                <form action="" method="post" id="form">
                  <p>
                    <strong><?=i18n('Post title:');?></strong><br />
                    <input type="text" style="width:200px;" maxlength="255" name="title" value="<?=$title;?>" />
                    <br /><br />
                    <strong><?=i18n('Content:');?></strong><br />
                    <?=$textview;?>
                    <br /><br />

                    <input class="submit" style="width: 100px;font-weight: bold;" type="submit" value="<?=i18n('Set up');?>" />
                  </p>
                </form>
            </td>
          </tr>
        </tbody>
      </table>
    </td>
  </tr>
</table>