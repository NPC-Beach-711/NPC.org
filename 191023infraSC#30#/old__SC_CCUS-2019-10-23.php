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








<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<meta name="generator" content="Adobe GoLive" />
		<title>Carbon Capture, Utilization & Storage Study</title>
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
                <table width="720" border="0" cellspacing="2" cellpadding="0">
<tr>
				<td>
				  <div align="center">
		        <h2><b><font size="+2 " color="#003399">National Petroleum Council</font></b></h2>
		        <h2><font color="#003399">Carbon Capture, Use, and Storage Study</font></h2>
		        <p><strong><font size="+2" color="#003399">Materials for Study Committee Review<br />
					at the November 13 Committee Meeting</font></strong></p>
				  </div>
                  
                  <p align="left"><strong>Draft Report Materials</strong></p>
                                  <p><a href="2019-10-22_CCUS-Exec_Summary_NPCedit.pdf" target="new">Executive Summary</a> (.pdf)<br />
										  
										  • Report transmittal letter to the Secretary of Energy<br />
											• Preface<br />
					• Body of Executive Summary<br />
					• Roadmap to at-scale deployment<br />
					• Full list of study recommendations
                  </p>
									  
									   <p><a href="2019-10-22_CCUS-CH1-Landscape_NPCedit.pdf" target="new">Chapter 1 – The Role of CCUS in the Future Energy Mix</a> (.pdf)</p>

                  <p><a href="2019-10-22_CCUS-CH2-Supply_Chn_Econ-NPCedit.pdf" target="new">Chapter 2 – CCUS Supply Chains and Economics</a> (.pdf)
                                        
                                      
                  </p>
                  <p><a href="2019-10-22_CCUS-CH3-Policy_NPCedit.pdf" target="new">Chapter 3 – Policy, Regulatory, and Legal Enablers</a> (.pdf)
                                        
                                        
                                      </p>
                                      <p><a href="2019-10-22_CCUS-CH4-StkhldrEngage_NPCedits.pdf" target="new">Chapter 4 – Stakeholder Engagement</a> (.pdf)</p>
					
                                      <p><a href="2019-10-22_CCUS-TechIntro_Edited.pdf" target="new">Technology Introduction</a> (.pdf)</p>
                                    <p><a href="2019-10-22_CCUS-CH5-Capture_NPCedit.pdf" target="new">Chapter 5 – CO<sub>2</sub> Capture</a> (.pdf)
                                    
                                        
                                    </p>
                  <p><a href="2019-10-22_CCUS-CH6-Transport_NPCedit.pdf" target="new">Chapter 6 – CO<sub>2</sub> Transport</a> (.pdf)
                  </p>
                                    
                  <p align="left"><a href="2019-10-22_CCUS-CH7-Storage_SLBedit.pdf" target="new">Chapter 7 – CO<sub>2</sub> Geologic Storage</a> (.pdf)
                  </p>
                                    
                  <p align="left"><a href="2019-10-22_CCUS-CH8-EOR_NPCedit.pdf" target="new">Chapter 8 – CO<sub>2</sub> Enhanced Oil Recovery</a> (.pdf)
                                    </p>
                                    
                  <p align="left"><a href="2019-10-22_CCUS-CH9_NPCedit.pdf" target="new">Chapter 9 – Use Technology</a> (.pdf)</p>
                                    
  <p align="left"><a href="2019-10-23_CCUS-Appendix_A.pdf" target="new">Appendix A – Request Letter and Description of the NPC</a> (.pdf)</p>
                  
                  <p align="left"><a href="2019-10-24_CCUS-Appendix_B.pdf" target="new">Appendix B – Study Group Rosters</a> (.pdf)
                                      
                  </p>
                  <p align="left"><a href="2019-11-07_CCUS-Appendix_C.pdf" title="Appendix C" target="new">Appendix C – CCUS Project Summaries</a> (.pdf)</p>
                  <p align="left"><a href="2019-11-07_CCUS-Appendix_D.pdf" title="Appendix D" target="new">Appendix D – Mature CO<sub>2</sub> Capture Technologies</a> (.pdf)</p>
                  <p align="left"><a href="2019-11-07_CCUS-Appendix_E.pdf" title="Appendix E" target="new">Appendix E – Emerging CO<sub>2</sub> Capture Technologies</a> (.pdf)</p>
                  <p align="left"><a href="2019-11-07_CCUS-Appendix_F.pdf" title="Appendix F" target="new">Appendix F – CO<sub>2</sub> EOR Case Studies</a> (.pdf)</p>
                  <p align="left"><a href="2019-11-07_CCUS-Appendix_G.pdf" title="Appendix G" target="new">Appendix G – CO<sub>2</sub> EOR Economic Factors and Considerations</a> (.pdf)</p>
                  <p align="left"><a href="2019-11-07_CCUS-Appendix_H.pdf" title="Appendix H" target="new">Appendix H – ERM Memo</a> (.pdf)
                  
    <p align="left">&nbsp;</p></td>
</tr>
    </table>
	</body>

</html>