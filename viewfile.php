<?php
// We need to use sessions, so you should always start sessions using the below code.
session_start();
// If the user is not logged in redirect to the login page...
if (!isset($_SESSION['loggedin'])) {
header('Location: index.html');
exit;
}
include 'conn.php';
include 'template/header.php';
?>

<main id="main" class="main">

 <div class="card">
 	<div class="card-body">
		<div class="gallery">
		  <?php
			if(isset($_POST['viewfile']))
			{
				$filename=$_POST['requestno'];
				// print_r($filename);
					  // Image extensions
		  		$image_extensions = array("png","jpg","jpeg","gif","bmp");
		  		$pdf_extensions = array("pdf");
					  // Target directory
				  	$dir_path = "uploadFiles/$filename/";
					  if (is_dir($dir_path))
					  	{
					  		if ($dh = opendir($dir_path))
					  			{
					  				$count = 1;
					  					// Read files
					  				while (($file = readdir($dh)) !== false)
					  					{
					  						if($file != '' && $file != '.' && $file != '..')
					  						{
					  						// Thumbnail image path
					  						//  $thumbnail_path = "uploads/thumbnail/".$file;
					  						// Image path
					  							$image_path = "uploadFiles/$filename/".$file;
					  							//$thumbnail_ext = pathinfo($thumbnail_path, PATHINFO_EXTENSION);
					  							$image_ext = pathinfo($image_path, PATHINFO_EXTENSION);
					  							// Check its not folder and it is image file
					  							if(!is_dir($image_path) && 
					  							// in_array($thumbnail_ext,$image_extensions) && 
					  								in_array($image_ext,$image_extensions)){

					  								//print_r($image_ext);
					  								?>
					  								<!-- Image -->
					  								<a href="<?php echo $image_path; ?>">
					  									<img src="<?php echo $image_path; ?>" alt="" title=""/>
					  								</a>
					  								<?php
					  								// Break
					  								if( $count%4 == 0)
					  									{
					  									?>
					  									<div class="clear"></div>
					  									<?php
					  								}
					  								$count++;
					  						}
					  						if(!is_dir($image_path) && 
					  							// in_array($thumbnail_ext,$image_extensions) && 
					  								in_array($image_ext,$pdf_extensions)){

					  								// print_r($image_ext);
					  								?>
					  								<!-- Image -->
					  								<?php  

					  								echo "<iframe src=".$image_path." style='width:500px;height:500px'></iframe>";
					  								?>
					  								
					  								<?php
					  								// Break
					  								if( $count%4 == 0)
					  									{
					  									?>
					  									<div class="clear"></div>
					  									<?php
					  								}
					  								$count++;
					  						}
					  					}
					  				}
					  			closedir($dh);
					  	}
					  }
					
					}

			?>
			</div>
		</div>
	</div>
</main><!-- End #main -->
<?php include 'template/footer.php' ?>