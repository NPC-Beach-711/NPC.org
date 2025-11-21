<?php
	
	$root_url = "http://www.midatlanticconsulting.com";
	// If success, where do we direct the user?
	$thanks_page = "contact.php";
	// Who shall I mail the completed email to?
	//$mailto	=	"info@midatlanticconsulting.com" ;
	// Developer's email.  IF entered into form, developer's email gets all messages.
	
	//$devmail = "joe@techism.com";
	// destination_array is a named hash listing of people to whom the email may be sent.
	$destination_array = array (
          "NPC" => "info@npc.org"
	);
		
	//default subject
	$subject="Subject: NPC Feedback";
	
	//////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////
	//  SETUP
	//////////////////////////////////////////////////////////////////////
	$destination = "default"; // optional destination specification must be one of named array above. 
	if ($_REQUEST['message_destination']) {
		$destination = $_REQUEST['message_destination'];
	} 
	$mailto = $destination_array[$destination];
	$email = $_REQUEST['email'] ; // 'name' of the email provided in the form.
	//  Check to see if this is the developer testing the form.
	// if ($email == $devmail) {
	// 	$mailto = $devmail;
	// } 
	$message = $_REQUEST['comments']; // 'name' in the form's message field
	if ($_REQUEST['type']) {
		$subject = $subject." - ".$_REQUEST['type']; // 'subject' of this contact email.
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
	function bounce_back($flash, $message, $email) {
		$bounce = getenv("HTTP_REFERER");
		setcookie("flash", $flash, time()+3);
		header( "Location: $bounce");
	}
	//////////////////////////////////////////////////////////////////////
	// ULTIMATE EMAIL VALIDATOR.
	//////////////////////////////////////////////////////////////////////
	function checkEmail($email) {
		if(preg_match("^[a-zA-Z0-9_]+@[a-zA-Z0-9\-]+\.[a-zA-Z0-9\-\.]+$]", $email))  {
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
		} }
		// CHECK THAT THE DOMAIN IS LEGIT, REGISTERED AND LISTENING ON P 25.
	   list($Username, $Domain) = explode("@",$email);
	   
	   if(getmxrr($Domain, $MXHost)) 
	   {
		  return TRUE;
	   }
	   else 
	   {
		  if(fsockopen($Domain, 25, $errno, $errstr, 30)) 
		  {
			 return TRUE; 
		  }
		  else 
		  {
			 return FALSE; 
		  }
	   }
	}
	//////////////////////////////////////////////////////////////////////
	// QUICK BOT DETECTION FORM VALIDATOR
	//////////////////////////////////////////////////////////////////////
	function checkValidation($validation_key, $validation_given) {
		if ($validation_key == "") {
 			return FALSE;
		}
		if ($validation_key == $validation_given) {
 			return TRUE;
		}
		else {
			return FALSE;
		}
	}

	function isValidEmail($email){ 
		return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
	}

	if (isValidEmail($email) == FALSE) {
		echo " ggg ";
		//exit;
		bounce_back("Please enter a valid email address." , $message, $email);	
	} 
	elseif (empty($message)) {
		echo " ffff ";
		//exit;
		bounce_back("Email AND Message Fields are Required.", $message, $email);
	}
	else {
			echo " sss ";
		//exit;
			mail( $destination_array['NPC'], $subject,$message, "From: $email" );
			mail( "dhaval1989@gmail.com", $subject,$message, "From: $email" );
			// mail( $destination_array['Cassie Lauterette'], $subject,$message, "From: $email" );
			// mail( $destination_array['Jeff Lauterette'], $subject,$message, "From: $email" );
			header( "Location: http://www.npc.org/view.html" );
			return true;
  	} 
?>
