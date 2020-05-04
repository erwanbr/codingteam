<h1><?=i18n('Documentation');?></h1>
<h2><?=i18n('Differences for %(name)s', array('name' => $pagename));?></h2>
<div class="information_box"><?=$infos;?></div>

<div class="code"><?=$output;?></div>

<textarea name="first" class="wikitxt" rows="20" cols="30" readonly="readonly"><?=$fsrc;?></textarea>
<textarea name="second" class="wikitxt" style="float: right;" rows="20" cols="30" readonly="readonly"><?=$ssrc;?></textarea>
