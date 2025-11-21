<?php
function OpenCon()
 {
 $dbhost = "localhost";
 $dbuser = "rakesh";
 $dbpass = "jbKvLG4MN7kg";
 $db = "npc";
 $conn = new mysqli($dbhost, $dbuser, $dbpass,$db) or die("Connect failed: %s\n". $conn -> error);
 
 return $conn;
 }
 
function CloseCon($conn)
 {
 $conn -> close();
 }
   
