<?php include_once "connection/header_toc.php"; ?>
		<csscriptdict>			<script><!--
CSInit = new Array;
function CSScriptInit() {if(typeof(skipPage) != "undefined") { if(skipPage) return; }idxArray = new Array;for(var i=0;i<CSInit.length;i++)	idxArray[i] = i;CSAction2(CSInit, idxArray);}
CSAg = window.navigator.userAgent; CSBVers = parseInt(CSAg.charAt(CSAg.indexOf("/")+1),10);
CSIsW3CDOM = ((document.getElementById) && !(IsIE()&&CSBVers<6)) ? true : false;
function IsIE() { return CSAg.indexOf("MSIE") > 0;}
function CSIEStyl(s) { return document.all.tags("div")[s].style; }
function CSNSStyl(s) { if (CSIsW3CDOM) return document.getElementById(s).style; else return CSFindElement(s,0);  }
CSIImg=false;
function CSInitImgID() {if (!CSIImg && document.images) { for (var i=0; i<document.images.length; i++) { if (!document.images[i].id) document.images[i].id=document.images[i].name; } CSIImg = true;}}
function CSFindElement(n,ly) { if (CSBVers<4) return document[n];	if (CSIsW3CDOM) {CSInitImgID();return(document.getElementById(n));}	var curDoc = ly?ly.document:document; var elem = curDoc[n];	if (!elem) {for (var i=0;i<curDoc.layers.length;i++) {elem=CSFindElement(n,curDoc.layers[i]); if (elem) return elem; }}	return elem;}
function CSGetImage(n) {if(document.images) {return ((!IsIE()&&CSBVers<5)?CSFindElement(n,0):document.images[n]);} else {return null;}}
CSDInit=false;
function CSIDOM() { if (CSDInit)return; CSDInit=true; if(document.getElementsByTagName) {var n = document.getElementsByTagName('DIV'); for (var i=0;i<n.length;i++) {CSICSS2Prop(n[i].id);}}}
function CSICSS2Prop(id) { var n = document.getElementsByTagName('STYLE');for (var i=0;i<n.length;i++) { var cn = n[i].childNodes; for (var j=0;j<cn.length;j++) { CSSetCSS2Props(CSFetchStyle(cn[j].data, id),id); }}}
function CSFetchStyle(sc, id) {	var s=sc; while(s.indexOf("#")!=-1) { s=s.substring(s.indexOf("#")+1,sc.length); if (s.substring(0,s.indexOf("{")).toUpperCase().indexOf(id.toUpperCase())!=-1) return(s.substring(s.indexOf("{")+1,s.indexOf("}")));}	return "";}
function CSGetStyleAttrValue (si, id) {	var s=si.toUpperCase();	var myID=id.toUpperCase()+":";	var id1=s.indexOf(myID);	if (id1==-1) return "";	s=s.substring(id1+myID.length+1,si.length);	var id2=s.indexOf(";");	return ((id2==-1)?s:s.substring(0,id2));}
function CSSetCSS2Props(si, id) {	var el=document.getElementById(id);	if (el==null) return;	var style=document.getElementById(id).style;	if (style) {		if (style.left=="") style.left=CSGetStyleAttrValue(si,"left");		if (style.top=="") style.top=CSGetStyleAttrValue(si,"top");		if (style.width=="") style.width=CSGetStyleAttrValue(si,"width");		if (style.height=="") style.height=CSGetStyleAttrValue(si,"height");		if (style.visibility=="") style.visibility=CSGetStyleAttrValue(si,"visibility");		if (style.zIndex=="") style.zIndex=CSGetStyleAttrValue(si,"z-index");	}}

function CSClickReturn () {	var bAgent = window.navigator.userAgent; 	var bAppName = window.navigator.appName;	if ((bAppName.indexOf("Explorer") >= 0) && (bAgent.indexOf("Mozilla/3") >= 0) && (bAgent.indexOf("Mac") >= 0))		return true; /* dont follow link */	else return false; /* dont follow link */}

function CSButtonReturn () { return !CSClickReturn(); }

CSIm=new Object();
function CSIShow(n,i) {	if (document.images) {		if (CSIm[n]) {			var img=CSGetImage(n);			if (img&&typeof(CSIm[n][i].src)!="undefined") {img.src=CSIm[n][i].src;}			if(i!=0) self.status=CSIm[n][3]; else self.status=" ";			return true;		}	}	return false;}
function CSILoad(action) {	im=action[1];	if (document.images) {		CSIm[im]=new Object();		for (var i=2;i<5;i++) {			if (action[i]!='') {CSIm[im][i-2]=new Image(); CSIm[im][i-2].src=action[i];}			else CSIm[im][i-2]=0;		}		CSIm[im][3] = action[5];	}}


CSStopExecution=false;
function CSAction(array) {return CSAction2(CSAct, array);}
function CSAction2(fct, array) { 	var result;	for (var i=0;i<array.length;i++) {		if(CSStopExecution) return false; 		var aa = fct[array[i]];		if (aa == null) return false;		var ta = new Array;		for(var j=1;j<aa.length;j++) {			if((aa[j]!=null)&&(typeof(aa[j])=="object")&&(aa[j].length==2)){				if(aa[j][0]=="VAR"){ta[j]=CSStateArray[aa[j][1]];}				else{if(aa[j][0]=="ACT"){ta[j]=CSAction(new Array(new String(aa[j][1])));}				else ta[j]=aa[j];}			} else ta[j]=aa[j];		}					result=aa[0](ta);	}	return result;}
CSAct = new Object;



























// --></script>		</csscriptdict>		<csactiondict>			<script><!--
CSInit[CSInit.length] = new Array(CSILoad,/*CMP*/'button5',/*URL*/'home1.gif',/*URL*/'home2.gif',/*URL*/'home3.gif','');
CSInit[CSInit.length] = new Array(CSILoad,/*CMP*/'button',/*URL*/'aboutnpc1.gif',/*URL*/'aboutnpc2.gif',/*URL*/'aboutnpc3.gif','');
CSInit[CSInit.length] = new Array(CSILoad,/*CMP*/'button2',/*URL*/'images/homegifs/members1.gif',/*URL*/'images/homegifs/members2.gif',/*URL*/'images/homegifs/members3.gif','');
CSInit[CSInit.length] = new Array(CSILoad,/*CMP*/'button3',/*URL*/'images/homegifs/reports1.gif',/*URL*/'images/homegifs/reports2.gif',/*URL*/'images/homegifs/reports3.gif','');
CSInit[CSInit.length] = new Array(CSILoad,/*CMP*/'button4',/*URL*/'images/homegifs/links1.gif',/*URL*/'images/homegifs/links2.gif',/*URL*/'images/homegifs/links3.gif','');
CSInit[CSInit.length] = new Array(CSILoad,/*CMP*/'button6',/*URL*/'images/homegifs/contact1.gif',/*URL*/'images/homegifs/contact2.gif',/*URL*/'images/homegifs/contact3.gif','');

// --></script>		</csactiondict>	</head>	<body class="setReturnIdtoc" id="" bgcolor="#003399" onLoad="CSScriptInit();" text="red" link="white" alink="white" vlink="yellow">		<div align="center">			<table border="0" cellpadding="0" cellspacing="2" width="120">				<tr>
					<td>
						<div align="center">
							<p><img src="images/homegifs/NPC-head.gif" width="140" height="75" border="0"></p>
						</div>
						<hr width="90" size="4" color="#FFFF00">
						<p><csobj w="100" h="20" t="Button" ht="home2.gif" cl="home3.gif"><a href="view.php" target="view" onmouseover="return CSIShow(/*CMP*/'button5',1)" onmouseout="return CSIShow(/*CMP*/'button5',0)" onclick="CSIShow(/*CMP*/'button5',2);return CSButtonReturn()"><img src="home1.gif" width="100" height="20" name="button5" border="0"></a></csobj><br>
							<csobj w="100" h="20" t="Button" ht="aboutnpc2.gif" cl="aboutnpc3.gif">
                            <a name="submittoc" href="background.html" target="view" onmouseover="return CSIShow(/*CMP*/'button',1)" onmouseout="return CSIShow(/*CMP*/'button',0)" onclick="CSIShow(/*CMP*/'button',2);return CSButtonReturn()"><img src="aboutnpc1.gif" width="100" height="20" name="button" border="0"></a></csobj><br>
							<csobj w="100" h="23" t="Button" ht="images/homegifs/members2.gif" cl="images/homegifs/members3.gif">
                            <a style="text-decoration:none;" name="submittoc" href="members/byCatcon.html#classification" target="view" onmouseover="return CSIShow(/*CMP*/'button2',1)" onmouseout="return CSIShow(/*CMP*/'button2',0)" onclick="CSIShow(/*CMP*/'button2',2);return CSButtonReturn()"><img src="images/homegifs/members1.gif" width="100" height="23" name="button2" border="0"></a></csobj><br>
							&nbsp;&nbsp; <font size="+1" color="red">&bull;</font> <font size="-1" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular"><b>
                        <a name="submittoc" style="text-decoration:none;" href="members/byName.html" target="view">By Name</a><br>
								</b></font>&nbsp;&nbsp; <font size="+1" color="red">&bull;</font> <font size="-1" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                        <a style="text-decoration:none;" name="submittoc" href="members/byCat.html" target="view"><b>By Category<br>
									</b></a></font>&nbsp;&nbsp; <font size="+1" color="red">&bull;</font> <font size="-1" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular"><b>
                        <a style="text-decoration:none;" name="submittoc" href="members/byCom.html" target="view">By Organization</a></b></font>
                        <font face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular"><b> </b></font></p>
						<p><csobj w="100" h="23" t="Button" ht="images/homegifs/reports2.gif" cl="images/homegifs/reports3.gif">
                        <a style="text-decoration:none;" name="submittoc" href="reports/index.html" target="view" onmouseover="return CSIShow(/*CMP*/'button3',1)" onmouseout="return CSIShow(/*CMP*/'button3',0)" onclick="CSIShow(/*CMP*/'button3',2);return CSButtonReturn()"><img src="images/homegifs/reports1.gif" width="100" height="23" name="button3" border="0"></a></csobj><br>
						</p>
						<ul>
							<li><font size=-1 color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                            <a style="text-decoration:none;" name="submittoc" href="reports/epandp.html" target="view">Emergency Planning and Preparedness</a></font>
							<li><font size=-1 color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                            <a style="text-decoration:none;" name="submittoc" href="reports/eo.html" target="view">Energy Outlook</a></font>
							<li><font size=-1 color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                            <a style="text-decoration:none;" name="submittoc" href="reports/ei.html" target="view">Environmental Issues</a></font>
							<li><font size=-1 color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                            <a style="text-decoration:none;" name="submittoc" href="reports/ng.html" target="view">Natural Gas</a></font>
							<li><font size=-1 color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                            <a style="text-decoration:none;" name="submittoc" href="reports/refining.html" target="view">Refining</a></font>
							<li><font size=-1 color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                            <a style="text-decoration:none;" name="submittoc" href="reports/Research.html" target="view">Research</a></font>
							<li><font size=-1 color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                            <a style="text-decoration:none;" name="submittoc" href="reports/rd.html" target="view">Resource Development</a></font>
							<li><font size=-1 color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                            <a style="text-decoration:none;" name="submittoc" href="reports/storage.html" target="view">Storage</a></font>
							<li><font size=-1 color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                            <a style="text-decoration:none;" name="submittoc" href="reports/spr.html" target="view">Strategic Petroleum Reserve</a></font>
							<li><font size=-1 color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                            <a style="text-decoration:none;" name="submittoc" href="reports/trans.html" target="view">Transportation</a></font>
						</ul>
						&nbsp; <font size="+1" color="red">&bull;</font><font size="-1"> </font><font size="-1" color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                    <a style="text-decoration:none;" name="submittoc" href="reports/rby.html" target="view"><b>Reports by Year</b></a></font><font size="-1"> &nbsp;<br>
						</font>&nbsp; <font size="+1" color="red">&bull;</font><font size="-1"> </font><font size="-1" color="white" face="Arial,Helvetica,Geneva,Swiss,SunSans-Regular">
                    <a style="text-decoration:none;" name="submittoc" href="orderpub.html" target="view"><b>Ordering Info</b></a></font>
						<p><csobj w="100" h="23" t="Button" ht="images/homegifs/links2.gif" cl="images/homegifs/links3.gif">
                        <a name="submittoc" href="links.html" target="view" onmouseover="return CSIShow(/*CMP*/'button4',1)" onmouseout="return CSIShow(/*CMP*/'button4',0)" onclick="CSIShow(/*CMP*/'button4',2);return CSButtonReturn()"><img src="images/homegifs/links1.gif" width="100" height="23" name="button4" border="0"></a></csobj><br>
							<csobj w="100" h="23" t="Button" ht="images/homegifs/contact2.gif" cl="images/homegifs/contact3.gif">
                            <a name="submittoc" href="contact.php" target="view" onmouseover="return CSIShow(/*CMP*/'button6',1)" onmouseout="return CSIShow(/*CMP*/'button6',0)" onclick="CSIShow(/*CMP*/'button6',2);return CSButtonReturn()"><img src="images/homegifs/contact1.gif" width="100" height="23" name="button6" border="0"></a></csobj></p>
						<dl>
							<dt>
						</dl>
					</td>
				</tr>			</table>					</div>		<p></p>		<p></p>	
        
        <script src="https://www.google-analytics.com/urchin.js" type="text/javascript">
</script>
<script type="text/javascript">
_uacct = "UA-2301516-3";
urchinTracker();
</script>
        </body></html>
