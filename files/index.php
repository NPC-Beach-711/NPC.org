
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
        <?php
	if($_REQUEST['q'] != '') {
 			$fullPath = "/".$_REQUEST['q']."?a=".time();
            $downloadUrl="https://".$_SERVER['HTTP_HOST']."/files/pdfjs_old/web/viewer.html?file=".rawurlencode($fullPath);
            ?>
        <script>

            $(document).ready(function(){
                     // $("#myDiv").html('<iframe width="100%" height="100%" src="<?php echo $fullPath; ?>"></iframe>');
             			$("#myDiv").html('<iframe width="100%" height="100%" src="<?php echo $downloadUrl; ?>"></iframe>');
						
					
        
    });
     //   }, 3000);
            </script>
<?php 
}
        echo '<div id="myDiv"></div>';
 ?>

