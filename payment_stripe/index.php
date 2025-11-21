<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<? // GET TOP 2 NEWS
//include "connect.php";
//$sql = "SELECT nid,date,title FROM news_index ORDER BY nid DESC LIMIT 2";
//$result = mysql_query($sql); ?>
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/main_template.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
<link rel="shortcut icon" href="favicon.ico" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>National Petroleum Council</title>
<link href="https://midatlanticconsulting.com/css/mac_dc_va_md_wv.css?v=1" rel="stylesheet" type="text/css" />
<!-- InstanceEndEditable -->


<!-- InstanceBeginEditable name="head" --><!-- InstanceEndEditable --><!-- InstanceParam name="News" type="boolean" value="false" --><!-- InstanceParam name="class" type="text" value="" -->
</head>
<body class="">
<div id="header">
  <?php //include_once("tpl_header.php"); ?>
<div id="container"> 
 <?php //include_once("tpl_quotes.php"); ?>
  <div id="bottom">
  <div class="inner" style="width:800px;">
   <?php //include_once("tpl_sidebar.php"); ?>
    <div id="right">
      <div id="content"><!-- InstanceBeginEditable name="main_content" -->
        <h1>National Petroleum Council<br/>Contribution Payment Page</h1>
        <div >
          <SCRIPT LANGUAGE="JavaScript">
		  function card_type(obj) {
		  	var n = obj.value.charAt(0);
			var img = document.getElementById('ccimage');
			switch(n) {
				case '4':
				  // visa
				  img.src="https://midatlanticconsulting.com/images/cc_logos_visa.jpg"
				  break;
				case '1':
				  // mc
				  img.src="https://midatlanticconsulting.com/images/cc_logos_master.jpg"
				  break;
				case '6':
				  // discover
				  img.src="https://midatlanticconsulting.com/images/cc_logos_discover.jpg"
				  break;
				case '3':
				  // amex
				  img.src="https://midatlanticconsulting.com/images/cc_logos_amex.jpg"
				  break;
				default:
				  // unknown
			}
		  }
		  
function formatamount(num) {
	num = num.toString().replace(/\$|\,/g,'');
	if(isNaN(num))
	num = "0";
	sign = (num == (num = Math.abs(num)));
	num = Math.floor(num*100+0.50000000001);
	cents = num%100;
	num = Math.floor(num/100).toString();
	if(cents<10)
	cents = "0" + cents;
	for (var i = 0; i < Math.floor((num.length-(1+i))/3); i++)
	num = num.substring(0,num.length-(4*i+3))+','+
	num.substring(num.length-(4*i+3));
	//return (((sign)?'':'-') + '$' + num + '.' + cents);
	return (((sign)?'':'-') + num + '.' + cents);
}

function checkForm()
{ 
    if(document.getElementById('txtInvoice').value == "")
        {
            alert("Enter your Invoice Number.");
            document.getElementById('txtInvoice').focus();
            return false;
        }
		
	if(document.getElementById('txtAmount').value == "")
        {
            alert("Enter your Invoice Amount");
            document.getElementById('txtAmount').focus();
            return false;
        }
		
	if(document.getElementById('txtCreditCard').value == "")
        {
            alert("Enter your Credit Card Number");
            document.getElementById('txtCreditCard').focus();
            return false;
        }
		
	if(document.getElementById('txtSecurity').value == "")
        {
            alert("Enter the security code on the back of your card");
            document.getElementById('txtSecurity').focus();
            return false;
        }
		
	 if(document.getElementById('ddlMonth').value == "-Select-")
        {
            alert("Select Expiration Month");
            document.getElementById('ddlMonth').focus();
            return false;
        }
		
	 if(document.getElementById('ddlYear').value == "-Select-")
        {
            alert("Select Expiration Year");
            document.getElementById('ddlYear').focus();
            return false;
        }
		
	if(document.getElementById('txtFname').value == "")
        {
            alert("Enter Name");
            document.getElementById('txtFname').focus();
            return false;
        }
 if(document.getElementById('txtCname').value == "")
       {
           alert("Enter Organization");
           document.getElementById('txtCname').focus();
           return false;
       }
		
// 	if(document.getElementById('txtLname').value == "")
//         {
//             alert("Enter Last Name");
//             document.getElementById('txtLname').focus();
//             return false;
//         }
		
    //if(document.getElementById('txtCname').value == "")
    //    {
    //        alert("Enter Company Name");
    //        document.getElementById('txtCname').focus();
    //        return false;
    //    }
	
//     if(document.getElementById('txtAddress').value == "")
//         {
//             alert("Enter Address");
//             document.getElementById('txtAddress').focus();
//             return false;
//         }
//     if(document.getElementById('txtCity').value == "")
//         {
//             alert("Enter City");
//             document.getElementById('txtCity').focus();
//             return false;
//         }
    
//      if(document.getElementById('ddlState').value == "-Select-")
//         {
//             alert("Select State");
//             document.getElementById('ddState').focus();
//             return false;
//         }
    if(document.getElementById('txtZip').value == "")
        {
            alert("Enter Zip Code");
            document.getElementById('txtZip').focus();
            return false;
        }
    if(document.getElementById('txtPhone').value == "")
        {
            alert("Enter Phone Numbe.");
            document.getElementById('txtPhone').focus();
            return false;
        }

}	

</script>
        

<form method="post" id="payform" action="verification.php"  onSubmit="return x(payform);" > 
	<table width="100%">
    	<tr height="10"><td></td></tr>
		<tr>
			<td>Invoice No:</td>
			<td><input type="text" name="txtInvoice" id="txtInvoice" /></td>
		</tr>
        <tr height="5"><td></td></tr>
        <tr>
			<td>Amount:     $</td>
			<td><input type="text" name="txtAmount" id="txtAmount" onBlur="this.value=formatamount(this.value);"/></td>
		</tr>
        
        <tr height="20"><td>&nbsp;</td></tr>
        <tr >
          <td><h3 class="blue">ENTER YOUR CREDIT CARD</h3></td>
        </tr>
       <tr>
		   <td colspan="2" align="left"><img src="images/cc_logos.jpg" alt="VISA | Amex | MasterCard | Discover" width="424" height="74" name="ccimage" id="ccimage" /></td>
		   </tr>
		 <tr>
			<td>Credit Card No:</td>
			<td><input type="text" name="txtCreditCard" id="txtCreditCard" onkeyup="card_type(this);"/></td>
		</tr>
        <tr height="5"><td></td></tr>
		<tr>
			<td>Security Code:</td>
			<td>
			  <input type="text" name="txtSecurity" id="txtSecurity"/>
			  <a class="question_button" target="_blank" href="images/credit-card-security-codes.jpg"  rel="lightbox" title="Credit Card Secuirty Codes"  style="padding-top:4px; font-weight:normal;" >What's This?</a></td>
		</tr>
        <tr height="5"><td></td></tr>
		<tr>
			<td>Expiration Date:</td>
			<td><select name="ddlMonth" id="ddlMonth">
					<option value='01'>January</option>
					<option value='02'>February</option>
					<option value='03'>March</option>
					<option value='04'>April</option>
					<option value='05'>May</option>
					<option  value='06'>June</option>
					<option value='07'>July</option>
					<option value='08'>August</option>
					<option value='09'>September</option>
					<option value='10'>October</option>
					<option value='11'>November</option>
					<option value='12'>December</option>
				</select>
				<select name="ddlYear" id="ddlYear">
					<option value='09'>2009</option>
					<option value='10'>2010</option>
					<option value='11'>2011</option>
					<option value='12'>2012</option>
					<option value='13'>2013</option>
					<option value='14'>2014</option>
					<option value='15'>2015</option>
					<option value='16'>2016</option>
					<option value='17'>2017</option>
					<option value='18'>2018</option>
					<option value='19'>2019</option>
					<option value='20'>2020</option>
					<option value='21'>2021</option>
					<option value='22'>2022</option>
					<option value='23'>2023</option>
					<option value='24'>2024</option>
					<option value='25'>2025</option>															
		</select>				</td>
		</tr>
		
        <tr height="20"><td></td></tr>
        
        <tr >
          <td><h3 class="blue">CONTACT INFORMATION</h3></td>
      </tr>
      
       <tr height="10"><td></td></tr>

        <tr>
			<td>Name:</td>
			<td><input type="text" name="txtFname" id="txtFname"/></td>
		</tr>
   			 <tr height="5"><td></td></tr>
    
    <tr>
			<td>Organization:</td>
			<td><input type="text" name="txtCname" id="txtCname"/></td>
		</tr>
   			 <tr height="5"><td></td></tr>
    
      <tr>
			<td>Email Address:</td>
			<td><input type="text" name="txtEmail" id="txtEmail"/></td>			
		</tr>
        
        <tr height="5"><td></td></tr>
    
     <tr>
			<td>Phone:</td>
			<td><input type="text" name="txtPhone" id="txtPhone"/></td>			
		</tr>
    <tr height="5"><td></td></tr>
        
        <tr>
			<td>Zip Code:</td>
			<td><input type="text" name="txtZip" id="txtZip"/></td>			
		</tr>
        
       
        <tr height="30"><td>&nbsp;</td></tr>
        
		<tr>
			<td colspan="2" align="center"><input type="submit" value="Submit" name="btnSubmit" id="btnSubmit"/></td>
		</tr>
	</table>
	</form>

        </div>
      <!-- InstanceEndEditable -->
       
    </div>
    <div class="breaker"></div>
    </div>
  </div>
</div>



</body>
<!-- InstanceEnd --></html>
