<?
   $mailbox = $HTTP_GET_VARS['mailbox'];
   $msg = $HTTP_GET_VARS['msg'];
   $part = $HTTP_GET_VARS['part'];

   if(!$mailbox) {
	echo "Mailbox name missing from request.";
	exit();
   } else if (!$msg || $msg < 0) {
	echo "Illegal Message Number Supplied.";
	exit();
   } else if (!$part) {
	echo "Illegal Message Part Supplied.";
	exit();
   }

   include "shared.php";
   include "bodypart.php";

   $fullpath = $server . $mailbox;
   $mbox = imap_open($fullpath, "anonymous", "foo");

   $struct = imap_fetchstructure($mbox, $msg, FT_UID);

   $data = get_part_data($mbox, $msg, $part, $struct);
   $this_struct = get_part_structure($mbox, $msg, $part, $struct);

   $ContentType = strtolower(get_mime_type($this_struct));
   $strFileName = get_part_filename($this_struct);

   header ("Content-Type: $ContentType");
   header ("Content-Disposition: inline; filename=$strFileName");    

   echo $data;

?>