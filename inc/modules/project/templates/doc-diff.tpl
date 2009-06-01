    <h1><?=i18n('Documentation');?></h1>
    <h2><?=i18n('Differences for %(name)s', array('name' => $pagename));?></h2>
    <?=$infos;?>

    <div class="code"><?=$output;?></div>

    <p style="margin-top: 20px;display: block;margin-left: auto;margin-right: auto;width: 95%;">
      <textarea name="first" style="width: 45%;" rows="20" cols="30" readonly="readonly"><?=$fsrc;?></textarea>
      &nbsp;&nbsp;&nbsp;
      <textarea name="second" style="width: 45%;" rows="20" cols="30" readonly="readonly"><?=$ssrc;?></textarea>
    </p>