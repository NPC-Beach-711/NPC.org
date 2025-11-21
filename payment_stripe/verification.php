<?php
//print_r($_POST);
$Invoice=$_POST['txtInvoice'];

$Amount=$_POST['txtAmount'];

$CreditCard=$_POST['txtCreditCard'];

$Security=$_POST['txtSecurity'];

$Month=$_POST['ddlMonth'];

$Year=$_POST['ddlYear'];

$exp_date= $Month."/".$Year;

$FirstName=$_POST['txtFname'];

 $CompanyName=$_POST['txtCname'];

// $LastName=$_POST['txtLname'];

// $CompanyName=$_POST['txtCname'];

// $Address=$_POST['txtAddress'];

// $City=$_POST['txtCity'];

// $State=$_POST['ddlState'];

$Zip=$_POST['txtZip'];

// $Country=$_POST['Country'];

$Email=$_POST['txtEmail'];
$Phone1=$_POST['txtPhone'];
// $Fax=$_POST['txtFax'];

// $Comments=$_POST['comments'];

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/main_template.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
<link rel="shortcut icon" href="favicon.ico" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>Npc Payment Review Order</title>
<!-- InstanceEndEditable -->

<link href="https://www.midatlanticconsulting.com/css/mac_dc_va_md_wv.css" rel="stylesheet" type="text/css" />

<!-- InstanceBeginEditable name="head" --><!-- InstanceEndEditable --><!-- InstanceParam name="News" type="boolean" value="false" --><!-- InstanceParam name="class" type="text" value="" -->


<!-- Stripe JavaScript library -->
<script src="https://js.stripe.com/v2/"></script>
<!-- jQuery is used only for this example; it isn't required to use Stripe -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
</head>
<?php 
// Stripe API configuration  
//$STRIPE_API_KEY = "sk_test_9vX3bPuhxz3Inh1Mkw2d6S9J004pRANRdO";
//pk_live_MlQ1ftqafYxJ5utxtAeDosAh00RwKhoG1u
//pk_test_51GxyrgFnaudJmGXywBO0VIUmeaMEJwx10VNcc7XuTLI8i8qb1LDLYNfGjepEXysG06EOsDFUaEvKaiRq4qrL770c00tKaf6Xj5
//pk_live_51GxyrgFnaudJmGXythILh2T61wyjRMuH8qLFUACaaUQoJwy2CW44KTJeqFVf7ifP2BMKgv7FBCfhcockTzShn5a900lhuEzfZb
//$STRIPE_PUBLISHABLE_KEY =  "pk_test_51GxyrgFnaudJmGXywBO0VIUmeaMEJwx10VNcc7XuTLI8i8qb1LDLYNfGjepEXysG06EOsDFUaEvKaiRq4qrL770c00tKaf6Xj5";
$STRIPE_PUBLISHABLE_KEY = "pk_live_51GxyrgFnaudJmGXythILh2T61wyjRMuH8qLFUACaaUQoJwy2CW44KTJeqFVf7ifP2BMKgv7FBCfhcockTzShn5a900lhuEzfZb";
        
?>
<body class="">
<div id="header">
  <?php //include_once("tpl_header.php"); ?>
<div id="container"> 
 <?php //include_once("tpl_quotes.php"); ?>
  <div id="bottom">
  <div class="inner" style="width:1200px;">
   <?php //include_once("tpl_sidebar.php"); ?>
    <div id="right">
      <div id="content"><!-- InstanceBeginEditable name="main_content" -->
        <h1>Review Payment</h1>
		<p>Your payment is not yet complete.  Please review the details below and submit this form to complete your payment.</p>
        <div >
    


<form method="post" id="form1" action="confirmation_page.php">

	<table>
    
    	<tr height="10"><td class="payment-status"></td></tr>
    	<tr height="10"><td></td></tr>
		<tr>
			<td><input name="Invoice" type="hidden" value="<?php echo $Invoice ?>" />Invoice No:</td>
			
            <td><?php echo $Invoice ?></td>
		</tr>
       
        <tr>
			<td><input name="Amount" type="hidden" value="<?php echo $Amount ?>" />Amount:$</td>
			<td><?php echo $Amount ?></td>
		</tr>
        
        <tr style: height="2"><td></td></tr>
        <tr >
          <td><h3 class="blue">CREDIT CARD INFORMATION</h3></td>
        </tr>
        
		<tr>
			<td><input name="CreditCard" type="hidden" value="<?php echo $CreditCard ?>" />Credit Card No:</td>
			<td><?php echo $CreditCard ?></td>
		</tr>
        
		<tr>
			<td><input name="Security" type="hidden" value="<?php echo $Security ?>" />Security Code:</td>
			<td><?php echo $Security ?></td>
		</tr>
       
		<tr>
			<td><input name="month" type="hidden" value="<?php echo $Month ?>" />
            <input name="year" type="hidden" value="<?php echo $Year ?>" />
            Expiration Date:</td>
			<td><?php echo $exp_date ?></td>
		</tr>
	
           
         <tr style: height="2"><td></td></tr>
        
        <tr >
          <td><h3 class="blue">CONTACT INFORMATION</h3></td>
        </tr>
    
    	<tr>
			<td><input name="FirstName" type="hidden" value="<?php echo $FirstName ?>" />Name:</td>
			<td><?php echo $FirstName ?></td>
		</tr>
    
    	<tr>
			<td><input name="CompanyName" type="hidden" value="<?php echo $CompanyName ?>" />Name:</td>
			<td><?php echo $CompanyName ?></td>
		</tr>
      
        <tr>
			<td><input name="Email" type="hidden" value="<?php echo $Email ?>" />Email Address:</td>
			<td><?php echo $Email ?></td>			
		</tr>
    
    	 <tr>
			<td><input name="Phone" type="hidden" value="<?php echo $Phone1 ?>" />Phone:</td>
			<td><?php echo $Phone1 ?></td>			
		</tr>
        
		<tr>
			<td><input name="Zip" type="hidden" value="<?php echo $Zip ?>" />Zip:</td>
			<td><?php echo $Zip ?></td>			
		</tr>

        <tr height="30"><td>&nbsp;</td></tr>
        
		<!--<tr>
        	<td colspan="2"><img id="captcha" src="securimage_show.php" alt="CAPTCHA Image" />
            <a href="#" onclick="document.getElementById('captcha').src = 'securimage_show.php?' + Math.random(); return false">Reload Image</a>
            </td>

		</tr>-->
        
       <!-- <tr>
        	<td colspan="2"> <input type="text" name="captcha_code" size="10" maxlength="6" /></td> -->
                
            <!-- <td colspan="2" align="center"><input type="submit" value="Submit" name="btnSubmit" id="btnSubmit"/></td> --> 
		<!-- </tr> -->
        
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
<script type="text/javascript">

// Set your publishable key
Stripe.setPublishableKey('<?php echo $STRIPE_PUBLISHABLE_KEY; ?>');

// Callback to handle the response from stripe
function stripeResponseHandler(status, response) {
	if (response.error) {
		// Enable the submit button
		$('#form1').removeAttr("disabled");
		// Display the errors on the form
		$(".payment-status").html('<p>'+response.error.message+'</p>');
	} else {
		var form$ = $("#form1");
		// Get token id
		var token = response.id;
    	//alert(token);
		// Insert the token into the form
		form$.append("<input type='hidden' name='stripeToken' value='" + token + "' />");
		// Submit form to the server
		form$.get(0).submit();
	}
}

$(document).ready(function() {
	// On form submit
	$("#form1").submit(function() {
    
		// Disable the submit button to prevent repeated clicks
		$('#btnSubmit').attr("disabled", "disabled");
		
		// Create single-use token to charge the user
		Stripe.createToken({
			number: "<?php echo $CreditCard ?>",
			exp_month: "<?php echo $Month ?>",
			exp_year: "<?php echo $Year ?>",
			cvc: "<?php echo $Security ?>"
		}, stripeResponseHandler);
		
		// Submit from callback
		return false;
	});
});


</script>
<script type="text/javascript">

</script>
</body>
<!-- InstanceEnd --></html>
