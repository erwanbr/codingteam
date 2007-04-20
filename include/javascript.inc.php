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
?>
<script type="text/javascript">
function GereControle(Controleur, Controle, Masquer) {
var objControleur = document.getElementById(Controleur);
var objControle = document.getElementById(Controle);
	if (Masquer=='1')
		objControle.style.visibility=(objControleur.checked==true)?'visible':'hidden';
	else
		objControle.disabled=(objControleur.checked==true)?false:true;
	return true;
}
	function ajsmiley(smiley)
	{
	var message = document.getElementById("form").texte.value;
	avecsmiley = message+smiley;
	document.getElementById("form").texte.value=avecsmiley;
	}
	function ajsmiley2(smiley,formal)
	{
	var message = document.getElementById("form" + formal).texte.value;
	avecsmiley = message+smiley;
	document.getElementById("form" + formal).texte.value=avecsmiley;
	}
function showimage() {
if (!document.images)
return
document.getElementById("predef_name").src='' + document.getElementById("form1").predef.options[document.getElementById("form1").predef.selectedIndex].value
}
function ChangeStatut(formulaire) {
if(formulaire.regagree.checked == true) {formulaire.validation.disabled = false }
if(formulaire.regagree.checked == false) {formulaire.validation.disabled = true }
}

var Timer;
	var Pas = 3;
	
	function moveLayer(Sens)
	{
		if(document.getElementById)
			Objet = document.getElementById("Contenu");
		else
			Objet = document.all["Contenu"];
		if(parseInt(Objet.style.top) + (3*Sens) > 0)
			Objet.style.top = "0px";
		else
			Objet.style.top = (parseInt(Objet.style.top) + (3*Sens)) + "px";
		Timer = setTimeout("moveLayer(" + Sens + ");", 50);
	}
<?php //if ($code2 == "OUI") {
?>
function showparoles( idile ) {
document.getElementById('paroles' + idile ).className = ( document.getElementById('paroles' + idile ).className == 'cachediv' ) ? '' : 'cachediv';
}
<?php //} 
?>

<?php if(isset($inscriptionpageencours)) { ?>
function writediv(texte)
     {
     document.getElementById('pseudobox2').innerHTML = texte;
     }

function verifPseudo2(pseudoins)
     {
     if(pseudoins != '')
               {
					texte = file('include/ajax-check-psd.inc.php?pseudo='+escape(pseudoins));
          if(texte == 1)
               writediv('<span style="color:#cc0000"><b>'+pseudoins+' :</b> ce pseudo est deja pris</span>');
          else if(texte == 2)
               writediv('<span style="color:#1A7917"><b>'+pseudoins+' :</b> ce pseudo est libre</span>');
          else
               writediv(texte);
               }

     }
<?php } ?>

// Fonction AJAX
function file(fichier)
     {
     if(window.XMLHttpRequest) // FIREFOX
          xhr_object = new XMLHttpRequest();
     else if(window.ActiveXObject) // IE
          xhr_object = new ActiveXObject("Microsoft.XMLHTTP");
     else
          return(false);
     xhr_object.open("GET", fichier, false);
     xhr_object.send(null);
     if(xhr_object.readyState == 4) return(xhr_object.responseText);
     else return(false);
     }
</script>