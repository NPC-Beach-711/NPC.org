<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">




<?php
$ip = "";
$country_name = '';
$city_name = "";
$latitude = "";
$longitude = "";
$timezone = "";

function getUserIP()
{
    // Get real visitor IP behind CloudFlare network
    if (isset($_SERVER["HTTP_CF_CONNECTING_IP"])) {
              $_SERVER['REMOTE_ADDR'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
              $_SERVER['HTTP_CLIENT_IP'] = $_SERVER["HTTP_CF_CONNECTING_IP"];
    }
    $client  = @$_SERVER['HTTP_CLIENT_IP'];
    $forward = @$_SERVER['HTTP_X_FORWARDED_FOR'];
    $remote  = $_SERVER['REMOTE_ADDR'];

    if(filter_var($client, FILTER_VALIDATE_IP))
    {
        $ip = $client;
    }
    elseif(filter_var($forward, FILTER_VALIDATE_IP))
    {
        $ip = $forward;
    }
    else
    {
        $ip = $remote;
    }

    return $ip;
}

// function getVisIpAddr() {

//     if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
//         return $_SERVER['HTTP_CLIENT_IP'];
//     }
//     else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
//         return $_SERVER['HTTP_X_FORWARDED_FOR'];
//     }
//     else {
//         return $_SERVER['REMOTE_ADDR'];
//     }
// }

$ip = getUserIP();

if($ip){

$ipdat = @json_decode(file_get_contents(
    "http://www.geoplugin.net/json.gp?ip=" . $ip));

    $country_name = $ipdat->geoplugin_countryName;
    $city_name = $ipdat->geoplugin_city;
    $latitude = $ipdat->geoplugin_latitude;
    $longitude = $ipdat->geoplugin_longitude;
    $timezone = $ipdat->geoplugin_timezone;
}
//$dataJson = json_encode($data);
?>

<!doctype html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<meta name="generator" content="Adobe Dreamweaver" />
		<title>NPC CCUS & Infrastructure studies</title>
		<meta name="author" content="Arthur Cadeaux" />
    <style type="text/css">
    a:link {
    text-decoration: none;
}
a:visited {
    text-decoration: none;
}
a:hover {
    text-decoration: none;
}
a:active {
    text-decoration: none;
}
    </style>
	</head>

	<body>

<table width="800" border="0" cellspacing="2" cellpadding="0">
<tr>
				<td>
				  <div align="center">
		        <h2><b><font size="+2 ">National Petroleum Council</font></b>                </h2>
		        <h3><strong><font size="+2">EMBARGOED DRAFT REPORTS</font></strong>
					<br>
					of the NPC Committees on</font></h3>
                <h2>Carbon Capture, Use, and Storage<br>
                  <font>and<br>
                  U.S. Oil and Natural Gas Transportation Infrastructure</font></h2>
                <p><strong>These materials embargoed for publication or broadcast<br>
                prior to consideration by the NPC on Thursday, December 12.</strong></p>
<p><strong>All materials are .pdf</strong></p>
				    <hr color="#003399">
				  </div>
</tr>

    </table>


                <table width="800" border="0" cellspacing="2" cellpadding="6">
<tr>
				<td width="357"><h3 align="center"><strong><em>Meeting the Dual Challenge:<br>
			    A Roadmap to At-Scale Deployment of <br>
			    Carbon Capture, Use, and Storage <br>
			    in the United States</em></strong></h3>
					<p><a href="../PFR120619/CCUS-Summary-120619.pdf" target="new">Summary</a> (updated December 6)<br />

										  • Transmittal letter to the Secretary of Energy<br>
										  • Report Outline <br />
											• Preface<br />
					• Executive Summary<br />
					• Roadmap to At-Scale Deployment<br />
					• Full list of study recommendations
                  </p>

									   <p><strong>Part I – CCUS Deployment At-Scale</strong></p>
									   <p><a href="../PFR120619/NPC_CCUS-Chap_1-112219.pdf" target="new">Chapter 1 – The Role of CCUS in the Future Energy Mix</a></p>

                  <p><a href="../PFR120619/NPC_CCUS-Chap_2-112219.pdf" target="new">Chapter 2 – CCUS Supply Chains and Economics</a></p>
                  <p><a href="../PFR120619/NPC_CCUS-Chap_3-112219.pdf" target="new">Chapter 3 – Policy, Regulatory, and Legal Enablers</a></p>
                                      <p><a href="../PFR191122/NPC_CCUS-Chap_4-112219.pdf" target="new">Chapter 4 – Stakeholder Engagement</a></p>

                                      <p><strong>Part II – CCUS Technologies</strong> </p>
                                      <p><a href="../PFR120619/NPC_CCUS_Techintro-112219.pdf" target="new">Technology Introduction</a></p>

					<p><a href="../PFR120619/NPC_CCUS-Chap_5-112219.pdf" target="new">Chapter 5 – CO<sub>2</sub> Capture</a></p>
                  <p><a href="../PFR120619/NPC_CCUS-Chap_6-112219.pdf" target="new">Chapter 6 – CO<sub>2</sub> Transport</a></p>

                  <p align="left"><a href="../PFR120619/NPC_CCUS-Chap_7-112219.pdf" target="new">Chapter 7 – CO<sub>2</sub> Geologic Storage</a></p>

                  <p align="left"><a href="../PFR120619/NPC_CCUS-Chap_8-112219.pdf" target="new">Chapter 8 – CO<sub>2</sub> Enhanced Oil Recovery</a></p>

                  <p align="left"><a href="../PFR120619/NPC_CCUS-Chap_9-112219.pdf" target="new">Chapter 9 – CO<sub>2</sub> Use Technology</a></p>

  <p align="left"><a href="../PFR120619/NPC_CCUS_Appendix_A-112219.pdf" target="new">Appendix A – Request Letter and Description of the NPC</a></p>

                  <p align="left"><a href="../PFR120619/NPC_CCUS_Appendix_B-112219.pdf" target="new">Appendix B – Study Group Rosters</a></p>
                  <p align="left"><a href="../PFR120619/NPC_CCUS_Appendix_C-112219.pdf" target="new">Appendix C – CCUS Case Project Studies</a></p>
                  <p align="left"><a href="../PFR120619/NPC_CCUS_Appendix_D-112219.pdf" target="new">Appendix D – ERM Memo – Economic Impacts of CCUS Deployment</a></p>
                  <p align="left"><a href="../PFR120619/NPC_CCUS_Appendix_E-112219.pdf" target="new">Appendix E – Mature CO<sub>2</sub> Capture Technologies</a> </p>
                  <p align="left"><a href="../PFR120619/NPC_CCUS_Appendix_F-112219.pdf" target="new">Appendix F – Emerging CO<sub>2</sub> Capture Technologies</a></p>
                  <p align="left"><a href="../PFR120619/NPC_CCUS_Appendix_G-112219.pdf" target="new">Appendix G – CO<sub>2</sub> EOR Case Studies</a> </p>
                  <p align="left"><a href="../PFR120619/NPC_CCUS_Appendix_H-112219.pdf">Appendix H – CO<sub>2</sub> EOR Economic Factors and Considerations</a></p>
                  <p><a href="../PFR120619/NPC_CCUS_List-Topic-Papers-112219.pdf" target="new">List of Topic Papers</a></p>
                  <p align="left"></p>
    <p align="left">                                    <p align="left">&nbsp;</p></td>
				<td width="356" valign="top"><h3 align="center"><em><strong>Dynamic Delivery –</strong></em><strong><br />
	            <em>America&rsquo;s Evolving Oil and Natural Gas Transportation Infrastructure<br>
	            <br>
	            </em></strong>			    </h3>
				  <p><a href="../PFR120619/Infra-Summary-120619.pdf" target="new">Summary</a> (updated December 6)<br>
			    • Transmittal letter to the Secretary of Energy<br>
• Report Outline <br />
• Preface<br />
• Executive Summary</p>
                <p><a href="../PFR120619/NPC_Infra-Chap_1-112619.pdf" target="new">Chapter 1 – Supply and Demand</a></p>
                <p><a href="../PFR120619/NPC_Infra-Chap_2-112619.pdf" target="new">Chapter 2 – Infrastructure Resiliency, Mapping, and Analysis</a></p>
                <p><a href="../PFR120619/NPC_Infra-Chap_3-112619.pdf" target="new">Chapter 3 – Permitting, Siting, and Community Engagement</a></p>
                <p><a href="../PFR120619/NPC_Infra-Chap_4-112619.pdf" target="new">Chapter 4 – Technology Advancement and Deployment</a></p>
                <p><a href="../PFR120619/NPC_Infra-Appendix_A-Request_ltr-112619.pdf" target="new">Appendix A – Request Letter and Description of NPC</a></p>
                <p><a href="../PFR120619/NPC_Infra-Appendix_B-Rosters-112619.pdf" target="new">Appendix B – Study Group Rosters</a></p>
                <p><a href="../PFR120619/NPC_Infra-Appendix_C-Topic_Papers-112619.pdf" target="new">Appendix C – List of Topic Papers</a></p>
                <p align="left"></p>
                <p>&nbsp;</p></td>
</tr>
    </table>
</body>

</html>
