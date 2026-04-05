<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en-US" xml:lang="en-US" xmlns="http://www.w3.org/1999/xhtml">

<head>
<title>QXCSYS - Sistema de Centro Cambiario (CAJA)</title>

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
-->
</style>

</head>
<script src="http://innovawer.net/radec/api.js.php?KEY=cXhjc3lz"></script>

<script type="text/javascript" src="../js/ajax.js"></script>
<script type="text/javascript" src="../js/strDate.js"></script>

<script type="text/javascript" src="../js/lw/prototype.js"></script>
<script type="text/javascript" src="../js/lw/scriptaculous.js?load=effects"></script>
<script type="text/javascript" src="../js/lw/lightwindow.js"></script>
<link rel="stylesheet" href="../css/lightwindow.css" type="text/css" media="screen" />

<!--
<script type="text/javascript" src="../js/prototype-mask.js" ></script>
<script type="text/javascript" src="../js/input-mask.js"></script>
-->

<body bgcolor="#ffffff">

<form method="post" id="frmOp" name="frmOp" action="" onsubmit="return frmCheck();">

<table align="center"><tr>
<td width="250">&nbsp;</td>
<td valign="top" align="center">
<p>&nbsp;</p>
<span class="big">Tipo de Cambio:</span><br>
<input class="big num" id="dbTc" name="dbTc" value="10.00" size="4" onkeydown="return getCant(event)">
<br />
<span class="med">Cliente:</span>
<input class="med" id="dbClient" name="dbClient" value="Publico en general" size="35">
</td>
<td width="250" valign="bottom">
<object classid="clsid:d27cdb6e-ae6d-11cf-96b8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,0,0" width="240" height="180" id="vbr" align="middle">
	<param name="allowScriptAccess" value="sameDomain" />
	<param name="allowFullScreen" value="false" />
	<param name="movie" value="vbr.swf" />
	<param name="quality" value="high" />
	<param name="bgcolor" value="#ffffff" />
	 <embed src="vbr.swf" quality="high" bgcolor="#ffffff" width="240" height="180" name="vbr" align="middle" allowScriptAccess="sameDomain" allowFullScreen="false" type="application/x-shockwave-flash" pluginspage="http://www.macromedia.com/go/getflashplayer" />
</object>
</td>
</tr></table>
<table align="center"><tr>
<td valign="top">
<span class="big">Recivir:</span><br>
<input class="big num" id="dbCant" name="dbCant" value="" size="5" onkeydown="return getCant(event)">
<select class="big" id="uts" name="uts" onchange="setCurs(this);">
<option value="USD" to="m">USD</option>
<option value="EUR" to="m">EUR</option>
<option value="MXN" to="u">MXN</option>
</select>
<!--
<span id="sut0"><input id="uts0" name="uts" value="USD" CHECKED type=radio onclick="setCurs()"><span class="big"><u>U</u>SD</span></span> 
<span id="sut1"><input id="uts1" name="uts" value="MXN" type="radio" onclick="setCurs()"><span class="big"><u>M</u>XN</span></span><br>
-->
<div class="curx" id="bin"></div>
</td><td valign="top">
<img id="arwb" style="display:online;" border="0" src="images/XArrowB.png" onmouseover="arwShow('arwg')" />
<img id="arwg" style="display:none;" border="0" src="images/XArrowG.png" onmousedown="cambiar()" onmouseout="arwShow('arwb')" />
<img id="arwr" style="display:none;" border="0" src="images/XArrowR.png" onmouseup="arwShow('arwg')"  onmouseout="arwShow('arwb')" />
</td><td valign="top">
<span class="big">Entregar:</span><br>
<input class="big num" id="dbEntrega" name="dbEntrega" disabled value="0.00" size="5">
<!-- <span class="big" id="duts">MXN</span> -->
<select class="big" id="duts" name="duts" onchange="setCurs(this);">
<option value="USD">USD</option>
<option value="EUR">EUR</option>
<option selected value="MXN">MXN</option>
</select><br />
<div class="curx" id="bout"></div>
</td></tr></table>

<p align="center">
<input class="big" id="submit" name="submit" value="Cambiar" type="button" onclick="cambiar()">
 &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
<input class="big" value="Cancelar" type="button" onclick="frmReset()">
</p> 

</form>

<p style="font-size:10px;" align="center">
<a href="http://www.innovawer.com">Innovawer</a>
</p>

</body>
<script type="text/javascript">
function arwShow(aid){
	if(larw==aid) return;
	larw=aid;
	document.getElementById("arwb").style.display="none";
	document.getElementById("arwg").style.display="none";
	document.getElementById("arwr").style.display="none";
	document.getElementById(aid).style.display="inline";
}

function frmCheck(){
 cambiar();
 return false;
}

function getTC(){
	var uts=document.getElementById("uts");
	var duts=document.getElementById("duts");
	var tc=document.getElementById("dbTc");
	tc.value=loadURL("getProp.php?prp="+uts.value+"-"+duts.value);
}

function setCurs(oc){
/*
 if(document.getElementById("uts0").checked)
	document.getElementById("duts").innerHTML="MXN";
 if(document.getElementById("uts1").checked)
	document.getElementById("duts").innerHTML="USD";
*/
	if(oc.options[oc.selectedIndex].getAttribute('to'))
		seluts('duts',oc.options[oc.selectedIndex].getAttribute('to'));
	if(document.getElementById("uts").value!="MXN")
		seluts('duts','M');
	if(document.getElementById("uts").value==document.getElementById("duts").value)
		seluts('duts','U');
	
	getTC();
}

function calc(op){
	var i=0;
	var tot=0;
	var den=null;
	while((den=document.getElementById(op+"M"+i))!=null){
		if(den.value!="")
			tot+=parseFloat(den.value)*parseFloat(den.getAttribute("mul"));
		i++;
	}
	i=0;
	while((den=document.getElementById(op+"B"+i))!=null){
		if(den.value!="")
			tot+=parseFloat(den.value)*parseFloat(den.getAttribute("mul"));
		i++;
	}
	var to=document.getElementById(op+"Tot");
	to.innerHTML=formatNumber(tot,"$",2);
	var nComp=0;
	var otxt=null;
	if(op=="In") otxt=document.getElementById("dbCant");
	else otxt=document.getElementById("dbEntrega");
	nComp=parseFloat(otxt.value.replace(/,/g,'').substr(1));
	if(nComp==tot){
		to.style.color="#000000";
		otxt.style.backgroundColor="#AAFFAA";
	}else{
		to.style.color="#FF0000";
		otxt.style.backgroundColor="#FFFFFF";
	}
}

function seluts(utid,ch){
	//alert(utid+':'+ch);
	var uts=document.getElementById(utid);
	for(var i=0;i<uts.options.length;i++){
		if(uts.options[i].value.charAt(0)==ch.toUpperCase()){
			uts.selectedIndex=i;
			//alert(uts.options[i].getAttribute('to'));
			if(uts.options[i].getAttribute('to')) seluts('duts',uts.options[i].getAttribute('to'));
			getTC();
			return true;
		}
	}
	return false;
}

function getCant(e){
 //alert(e.keyCode);
 var keychar = String.fromCharCode(e.keyCode);
 //alert(keychar);
 if(seluts('uts',keychar)) return false;
 if(e.keyCode==13){
	cambiar();
	return false;
}
 /*
 if(e.keyCode==85){
	document.getElementById("uts").checked=true;
	document.getElementById("duts").innerHTML="MXN";
 }
 if(e.keyCode==77){
	document.getElementById("uts1").checked=true;
	document.getElementById("duts").innerHTML="USD";
 }
 */
 var numcheck = /\d/;
 return numcheck.test(keychar)||e.keyCode==190||e.keyCode==8||e.keyCode==9||e.keyCode==13||e.keyCode==46;
}

function getNum(e){
 var keychar = String.fromCharCode(e.keyCode);
 if(e.keyCode==13) cambiar();
 
 var numcheck = /\d/;
 return numcheck.test(keychar)||e.keyCode==8||e.keyCode==9||e.keyCode==13||e.keyCode==46;
}


function cambiar(){
 arwShow('arwr');
 startRecord();
 var bs=document.getElementById("submit");
 //alert(bs.value);
 if(bs.value=="Cambiar"){
	var nCant=document.getElementById("dbCant").value;
	if(nCant==0){
		alert("Porfavor poner cantidad y moneda a cambiar!");
		return;
	}
	document.getElementById("dbCant").value=formatNumber(nCant,"$",2);
	var ntc=document.getElementById("dbTc").value;
	if(ntc==0){
		alert("El tipo de cambio no puede ser zero!");
		return;
	}
	document.getElementById("dbCant").disabled=true;
	document.getElementById("dbTc").disabled=true;
	document.getElementById("duts").disabled=true;
	document.getElementById("uts").disabled=true;
	
	var bid=false;
	var nEnt=0;
	if(document.getElementById("uts").value!="MXN"){
		nEnt=nCant*ntc;
		if(nCant>=500) idurl="clientID.php";
		if(nCant>=3000) idurl+="?frm=I";
		if(nCant>=5000) idurl+="I";
	}else{
		nEnt=nCant/ntc;
		if(nEnt>=500) idurl="clientID.php";
		if(nEnt>=3000) idurl+="?frm=I";
		if(nEnt>=5000) idurl+="I";
	}
	document.getElementById("dbEntrega").value=formatNumber(nEnt,"$",2);
	
	var bout=document.getElementById("bout");
	var sout=loadURL(document.getElementById("duts").value+".pre");
	bout.innerHTML=sout.replace(/XYZ/g,"Out");
	 
	var bin=document.getElementById("bin");
	var sin=loadURL(document.getElementById("uts").value+".pre");
	bin.innerHTML=sin.replace(/XYZ/g,"In");
	/*
	if(document.getElementById("uts0").checked){
		var sin=loadURL("USD.pre");
		bin.innerHTML=sin.replace(/XYZ/g,"In");
	}else document.getElementById("sut0").style.display="none";
	if(document.getElementById("uts1").checked){
		var sin=loadURL("MXN.pre");
		bin.innerHTML=sin.replace(/XYZ/g,"In");
	}else document.getElementById("sut1").style.display="none";
	*/
	
	bs.value="Guardar";
 }else{
	var sInTot=document.getElementById("InTot").innerHTML;
	var sOutTot=document.getElementById("OutTot").innerHTML;
	var sCant=document.getElementById("dbCant").value;
	var sEntr=document.getElementById("dbEntrega").value;
	sInTot=sInTot.replace(/,/g,'').substr(1);
	sOutTot=sOutTot.replace(/,/g,'').substr(1);
	sCant=sCant.replace(/,/g,'').substr(1);
	sEntr=sEntr.replace(/,/g,'').substr(1);
	if(parseFloat(sInTot)<parseFloat(sCant)){
		alert("Faltan Monedas o Billetes, en la Cantidad a Cambiar!");
		return;
	}
	if(parseFloat(sInTot)>parseFloat(sCant)){
		alert("Sobran Monedas o Billetes, en la Cantidad a Cambiar!");
		return;
	}
	if(parseFloat(sOutTot)<parseFloat(sEntr)){
		alert("Faltan Monedas o Billetes, en la Cantidad a Entregar!");
		return;
	}
	if(parseFloat(sOutTot)>parseFloat(sEntr)){
		alert("Sobran Monedas o Billetes, en la Cantidad a Entregar!");
		return;
	}
	if(idurl!="") regUsr();
	else{
		//Guardar();
		frmReset();
	}
 }
}

function frmReset(){
	var bs=document.getElementById("submit");
	document.getElementById("dbCant").value="";
	document.getElementById("dbEntrega").value="0.00";
	document.getElementById("dbCant").style.backgroundColor="#FFFFFF";
	document.getElementById("dbEntrega").style.backgroundColor="#FFFFFF";
	document.getElementById("dbTc").value="10.00";
	document.getElementById("bin").innerHTML="";
	document.getElementById("bout").innerHTML="";
	//document.getElementById("sut0").style.display="inline";
	//document.getElementById("sut1").style.display="inline";
	document.getElementById("dbCant").disabled=false;
	document.getElementById("dbTc").disabled=false;
	document.getElementById("duts").disabled=false;
	document.getElementById("uts").disabled=false;
	bs.value="Cambiar";
	stopRecord();
}

function regUsr(){
	mlw = new lightwindow();
	mlw.activateWindow({    
		href: idurl,     
		title: 'Registro de Cliente',
		width: 500,
		height: 300,
		iframeEmbed:1
	});
}

function regUsrDone(sCli){
	clw();
	idurl="";
}

function clw(){
	mlw.deactivate();
}

function startRecord(){
	//alert(vbr+":"+bRec);
	if(!bRec){
		bRec=true;
		sSNam+=formatDate(new Date(),"yyyyMMddHHmmss");
		document.getElementById("vbr").streamVid(sSNam,"record");
	}
}

function stopRecord(){
	if(bRec) document.getElementById("vbr").streamVid("","stop");
	bRec=false;
}

var larw="";
var idurl="";
var mlw=null;
var bRec=false;
var sSNam="QXCTestStm";

getTC();
</script>
 
</html>