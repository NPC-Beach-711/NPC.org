<?php
require_once('phpmailer/class.phpmailer.php');

if (isset($_POST['email'])) {
	$root_url = "http://www.npc.org";
	// If success, where do we direct the user?
	$thanks_page = "contact.php";

	$destination_array = array(
		"NPC" => "info@npc.org"
	);

	//default subject
	$subject = "Subject: NPC Feedback";

	//////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////
	//  SETUP
	//////////////////////////////////////////////////////////////////////
	$destination = "default"; // optional destination specification must be one of named array above. 
	if ($_REQUEST['message_destination']) {
		$destination = $_REQUEST['message_destination'];
	}
	$mailto = $destination_array[$destination];
	$name = $_REQUEST['name'];
	$email = $_REQUEST['email']; // 'name' of the email provided in the form.
	//  Check to see if this is the developer testing the form.
	// if ($email == $devmail) {
	// 	$mailto = $devmail;
	// } 
	$message = $_REQUEST['comments']; // 'name' in the form's message field
	if ($_REQUEST['type']) {
		$subject = $subject . " - " . $_REQUEST['type']; // 'subject' of this contact email.
	}
	$message = $message;
	// $validation_key = $_REQUEST['valid8'];
	// $validation_given = $_REQUEST['sentient'];
	// setcookie("message", $message, time()+3); 
	// setcookie("email", $email, time()+3);
	// setcookie("destination", $destination, time()+3);
	//print_r($_REQUEST);
	//exit;
	//////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////
	//  FUNCTIONS
	//////////////////////////////////////////////////////////////////////
	function bounce_back($flash, $message, $email)
	{
		$bounce = getenv("HTTP_REFERER");
		setcookie("flash", $flash, time() + 3);
		header("Location: $bounce");
	}
	//////////////////////////////////////////////////////////////////////
	// ULTIMATE EMAIL VALIDATOR.
	//////////////////////////////////////////////////////////////////////
	function checkEmail($email)
	{
		if (preg_match("^[a-zA-Z0-9_]+@[a-zA-Z0-9\-]+\.[a-zA-Z0-9\-\.]+$]", $email)) {
			return FALSE;
		}

		// First, we check that there's one @ symbol, and that the lengths are right
		if (!preg_match("^[^@]{1,64}@[^@]{1,255}$", $email)) {
			// Email invalid because wrong number of characters in one section, or wrong number of @ symbols.
			return false;
		}
		// Split it into sections to make life easier
		$email_array = explode("@", $email);
		//makes sure there is only one email address in here.
		if (sizeof($email_array) > 2) {
			return false;
		}
		// inspect the name portion of the email address.
		$local_array = explode(".", $email_array[0]);
		for ($i = 0; $i < sizeof($local_array); $i++) {
			if (!preg_match("^(([A-Za-z0-9!#$%&'*+/=?^_`{|}~-][A-Za-z0-9!#$%&'*+/=?^_`{|}~\.-]{0,63})|(\"[^(\\|\")]{0,62}\"))$", $local_array[$i])) {
				return false;
			}
		}
		// insprect the domain portion of the email address.
		if (!preg_match("^\[?[0-9\.]+\]?$", $email_array[1])) {
			// Check if domain is IP. If not, it should be valid domain name
			$domain_array = explode(".", $email_array[1]);
			if (sizeof($domain_array) < 2) {
				return false; // Not enough parts to domain
			}
			for ($i = 0; $i < sizeof($domain_array); $i++) {
				if (!preg_match("^(([A-Za-z0-9][A-Za-z0-9-]{0,61}[A-Za-z0-9])|([A-Za-z0-9]+))$", $domain_array[$i])) {
					return false;
				}
			}
		}
		// CHECK THAT THE DOMAIN IS LEGIT, REGISTERED AND LISTENING ON P 25.
		list($Username, $Domain) = explode("@", $email);

		if (getmxrr($Domain, $MXHost)) {
			return TRUE;
		} else {
			if (fsockopen($Domain, 25, $errno, $errstr, 30)) {
				return TRUE;
			} else {
				return FALSE;
			}
		}
	}
	//////////////////////////////////////////////////////////////////////
	// QUICK BOT DETECTION FORM VALIDATOR
	//////////////////////////////////////////////////////////////////////
	function checkValidation($validation_key, $validation_given)
	{
		if ($validation_key == "") {
			return FALSE;
		}
		if ($validation_key == $validation_given) {
			return TRUE;
		} else {
			return FALSE;
		}
	}

	function isValidEmail($email)
	{
		return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
	}


	function mailsendtosmtp($Subject, $Message, $SendEmail, $name)
	{

		$mail = new PHPMailer();
		$mail->isSMTP();

		//$mail->PROTOCOL = "sendmail";
		$mail->Host = 'npc-org.mail.protection.outlook.com';
		$mail->SMTPAuth = true;
		$mail->Port = '';
		$mail->Username = 'noreply@npc.org';
		$mail->Password = 'Z2NG-3PXM-4Y79';
		$mail->SMTPSecure = 'TLS';
		$mail->SMTPDebug = 1;
		$mail->CharSet = "UTF-8";
		//$mail->AddReplyTo($SendEmail, $name);
		$mail->SetFrom($SendEmail, $name);
		//$mail->AddCC("dhaval1989@gmail.com", "Dhaval");
		$mail->AddAddress('info@npc.org', 'NPC');

		$mail->Subject = $Subject;

		$msgBody = $Message;

		$mess = $msgBody;
		$mail->MsgHTML($mess);

		if (!$mail->Send()) {
			echo "Mailer Error: " . $mail->ErrorInfo;
			exit;
			return FALSE;
		} else {
			return TRUE;
		}
	}

	if (isValidEmail($email) == FALSE) {
		//echo " ggg ";
		//exit;
		$msg = "<p style='color:red;'>Please enter a valid email address.</p>";
		//bounce_back("Please enter a valid email address." , $message, $email);	
	} elseif (empty($message) || empty($name) || empty($email)) {
		//echo " ffff ";
		//exit;
		$msg = "<p style='color:red;'>Name and Email and Feedback Fields are Required.</p>";
		//bounce_back("Email AND Message Fields are Required.", $message, $email);
	} else {
		//echo " sss ";
		//exit;
		mailsendtosmtp($subject, $message, $email, $name);
		
		//mail($destination_array['NPC'], $subject, $message, "From: $email");
		//mail("dhaval1989@gmail.com", $subject, $message, "From: $email");
		// mail( $destination_array['Cassie Lauterette'], $subject,$message, "From: $email" );
		// mail( $destination_array['Jeff Lauterette'], $subject,$message, "From: $email" );
		//header( "Location: http://www.npc.org/view.html" );
		$msg = "<p style='color:green;'>Your mail has been sent.  Thank you for your feedback.</p>";
		//return true;
	}

}



?>


<HTML>

<HEAD>
	<meta http-equiv="content-type" content="text/html;charset=iso-8859-1">
	<TITLE>Feedback Form Demo</TITLE>
	<meta name="author" content="Arthur Cadeaux">
	<meta name="generator" content="Adobe GoLive">
</HEAD>

<BODY link="#0000FF" vlink="#0000FF" alink="#FF0000" bgcolor="#FFFFFF">
	<div align="left">
		<table border="0" cellpadding="0" cellspacing="2" width="540">
			<tr height="60">
				<td width="536" height="60" valign="top">
					<div align="center">
						<img src="Contact-Us.gif" width="139" height="40" border="0">
					</div>
				</td><s></s>
			</tr>
			<tr>
				<td width="536">
					<div align="center">
						<p align="center">Please use the following form to send us a comment or send e-mail to <a style="text-decoration:none;" href="mailto:acadeaux@npc.org">info@npc.org</a>.</p>
					</div>
				</td>
			</tr>
		</table>
	</div>
	<FORM method=post action="contact.php">
		<table border="0" cellpadding="0" cellspacing="2" width="540">
			<tr>
				<td>
					<div align="center">
						<table>

							<tr>
								<td align="center" colspan="2"><?php echo $msg; ?></td>

							</tr>
							<tr>
								<td align="right"><b>Name:</b></td>
								<td><input name="name" value="<?php echo $name; ?>" size=50></td>
							</tr>
							<tr>
								<td align="right"><b>E-mail address:</b></td>
								<td><input name="email" value="<?php echo $email; ?>" size=50></td>
							</tr>
							<tr>
								<td align="right"><b>Subject Matter:</b></td>
								<td><select name="type" size="1">
										<option>Comment</option>
										<option>Question</option>
										<option>Suggestion</option>
										<option>Other</option>
									</select></td>
							</tr>
							<tr>
								<td valign="top" align="right"><b>Feedback:</b></td>
								<td><textarea name="comments" rows=5 cols=50 wrap=physical><?php echo $message; ?></textarea></td>
							</tr>
							<tr>
								<td colspan=2 align=center></td>
							</tr>
							<tr>
								<td colspan=2 align=center><input type=submit value="Submit"> <input type=reset value="Reset"></td>
							</tr>
						</table>
					</div>
				</td>
			</tr>
		</table>
	</FORM>
</BODY>

</HTML>