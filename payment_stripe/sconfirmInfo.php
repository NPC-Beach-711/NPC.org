
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>Confirm Your Information</title>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style type="text/css">
<!--
.style1 {color: #0000FF}
-->
</style>
</head>

<body>

<?PHP

$Invoice=$_POST['txtInvoice'];
$_SESSION['Invoice']=$_POST['txtInvoice'];

$Amount=$_POST['txtAmount'];
$_SESSION['Amount']=$_POST['txtAmount'];

$CreditCard=$_POST['txtCreditCard'];
$_SESSION['CreditCard']=$_POST['txtCreditCard'];

$Security=$_POST['txtSecurity'];
$_SESSION['Security']=$_POST['txtSecurity'];

$Month=$_POST['ddlMonth'];
$_SESSION['Month']=$_POST['ddlMonth'];

$Year=$_POST['ddlYear'];
$_SESSION['Year']=$_POST['ddlYear'];

$exp_date= $Month."/".$Year;

$FirstName=$_POST['txtFname'];
$_SESSION['FirstName']=$_POST['txtFname'];

$LastName=$_POST['txtLname'];
$_SESSION['LastName']=$_POST['txtLname'];

$CompanyName=$_POST['txtCname'];

$Address=$_POST['txtAddress'];
$_SESSION['Address']=$_POST['txtAddress'];

$City=$_POST['txtCity'];
$_SESSION['City']=$_POST['txtCity'];

$State=$_POST['ddlState'];
$_SESSION['State']=$_POST['ddlState'];

$Zip=$_POST['txtZip'];
$_SESSION['Zip']=$_POST['txtZip'];

$Email=$_POST['txtEmail'];
$Phone1=$_POST['txtPhone1'];
$Phone2=$_POST['txtPhone2'];

$Comments=$_POST['comments'];

?>


<form method="post" id="form1" action="confirmation_page.php">
	<table>
    	<tr height="10"><td></td></tr>
		<tr>
			<td>Invoice No:</td>
			
            <td><label for="male"><? echo $Invoice ?></label></td>

		</tr>
       
        <tr>
			<td>Amount:$</td>
			<td><? echo $Amount ?></td>
		</tr>
        
        <tr style: height="2"><td></td></tr>
        <tr >
          <td><span class="style1">CREDIT CARD INFORMATION</span></td>
        </tr>
        
		<tr>
			<td>Credit Card No:</td>
			<td><? echo $CreditCard ?></td>
		</tr>
        
		<tr>
			<td>Security Code:</td>
			<td><? echo $Security ?></td>
		</tr>
       
		<tr>
			<td>Expiration Date:</td>
			<td><? echo $exp_date ?></td>
		</tr>
		
        <tr height="5"><td></td></tr>
        
        <tr>
          <td><span class="style1">BILLING INFORMATION</span></td>
        </tr>
      
        <tr>
			<td>First Name:</td>
			<td><? echo $FirstName ?></td>
		</tr>
        
		<tr>
			<td>Last Name:</td>
			<td><? echo $LastName ?></td>
		</tr>
        
        <tr>
			<td>Company Name:</td>
			<td><? echo $CompanyName ?></td>
		</tr>
        
		<tr>
			<td>Billing Address:</td>
			<td><? echo $Address ?></td>
		</tr>
        
		<tr>
			<td>City:</td>
			<td><? echo $City ?></td>
		</tr>
       
		<tr>
			<td>State:</td>
			<td><? echo $State ?></td>
		</tr>
        
		<tr>
			<td>Billing Zip:</td>
			<td><? echo $Zip ?></td>			
		</tr>
       
         <tr style: height="2"><td></td></tr>
        
        <tr >
          <td><span class="style1">CONTACT INFORMATION</span></td>
        </tr>
      
        <tr>
			<td>Email Address:</td>
			<td><? echo $Invoice ?></td>			
		</tr>
        
        <tr>
			<td>Phone:</td>
			<td><? echo $Phone1 ?></td>			
		</tr>
        
        <tr>
			<td>Other Phone:</td>
			<td><? echo $Phone2 ?></td>			
		</tr>
        
         <tr style: height="2"><td></td></tr>
        
        <tr >
          <td><span class="style1">COMMENTS</span></td>
        </tr>
 
        <tr>
			<td>Comments:</td>
			<td><? echo $Comments ?></td>			
		</tr>
        
        <tr height="30"><td>&nbsp;</td></tr>
        
		<tr>
        	<td colspan="2"><img id="captcha" src="securimage_show.php" alt="CAPTCHA Image" />
            <a href="#" onclick="document.getElementById('captcha').src = 'securimage_show.php?' + Math.random(); return false">Reload Image</a>
            </td>

		</tr>
        
        <tr>
        	<td colspan="2"> <input type="text" name="captcha_code" size="10" maxlength="6" /></td>
                
            <!-- <td colspan="2" align="center"><input type="submit" value="Submit" name="btnSubmit" id="btnSubmit"/></td> --> 
		</tr>
        
        <tr height="30"><td>&nbsp;</td></tr>
        
        <tr>
            <td colspan="2" align="center"><input type="submit" value="Submit" name="btnSubmit" id="btnSubmit"/></td> 
		</tr>
	</table>
	</form>
</body>
</html>
