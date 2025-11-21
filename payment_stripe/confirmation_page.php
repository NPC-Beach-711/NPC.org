<?php 

session_start(); 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml"><!-- InstanceBegin template="/Templates/main_template.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
<meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
<link rel="shortcut icon" href="favicon.ico" />
<!-- InstanceBeginEditable name="doctitle" -->
<title>Npc Payment Payment Confirmation</title>
<!-- InstanceEndEditable -->
<link href="https://www.midatlanticconsulting.com/css/mac_dc_va_md_wv.css" rel="stylesheet" type="text/css" />

<!-- InstanceBeginEditable name="head" --><!-- InstanceEndEditable --><!-- InstanceParam name="News" type="boolean" value="false" --><!-- InstanceParam name="class" type="text" value="" -->
</head>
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
        <h1>Confirmation</h1>
        <div >
        
<script language="javascript">
	function  gotoPage(result)
	{
		if(result==0)
		{
			window.location="index.php"
		}
		else
		{
			window.location="index.php"
		}
	}
	</script>
<?php
// include("securimage.php");
// $img = new Securimage();
// $valid = $img->check($_POST['captcha_code']);
        
  // sk_live_ueswj8pNFf051HRXjXs5qP2a000oN9V6wY
  // sk_test_51GxyrgFnaudJmGXyFPq28N6vAKYOChMgIMJo4VbiMY91LuAnkcIAqkh2TS18lhn3mrMGOkPMo8im1wE3Q0zhvHW500g4CUCnua
  // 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
$STRIPE_API_KEY = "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";
      //  $STRIPE_API_KEY = "sk_test_51GxyrgFnaudJmGXyFPq28N6vAKYOChMgIMJo4VbiMY91LuAnkcIAqkh2TS18lhn3mrMGOkPMo8im1wE3Q0zhvHW500g4CUCnua";

// if($valid == false) 
// {
//    echo "<br><br><center>Sorry, the code you entered was invalid.  <a href=\"javascript:history.go(-1)\">Go back</a> to try again.</center>";
// } 
// else
// {


$payment_id = $statusMsg = ''; 
$ordStatus = 'error'; 
 //print_r($_POST);
        //exit;
// Check whether stripe token is not empty 
if(!empty($_POST['stripeToken'])){ 
     
    // Retrieve stripe token, card and user info from the submitted form data 
    $token  = $_POST['stripeToken']; 
    $name = $_POST['FirstName']; 
	$compnayName = $_POST["CompanyName"];
    $email = $_POST['Email']; 
	$phone = $_POST['Phone'];
	$invoice = $_POST['Invoice'];
	$zip = $_POST['Zip'];
    $card_number = $_POST['CreditCard']; 
    $card_exp_month = $_POST['month']; 
    $card_exp_year = $_POST['year']; 
    $card_cvc = $_POST['Security']; 
	$amount = $_POST['Amount'];
     
    // Include Stripe PHP library 
    //require_once 'stripe-php/init.php'; 
    //
	require_once '../stripe_vendor/autoload.php';
    
    // Set API key 
    // \Stripe\Stripe::setApiKey
    \Stripe\Stripe::setApiKey($STRIPE_API_KEY); 
     
    // Add customer to stripe 
    $customer = \Stripe\Customer::create(array( 
        'email' => $email, 
        'source'  => $token,
    	'name'=> $name,
    	'phone'=> $phone,
    	'metadata' => array( 
            'zip' => $zip,
        	'organization'=>$compnayName,
        )
    )); 
      
    // Unique order ID 
     $orderID = strtoupper(str_replace('.','',uniqid('', true))); 
     //exit;
    // Convert price to cents 
    $amount = ((int)str_replace( ",", "", $amount)*100);
     
    // Charge a credit or a debit card 
    $charge = \Stripe\Charge::create(array( 
        'customer' => $customer->id, 
        'amount'   => $amount, 
        'currency' => "USD", 
        'description' => "Invoice Id : ".$invoice, 
        'metadata' => array( 
            'order_id' => $orderID,
        	'Invoice'=> $invoice,
        ) 
    )); 
     
    // Retrieve charge details 
    $chargeJson = $charge->jsonSerialize(); 
    // Check whether the charge is successful 
    if($chargeJson['amount_refunded'] == 0 && empty($chargeJson['failure_code']) && $chargeJson['paid'] == 1 && $chargeJson['captured'] == 1){ 
        // Order details  
        $transactionID = $chargeJson['balance_transaction']; 
        $paidAmount = $chargeJson['amount']; 
        $paidCurrency = $chargeJson['currency']; 
        $payment_status = $chargeJson['status'];
    	$receipt_url = $chargeJson['receipt_url'];
         
        // If the order is successful 
        if($payment_status == 'succeeded'){ 
            echo $ordStatus = 'success'."<br>"; 
            echo $statusMsg = 'Your Payment has been Successful!'."<br>"; 
        	echo "<br>Order Id:".$orderID."<br>"; //Transactionid 4
        	echo "<br>Invoice Id:".$invoice."<br>"; //Transactionid 4
			echo "<br>Transaction Id:".$transactionID."<br>"; //Transactionid 4
        	echo "<br>Reciept Url: <a target='_blank' href=".$receipt_url.">Click here</a><br>";  //Transactionid 4
        
			//echo "<h2>Authorization Code:".$response_array[4]."</h2><br><br>"; //authorization Code 6

// $result=$response_array[6];
// if($result=0)
// {
// 	echo "<input type='button' value='Try Again' id='btnReturn' onClick='gotoPage(".$result.")' />";
// }
// else
// {
// 	echo "<input type='button' value='Start Over' id='btnReturn' onClick='gotoPage(".$result.")' />";
	
// }
        
        
        }else{ 
           echo  $statusMsg = "Your Payment has Failed!"; 
        	echo "<input type='button' value='Try Again' id='btnReturn' onClick='gotoPage(1)' />";
        } 
    }else{ 
        //print '<pre>';print_r($chargeJson); 
        echo $statusMsg = "Transaction has been failed!"; 
    echo "<input type='button' value='Try Again' id='btnReturn' onClick='gotoPage(1)' />";
    } 
}else{ 
    echo $statusMsg = "Error on form submission."; 
 echo "<input type='button' value='Try Again' id='btnReturn' onClick='gotoPage(1)' />";
} 
//}





//$Invoice=$_SESSION['Invoice'];

//$FirstName=$_SESSION['FirstName'];
//$LastName=$_SESSION['LastName'];
//$Amount=$_SESSION['Amount'];
//$CreditCard=$_SESSION['CreditCard'];
//$Security=$_SESSION['Security'];
//$Month=$_SESSION['Month'];
//$Year=$_SESSION['Year'];
//$Account=$_SESSION['Account'];
//$Address=$_SESSION['Address'];
//$City=$_SESSION['City'];
//$State=$_SESSION['State'];
//$Zip=$_SESSION['Zip'];

// $exp_date= $_POST['Month'].$_POST['Year'];
// //$post_url = "https://test.authorize.net/gateway/transact.dll";
// $post_url = "https://secure.authorize.net/gateway/transact.dll";

// $post_values = array(
// #"x_login"			=> "2Sht9m67PD",
// #	"x_tran_key"		=> "35J2rq5d6LtJ2Yg6",
// 	"x_login"			=> "atlantic53",
// 	"x_tran_key"		=> "6h9A858WVuU5rL6k",
// 	"x_version"			=> "3.1",
// 	"x_delim_data"		=> "TRUE",
// 	"x_delim_char"		=> "|",
// 	"x_relay_response"	=> "FALSE",
// 	"x_type"			=> "AUTH_CAPTURE",
// 	"x_method"			=> "CC",
	
// 	"x_card_num"		=> $_POST['CreditCard'],
// 	"x_exp_date"		=> $_POST['exp_date'],
// 	"x_card_code"		=> $_POST['Security'],
// 	"x_amount"			=> $_POST['Amount'],
// 	"x_description"		=> "Online Payment from Website",

// 	"x_first_name"		=> $_POST['FirstName'],
// 	"x_last_name"		=> $_POST['LastName'],
// 	"x_company" 		=> $_POST['CompanyName'],
// 	"x_address"			=> $_POST['Address'],
// 	"x_state"			=> $_POST['State'],
// 	"x_city"			=> $_POST['City'],
// 	"x_zip"				=> $_POST['Zip'],
// 	"x_country"			=> $_POST['Country'],
	
// 	"x_invoice"			=> $_POST['Invoice'],
// 	"x_email"			=> $_POST['Email'],
// 	"x_phone"			=> $_POST['Phone'],
// 	"x_fax"				=> $_POST['Fax'],
// 	"x_comments"		=> $_POST['Comments']
// 	);
// //var_dump($post_values);
// $post_string = "";
// foreach( $post_values as $key => $value )
// 	{ $post_string .= "$key=" . urlencode( $value ) . "&"; }
// $post_string = rtrim( $post_string, "& " );

// 	$request = curl_init($post_url); // initiate curl object
// 	curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
// 	curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
// 	curl_setopt($request, CURLOPT_POSTFIELDS, $post_string); // use HTTP POST to send form data
// 	curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment this line if you get no gateway response.
// 	$post_response = curl_exec($request); // execute curl post and store results in $post_response
// 	curl_close ($request); // close curl object
// //var_dump($post_response);
// $response_array = explode($post_values["x_delim_char"],$post_response);

// echo "<br><h2>".$response_array[3]."</h2>";
// echo "<br><h2>Transaction Id:".$response_array[6]."</h2><br>"; //Transactionid 4
// echo "<h2>Authorization Code:".$response_array[4]."</h2><br><br>"; //authorization Code 6

// $result=$response_array[6];
// if($result=0)
// {
// 	echo "<input type='button' value='Try Again' id='btnReturn' onClick='gotoPage(".$result.")' />";
// }
// else
// {
// 	echo "<input type='button' value='Start Over' id='btnReturn' onClick='gotoPage(".$result.")' />";
	
// }
// }
?>
        </div>
      <!-- InstanceEndEditable -->
       
    </div>
    <div class="breaker"></div>
    </div>
  </div>
</div>

</body>
<!-- InstanceEnd --></html>
