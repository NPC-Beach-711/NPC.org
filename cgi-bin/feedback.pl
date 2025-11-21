#!/usr/local/bin/perl

# feedback.pl Copyright (C) Sierra Kempster 1997.  All rights reserved.
# For more information, email darkmoon@lunamorena.net
# Free use and distribution is granted as long as this notice is intact.


# In the <BODY> Tag:
$background = "";
$bgcolor = "#FFFFFF";
$text = "#000000";
$link = "#0000FF";
$vlink = "#0000FF";
$alink = "#FF0000";

$title = "Feedback Form";                  # Title of resulting page
$sendto_name = "NPC";             # Webmaster's Name
$sendto_email = "info\@npc.org";     # Webmaster's Email address
$subject = "Feedback";                     # Subject line for email
$this_script = "http://www.npc.org/cgi-bin/feedback.pl"; # URL for this script
$return_url = "http://www.npc.org/view.html";    # URL to return to after script is run
$return_title = "NPC Main Page";                # Title of page to return to
$sendmail = "/usr/sbin/sendmail";          # Location of sendmail program

# Options for the different types of queries
@types = ("Comment","Question","Suggestion","Other");
$rows = 5;  # Number of rows in Comments text box
$cols = 50; # Number of columns in Comments text box

sub meta
{
  print <<EOF;  # Anthing in the <HEAD> tag goes here
EOF
}

sub header
{
  print <<EOF;  # Anything between <BODY> and start of script goes here

EOF
}

sub footer
{
  print <<EOF;  # Anything after the script goes here
EOF
}

#####################
# End Configuration #
#####################
$ver = 1.0;

&begin;
&parse_form;
if($name eq "")
{
  print"<center><B>Please enter your name.</CENTER></B><p>\n";
  &form;
  &end;
}
elsif($email eq "")
{
  print"<center><B>Please enter an email address.</CENTER></B><p>\n";
  &form;
  &end;
}
elsif($comments eq "")
{
  print"<center><B>Don't forget to include your comment!</CENTER></B><p>\n";
  &form;
  &end;
}
elsif($confirm)
{
  open(MAIL, "| $sendmail -t");
  print(MAIL "From: $name <$email>\n");
  print(MAIL "Subject: $subject - $type\n");
  print(MAIL "To: $sendto_name <$sendto_email>\n");
  print(MAIL "\n");
  print(MAIL "$comments\n");
  close(MAIL);
  print"Your mail has been sent.  Thank you for your feedback.<p>\n";
  print"Meanwhile, please return to <a href=\"$return_url\">$return_title</a>.<p>\n";
  &end;
}
else
{
  print"Your message:<p>\n";
  print"<BLOCKQUOTE><TT>\n";
  print"From: $name &lt;$email&gt;<br>\n";
  print"To: $sendto_name &lt;$sendto_email&gt;<br>\n";
  print"Subject: $subject - $type<br>\n";
  print"</TT><p>\n";
  print"<pre>\n";
  print"$comments<p>\n";
  print"</pre>\n";
  print"<CENTER>\n";
  print"<FORM method=post action=\"$this_script\">\n";
  print"<INPUT type=hidden name=name value=\"$name\">\n";
  print"<INPUT type=hidden name=email value=\"$email\">\n";
  print"<INPUT type=hidden name=type value=\"$type\">\n";
  print"<INPUT type=hidden name=comments value=\"$comments\">\n";
  print"Hit \"Confirm\" to send this message:<p>\n";
  print"<INPUT type=submit name=confirm value=\"Confirm\">\n";
  print"</FORM><P>\n";
  print"Or make any corrections here:<p>\n";
  print"</CENTER>\n";
  &form;
  print"<P>\n";
  &end;
}

###############
# Subroutines #
###############

sub parse_form
{
  read(STDIN, $buffer, $ENV{'CONTENT_LENGTH'});
  @pairs = split(/&/, $buffer);
  foreach $pair (@pairs)
  {
    ($name, $value) = split(/=/, $pair);
    $value =~ tr/+/ /;
    $value =~ s/%([a-fA-F0-9][a-fA-F0-9])/pack("C", hex($1))/eg;
    $value =~ s/~!/ ~!/g;
    $value =~ s/\r/\n/;
    $FORM{$name} = $value;
  }
  $name = "$FORM{'name'}";
  $email = "$FORM{'email'}";
  $type = "$FORM{'type'}";
  $comments = "$FORM{'comments'}";
  $confirm = "$FORM{'confirm'}";
}

sub form
{
  print"<FORM method=post action=\"$this_script\">\n";
  print"<CENTER><TABLE>\n";
  print"<TR>\n";
  print"<TD>Name:</td>\n";
  print"<TD><INPUT name=name value=\"$name\" size=30></TD>\n";
  print"</TR><TR>\n";
  print"<TD>Email address:</td>\n";
  print"<TD><INPUT name=email value=\"$email\" size=30></TD>\n";
  print"</TR><TR>\n";
  print"<TD>Type of Query:</TD>\n";
  print"<TD><SELECT name=type>\n";
  foreach $thing (@types)
  {
    if($thing eq $type)
    {
      print"<OPTION selected>$thing\n";
    }
    else
    {
      print"<OPTION>$thing\n";
    }
  }
  print"</SELECT></TD>\n";
  print"</TR><TR>\n";
  print"<TD colspan=2>Questions/Comments/Suggestions</TD>\n";
  print"</TR><TR>\n";
  print"<TD colspan=2 align=center><TEXTAREA name=comments rows=$rows cols=$cols wrap=physical>$comments</TEXTAREA></TD>\n";
  print"</TR><TR>\n";
  print"<TD colspan=2><INPUT type=checkbox name=confirm value=\".\"> Post without confirm</TD>\n";
  print"</TR><TR>\n";
  print"<TD align=center colspan=2><INPUT type=submit value=\"Submit\"> <INPUT type=reset value=\"Reset\"></TD>\n";
  print"</TR>\n";
  print"</TABLE></CENTER>\n";
  print"</FORM><P>\n";
}

sub begin
{
  print"Content-type:text/html\n\n";
  print"<HTML>\n<HEAD>\n";
  print"<TITLE>$title</TITLE>\n";
  print"<META name=\"generator\" content=\"feedback.pl v$ver (C) Sierra Kempster 1997.  All rights reserved.\">\n";
  &meta;
  print"</HEAD>\n";
  print"<BODY background=\"$background\" bgcolor=\"$bgcolor\" text=\"$text\" link=\"$link\" vlink=\"$vlink\" alink=\"$alink\">\n";
  &header;
}

sub end
{
  &footer;
  print"</BODY>\n</HTML>\n";
  exit;
}