<?php
global $basedir;
$page = getStaticPage($basedir, $this->ct_db, 'about');

if ($page)
    echo '<h3>'.$page['title'].'</h3><br />'.$page['text'];
else
    echo _('No document.');
?>