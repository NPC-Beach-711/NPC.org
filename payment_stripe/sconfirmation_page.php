<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" 
  "http://www.w3.org/TR/html4/loose.dtd">
<HTML lang='en'>
<HEAD>
	<TITLE> Confirmation Page </TITLE>
	<script language="javascript">
	function  gotoPage(result)
	{
		if(result==0)
		{
			window.location="PaymentForm.php"
		}
		else
		{
			window.location="index.php"
		}
	}
	</script>
</HEAD>
<BODY>

<?PHP

session_start();

include("securimage.php");
$img = new Securimage();
$valid = $img->check($_POST['captcha_code']);

if($valid == false) 
{
   echo "<br><br><center>Sorry, the code you entered was invalid.  <a href=\"javascript:history.go(-1)\">Go back</a> to try again.</center>";
} 
else 
{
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

$exp_date= $_SESSION['Month'].$_SESSION['Year'];
$post_url = "https://test.authorize.net/gateway/transact.dll";
$post_values = array(
	"x_login"			=> "2Sht9m67PD",
	"x_tran_key"		=> "35J2rq5d6LtJ2Yg6",
	"x_version"			=> "3.1",
	"x_delim_data"		=> "TRUE",
	"x_delim_char"		=> "|",
	"x_relay_response"	=> "FALSE",
	"x_type"			=> "AUTH_CAPTURE",
	"x_method"			=> "CC",
	
	"x_card_num"		=> $_SESSION['CreditCard'],
	"x_exp_date"		=> $exp_date,
	"x_card_code"		=> $_SESSION['Security'],
	"x_amount"			=> $_SESSION['Amount'],
	"x_description"		=> "Online Payment from Website",

	"x_first_name"		=> $_SESSION['FirstName'],
	"x_last_name"		=> $_SESSION['LastName'],
	"x_address"			=> $_SESSION['Address'],
	"x_state"			=> $_SESSION['State'],
	"x_zip"				=> $_SESSION['Zip']
);
$post_string = "";
foreach( $post_values as $key => $value )
	{ $post_string .= "$key=" . urlencode( $value ) . "&"; }
$post_string = rtrim( $post_string, "& " );

	$request = curl_init($post_url); // initiate curl object
	curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
	curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)
	curl_setopt($request, CURLOPT_POSTFIELDS, $post_string); // use HTTP POST to send form data
	curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment this line if you get no gateway response.
	$post_response = curl_exec($request); // execute curl post and store results in $post_response
	curl_close ($request); // close curl object

$response_array = explode($post_values["x_delim_char"],$post_response);

echo "<br><h2>".$response_array[3]."</h2>";
echo "<br><h2>Transaction Id:".$response_array[6]."</h2><br>"; //Transactionid 4
echo "<h2>Authorization Code:".$response_array[4]."</h2><br><br>"; //authorization Code 6

$result=$response_array[6];
if($result=0)
{
	echo "<input type='button' value='Try Again' id='btnReturn' onClick='gotoPage(".$result.")' />";
}
else
{
	echo "<input type='button' value='Return' id='btnReturn' onClick='gotoPage(".$result.")' />";
	
}
}
?>
</BODY>
</HTML>