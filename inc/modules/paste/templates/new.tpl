<div class="tk ps fm">
  <nav class="tk-crumbs">
    <a href="paste"><?=i18n('Snippets');?></a><span class="tk-crumbs-sep">/</span><span><?=(($pid != '') ? i18n('New revision') : i18n('New snippet'));?></span>
  </nav>

  <header class="tk-head">
    <div class="tk-head-title">
      <h1><?=(($pid != '') ? i18n('New revision') : i18n('New snippet'));?></h1>
      <p><?=(($pid != '') ? i18n('Change the code below: the new snippet keeps a link to the previous one, to compare them.')
                            : i18n('Paste your code, pick its language and share the link.'));?></p>
    </div>
  </header>

  <?php if (is_string($form_error)): ?>
    <div class="adm-notice adm-notice-error"><i class="fas fa-exclamation-circle"></i><span><?=$form_error;?></span></div>
  <?php endif; ?>

  <form action="<?=getURLbyTags($this->page);?>" method="post" class="tk-card ps-form">
    <input type="hidden" name="pid" value="<?=$pid;?>" />

    <div class="ps-form-top">
      <label class="fm-field">
        <span class="fm-label"><?=i18n('Title');?></span>
        <input type="text" maxlength="255" name="title" value="<?=$snippet_title;?>" placeholder="<?=i18n('What is this code about?');?>" required="required" />
      </label>
      <label class="fm-field">
        <span class="fm-label"><?=i18n('Language');?></span>
        <select name="language" data-ps-language="1">
        <?php foreach($snippet_language as $lang): ?>
          <option value="<?=$lang['key'];?>"<?=(($lang['sel']) ? ' selected="selected"' : '');?>><?=$lang['val'];?></option>
        <?php endforeach; ?>
        </select>
      </label>
    </div>

    <div class="fm-field ps-editor">
      <span class="fm-label"><?=i18n('Code');?> <em data-ps-count="1" data-label="<?=htmlspecialchars(i18n('%(n)d lines', array('n' => 0)));?>"></em></span>
      <textarea name="code" rows="18" spellcheck="false" required="required" placeholder="<?=i18n('Paste your code here…');?>"><?=$snippet_code;?></textarea>
    </div>

    <div class="ps-form-bottom">
      <div class="fm-field">
        <span class="fm-label"><?=i18n('Keep it for');?></span>
        <?php if ($ask_time): ?>
          <span class="pm-seg">
            <label><input type="radio" name="time" value="0"<?=((empty($form_time) || $form_time == 'd') ? ' checked="checked"' : '');?> /><span><i class="far fa-clock"></i> <?=i18n('A day');?></span></label>
            <label><input type="radio" name="time" value="1"<?=(($form_time == 'm') ? ' checked="checked"' : '');?> /><span><i class="far fa-calendar-alt"></i> <?=i18n('A month');?></span></label>
            <label><input type="radio" name="time" value="2"<?=(($form_time == 'f') ? ' checked="checked"' : '');?> /><span><i class="fas fa-infinity"></i> <?=i18n('Forever');?></span></label>
          </span>
        <?php else: ?>
          <span class="ps-side-hint"><i class="fas fa-infinity"></i> <?=i18n('Not available when editing.');?></span>
          <input type="hidden" name="time" value="2" />
        <?php endif; ?>
      </div>

      <?php if ($is_logged): ?>
        <input type="hidden" name="nickname" value="" />
      <?php else: ?>
        <label class="fm-field">
          <span class="fm-label"><?=i18n('Nickname:');?></span>
          <input type="text" maxlength="255" name="nickname" value="<?=(!empty($form_nickname) ? $form_nickname : '');?>" pattern="[0-9A-Za-z_\-]+" />
        </label>
        <div class="fm-field ps-captcha">
          <span class="fm-label"><?=i18n('In order to check you are not a robot, please answer to that simple question:');?></span>
          <div class="fm-captcha">
            <span><?=$captcha[0];?></span>
            <input type="text" maxlength="255" name="<?=$_SESSION['captcha'];?>" value="" />
            <input type="text" name="captcha_" value="<?=$captcha[1];?>" class="captcha" />
          </div>
        </div>
      <?php endif; ?>
    </div>

    <div class="fm-actions">
      <a href="paste" class="tk-btn"><?=i18n('Cancel');?></a>
      <button type="submit" class="tk-btn tk-btn-primary"><i class="fas fa-paper-plane"></i><?=i18n('Paste!');?></button>
    </div>
  </form>
</div>

<script type="text/javascript">
//<![CDATA[
(function () {
  var area = document.querySelector('div.ps-editor textarea');
  var count = document.querySelector('[data-ps-count]');
  var update = function () {
    var n = area.value === '' ? 0 : area.value.split('\n').length;
    count.textContent = n ? count.dataset.label.replace('0', n) : '';
  };
  // A tabulation in the code instead of leaving the field
  area.addEventListener('keydown', function (e) {
    if (e.key === 'Tab' && !e.shiftKey && !e.ctrlKey && !e.altKey) {
      e.preventDefault();
      area.setRangeText('    ', area.selectionStart, area.selectionEnd, 'end');
      update();
    }
  });
  area.addEventListener('input', update);
  update();
})();
//]]>
</script>
