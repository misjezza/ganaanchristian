<?php
include 'conn.php';

if(isset($_POST['addingnewapp']))
{

	$statusnewapp=$conn->real_escape_string(trim($_POST['statusnewapp']));
	$region=$conn->real_escape_string(trim($_POST['regionid']));
	$ministeridno=$conn->real_escape_string(trim($_POST['ministeridno']));
	$for=$conn->real_escape_string(trim($_POST['for']));
	$positioninchurch=$conn->real_escape_string(trim($_POST['positioninchurch']));
	$gender=$conn->real_escape_string(trim($_POST['gender']));
	$Lastname=$conn->real_escape_string(trim($_POST['Lastname']));
	$Firstname=$conn->real_escape_string(trim($_POST['Firstname']));
	$mi=$conn->real_escape_string(trim($_POST['mi']));
	$ext=$conn->real_escape_string(trim($_POST['ext']));
	$birthdate=$conn->real_escape_string(trim($_POST['birthdate']));
	$Birthplace=$conn->real_escape_string(trim($_POST['Birthplace']));
	$pi_StreetAddress=$conn->real_escape_string(trim($_POST['pi_StreetAddress']));
	$pi_Barangay=$conn->real_escape_string(trim($_POST['pi_Barangay']));
	$pi_ZipCode=$conn->real_escape_string(trim($_POST['pi_ZipCode']));
	$pi_CityMunicipality=$conn->real_escape_string(trim($_POST['pi_CityMunicipality']));
	$pi_Province=$conn->real_escape_string(trim($_POST['pi_Province']));
	$Contactno=$conn->real_escape_string(trim($_POST['Contactno']));
	$FaxEmail=$conn->real_escape_string(trim($_POST['FaxEmail']));
	$civilstatus=$conn->real_escape_string(trim($_POST['civilstatus']));
	$NameofSpouse=$conn->real_escape_string(trim($_POST['NameofSpouse']));
	$birthdateofspouse=$conn->real_escape_string(trim($_POST['birthdateofspouse']));
	

	$whenbornagain=$conn->real_escape_string(trim($_POST['whenbornagain']));
	$whenfilledwHolySpirit=$conn->real_escape_string(trim($_POST['whenfilledwHolySpirit']));
	$licensedanotherorg=$conn->real_escape_string(trim($_POST['licensedanotherorg']));
	$withwhom_licensedanotherorg=$conn->real_escape_string(trim($_POST['withwhom_licensedanotherorg']));
	$date_licensedanotherorg=$conn->real_escape_string(trim($_POST['date_licensedanotherorg']));
	$ordainedanotherorg=$conn->real_escape_string(trim($_POST['ordainedanotherorg']));
	$withwhom_ordainedanotherorg=$conn->real_escape_string(trim($_POST['withwhom_ordainedanotherorg']));
	$date_ordainedanotherorg=$conn->real_escape_string(trim($_POST['date_ordainedanotherorg']));
	$hseduc=$conn->real_escape_string(trim($_POST['hseduc']));
	$hsYear=$conn->real_escape_string(trim($_POST['hsYear']));
	$ColEduc=$conn->real_escape_string(trim($_POST['ColEduc']));
	$colYear=$conn->real_escape_string(trim($_POST['colYear']));
	$VocEduc=$conn->real_escape_string(trim($_POST['VocEduc']));
	$vocYear=$conn->real_escape_string(trim($_POST['vocYear']));
	$presentfieldofministry=$conn->real_escape_string(trim($_POST['presentfieldofministry']));
	$others_describe=$conn->real_escape_string(trim($_POST['others_describe']));
	$activity=$conn->real_escape_string(trim($_POST['activity']));

	$ChurchName=$conn->real_escape_string(trim($_POST['ChurchName']));
	$ChurchPastorName=$conn->real_escape_string(trim($_POST['ChurchPastorName']));
	$churchStreetAddress=$conn->real_escape_string(trim($_POST['churchStreetAddress']));
	$churchBarangay=$conn->real_escape_string(trim($_POST['churchBarangay']));
	$churchZipCode=$conn->real_escape_string(trim($_POST['churchZipCode']));
	$churchCityMunicipality=$conn->real_escape_string(trim($_POST['churchCityMunicipality']));
	$churchProvince=$conn->real_escape_string(trim($_POST['churchProvince']));
	$dateestablished=$conn->real_escape_string(trim($_POST['dateestablished']));
	$anniversarydate=$conn->real_escape_string(trim($_POST['anniversarydate']));
	$approxmember=$conn->real_escape_string(trim($_POST['approxmember']));
	$relatedtoatwoc=$conn->real_escape_string(trim($_POST['relatedtoatwoc']));
	$regionunder=$conn->real_escape_string(trim($_POST['regionunder']));

	$rd=$conn->real_escape_string(trim($_POST['rd']));
	$licenseno=$conn->real_escape_string(trim($_POST['licenseno']));
	$remarks=$conn->real_escape_string(trim($_POST['remarks']));
	$daterenewalnewapp=$conn->real_escape_string(trim($_POST['daterenewalnewapp']));
	$nextnewapp=$conn->real_escape_string(trim($_POST['nextnewapp']));
	

	$insertmember ="INSERT INTO `tbl_addmember`( `status`, `region`, `ministersidno`, `fornewapp`, `POC`, `lastname`, `firstname`, `middleInitial`, `extension`, `Gender`, `birthdate`, `birthplace`, `civilstatus`) VALUES ('$statusnewapp','$region','$ministeridno','$for','$positioninchurch','$Lastname','$Firstname','$mi','$ext','$gender','$birthdate','$Birthplace','$civilstatus')";
	$query_run=mysqli_query($conn,$insertmember) or die (mysqli_error($conn));

	if($query_run==1){

		$insertdetails ="INSERT INTO `tbl_addmemberdetails`(`ministeridno`, `street`, `brgy`, `zipcode`, `city/municipality`, `province`, `contactno`, `fax/email`, `spouse`, `birthdateofspouse`, `hschooleduc`, `hsyear`, `collegeeduc`, `colyear`, `voceduc`, `vocyear`) VALUES ('$ministeridno','$pi_StreetAddress','$pi_Barangay','$pi_ZipCode','$pi_CityMunicipality','$pi_Province','$Contactno','$FaxEmail','$NameofSpouse','$birthdateofspouse','$hseduc','$hsYear','$ColEduc','$colYear','$VocEduc','$vocYear')";

			$query_details=mysqli_query($conn,$insertdetails) or die (mysqli_error($conn));

		if($query_details == 1)
		{
			$NoofDependent=$_POST['NoofDependent'];
			$add_addchildinfo=$_POST['add_addchildinfo'];
			
				foreach($NoofDependent as $index => $add)
				{
					$NoofDependent =$add;
					$children =$add_addchildinfo[$index];

					$query_addchildren="INSERT INTO `tbl_childinfo`(`ministeridno`, `NoofDependent`, `childinfo_1`) VALUES ('$ministeridno','$NoofDependent','$children');";


					$query_added = mysqli_query($conn,$query_addchildren) or die (mysqli_error($conn));
				}
				if($query_added==1)
				{
					$query_minister="INSERT INTO `tbl_ministerialexp`(`ministeridno`, `wwybornagain`, `wwyfwtheHolySpirit`, `anotherorganization`, `withwhom_anotherorg`, `anotherorgdate`, `ordainedthruanotherorg`, `withwhom_ordained`, `ordaineddate_anoorg`, `presentministry`, `descrbelow`, `activity`) VALUES ('$ministeridno','$whenbornagain','$whenfilledwHolySpirit','$licensedanotherorg','$withwhom_licensedanotherorg','$date_licensedanotherorg','$ordainedanotherorg','$withwhom_ordainedanotherorg','$date_ordainedanotherorg','$presentfieldofministry','$others_describe','$activity')";

					$queryminister = mysqli_query($conn,$query_minister) or die (mysqli_error($conn));
				} if($queryminister==1)
					{
					$churchdetails="INSERT INTO `tbl_churchdetails`(`ministeridno`, `churchname`, `churchpastorsname`, `churchstreet`, `churchbrgy`, `churchzipcode`, `churchcitymunicipality`, `churchprovince`, `dateestablished`, `annivdate`, `approxmembers`, `relationtoATWOC`, `regionunder`, `regiondirector`, `licenseno`, `remarks`, `dateofrenewal`, `nextrenewal`) VALUES ('$ministeridno','$ChurchName','$ChurchPastorName','$churchStreetAddress','$churchBarangay','$churchZipCode','$churchCityMunicipality','$churchProvince','$dateestablished','$anniversarydate','$approxmember','$relatedtoatwoc','$regionunder','$rd','$licenseno','$remarks','$daterenewalnewapp','$nextnewapp')";

					$querychurchdetails = mysqli_query($conn,$churchdetails) or die (mysqli_error($conn));
				}
				IF($querychurchdetails==1){
					echo '<script> alert("Added Successfully! ");
					 window.location.href = "registration.php";</script>';
				}
				else
				{
					echo '<script> alert("UnSuccessfully Added! ");
					 window.location.href = "registration.php";</script>';
				}
		}
		else
			{
			echo '<script> alert("Added Unsuccessful! ");
				  window.location.href = "registration.php";</script>';
				}
	}
	else
			{
			echo '<script> alert("Added Unsuccessful! ");
				  window.location.href = "registration.php";</script>';
				}	
}else{
	echo '<script> alert("System Error! Try again later. Contact your IT if this continue.");
	 window.location.href = "registration.php";</script>';
}

?>