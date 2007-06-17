<?php
# ***** BEGIN LICENSE BLOCK *****
#
# This file is part of CodingTeam.
# CodingTeam is the legal property of Erwan Briand <xbright2005@gmail.com>
# Copyright (c) 2007 Erwan Briand
#
# This program is free software; you can redistribute it and/or modify
# it under the terms of the GNU General Public License version 2 as
# published by the Free Software Foundation
#
# This program is distributed in the hope that it will be useful,
# but WITHOUT ANY WARRANTY; without even the implied warranty of
# MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
# GNU General Public License for more details.
#
# You should have received a copy of the GNU General Public License
# along with this program; if not, write to the Free Software
# Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307  USA
#
# ***** END LICENSE BLOCK *****
session_start();
require(dirname(__FILE__).'/include/config.inc.php');
 
if(isset($_POST['source']))
{
  if(empty($_POST['source']))
    exit("Error (4).");


  if(isset($_POST['captcha3']))
  {
    $cap = $_POST['captcha1'];
    if ($cap == 0)
      $result = "4";
    elseif ($cap == 1)
      $result = "8";
    elseif ($cap == 2)
      $result = "6";
    elseif ($cap == 3)
      $result = "7";

    if(!isset($_POST['captcha2']))
      exit("Error (0).");
    else
    {
      if($_POST['captcha2'] != $result)
        exit("Error (1).");
    }

    function Handler_message_normal($message)
    {
      global $JABBER;
      global $jid;
      global $ct_lang;
      global $racine;

      $body = $JABBER->GetInfoFromMessageBody($message);

      $date = date('d/m/Y H:i:s');
      $texte = harmonise_magic_quotes_gpc(addslashes(utf8_decode($_POST['source'])));

      mysql_query("INSERT INTO ct2_jabber_fortunes (date,texte,jid) VALUES ('$date','$texte','$jid') ");
      $od = mysql_insert_id();

      if(file_exists("rss/cache/cache-rss-rss-fortunes.xml"))
        unlink("rss/cache/cache-rss-rss-fortunes.xml");

      $JABBER->SendMessage($jid, NULL, NULL, array("body" => CODINGTEAM_DIVERS_27." ".$racine."/affiche-".$od."-jabber_".$ct_lang.".html "));

      Header("Location: ".$racine."/affiche-".$od."-jabber_".$ct_lang.".html");
      exit();
    }

    include("include/class.jabber.php");
    $jid = $_POST['captcha3'];

    $JABBER = new Jabber();

    $JABBER->server         = $JABsrv;
    $JABBER->port           = 5222;
    $JABBER->username       = $JABid;
    $JABBER->password       = $JABpas;
    $JABBER->resource       = $JABbot; 

    $JABBER->Connect();
    $JABBER->SendAuth(); 
    $JABBER->SendPresence();

    $JABBER->SendMessage($jid, NULL, NULL, array("body" => CODINGTEAM_DIVERS_25));

    $JABBER->CruiseControl(30);

    $JABBER->SendMessage($jid, NULL, NULL, array("body" => CODINGTEAM_DIVERS_26));
    sleep(1);
    $JABBER->Disconnect();
    exit("Error (2).");

  }
  else
    exit("Error (3).");
} 

////////////////////////////// PAGE

 
 $cadreonecat = 'communaute';
 $ct_title = CODINGTEAM_GAUCHE_32.' - CodingTeam.net';
 require(dirname(__FILE__).'/prepend.core.php'); ?>


<?php
if(isset($_GET['action']))
{
?>

   <h2><?php echo CODINGTEAM_DIVERS_18; ?></h2>

<div id="BLOGnavcontainer">
<ul id="BLOGnavlist">
<li id="BLOGactive"><a href="<?php echo $racine; ?>/jabber_<?php echo $ct_lang; ?>.php" ><?php echo CODINGTEAM_GAUCHE_32; ?></a></li>
<li><a href="<?php echo $racine; ?>/fortunes-jabber_<?php echo $ct_lang; ?>.html" ><?php echo CODINGTEAM_DIVERS_8; ?></a></li>
<?php
  if ($_GET['action'] == 'codingteam' OR $_GET['action'] == 'ubuntu-re') { ?>
<li><a href="<?php echo $racine; ?>/log-codingteam-jabber_<?php echo $ct_lang; ?>.html" <?php if($_GET['action'] == 'codingteam') echo "id=\"BLOGcurrent\""; ?>>codingteam.net</a></li>
<li><a href="<?php echo $racine; ?>/log-ubuntu-re-jabber_<?php echo $ct_lang; ?>.html" <?php if($_GET['action'] == 'ubuntu-re') echo "id=\"BLOGcurrent\""; ?>>jabber.ubuntu-re.org</a></li>
<?php
  }
  else
  {
    $sa = explode('@', $_GET['action']); ?>
<li><a href="<?php echo $racine; ?>/log-codingteam-jabber_<?php echo $ct_lang; ?>.html" <?php if($sa[1] == 'codingteam') echo "id=\"BLOGcurrent\""; ?>>codingteam.net</a></li>
<li><a href="<?php echo $racine; ?>/log-ubuntu-re-jabber_<?php echo $ct_lang; ?>.html" <?php if($sa[1] == 'ubuntu-re') echo "id=\"BLOGcurrent\""; ?>>jabber.ubuntu-re.org</a></li>
<?php
  } ?>
</ul>
</div>

<?php
  if ($_GET['action'] == 'codingteam' OR $_GET['action'] == 'ubuntu-re')
  {
    if ($_GET['action'] == 'codingteam')
      $leserveur = 'codingteam.net';
    elseif ($_GET['action'] == 'ubuntu-re')
      $leserveur = 'jabber.ubuntu-re.org';
    echo '<p>&nbsp;</p>
   <h3>'.$leserveur.'</h3>
<p style="margin-top:-15px;margin-bottom:10px;color:#980101;"><i>conference.'.$leserveur.'</i></p>';

    echo '<div id="LISTEnavcontainer">
	<ul>';

    $dossier = opendir("muclogs");
    while ($fichier = readdir ($dossier))
    {
      if ($fichier != "." && $fichier != ".." && $fichier != "images")
      {
        if(strpos($fichier, '@conference.'.$leserveur) != FALSE)
        {
          $salon = explode('@conference.'.$leserveur, $fichier);
          if ($_GET['action'] == 'codingteam')
            $leserveur2 = explode('.net', $leserveur);
          elseif ($_GET['action'] == 'ubuntu-re')
	    $leserveur2 = explode('.org', $leserveur);
          echo '<li><a href="'.$racine.'/log-'.$salon[0].'@'.$_GET['action'].'-jabber_'.$ct_lang.'.html">'.$salon[0].'</a></li>';
        }
      }
    }

    echo '	</ul>
</div>';

  }
  else
  {
    $sa = explode('@', $_GET['action']);
    if ($sa[1] == 'codingteam')
      $sb = 'conference.codingteam.net';
    elseif ($sa[1] == 'ubuntu-re')
      $sb = 'conference.jabber.ubuntu-re.org';
    $sal = $sa[0].'@'.$sb;

    echo '<p>&nbsp;</p>
   <h3>'.$sal.'</h3>';

    echo '<div id="LISTEnavcontainer">
	<ul>';

    $dossier = opendir ("muclogs/".$sal);
    while ($fichier = readdir ($dossier))
    {
      if ($fichier != "." && $fichier != ".." && $fichier != ".svn")
      {
        $salon = explode('.html', $fichier);
        echo '<li><a href="'.$racine.'/muclogs/'.$sal.'/'.$fichier.'">'.$salon[0].'</a></li>';
      }
    }

    echo '	</ul>
</div>';

  }

}
elseif ($_GET['fortunes'] == 'ok')
{
?>

   <h2><?php echo CODINGTEAM_DIVERS_8; ?></h2>

<div id="BLOGnavcontainer">
<ul id="BLOGnavlist">
<li id="BLOGactive"><a href="<?php echo $racine; ?>/jabber_<?php echo $ct_lang; ?>.php" ><?php echo CODINGTEAM_GAUCHE_32; ?></a></li>
<li><a href="<?php echo $racine; ?>/fortunes-jabber_<?php echo $ct_lang; ?>.html" id="BLOGcurrent"><?php echo CODINGTEAM_DIVERS_8; ?></a></li>
<li><a href="<?php echo $racine; ?>/log-codingteam-jabber_<?php echo $ct_lang; ?>.html" >codingteam.net</a></li>
<li><a href="<?php echo $racine; ?>/log-ubuntu-re-jabber_<?php echo $ct_lang; ?>.html" >jabber.ubuntu-re.org</a></li>
</ul>
</div>

<p>&nbsp;</p>

<?php echo '<a href="'.$racine.'/rss/rss-fortunes.xml"><img src="'.$racine.'/images/rss.png" alt="rss syndication" style="border:0px;" /></a>'; ?>

<p><?php echo CODINGTEAM_DIVERS_19; ?><br />
<a href="#nogo" onclick="showparoles(0);"><b><?php echo CODINGTEAM_DIVERS_20; ?></b></a></p>

	<div class="shiftcontainer" style="margin-top:20px;">
		<div class="shadowcontainer">
			<div class="cachediv" id="paroles0">
				<div class="innerdiv">
				<p style="margin-left:15px;"><?php echo CODINGTEAM_DIVERS_21; ?></p>
						
<?php
  echo "<form action=\"jabber_".$ct_lang.".php\" method=\"post\"><p style=\"margin-left:25px;\">";
  echo "<textarea name=\"source\" rows=\"5\" cols=\"90\"></textarea><br />";
?>
<?php echo CODINGTEAM_DIVERS_24; ?><br />
<input type="text" name="captcha3" /></p>
<p style="margin:20px;border-left:1px #8e8e8e dotted;padding:10px;background:#f4f4f4;">
<b><?php echo CODINGTEAM_DIVERS_22; ?></b><br />
<i><?php echo CODINGTEAM_DIVERS_23; ?></i><br /><br />
<?php 
  $nbsites=3;
  $nomsite[0]="2+2";
  $nomsite[1]="7+1";
  $nomsite[2]="4+2";
  $nomsite[3]="4+3";

  srand((double)microtime()*1000000);
  $sitefinal=rand(0,$nbsites);
  $captcha = $nomsite[$sitefinal];
?>
<b><?php echo $captcha; ?></b> ?
<input type="hidden" name="captcha1" value="<?php echo $sitefinal; ?>" />
<input type="text" name="captcha2" />
</p>
<?php
  echo "<p style=\"margin-left:25px;\">";
  echo "<input type=\"submit\" value=\"".CODINGTEAM_PROJETLIBRE_26."\" style=\"border-left : 4px solid #b6b6b6; border-right : 4px solid #b6b6b6; border-top : 1px solid #b6b6b6; border-bottom : 1px solid #b6b6b6; background-color : #ffffff; font-size : 10px;font-family : Verdana, Arial, Helvetica, sans-serif; color : #000; height : 20px;\" />";
  echo "</p></form>";
?>
				</div>
			</div>
		</div>
	</div> 

<?php
  $nb_total = mysql_num_rows(mysql_query("SELECT * FROM ct2_jabber_fortunes"));
  $nbmbr = 5;
  if(!isset($_GET['page']))
  {
    $debut=0;
    $page=0;
  }
  else
  {
    $page=$_GET['page'];
    $debut=$page*$nbmbr;
  }
  $stock = mysql_query("SELECT * FROM ct2_jabber_fortunes ORDER BY id DESC LIMIT $debut,$nbmbr");
  while ($row = mysql_fetch_array($stock))
  {
    echo '<div class="LISTEnavcontainer">
	<ul>';
    echo '<li><a href="'.$racine.'/affiche-'.$row['id'].'-jabber_'.$ct_lang.'.html"><b>'.$row['id'].'</b></a></li>';
    echo '	</ul>
</div>';

    echo '<p style="padding:10px;margin:20px;border:1px #6DABE2 dashed;">'.bb_parse($row['texte']).'</p>';
  }

  echo '<p>&nbsp;</p>';

  if ($page>0) 
  {
    $precedent=$page-1;
    echo "<a href=\"".$racine."/fortunes-$precedent-jabber_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_41."</a>&nbsp;";
  }
  $i=0;
  $j=1;
  if($nb_total>$nbmbr) 
  {
    while($i<($nb_total/$nbmbr))
    {
      if($i!=$page)
        echo"&nbsp;<a href=\"".$racine."/fortunes-$i-jabber_".$ct_lang.".html\">$j</a>&nbsp;";
      else
        echo"&nbsp;<b>$j</b>&nbsp;";
      $i++;
      $j++;
    }
  }
  if($debut+$nbmbr<$nb_total) 
  {
    $suivant=$page+1;
    echo "&nbsp;<a href=\"".$racine."/fortunes-$suivant-jabber_".$ct_lang.".html\">".CODINGTEAM_PROJETLIBRE_42."</a>";
  }
}
elseif (isset($_GET['show']))
{
  $pd = $_GET['show'];
  $stock = mysql_query("SELECT * FROM ct2_jabber_fortunes WHERE id = '$pd' LIMIT 1 ");
  while ($row = mysql_fetch_array($stock))
  {
?>

   <h2><?php echo CODINGTEAM_DIVERS_8; ?> - n°<?php echo $row['id']; ?></h2>

<div id="BLOGnavcontainer">
<ul id="BLOGnavlist">
<li id="BLOGactive"><a href="<?php echo $racine; ?>/jabber_<?php echo $ct_lang; ?>.php" ><?php echo CODINGTEAM_GAUCHE_32; ?></a></li>
<li><a href="<?php echo $racine; ?>/fortunes-jabber_<?php echo $ct_lang; ?>.html" id="BLOGcurrent"><?php echo CODINGTEAM_DIVERS_8; ?></a></li>
<li><a href="<?php echo $racine; ?>/log-codingteam-jabber_<?php echo $ct_lang; ?>.html" >codingteam.net</a></li>
<li><a href="<?php echo $racine; ?>/log-ubuntu-re-jabber_<?php echo $ct_lang; ?>.html" >jabber.ubuntu-re.org</a></li>
</ul>
</div>

<p style="margin-top:20px;"><i><?php echo $row['date']; ?></i></p>

<p style="padding:10px;margin:20px;border:1px #6DABE2 dashed;"><?php echo bb_parse($row['texte']); ?></p>

<?php
  }
?>

<?php
}
else
{
?>

   <h2><?php echo CODINGTEAM_GAUCHE_32; ?></h2>

<div id="BLOGnavcontainer">
<ul id="BLOGnavlist">
<li id="BLOGactive"><a href="<?php echo $racine; ?>/jabber_<?php echo $ct_lang; ?>.php" id="BLOGcurrent"><?php echo CODINGTEAM_GAUCHE_32; ?></a></li>
<li><a href="<?php echo $racine; ?>/fortunes-jabber_<?php echo $ct_lang; ?>.html" ><?php echo CODINGTEAM_DIVERS_8; ?></a></li>
<li><a href="<?php echo $racine; ?>/log-codingteam-jabber_<?php echo $ct_lang; ?>.html" >codingteam.net</a></li>
<li><a href="<?php echo $racine; ?>/log-ubuntu-re-jabber_<?php echo $ct_lang; ?>.html" >jabber.ubuntu-re.org</a></li>
</ul>
</div>

<p>&nbsp;</p>
<p>
<?php echo CODINGTEAM_DIVERS_9; ?>
</p>

<div style="float:right;margin:10px;width:200px;padding:10px;border:1px #8e8e8e dashed;background:#f0f0f0;">
<?php echo CODINGTEAM_DIVERS_81; ?><br /><?php
$contenu = file_get_contents("muclogs/stat.txt"); 
$contenu_array = explode("\n",$contenu);
echo '<br />'.CODINGTEAM_DIVERS_82.'<b>'.$contenu_array[0].'</b><br />'.CODINGTEAM_DIVERS_83.'<b>'.$contenu_array[1].'</b>';
?>
</div>

<div style="margin:10px;width:400px;padding:10px;border:1px #8e8e8e dashed;background:#f0f0f0;">
<?php echo CODINGTEAM_DIVERS_10; ?><b>codingteam.net</b>
</div>

<div style="margin:10px;width:400px;padding:10px;border:1px #8e8e8e dashed;background:#f0f0f0;">
<b>codingteam@conference.codingteam.net</b><br />
<?php echo CODINGTEAM_DIVERS_10; ?><i>conference.codingteam.net</i><br />
<?php echo CODINGTEAM_DIVERS_11; ?><i>codingteam</i>
<div style="margin:5px;"><a href="<?php echo $racine; ?>/log-codingteam@codingteam-jabber_<?php echo $ct_lang; ?>.html"><?php echo CODINGTEAM_DIVERS_12; ?></a></div>
</div>

<p>&nbsp;</p>
   <h2><?php echo CODINGTEAM_DIVERS_13; ?></h2>

<p><b>users.jabberfr.org</b><br />
<?php echo CODINGTEAM_DIVERS_14; ?></p>

<p><b>chat.jabberfr.org</b><br />
<?php echo CODINGTEAM_DIVERS_15; ?></p>

<p>&nbsp;</p>
   <h2><?php echo CODINGTEAM_DIVERS_16; ?></h2>

<p><a href="<?php echo $racine; ?>/forum_<?php echo $ct_lang; ?>.php"><?php echo CODINGTEAM_DIVERS_17; ?></a></p>

<p>»&nbsp;<a href="http://www.jabberfr.org"><b>Jabberfr</b></a><br />
&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;<a href="http://wiki.jabberfr.org/Accueil"><b>Wiki</b></a><br />
&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;<a href="http://forum.jabberfr.org/"><b><?php echo CODINGTEAM_GAUCHE_28; ?></b></a><br /></p>

<?php
}
?>

<a href="http://www.jabberpowered.org/">
<img src="<?php echo $racine; ?>/images/jabpowered.png" style="float:right;border:0px;margin:5px;" alt="empowered jabber server at codingteam.net"/>
</a>

<?php require(dirname(__FILE__).'/append.core.php'); ?>
