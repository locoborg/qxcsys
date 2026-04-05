<?php
session_start();
if($_REQUEST['logout']=="1"){
	// unset all sessions
	$_SESSION['uid']='';
	$_SESSION['grp']='';
}


if(isset($_POST['login'])){
	$_SESSION['uid'] = $_POST['user'];
	$_SESSION['grp'] = $_POST['cat'];
	if($_SESSION['grp']!='CAJ') header('Location:caja.php');
	if($_SESSION['grp']!='ADM') header('Location:admin.php');
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Quantum Exchange</title>
<style>
html {	overflow: auto;}
</style>
</head>
<body  style="color: #DDDDDD; background: #000000 url(images/wallpaper.png) no-repeat center top;">
<?=$out?>
<br /><br /><br /><br /><br /><br />
<form id="frmlog" name="frmlog" action="<?=$_SERVER['PHP_SELF']?>" method="post">
<input type="hidden" name="login" value="1" />
<input type="hidden" name="cat" id="cat" value="" />
<table align="center" bgcolor="#555555" cellpadding="15" style="border:1px solid #AAAAAA">
<tr>
<td colspan="2" align="center" style="color: #FFFFFF;">
QXSYS
</td>
</tr><tr>
<td>usuario:</td>
<td>
<input type="text" name="user" id="user" size="30" />
</td>
</tr><tr>
<td>clave:</td>
<td>
<input type="password" name="pass" id="pass" size="30" />
</td>
</tr><tr>
<td colspan="2" align="right">
<a href="javascript:login();"><img border="0" src="images/login.png" alt="login" /></a>
</td>
</tr>
</table>
</form>
</body>
<script>
function login(){}
	var uid=document.getElementById("cat").value;
	var pwd=document.getElementById("cat").value;
	
	var dox=logEnt(uid,pwd)
	var xDot=getXML(dox).documentElement; 
	var rows = xDot.getElementsByTagName('row');
	if(rows.length>0){
		var cat=document.getElementById("cat");
		cat.value=;
		var frm=document.getElementById("frmlog");
		frm.submit();
	}else{
		alert("No user");
	}
}
</script>
</html>