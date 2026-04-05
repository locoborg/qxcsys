<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en-US" xml:lang="en-US" xmlns="http://www.w3.org/1999/xhtml">

<head>
<title>QXCSYS - Sistema de Centro Cambiario (ADMIN)</title>

<style type="text/css">
<!--
.num {
	text-align:right;
}
.big {
	font-size:50px;
}
.med {
	font-size:22px;
}
.bHdr {
	background-color:#999999;
}
.bFdr {
	background-color:#AAAAAA;
}
.curx {
	margin-left:10px;
}

table.cxc
{
color:#000000;
background-color:#e5eecc;
padding-top:0px;
padding-bottom:13px;
padding-left:10px;
padding-right:10px;
border:1px solid #d4d4d4;
background-image:url('images/bgfadegreen.gif');
background-repeat:repeat-x;
}

.num {
	text-align:right;
}
-->
</style>

</head>

<script src="http://innovawer.net/radec/api.js.php?KEY=cXhjc3lz"></script>

<script type="text/javascript" src="../js/strDate.js"></script>

<script type="text/javascript" src="../js/lw/prototype.js"></script>
<script type="text/javascript" src="../js/lw/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="../js/lw/lightwindow.js"></script>
<link rel="stylesheet" href="../css/lightwindow.css" type="text/css" media="screen" />


<body bgcolor="#ffffff">
<table border="0" cellpadding="0" cellspacing="10" width="100%"><tr>
<td width="70%" valign="top">

<h3>Tipo de Cambio Forex:</h3>
USD/MXN | USD/EUR | EUR|MXN | USD/YEN
<iframe frameborder="0" style="border:1px solid #000000;" name="grapha" id="grapha" src="http://rt2.it-finance.com/FXStreetLightPlus/itcharts_light.phtml?uid=FXStreet_Light&key=14745b3161786a53ccfdb68ca47400ff&id=19632&locale=en_GB&id2=&l=1" width="100%" height="320"></iframe>

<h3>Centros Cambiarios:</h3>
<div id="cxcs"><div id="cxcNNN" style="display:none;">
<table class="cxc" border="0" cellpadding="0" cellspacing="0" width="100%">
<tr><td>
<h4>%NAM%</h4>
</td><td width="100" align="right">
<a href="#" title="Corte del dia del centro cambiario">
<img border="0" src="images/cash.png" width="24" align="middle" /></a>
&nbsp;   &nbsp;   &nbsp;   &nbsp;
<a title="Elimina este centro cambiario del sistema" href="#">
<img border="0" src="images/minus.png" width="24" align="middle" /></a>
</td></tr><tr><td colspan="2">
<table width="100%"><tr><td valign="top">
Tipos de Cambio: (<span id="mbNNN">%MBASE%</span>)-
<select id="nmNNN">
<option id="USD_NNN" value="USD">US Dollar</option>
<option id="MXN_NNN" value="MXN">Peso Mexicano</option>
<option id="EUR_NNN" value="EUR">Euro</option>
<option id="YEN_NNN" value="YEN">Yen</option>
</select>
<a href="javascript:addCurr('NNN');" title="Agrega esta moneda a la operacion"><img border="0" src="images/plus.png" width="16" align="top" /></a>
<br />
 &nbsp; Compra
 &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;   &nbsp;   &nbsp;  &nbsp; &nbsp; &nbsp; &nbsp; 
 &nbsp; Venta
<br />
<div id="tcsNNN"></div>
</td><td valign="top" width="180">
Cajas:
<span id="ncjNNN"></span>
<a href="javascript:newCxj('NNN')" title="Agrega cajeros del personal"><img border="0" src="images/plus.png" width="16" align="top" /></a>
<br />
<div id="cajasNNN"></div>
</td></tr></table>
<br /> 
</td></tr></table>
<br /><hr />
</div></div>

<p>Nuevo centro cambiario: 
<a title="agregar centro cambiario" href="javascript:newCXC();">
<img border="0" src="images/plus.png" width="24" align="top" title="Agrega un nuevo establesimiento, local o sucursal" /></a></p>

</td><td valign="top">
<h3>Alertas:</h3>
Ninguna
<br />
<hr />
<h3>Reportes:</h3>
Corte total al dia<br />
Corte semanal<br />
Corte mesual<br />
<hr />
<h3>QX:</h3>
Crear dotacion<br />
Operar dotacion<br />
Saldo<br />
Reporte de Operaciones<br />
<hr />
<h3>Personal:
<a title="agregar cajero" href="javascript:newCaj();">
<img border="0" src="images/plus.png" width="18" align="top" title="Agregar personal"/></a>
</h3>
<br />
<div id="cajas"></div>
<hr />
</td></tr></table>
</body>
<script>
function newCxj(sTo){
	var ncj=document.getElementById("ncj"+sTo);
	if(ncj.innerHTML==""){
		var sTmp='';
		sTmp+='<select id="ncjs">';
		sTmp+='<option value="0">Seleccione un cajero</option>';
		sTmp+='<option value="1">Testo Testa</option>';
		sTmp+='</select>';
		ncj.innerHTML=sTmp;
	}else{
		var ncjs=document.getElementById("ncjs");
		var cjs=document.getElementById("cajas"+sTo);
	
		var nc=document.createElement("div");
		nc.id=ncjs.value;
		var sTmp=ncjs.options[ncjs.selectedIndex].text+' ';
		sTmp+='<a href="javascript:corteCaj(\''+ncjs.value+'\');" title="Corte del dia por cajero"><img border="0" src="images/cash.png" width="16" align="top"/></a> ';
		sTmp+='<a href="javascript:remCxj(\''+ncjs.value+'\');" title="Quitar cajero de este centro cambiario"><img border="0" src="images/minus.png" width="16" align="top"/></a>';
		nc.innerHTML=sTmp;
		cjs.appendChild(nc);
		ncj.innerHTML="";
	}
}

function newCaj(){
	frmWin("frmCaj.php","Informacion de nuevo cajero:");
}
function savCaj(xcFrm){
	var eid=xcFrm.elements["eid"].value;
	var pwd=xcFrm.elements["pwd"].value;
	var fnam=xcFrm.elements["fname"].value;
	var lnam=xcFrm.elements["lname"].value;
	
	if(eid==""){alert("Identificador necesario!"); return;}
	
	rxo=addEnt(eid,pwd,fnam+" "+lnam,"USR","CAJ","","","ACT",uid);
	//alert(rxo.responseText);
	rxo=addRel(oid,eid,"STF","EMP","0","","0","","","ACT",uid);
	//alert(rxo.responseText);
	
	addCaj(eid,fnam,lnam);
	clw();
}
function addCaj(eid,fnam,lnam){
	var cjs=document.getElementById("cajas");
	var nc=document.createElement("div");
	nc.id=eid;
	var sTmp=fnam+' '+lnam+' ('+eid+') ';
	sTmp+='<a href="javascript:editCaj(\''+eid+'\');" title="Ver y cambiar la informacion del personal"><img border="0" src="images/edit.png" width="16" align="top"/></a> ';
	sTmp+='<a href="javascript:remCaj(\''+eid+'\');" title="Borrar y eliminar el registro de personal"><img border="0" src="images/minus.png" width="16" align="top"/></a>';
	nc.innerHTML=sTmp;
	cjs.appendChild(nc);
}

function newCXC(){
	frmWin("frmCC.php","Informacion de nuevo centro cambiario:");
}
function savCXC(xcFrm){
	//var xcFrm=document.getElementById(sFrm);
	var xcMbase=xcFrm.elements["mbase"].value;
	var xcNam=xcFrm.elements["nam"].value;

	if(xcNam==""){alert("Nombre del centro cambiario?"); return;}

	var xcs=document.getElementById("cxcs");
	var nch=xcs.childNodes.length-1;
	var xcid="xc"+oid+nch;
	rxo=addEnt(xcid,null,xcNam,"XCTR","BIZ","","","PND",uid);
	//alert(rxo.responseText);
	rxo=addRel(oid,xcid,"OWN","SYS","0","","0","","","ACT",uid);
	//alert(rxo.responseText);
	//rxo=addRel("QXCSYS",xcid,"ACS","SYS","0","","0","","","ACT",uid);
	//alert(rxo.responseText);
	addCXC(xcNam,xcMbase);
	clw();
}
function addCXC(xcNam,xcMbase){
	var xc=document.getElementById("cxcNNN");
	var xcs=document.getElementById("cxcs");
	var nch=xcs.childNodes.length-1;
	var xcid="xc"+oid+nch;
		
	var nxc=document.createElement("div");
	nxc.id="cxc"+nch;
	var sTmp=xc.innerHTML;
	sTmp=sTmp.replace("%NAM%",xcNam);
	sTmp=sTmp.replace("%MBASE%",xcMbase);
	sTmp=sTmp.replace(/NNN/g,nch);
	nxc.innerHTML=sTmp;
	xcs.appendChild(nxc);
	
	// rem curr
	var xcur=document.getElementById(xcMbase+"_"+nch);
	xcur.parentNode.removeChild(xcur);
}

function xresp(){
	if(rxo==null) return;
	if(rxo.readyState == 4){
		alert(rxo.responseText);
	}
}

function setTC(sTo,smb,smt){
	var otc=null;
	var stc="";
	var ntc=0;
	
	stc=Forex(smt,smb);
	//alert(stc);
	if(isNaN(stc)){
		return;
	}
	ntc=parseFloat(stc);
	
	otc=document.getElementById(sTo+'-'+smb+'-'+smt);
	otc.value=formatNumber(ntc*1.01,"",3);;
	
	otc=document.getElementById(sTo+'-'+smt+'-'+smb);
	otc.value=formatNumber(ntc*0.99,"",3);;
	
	otc=document.getElementById(sTo+'-'+smb+smt);
	otc.value=formatNumber(ntc*0.005,"",3);
}

function addCurr(sTo){
	var smb=document.getElementById("mb"+sTo).innerHTML;
	var snm=document.getElementById("nm"+sTo).value;
	var tcs=document.getElementById("tcs"+sTo);
	
	var ntc=document.createElement("div");
	ntc.id="tc"+sTo+tcs.childNodes.length;
	var sTmp=smb+'-'+snm+':<input type="text" class="num" id="'+sTo+'-'+smb+'-'+snm+'" size="5" onkeydown="return getNum(event)">&nbsp; '; 
	sTmp+=snm+'-'+smb+':<input type="text" class="num" id="'+sTo+'-'+snm+'-'+smb+'" size="5" onkeydown="return getNum(event)">';
	sTmp+=' Aj. Max::<input type="text" class="num" id="'+sTo+'-'+smb+snm+'" size="3" onkeydown="return getNum(event)"> ';
	sTmp+='<a href="javascript:savTC(\''+ntc.id+'\')" title="Graba y difunde la informacion del tipo de cambio"><img border="0" src="images/save.png" width="16" align="top" /></a> ';
	sTmp+='<a href="javascript:setTC(\''+sTo+'\',\''+smb+'\',\''+snm+'\')" title="Recalcula el tipo de cambio en base al forex"><img border="0" src="images/reload.png" width="16" align="top" /></a> ';
	sTmp+='<a href="javascript:remTC(\''+ntc.id+'\')" title="Elimina esta moneda de la operacion diaria"><img border="0" src="images/minus.png" width="16" align="top" /></a>';
	ntc.innerHTML=sTmp;
	tcs.appendChild(ntc);
	
	// rem curr
	var xcur=document.getElementById(snm+"_"+sTo);
	xcur.parentNode.removeChild(xcur);
	
	setTC(sTo,smb,snm);
}

function getNum(e){
 var keychar = String.fromCharCode(e.keyCode);
 var numcheck = /\d/;
 return numcheck.test(keychar)||e.keyCode==190||e.keyCode==8||e.keyCode==9||e.keyCode==13||e.keyCode==46;
}


function frmWin(frm,tit,w,h){
	if(w==null) w=500;
	if(h==null) h=300;
	mlw = new lightwindow();
	mlw.activateWindow({    
		href: frm,     
		title: tit,
		width: w,
		height: h,
		iframeEmbed:1
	});
}

function frmWinDone(sCli){
	clw();
}

function clw(){
	mlw.deactivate();
}

function init(){
	var dox=null;
	var xDot=null; 
	var fields=null;
	
	// Get emploees
	dox=ljEnts("*","rel","rel.mid='"+oid+"' AND sid=eid AND rel.typ='STF' AND rel.cat='EMP'","ent.typ='USR'");
	//alert(dox.responseText);
	xDot=getXML(dox).documentElement; 
	fields = xDot.getElementsByTagName('row');
	
	for (var i = 0; i < fields.length; i++) {
		var xcNam=xDot.getElementsByTagName('nam')[i].firstChild.nodeValue;
		var eid=xDot.getElementsByTagName('eid')[i].firstChild.nodeValue;
		//alert(xcNam);
		addCaj(eid,xcNam,"");
	}
	
	dox=ljEnts("*","rel","rel.mid='"+oid+"' AND sid=eid AND rel.typ='OWN'","ent.typ='XCTR'");
	//alert(dox.responseText);
	xDot=getXML(dox).documentElement; 
	fields = xDot.getElementsByTagName('row');
	
	for (var i = 0; i < fields.length; i++) {
		var xcNam=xDot.getElementsByTagName('nam')[i].firstChild.nodeValue;
		//alert(xcNam);
		addCXC(xcNam,"MXN");
	}
}

var mlw=null;
var rxo=null;
var oid="TestCo"
var uid="Testo"
init();
</script>
</html>