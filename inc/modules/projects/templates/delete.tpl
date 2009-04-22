    <? if(is_string($form_info)): ?>
      <div class="box info"><?=$form_info;?></div>
    <? else: ?>
      <h1><?=i18n('Delete %(project)s!', array('project' => $name));?></h1>
      <p><?=i18n('Do you <strong>REALLY</strong> want to delete this project (and all related datas) ?');?><br />
      <?=i18n('If you know what you are doing, you can delete this project. This action is not cancelable.');?></p>
      <form action="<?=getURLbyTags($this->page);?>" method="post">
        <p>
          <input type="hidden" name="delete-project" value="valid" />
          <input type="submit" value="<?=i18n('Delete');?>" class="submit"
            onclick="javascript: return confirm('<?=i18n('Do you really want to delete this project?\n'.
            'Deleting a project will delete all relative datas like uploaded files, hosted code, wiki pages...\n'.
            'This action is not cancelable, so if you choose to delete this project, you will can not recover it in the future, '.
            'your friends will leave you alone and you gonna be kicked out from your work.');?>');"/>
        </p>
      </form>
    <? endif; ?>