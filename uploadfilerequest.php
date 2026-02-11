<?php
include 'conn.php';

if(isset($_POST['fileupload']))
{
   $requestno=$conn->real_escape_string(trim($_POST['rhrequestno']));
   $dir_path = "uploadfiles/$requestno/";

   // Checking whether file exists or not
   if (!file_exists($dir_path)) {

      // Create a new file or direcotry
      $newfolder = mkdir($dir_path, 0777, true);


         if ( $newfolder == 1) {
            // code...
            $countfiles = count($_FILES['file']['name']);
            $totalFileUploaded = 0;
            
            for($i=0;$i<$countfiles;$i++){
               $filename = $_FILES['file']['name'][$i];
               ## Location
               $location = $dir_path."/".$filename;

               $extension = pathinfo($location,PATHINFO_EXTENSION);
               $extension = strtolower($extension);
               ## File upload allowed extensions
               $valid_extensions = array("jpg","jpeg","png","pdf","docx");
               $response = 0;
               ## Check file extension
               if(in_array(strtolower($extension), $valid_extensions)) {
                  ## Upload file
                  if(move_uploaded_file($_FILES['file']['tmp_name'][$i],$location))
                  {
                     echo "file name : ".$filename."<br/>";
                     $totalFileUploaded++;
                  }
               }
            }
         }
            if($totalFileUploaded !=0)
            {
               //$requesttitle = $conn->real_escape_string(trim($_POST['requesttitle']));
               $adminno = $conn->real_escape_string(trim($_POST['adminno']));
               $reason=$conn->real_escape_string(trim($_POST['rhreasons']));
               $requestno=$conn->real_escape_string(trim($_POST['rhrequestno']));

               $inserthistory ="INSERT INTO `tbl_requesthistory`(`requestno`, `adminno`, `reasons`, `status`, `statustag`) VALUES ('$requestno','$adminno','$reason','Completed','1')";

               $execute = mysqli_query($conn,$inserthistory) or die (mysqli_error($conn));

               if($execute)
                  {
                     $updatern ="UPDATE tbl_requests SET status='Completed', statustag='1' 
                     WHERE requestno='$requestno'";
                     $execute = mysqli_query($conn,$updatern) or die (mysqli_error($conn));
                     if($execute)
                        {
                           echo '<script> alert("Submitted! ");
                           window.location.href = "Requests.php";</script>';
                        }
                  }
                  else{
                     echo '<script> alert("Uploaded! ");
                     window.location.href = "Requests.php";</script>';
                  }
            }else{
               echo '<script> alert("System Error! Try again later. Contact your IT if this continue.");
               window.location.href = "Requests.php";</script>';
            }
         }else{
               echo '<script> alert("System Error! Try again later. Contact your IT if this continue.");
               window.location.href = "Requests.php";</script>';
            }
}

?>