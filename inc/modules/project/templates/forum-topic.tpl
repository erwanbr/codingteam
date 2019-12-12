<h1><?=i18n('Forum');?></h1>

<div style="float: left;">
  <?php if ($is_logged): ?>
    <form action="<?=getURLbyTags($this->page);?>" method="post">
      <p>
        <input type="hidden" name="postid" value="<?=$_post_id;?>" />

        <input type="submit" name="delete" value="<?=i18n('Delete this topic');?>" onclick="javascript: return confirm('<?=i18n('Do you really want to delete this topic?');?>');" />
        <input type="submit" name="toggleclose" value="<?=i18n('Open/Close this topic');?>" />
      </p>
    </form>
  <?php endif; ?>
</div>

<ul class="actiontools" style="width: 250px;float: right;">
  <li><a href="project/<?=$_dbname;?>/forum/add/<?=$_post_cat;?>" style="background-image: url('public/images/icons/add.png');"><?=i18n('Post a new topic');?></a></li>
  <li><a href="project/<?=$_dbname;?>/forum/answer/<?=$_post_id;?>" style="background-image: url('public/images/icons/project-forum-answer.png');"><?=i18n('Post a reply');?></a></li>
</ul>

<p class="spacer" style="clear: both;">&nbsp;</p>

<h2>
  <a href="project/<?=$_dbname;?>/forum/category/<?=$_post_cat;?>"><?=$_post_cat_h;?></a> »
  <a href="project/<?=$_dbname;?>/forum/show/<?=$_post_id;?>" style="<?php if (!$_post_isopen): ?>text-decoration: line-through<?php endif; ?>"><?=$_post_title;?></a>
</h2>

<?php if ($show_topic): ?>
  <table style="width: 100%;" class="border_bottom border_left">
    <tr>
      <td style="width: 20%;vertical-align: top;" class="background_minor border_right">
        <?=$stopic_user;?>
        <br /><br />
        <em><?=$stopic_date;?></em>

        <?php if ($can_edit): ?>
          <br />
          <ul style="margin-top: 10px;">
            <li><a href="project/<?=$_dbname;?>/forum/add/<?=$_post_id;?>"><?=i18n('Edit');?></a></li>
          </ul>
        <?php endif; ?>
      </td>
      <td style="padding: 5px;vertical-align: top;">
        <div style="display: table;table-layout: fixed;width: 100%;">
          <div style="display: table-row;">
            <div style="display: table-cell;"><?=$stopic_text;?></div>
          </div>
        </div>
      </td>
    </tr>
  </table>
<?php endif; ?>

<?php foreach ($answers as $answer): ?>
  <table style="margin-top: 20px;width: 100%;" class="border_bottom border_left">
    <tr>
      <td style="width: 20%;vertical-align: top;" class="background_minor border_right" id="answer<?=$answer['id'];?>">
        <span class="forum-anchor">
          <a href="<?=getURLbyTags($this->page);?>#answer<?=$answer['id'];?>">¶</a>
        </span>
        <?=$answer['user'];?>
        <br /><br />
        <em><?=$answer['date'];?></em>

        <?php if ($answer['can_edit']): ?>
          <br />
          <ul style="margin-top: 10px;">
            <li><a href="project/<?=$_dbname;?>/forum/answer/<?=$_post_id;?>/<?=$answer['id'];?>"><?=i18n('Edit');?></a></li>
          </ul>
        <?php endif; ?>

        <?php if ($is_logged): ?>
          <form action="<?=getURLbyTags($this->page);?>" method="post">
            <p>
              <input type="hidden" name="parentpostid" value="<?=$_post_id;?>" />
              <input type="hidden" name="postid" value="<?=$answer['id'];?>" />

              <input type="submit" name="deleteanswer" value="<?=i18n('Delete');?>" onclick="javascript: return confirm('<?=i18n('Do you really want to delete this answer?');?>');" />
            </p>
          </form>
        <?php endif; ?>
      </td>
      <td style="padding: 5px;vertical-align: top;">
        <div style="display: table;table-layout: fixed;width: 100%;">
          <div style="display: table-row;">
            <div style="display: table-cell;"><?=$answer['text'];?></div>
          </div>
        </div>
      </td>
    </tr>            
  </table>
<?php endforeach; ?>

<table style="width: 100%;margin-top: 20px;">
  <tfoot>
    <tr>
      <td style="width: 80%;">
        <?=$pagination['links'];?>
      </td>
      <td style="text-align: right;">
        <?=$pagination['infos'];?>
      </td>
    </tr>
  </tfoot>
  <tbody>
  </tbody>
</table>