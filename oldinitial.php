<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title> RHEMA </title>
  <meta content="" name="description">
  <meta content="" name="keywords">

    <!-- Favicons -->
  <link href="assets/img/RBTCLOGO.png" rel="icon">
  <link href="assets/img/RBTCLOGO.png" rel="apple-touch-icon">

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.css" />

  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
<link rel="stylesheet"href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
<link href="simplelightbox-master/dist/simple-lightbox.min.css" rel="stylesheet" type="text/css">
  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">



  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Updated: May 30 2023 with Bootstrap v5.3.0
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->



<style>
* {
  box-sizing: border-box;
}

body {
  background-color: #f1f1f1;
}

#handbookForm {
  background-color: #ffffff;
  margin: 100px auto;
  font-family: Raleway;
  padding: 40px;
  width: 70%;
  min-width: 300px;
}

h5 {
  text-align: center;  
  margin-bottom: 2%;
}

input {
  padding: 10px;
  width: 100%;
  font-size: 17px;
  font-family: Raleway;
  border: 1px solid #aaaaaa;
}

/* Mark input boxes that gets an error on validation: */
input.invalid {
  background-color: #ffdddd;
}

/* Hide all steps by default: */
.tab {
  display: none;
}

button {
  background-color: #8f181e;
  color: #ffffff;
  border: none;
  padding: 10px 20px;
  font-size: 17px;
  font-family: Raleway;
  cursor: pointer;
}

button:hover {
  opacity: 0.8;
}

#prevBtn {
  background-color: #bbbbbb;
}

/* Make circles that indicate the steps of the form: */
.step {
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbbbbb;
  border: none;  
  border-radius: 50%;
  display: inline-block;
  opacity: 0.5;
}

.step.active {
  opacity: 1;
}

/* Mark the steps that are finished and valid: */
.step.finish {
  background-color: #8f181e;
}
</style>
  
        


<span id="datetime"></span>



<form id="handbookForm"  action="./index.html">
  <!-- <h4>Register:</h4> -->
  <!-- One "tab" for each step in the form: -->

<?php
  include 'conn.php';
               
                 
if(isset($_POST['oldregister']))
{
  
  $temporaryold = $conn->real_escape_string(trim($_POST['temporaryold']));
  $temporarypwold = $conn->real_escape_string(trim($_POST['temporarypwold']));
  $oldlastname = $conn->real_escape_string(trim($_POST['oldlastname']));
  $oldfirstname = $conn->real_escape_string(trim($_POST['oldfirstname']));
  $oldmi = $conn->real_escape_string(trim($_POST['oldmi']));
  $oldbirthdate = $conn->real_escape_string(trim($_POST['oldbirthdate']));
  $oldyearenrolled = $conn->real_escape_string(trim($_POST['oldyearenrolled']));
  $oldtrimester = $conn->real_escape_string(trim($_POST['oldtrimester']));
  $oldaddress = $conn->real_escape_string(trim($_POST['oldaddress']));
  $oldchurchname = $conn->real_escape_string(trim($_POST['oldchurchname']));
  $oldchurchaddress = $conn->real_escape_string(trim($_POST['oldchurchaddress']));
  $oldseniorpastor = $conn->real_escape_string(trim($_POST['oldseniorpastor']));
  $oldregionaldirector = $conn->real_escape_string(trim($_POST['oldregionaldirector']));

  $oldstudentID = 'RS'.$oldtrimester.$oldyearenrolled.$temporaryold.$temporarypwold;
  $studentID = $oldyearenrolled.$temporaryold.$temporarypwold;
  $password = $oldlastname.$temporarypwold;

  $insertstudent ="INSERT INTO `tbl_student`(`sID`, `lastname`, `Firstname`, `MI`, `birthdate`,status,statustag,remarks) VALUES ('$studentID','$oldlastname','$oldfirstname','$oldmi','$oldbirthdate','Old','0','Pending')";

  $query_run = mysqli_query($conn,$insertstudent) or die (mysqli_error($conn));

  if($query_run ==1){

    $insertdetails ="INSERT INTO `tbl_studentdetails`(`sID`, `yearenrolled`, `trimester`, `address`, `churchname`, `churchaddress`, `seniorpastor`, `RDirector`) VALUES ('$studentID','$oldyearenrolled','$oldtrimester','$oldaddress','$oldchurchname','$oldchurchaddress','$oldseniorpastor','$oldregionaldirector')";

      $query_details=mysqli_query($conn,$insertdetails) or die (mysqli_error($conn));

  }if($query_details ==1){

    $insertlogin ="INSERT INTO `tbl_login`(`userID`, `username`, `password`, `Firstname`, `MI`, `Lastname`, `designation`) VALUES ('$studentID','$oldstudentID','$password','$oldfirstname','$oldmi','$oldlastname','RS')";

      $query_Login=mysqli_query($conn,$insertlogin) or die (mysqli_error($conn));

  }

  if($query_Login==1){
    
?>
              


  <div class="tab"> 
    <img src="assets/img/RBTCLOGO.png" alt="RBTC" class="rounded mx-auto d-block">
    <h4 style="text-align:center;margin-top: 5%;margin-bottom: 5%;">RBTC HANDBOOK</h4>
  </div>
  <div class="tab">
  <p style="margin:7%;"><b><u>PART I </u></b> <br><br>
  <b>SECTION 1: GENERAL INFORMATION </b><br>

  <span style="margin: 5%;">Our Rhema Bible Training Center, Ozamiz City, Philippines, is a 2-year spiritual training center, designed to teach and train men and women for successful, full-time ministry as leaders in the Body of Christ. This is not an easy school to join, and not an easy school to graduate from. It’s hard – on purpose because ministry and ministry leadership is hard work, full of many challenges and obstacles that cause weaker believers to quit and give up. Here is what the Lord told us to emphasize for the purpose and emphasis of this school. <br><br>

    <b> RBTC-Ozamiz City  Platform and Educational Philosophy </b><br>
      1. Our Emphasis: <b><u> CHALLENGE </u></b> <br>
          <span style="margin-left: 5%;"> a. Go beyond your abilities <br></span>
          <span style="margin-left: 5%;"> b. Exceed your own expectations <br></span>
          <span style="margin-left: 5%;">c. Think in an unlimited terms <br></span>
      2. Our Requirement: <b><u> COMMITMENT</u></b> <br>
      <span style="margin-left: 5%;">a. Financial (sacrifice) <br></span>
      <span style="margin-left: 5%;">b. Physical (availability) <br></span>
      <span style="margin-left: 5%;">c. Emotional (team attitude- unselfishness) <br></span>
      <span style="margin-left: 5%;">d. Spiritual (diligence) <br></span>
      3. Our Goal: <b><u> PREPAREDNESS </u></b> <br>
      <span style="margin-left: 5%;"> Definition ( Noun -  the state of having been made ready or prepared for use or action (especially military action). <br></span>
      <span style="margin-left: 5%;"> a. Graduation   <br></span>
      <span style="margin-left: 5%;"> b. Bearing fruit that remains </span> <br> <br>
      <span> <b style="margin-left: 5%;margin-top: 5%;">This is what we tell anyone interested in enrolling as students in Rhema Bible Training Center: </b></span>
        <br>

        <span style="margin-left: 10%"> 
          <b><u>Our Educational Philosophy:</u></b> <br></span>
          
        <span style="margin-left: 15%;"> If you are to graduate from this school and go on to success in ministry, understand the platform upon which this school operates. It is as follows: </span><br>
        <span style="margin-left: 10%;"> <b>Our emphasis on challenge:  </b></span><br>
        <span style="margin-left: 15%;"> This Bible School is not easy, and it will challenge you in every respect. Why? For the same reason that medical school is hard or law school is hard. As ministers of God, lives will be entrusted to your care, much more than an operating room or courtroom. Eternal lives hang in the balance, and if medical or law students must work hard to keep up because of the great responsibility they’ll be given when they graduate and begin their practice, how much more for those who, when they graduate, will be entrusted with the living oracles of God, and the eternal spirits of men? </span><br>
        <span style="margin-left: 10%;"><b>Our requirements for financial commitment.</b> <br> </span>
        <span style="margin-left: 15%;">If you want a free Bible school, go somewhere else. If you want a free Bible School education- something for nothing- go somewhere else. Everything worth having in God is worth sacrificing something significant to get. If you pay to go to a secular university, should you not much more pay to be trained in spiritual and eternal matters? </span><br>
        <span style="margin-left: 10%;"><b>Our goal for each student. </b></span><br>
        <span style="margin-left: 15%;"> For the sake of the awesome responsibility placed upon us to exercise dominion, especially upon those called into five-fold ministry, we demand hard work and excellence from you, our students. We will push you beyond your abilities, and demand that you exceed your own expectations. We will give the Holy Spirit unlimited opportunities to stretch and expand you from the inside out. You will then, to the best of our ability in Christ, leave PREPARED to handle the awesome responsibility of full time ministry for the LORD.
        </span>
      </p>
   
  </div>
  <div class="tab"> 
    <p style="margin:7%;"><b><u> 2013 RBTC-OC HANDBOOK </u></b><br><br>

    <span> SCHOOL HISTORY </span> <br><br>

    <span style="margin: 5%;"> What is now known as Rhema Bible Training Center – Ozamis City, is actually the 3rd developmental stage in one of the 3 parts to the MKMI ministry vision. MKMI’s vision, as given by the Lord Jesus to Rev. Mike Keyes Sr. back at the start of his ministry in September, 1980, is comprised of three words: Reaching, Teaching, Training.  </span> <br>

    <span style="margin: 5%;"> <b>• Reaching the Lost.</b> MKMI’s first objective is to reach the lost for Jesus, presenting the message of salvation to as many as possible within the boundaries of our God-given vision.  </span> <br>

    <span style="margin: 5%;"> <b>• Teaching the Christians.</b> MKMI’s second objective is to teach the child of God, presenting both the milk and the meat from the Word of God.  </span> <br>

    <span style="margin: 5%;"> <b>• Training the Ministers.</b> MKMI’s third objective is to the ministers and Christian leaders, helping them to do what God has called them to do effectively and fruitfully.  </span> <br> <br>

    <span style="margin: 5%;"> To fulfill this 3-part vision, a Bible school was initially organized and begun in the early 1990s, which was called <b>The School of the Bible</b> (SOTB). This school functioned through the early to mid-1990s, and when was discontinued for a season per the leading of the Lord.  </span> <br> <br>

    <span style="margin: 5%;"> In 2005-2006, God once again signaled His desire to see MKMI re-establish a Word of Faith, Full Gospel Bible school. In obedience to that directive, the 2nd stage of MKMI’s Bible school ministry was started, which was named <b> Strongerman Bible Institute </b> (SBI). The school continued to grow, reaching, teaching and training an ever-growing student body.  </span> <br> <br>

    <span style="margin: 5%;"> Upon the Lord’s guidance and leading, Rev. Keyes Sr. began discussing the possibilities of joining in partnership with his alma mater, Rhema Bible Training Center*, located in Tulsa, Oklahoma, USA. After several years of prayerful discussions with RBTC’s staff and Missions Director, a formal application for inclusion in the Rhema worldwide network of Bible schools was placed by MKMI, and shortly thereafter, acceptance was given. Therefore, effective January 1, 2013, MKMI’s SBI was officially added to the Rhema network, and renamed Rhema Bible Training Center – Ozamis City (RBTC-OC).
    <hr>
    </span>

     <span style="margin: 5%;">   *Note:  Rhema Bible Training Center – USA, has been renamed to better reflect the academic goals and objectives of our mother school in the States. It is now called Rhema Bible Training College in the USA, and in most campuses worldwide. However, the word “Center”, rather than “College”, is still used in some countries like the Philippines, due to national education rules and requirements regarding the usage of the word “College”.  </span> <br><br>

      <span> SCHOOL DIRECTORY </span> <br>
      <span style="margin: 10%;"> • Main Office </span>     <span style="margin: 15%;"> 088-521-0459 </span> <br> <br>

     <span> OFFICE SCHEDULES  </span> <br>

      <span style="margin: 10%;"> <b>Official Hours:  Monday  through Friday </span> <br>
      <span style="margin: 10%;">9:00 a.m.   to  11:30 noon </span> <br>
      <span style="margin: 10%;">2:00 p.m.   to  4:00 p.m. </span> <br>
      <span style="margin: 10%;">Consultations and Appointments: As scheduled at the office </b></span> <br> <br> <br>

      <h5> ADMINISTRATIVE FLOW CHART</h5>
      <div class="row">
        <div class="col">
           <img src="assets/img/admin.png" alt="RBTC" class="rounded mx-auto d-block" style="width:100%;">
        </div>
      </div>
      
      <br><br>

      </p>
  </div>
  <div class="tab"> 
    <p style="margin:7%;"><b><u> SECTION 2: FINANCIAL INFORMATION </u></b> <br><br>

      <span style="margin-left: 5%;"> 2.1   ENROLLMENT FEE <br>
        <span style="margin-left: 15%;"> a. Application Fee   (non-refundable)     P300.00 </span> <br> <br>
       
      <span style="margin-left: 5%;"> 2.2   TUITION </span><br>
        <span style="margin-left: 15%;"> a. Total Cost   P3, 000.00   per trimester </span> <br>
        <span style="margin-left: 25%;"> Payment Schedule:</span>  <br>
          <span style="margin-left: 35%;"> &#9632; Tuition maybe fully paid upon enrollment</span>  <br>
          <span style="margin-left: 35%;"> &#9632; If installment basis: the minimum of P500.00 from the total cost </span>  <br>
          <span style="margin-left: 37%;"> per trimester  must  be paid upon enrollment</span>  <br>
          <span style="margin-left: 35%;"> &#9632; A week before the Midterm Exam:Pay not less than half of the</span>  <br>
          <span style="margin-left: 37%;">  remaining balance </span>  <br>
          <span style="margin-left: 35%;"> &#9632; <u>A week before the Final Exam: Full payment of tuition is required.</u></span>  <br> <br>

      <span style="margin-left: 5%;"> 2.3 OTHER FEES </span> <br>
        <span style="margin-left: 15%;"> a. Additional fees may be required and implemented as necessary.</span> <br>
        <span style="margin-left: 15%;"> 
        Check with school officials for information related to this.
       </span> 
        <br> <br>
         <span style="margin-left: 5%;"> 2.4 ADJUSTMENTS/INCREASES</span>  <br>
        <span style="margin-left: 15%;"> a. Application fees, general tuition and payment plan options may </span> <br>
        <span style="margin-left: 15%;"> be changed or adjusted as necessary. Check with school officials to </span> <br>
         <span style="margin-left: 15%;"> confirm/verify current pricing and financial requirements.</span> 
        <br> <br>
   
      </p>
  
  </div>
  <div class="tab">

     <p style="margin:7%;"><b><u> SECTION 3: ACADEMIC INFORMATION </u></b> </span> <br><br>

      <span style="margin-left: 5%;"> 3:1 COURSES OF INSTRUCTION  </span> <br>
        <span style="margin-left:5%;"> a. For First- Year and Second-Year Program (Revolving Curriculum)</span> <br> <br>
         <span style="margin-left:5%;"> b. School Year is divided into three Trimesters</span> <br> <br>


      <span style="margin-left: 5%;"> c. Four 45 minute class are taught per day:</span><br>
          <span style="margin-left: 15%;"> &#9632; 08:00 – 08:45 AM </span>  <br>
          <span style="margin-left: 15%;"> &#9632; 09:00 – 09:45 AM</span>  <br>
          <span style="margin-left: 15%;"> &#9632; 10:00 – 10:45 AM</span>  <br>
          <span style="margin-left: 15%;"> &#9632; 11:00 – 11:45 AM</span>  <br> <br>

      <span style="margin-left: 5%;"> d. Classes are taught on weekdays: </span>  <br>
        <span style="margin-left: 15%;"> &#9632; Mondays thru Fridays</span> <br><br>
  <span style="margin-left: 5%;"> e. Proficiency in English for reading, writing, research and study is required. </span> <br>
        <span style="margin-left: 5%;"> f. Course Titles and content may be altered, updated, added, deleted or changed as 
  </span> <br> <br>
  <span style="margin-left: 5%;"> necessary, based upon the leading of the Lord, and the direction of Rev. Mike </span> <br><span style="margin-left: 5%;">  Keyes Sr.</span> <br><br>
    
  <span style="margin-left: 5%;"> g. Third Year supplemental programs may be implemented, as needed, necessary </span><br>
    <span style="margin-left: 5%;"> or as instructed by the Lord.</span>  <br>
    <span style="margin-left: 15%;"> &#9632; Field Internship (Domestic) </span>  <br>
    <span style="margin-left: 15%;"> &#9632; Field Internship (International)</span>  <br>
    <span style="margin-left: 15%;"> &#9632; Graduate Studies</span>  <br>


  <table class="table table-borderless" >
  <thead>
    <tr>
      <th scope="col">First Trimester</th>
      <th scope="col">Second Trimester</th>
      <th scope="col">Third Trimester</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>
        The Great Commission <br>
        Bible Interpretation <br>
        Ministerial Ethics <br>
        Practical Ministry <br>
        Practical Worship Skills <br>
        Prayers <br>
        Pulpit Speech <br>
        Christian Marriage and Family <br>
        Ephesians <br>
      </td>
      <td>Redemptive Realities <br>
        God’s Sovereignty & Man’s Dominion <br>
        Success Foundation <br>
        Faith Library 2 <br>
        Making Marriage a Love Story <br>
        Bible Research and Study Methods <br>        
        Ephesians <br>
        Spiritology <br>
        Christianity & World Religion <br>
        Children’s Ministry in Small Churches <br>
      </td>
      <td>
        Foundn.  of Pentecostal Theology <br>
        Leadership Principles <br>
        Submission & Authority <br>
        Spiritual Priorities <br> 
        Principles of New Testament <br>
        Angels & Demons <br>
        Intro to World Missions <br>
        Faith Library 1 <br>
        Discipleship & Mentoring <br>
      </td>
    </tr>
  </tbody>
</table>

<table class="table table-borderless">
  <thead>
    <tr>
      <th scope="col">Fourth Trimester</th>
      <th scope="col">Fifth Trimester</th>
      <th scope="col">Sixth Trimester</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>
        Escathology <br>
        Church History <br>
        Church Management <br>
        Blood Covenant <br>
        Old Testament Survey<br>
        Doctrine of Righteousness <br>
        Spiritual Growth Principles <br>
        Gospel of John <br>
        Leadership and Teamwork <br>
      </td>
      <td>
        Life of Honor <br>
        History of the Bible <br>
        Doctrine of Christ <br>
        Church Administration <br>
        Ministry of the Holy Spirit <br>
        The Gospels <br>        
        Authority of the Believer  <br>
        Understanding Grace <br>
        Children’s Ministry <br>
      </td>
      <td>
        Divine Healing <br>
        Biblical Prosperity <br>
        New Testament Survey <br>
        Old Testam. People and Faith <br> 
        Business in Ministry <br>
        Ministry Gifts <br>
       Supportive Ministry <br>
        Children & Youth Ministry <br>
      </td>
    </tr>
  </tbody>
</table>

<b><u> 3.2 GRADING SYSTEM </u></b> <br><br>

<span style="margin-left: 5%;">
  The RBTC Ozamiz City, Philippines follows the 1.000-4.000 grading system patterned after the American Universities. This system uses the 4.0 grade point equivalence as the highest grade, while 0.0 grade point equivalence is considered the lowest possible grade. 0.0 grade point equivalence is considered a failing mark.
</span> <br><br>

<table class="table table-bordered">
  <thead>
    <tr>
      <th scope="col">Grade Point Equivalence</th>
      <th scope="col"> Letter Grade Equivalence </th>
      <th scope="col">Description </th>
       <th scope="col"> % Equivalence </th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td> 4.0 </td>
      <td> A+ </td>
      <td> Excellent </td>
       <td> 97%-100% </td>
    </tr>
      <tr>
      <td> 3.5</td>
      <td> A </td>
      <td> Very Good </td>
       <td> 93%-96% </td>
    </tr>
      <tr>
      <td> 3.0 </td>
      <td> B+ </td>
      <td> Good </td>
       <td> 89%-92% </td>
    </tr>
     <tr>
      <td> 2.5 </td>
      <td> B </td>
      <td> Satisfactory </td>
       <td> 85%-88% </td>
    </tr>
    <tr>
      <td> 2.0 </td>
      <td> C+ </td>
      <td> Fair </td>
       <td> 80%-84% </td>
    </tr>
    <tr>
      <td> 1.5 </td>
      <td> C </td>
      <td> Pass </td>
       <td> 75%-79% </td>
    </tr>
     <tr>
      <td> 1.0 </td>
      <td> D </td>
      <td> Conditional(passing by removal or retake) </td>
       <td> 70%-74% </td>
    </tr>
    <tr>
      <td> 0.0 </td>
      <td> F </td>
      <td> Fail </td>
       <td> Below 70% </td>
    </tr>
  </tbody>
</table>

  <span style="margin-left: 15%;"> INC – UNSATISFIED REQUIREMENTS </span>  <br>
  <span style="margin-left: 15%;"> NGA – NO GRADE DUE TO ABSENCES </span>  <br>
  <span style="margin-left: 15%;"> DRP – DROPPED </span>  <br><br>

 <span style="margin-left: 5%;"> Note: In case of INC or NGA, the student must settle matters with the instructor(s) concerned </span>  <br> <br><br>
 

 <b><u> 3.3 DRESS CODE </u></b> <br><br>

<span> <b>MALE</b> </span>  <br>

<table class="table table-bordered">
  <thead>
    <tr>
      <!-- <th scope="col">#</th>
      <th scope="col">First</th> -->
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><b><u><i>Type A</i></u></b><br>
        For Formal or Special Occasion
      </td>
      <td>Polo shirts or barongs or long sleeves (ties are optional) slacks, leather shoes.</td>
    </tr>
    <tr>
      <td><b><u><i>Type B</i></u></b><br>
        Classroom Uniform
      </td>
      <td>Collared shirts, jeans or slacks, closed shoes (no sandals).</td>
    </tr>
    <tr>
      <td><b><u><i>Type C</i></u></b><br>
        Outdoor Activities
      </td>
      <td> T-shirts, jeans or short pants, shoes, slippers or sandals. </td>
    </tr>
  </tbody>
</table>

<span > <b>FEMALE </b></span>  <br>

<table class="table table-bordered">
  <thead>
    <tr>
      <!-- <th scope="col">#</th>
      <th scope="col">First</th> -->
    </tr>
  </thead>
  <tbody>
    <tr>
      <td><b><u><i>Type A</i></u></b><br>
        For Formal or Special Occasion
      </td>
      <td>Decent Formal or Casual Dresses, formal shoes</td>
    </tr>
    <tr>
      <td><b><u><i>Type B</i></u></b><br>
        Classroom Uniform
      </td>
      <td>Dresses ,Blouses/Collared Shirts, jeans or slacks, skirts ,shoes or sandals
(Dress/skirt length must be mid-knee or longer)
</td>
    </tr>
    <tr>
      <td><b><u><i>Type C</i></u></b><br>
        Outdoor Activities
      </td>
      <td> T-shirts, jeans or short pants, shoes, slippers or sandals. </td>
    </tr>
  </tbody>
</table>

<br><br>
<b><u> 3.4. GRADUATION REQUIREMENTS </u></b> <br><br>

<span style="margin-left: 5%;"> A. The  student must satisfactorily complete the assigned courses set by the school, with a General Point Average(GPA)  </span> <br>
<span style="margin-left: 7%;">of not less than 75% , as well as comply with all other rules and regulations of the school. 
  </span> <br><br>

  <span style="margin-left: 5%;"> B. Every candidate for graduation must give evidence of true Christian life and character during the school year at </span> <br>
  <span style="margin-left: 7%;">RBTCS in order to be recommended by the faculty for graduation.  Any lifestyle conduct which is clearly defined by </span> <br>
  <span style="margin-left: 7%;"> God’s Word as being unholy or evil will disqualify a student from graduation. 
  </span> <br><br>

<span style="margin-left: 5%;"> C. Diplomas will be released only if a student’s financial accounts are current, and in satisfactory condition.
  </span> <br><br>


<span style="margin-left: 5%;"> D.  Attendance at Graduation Rehearsal and Commencement is required of all students in order to receive a diploma.</span> <br>
<span style="margin-left: 7%;"> Exceptions will only be granted by the Director of RHEMA in cases of extreme need or hardship. 
  </span> <br><br>

</p>
  </div>
  <div class="tab"> 
    <p style="margin:7%;"><b><u>PART II </u></b> <br><br>
  <b> HOUSE RULES </b><br><br>

  <span style="margin: 5%;"><b> I. SCHEDULES </b><br><br>

      <b><u> 1. Classes </u></b><br>
          <span style="margin-left: 5%;"> a. Morning Classes </span> 
          <span style="margin-left: 17%;"> 8:00-11:45 AM </span> <br>
          <span style="margin-left: 5%;"> b. Afternoon Classes </span>
          <span style="margin-left: 15%;">Scheduled by the Instructor as approved by the Administration </span> <br><br>

      <b><u> 2. Prayers and Morning Devotionals</u></b> <br>
        <span style="margin-left: 5%;"> a. Mid-Day Prayers  </span> 
          <span style="margin-left: 12%;"> 1:00-1:30 PM (Tuesday to Friday) </span> <br>
          <span style="margin-left: 5%;"> b. Chain Prayer </span>
          <span style="margin-left: 15%;"> Required participation. Times & Content set by the Administration </span> <br><br>

      <b><u>3. Meals </u></b> <br>
      <span style="margin-left: 5%;"> a. Breakfast  </span> 
          <span style="margin-left: 15%;"> 7:00 - 7:30 AM </span> <br>
          <span style="margin-left: 5%;"> b. Lunch </span>
          <span style="margin-left: 17%;"> 12:00 - 12:30 Noon </span><br>
          <span style="margin-left: 5%;"> c. Dinner </span>
          <span style="margin-left: 17%;"> 6:00 - 6:30 PM </span> <br> <br>

      <b><u> 5. Leaving the Compound </u></b><br>
      <span style="margin-left: 5%;"> a. During weekdays </span> <br>
      <span style="margin-left: 15%;"> Mondays (for females)</span> 
       <span style="margin-left: 20%;"> 3:00 - 6:00 PM</span> <br>
       <span style="margin-left: 15%;"> Thursdays (for males)</span>
       <span style="margin-left: 21%;"> 3:00 - 6:00 PM</span> <br>
       <span style="margin-left: 5%;"> b. Saturdays </span>
      <span style="margin-left: 39%;"> 1:00 - 5:00 PM</span> <br>
      <span style="margin-left: 5%;"> c. Home visits </span>
      <span style="margin-left: 37%;"> Once a month-on weekends only </span> <br>
       <span style="margin-left: 5%;"> d. Approved outreach: Students with activities handled in their local church must inform and secure </span> <br>
       <span style="margin-left: 7%;">  approval to do so first, from the School Administration</span> <br><br>

        <b><u>6. Emergencies </u></b> <br>
      <span style="margin-left: 5%;"> There are no excused absences, except in the case of extreme emergencies </span> <br>
      <span style="margin-left: 5%;color: red;"> Note: Student’s absences for two or more days due to sickness or other medical </span><br>
      <span style="margin-left: 5%;color: red;">  reasons require Medical Certificate to be considered excused. </span> <br><br>

      <span style="margin-left: 5%;"><b><u><i> Emergency: We define “emergency” as: </i></u></b></span><br>
      <span style="margin-left: 5%;">a. Serious sickness or injury (requiring immediate medical attention),</span><br> 
      <span style="margin-left: 5%;">b. Death of an immediate family member,</span><br> 
      <span style="margin-left: 5%;">c. Catastrophic loss of property(fire, flood, etc.)</span><br> <br>

      <span style="margin-left: 5%;"><i> Immediate Family: </i> For the purpose of emergency exit from the compound, we define </span><br>
      <span style="margin-left: 5%;">immediate family as: </span><br>
      <span style="margin-left: 5%;">a. If single: </span><br>
      <span style="margin-left: 15%;">&#9632; Father </span><br> 
      <span style="margin-left: 15%;">&#9632; Mother </span><br> 
      <span style="margin-left: 15%;">&#9632; Sister </span><br> 
      <span style="margin-left: 15%;">&#9632; Brother </span><br> <br>

       <span style="margin-left: 5%;">a. If married: </span><br>
      <span style="margin-left: 15%;">&#9632; All of the above </span><br> 
      <span style="margin-left: 15%;">&#9632; Spouse </span><br> 
      <span style="margin-left: 15%;">&#9632; Son </span><br> 
      <span style="margin-left: 15%;">&#9632; Daughter </span><br> <br>

       <b><u> 7. Curfew </u></b> <br>
      <span style="margin-left: 5%;">a. Dormitory lights off: </span><br>
      <span style="margin-left: 15%;"> 09:30 PM - Sunday to Thursday  <br>
      <span style="margin-left: 15%;">   10:00 PM - Friday to Saturday<br><br>

        <span style="margin: 5%;"><b> II. OFF LIMIT AREAS </b><br><br>
          <span style="margin-left: 5%;"> 1. White House (including laundry areas at the back) </span><br>
          <span style="margin-left: 5%;"> 2. Staff House (including the Big Kitchen area) </span><br>
          <span style="margin-left: 5%;"> 3. Staff Office (including areas at the back) </span><br>
          <span style="margin-left: 5%;"> 4. Dormitory 4th Floor (Upper Room) </span><br>
          <span style="margin-left: 5%;"> 5. Male students are not allowed: </span><br>
          <span style="margin-left: 10%;"> a. To visit or congregate on the designated floor for females, which is the </span><br>
          <span style="margin-left: 10%;"> 2nd floor of the dorm. </span><br>
          <span style="margin-left: 10%;"> b. To visit, congregate near, or go into the female quarters. </span><br>
          <span style="margin-left: 10%;"> c. To visit, congregate near, or use the female CR’s </span><br>
          <span style="margin-left: 5%;"> 6. Female students are not allowed: </span><br>
          <span style="margin-left: 10%;"> a. To visit or congregate on the designated floor for males, which is the  </span><br>
          <span style="margin-left: 10%;"> 3rd floor of the dorm. </span><br>
          <span style="margin-left: 10%;"> b. To visit, congregate near, or go into the male quarters. </span><br>
          <span style="margin-left: 10%;"> c. To visit, congregate near, or use the male CR’s </span><br>
           <span style="margin-left: 5%;"> 7. Dorm air -conditioned rooms </span><br><br>

           <span style="margin: 5%;"><b> III. ACCIDENTS AND SAFETY </b><br><br>
            <span style="margin-left: 5%;"> The prevention of accidents is primarily the student’s individual responsibility. If any unsafe conditions are detected, report them to your superiors immediately. RBTC strives to develop and maintain safe living condition and encourage you to be careful and practice safety at all times. </span><br>
      </p>
  </div>
  <div class="tab"> 
    <p style="margin:7%;"><b><u>PART III </u></b> <br><br>
    <b> Section 1: POLICIES ON VIOLATIONS AND SANCTIONS </b><br><br>
    
    <b> Introduction </b><br><br>
     <span style="margin-left: 5%;"> In the conduct of monitoring and providing fair treatment and sound judgment, offenses are categorized into 5 levels based on increasing gravity of the offense. The penalty imposed will depend on the group of the offense as well as the number of “active” sanctions a student has for that group. Sanctions have a prescribed active period, after which they lapse and will no longer be considered in counting the number of sanctions, as only “active” penalties will be considered. </span><br><br>

      <span style="margin-left: 5%;"> Often than not, it is always the implementation which has always been the challenge since problems arise not from the rules but from their implementation. Regular assessment with regards to implementation of standards and policies shall be conducted as deemed necessary. Rest assured that prior to any changes made to any rule, all RBTC Personnel and Students will be informed and in no instance will any student be penalized under a rule that was not either announced or disseminated at the time the offense was committed. </span><br><br>

        <span style="margin-left: 5%;"> As any other practice of implementing standards and practices, the implementation of such rules stated herein will undergo two (2) basic processes.</span><br>
        <span style="margin-left: 15%;"> a. Establishing that an offense has been committed </span><br>
        <span style="margin-left: 15%;"> b. Determining the appropriate disciplinary course of action </span><br><br>

        <span style="margin-left: 5%;"> The Head Dean or any appointed representatives will strictly implement these policies. Any student who is found to be acting in a manner that brings discredit to the kingdom of God and/or RBTC will be disciplined, even to the extent of suspension or dismissal from RBTC. </span><br><br>

        <span> Classification: </span>

          <table class="table table-bordered">
            <thead>
              <tr>
                <th colspan="5" style="text-align:center;"> Number of times committed </th>
              </tr>
            </thead>
          <tbody>
            <tr style="text-align:center;">
              <td> Level of Offense </td>
              <td> 1st </td>
              <td> 2nd </td>
               <td> 3rd </td>
               <td> 4th </td>
            </tr>
              <tr style="text-align:center;">
                <td> I </td>
                <td> OR </td>
                <td> WR </td>
                <td> SUS </td>
                <td> DIS </td>
            </tr>
              <tr style="text-align:center;">
              <td> II </td>
              <td> WR </td>
              <td> SUS </td>
               <td> DIS </td>
               <td>  </td>

            </tr>
             <tr style="text-align:center;">
              <td> III </td>
              <td> SUS </td>
              <td> DIS </td>
              <td>  </td>
               <td>  </td>
            </tr>
            <tr style="text-align:center;">
              <td> IV </td>
              <td> DIS </td>
              <td> </td>
              <td> </td>
              <td> </td>
            </tr>
            <tr style="text-align:center;">
              <td> OPEN </td>
              <td colspan="4"> Warning/Suspension with School’s Discretion to determine the number of days/Dismissal </td>
            </tr>
          </tbody>
        </table>

        <span style="margin-left: 15%;"> <b> OR</b> -<i>Oral Reprimand</i> </span>
        <span style="margin-left: 35%;"> <b> SUS</b> -<i>Suspension</i> </span> <br>
        <span style="margin-left: 15%;"> <b> WR</b> -<i>Written Reprimand</i> </span>
        <span style="margin-left: 35%;"> <b> DIS</b> -<i>Dismissal</i> </span><br><br><br>

        <span style="margin-left: 10%;"> <b> • Level I</b> - are light offenses and considered tolerable until such time that repetitive performance of such</span><br> 
        <span style="margin-left: 17%;"> offense is deemed reflective of the substandard quality of character of a student. </span><br>
        <span style="margin-left: 10%;"> <b> • Level II </b> - are considered serious offenses. </span><br> 
        <span style="margin-left: 10%;"> <b> • Level III </b> - are considered grave offenses and are for deliberate actions where such actions are </span><br> 
        <span style="margin-left: 17%;"> “obviously” wrong </span><br> 
        <span style="margin-left: 10%;"> <b> • Level IV </b> - are for intentionally serious and grave offenses. </span><br> 
        <span style="margin-left: 10%;"> <b> • OPEN OFFENSES </b> - are for offenses where there may be a number of variables to be </span><br> 
        <span style="margin-left: 17%;"> considered and where listing all the combinations of these variables would not be </span><br> 
        <span style="margin-left: 17%;">practical (enough evidences has yet to be considered) </span><br> <br> 

         <span style="margin-left: 5%;"> <b> Prescribed Active Period:</b></span><br> <br> 
         <span style="margin-left: 5%;"> Whenever student is proven to have committed an offense, the grouping of the offense will be </span><br> 
          <span style="margin-left: 5%;"> determined and a count will be made of the number of “active” penalties for that particular offense grouping. </span><br> <br> 

         <span style="margin-left: 15%;"> Oral Reprimand - are active for one (1) trimester </span><br> 
         <span style="margin-left: 15%;"> Written Reprimands - are active for two (2) trimesters </span><br> 
         <span style="margin-left: 15%;"> Suspensions   -are active for three (3) trimesters </span><br> <br> 

         <span style="margin-left: 5%;"> Note: The number of “current” penalties in the grouping violated determines the severity of the sanction. </span><br> 
    </p>
  </div>
  <div class="tab"> 
    <p style="margin:7%;"> <br><br>
    <b><u> ARTICLE I Academic/Classroom Behavior</u> </b><br><br>
     <table class="table table-bordered">
            <thead>
              <tr>
                
              </tr>
            </thead>
          <tbody>
            <tr>
              <td> 1.1  Absenteeism- ( failure to appear in class 15 minutes after the scheduled time) </td>
              <td> Level I </td>
            </tr>
              <tr>
                <td> 1.2  Gross absenteeism – 3 and above unexcused  absences per course </td>
                <td> Level II </td>
            </tr>
              <tr>
              <td> 1.3  Tardiness- failure to appear in class 3 mins. After the schedule </td>
              <td> Level I </td>
            </tr>
             <tr>
              <td> 1.4  Habitual Tardiness-3 and above  lates in a one month period </td>
              <td> Level II </td>
            </tr>
            <tr>
              <td> 1.5  Cutting  Classes </td>
              <td> Level I </td>
            </tr>
             <tr>
              <td> 1.6 Cheating in class </td>
              <td> Level II </td>
            </tr>
            <tr>
              <td> 1.7 Disrespect to authority </td>
              <td> Level III </td>
            </tr>
             <tr>
              <td> 1.8 Not paying attention to the instructors </td>
              <td> Level I </td>
            </tr>
            <tr>
              <td>1.9 Creating distraction during classes </td>
              <td> Level I </td>
            </tr>
            <tr>
              <td>1.10 Violation of dress code </td>
              <td> Level I </td>
            </tr>
            <tr>
              <td>1.11 Non-wearing /improper wearing  of ID </td>
              <td> Level I </td>
            </tr>
             <tr>
              <td> 1.13 Failure to meet prescribed passing grade of <br>
                One(1) course subject in a trimester   <br>
                Two(2) course subjects in a trimester  <br>
                Three (3) course subjects in  a trimester 
               </td>
              <td> <br>
              Level I <br>
              Level II <br>
              Open </td>
            </tr>
          </tbody>
        </table>

        <b><u> ARTICLE II Compound Rules </u> </b><br><br>
     <table class="table table-bordered">
            <thead>
              <tr>
                
              </tr>
            </thead>
          <tbody>
            <tr>
              <td> 2.1 Entering restricted areas </td>
              <td> Level I </td>
            </tr>
              <tr>
                <td> 2.2 Not observing curfew hours</td>
                <td> Level I </td>
            </tr>
              <tr>
              <td> 2.3 Going out without permission from the proper authorities </td>
              <td> Level I </td>
            </tr>
             <tr>
              <td> 2.4 Failure to comply with the time to return indicated in the permission slip </td>
              <td> Level I </td>
            </tr>
            <tr>
              <td> 2.5 Vandalism </td>
              <td> Level II </td>
            </tr>
             <tr>
              <td> 1.6 Cheating in class </td>
              <td> Level II </td>
            </tr>
          </tbody>
        </table>

          <b><u> ARTICLE III Misconduct </u> </b><br><br>
     <table class="table table-bordered">
            <thead>
              <tr>
                
              </tr>
            </thead>
          <tbody>
            <tr>
              <td> 3.1 Committing acts of immorality (improper sexual advances, either heterosexual or homosexual) </td>
              <td> Open </td>
            </tr>
              <tr>
                <td> 3.2 Sexual and other harassment</td>
                <td> Level III </td>
            </tr>
              <tr>
              <td> 3.3 Commission of vices ( drinking intoxicating beverages ,smoking, gambling, etc.) </td>
              <td> Level III </td>
            </tr>
             <tr>
              <td> 3.4 Buying, selling, possession or consumption of illegal drugs </td>
              <td> Level IV </td>
            </tr>
            <tr>
              <td> 3.5 Fighting,quarrelling,using disrespectful,abusive,indecent or offensive language against a student/staff </td>
              <td> Open </td>
            </tr>
             <tr>
              <td> 3.6 Threatening fellow students, instructors, or other MKMI/Rhema Personnel. </td>
              <td> Level III </td>
            </tr>
             <tr>
              <td> 3.7 Influencing or encouraging other students to commit  any acts in violation to policies and procedures </td>
              <td> Level II </td>
            </tr>
            <tr>
              <td> 3.8 Insubordination or Insinuating/influencing other students to commit acts of insubordination/insurgency against authorities or school administration </td>
              <td> Open </td>
            </tr>
            <tr>
              <td> 3.9 Stealing other people’s properties </td>
              <td> Level III  </td>
            </tr>
            <tr>
              <td> 3.10 Intentionally defacing or damaging School property or the property of other student/staff.</td>
              <td> Level III  </td>
            </tr>
            <tr>
              <td> 3.11 Indulging in horseplay or malicious mischief in any form (e.g shouting and loud laughter) causing distraction and/or disrespect to others </td>
              <td> Level II  </td>
            </tr>
            <tr>
              <td> 3.12 Inflicting bodily injury to students or staff </td>
              <td> Level IV  </td>
            </tr>
            <tr>
              <td> 3.13 Falsification of Signature </td>
              <td> Level III  </td>
            </tr>
          </tbody>
        </table>

           <b><u> ARTICLE IV House Security </u> </b><br><br>
     <table class="table table-bordered">
            <thead>
              <tr>
                
              </tr>
            </thead>
          <tbody>
            <tr>
              <td> 4.1 Possession or concealment of deadly/offensive weapons </td>
              <td> Level III </td>
            </tr>
              <tr>
                <td> 4.2 Refusing to cooperate with school security personnel in the performance of their duties </td>
                <td> Level III </td>
            </tr>
          </tbody>
        </table>

        <b><u> ARTICLE V Network Security </u> </b><br><br>
     <table class="table table-bordered">
            <thead>
              <tr>
                
              </tr>
            </thead>
          <tbody>
            <tr>
              <td> 5.1 Using office equipments for non-school related purposes </td>
              <td> Level I </td>
            </tr>
            <tr>
                <td> 5.2 Illegal acquisition of school information considered confidential </td>
                <td> Level III </td>
            </tr>
            <tr>
                <td> 5.3 Unauthorized attachment of storage media and other computer peripherals </td>
                <td> Level II </td>
            </tr>
          </tbody>
        </table>

        <b><u> ARTICLE VI Others </u> </b><br><br>
     <table class="table table-bordered">
            <thead>
              <tr>
                
              </tr>
            </thead>
          <tbody>
            <tr>
              <td> 6.1  Spreading gossip, malicious statements (true or untrue) against any student/staff </td>
              <td> Level II </td>
            </tr>
            <tr>
              <td> 6.2 Preaching/Spreading strange doctrines </td>
              <td> Level II </td>
            </tr>
            <tr>
              <td> 6.3 Holding unauthorized meeting or gatherings </td>
              <td> Level II </td>
            </tr>
            <tr>
              <td> 6.5 Practicing poor personal hygiene </td>
              <td> Level I </td>
            </tr>
            <tr>
              <td> 6.6 Substituting damage properties with lower quality items from its standard </td>
              <td> Level II </td>
            </tr>
            <tr>
              <td> 6.7 Not following established schedules set by the School Administration </td>
              <td> Level I </td>
            </tr>
          </tbody>
        </table>

         <b><u> CONTENGENCIES: </u> </b><br><br>
         <span style="margin-left:5%"> Any other violations which are not listed here but which directly affect the interests of Rhema Bible Training Center, Ozamiz City, Philippines and its personnel will be dealt with by the RBTC Administration on a case-to-case basis. Due process will be conducted in accordance with Bible Principles, RBTC Policies and the Laws of the Republic of the Philippines.
          </span> <br><br>
    </p>
  </div>
 <div class="tab"> 
    <p style="margin:7%;"><b><u> SECTION II: PROCEDURES </u></b> <br><br>

       <span style="margin: 5%;"><b> 2.1 Financial Obligations </b></span><br>
        <span style="margin: 10%;"> 2.1.1 Tuition fees </span><br>
        <span style="margin: 10%;"> 2.1.2 Unsettled accounts </span> <br>
        <span style="margin: 15%;"> a. Determine the exact account</span> <br>
        <span style="margin: 15%;"> b. Pay the necessary amount </span><br>
        <span style="margin: 10%;"> 2.1.3 Ask for proper receipts for every payment <br></span>
        <span style="margin: 10%;"> 2.1.4 Payments must be transacted with the proper personnel -in-charge </span><br>
        <span style="margin: 10%;"> 2.1.5 If you are unable to pay tuition on time, you must notify the Business </span><br> 
        <span style="margin: 15%;"> Administrator immediately and secure a promissory note co-signed by your </span><br>
        <span style="margin: 15%;">Sponsor/sending Pastor. </span>
        <br><br>

        <span style="margin: 5%;"><b><u> 2.2 Academic procedures </u> </b></span><br>

        <span style="margin: 10%;"> 2.2.1 Special Exam </span><br>
        <span style="margin: 15%;">  a. Pay the exam fee of ₱100.00 </span> <br>
        <span style="margin: 15%;">  b. File a written request at the RBTC Administrative Office, one week after </span> <br>
        <span style="margin: 18%;"> the missed exam </span> <br>
        <span style="margin: 15%;">  c. Secure approval from the Head Dean or any authorized representative </span> <br>
        <span style="margin: 15%;">  d. Present the approved request to instructor concerned </span> <br>
        <span style="margin: 15%;">  e. The instructor will schedule the exam </span> <br>
        <span style="margin: 15%;">  f. Failure to take the examination   means no grade </span> <br>

        <span style="margin: 10%;"> 2.2.2 Late submission of projects </span><br>

         <span style="margin: 15%;">a. Time allowance will be determined by the subject instructor </span> <br>
         <span style="margin: 20%;">Note: Late submission of projects is ground for grade deduction </span> <br>
         <span style="margin: 20%;">Non- submission means no grade </span> <br>

        <span style="margin: 10%;">2.2.3 Grading system </span><br>
         <span style="margin: 15%;"> Correction of grade </span><br>
         <span style="margin: 20%;"> a. bring the matter to the instructor concerned </span> <br>
         <span style="margin: 20%;"> b. secure a note from the instructor that shows the validity of </span> <br>
        <span style="margin: 23%;"> your request </span> <br>
         <span style="margin: 20%;"> c. file a written request to the Head Dean or any authorized  </span> <br>
          <span style="margin: 23%;"> Personnel </span> <br>
         <span style="margin: 20%;"> d. ask for a copy of the recomputed grades </span> <br>

         
    </p>
  </div>

  <div class="tab">
  <p style="margin:7%;"><b><u> 2.3 Complaints and Grievances </u></b> <br><br>

  <span style="margin: 5%;"> <u>PROCEDURE IN FILING A COMPLAINT: </u></span><br>
           <span style="margin: 10%;"> •  Complaint by a student against a student </span><br>
           <span style="margin: 10%;"> •  Complaint by RBTC Personnel/MKMI staff against a student </span><br><br>

           <span style="margin: 10%;"> <b> 1.  Incident Report (IR) </b> </span><br>

           <span style="margin: 15%;"> a. The Incident Report/Complaint shall be the basis for initiating an </span><br> 
           <span style="margin: 15%;"> investigation. It can be a written or verbal report. The content of this report </span><br>
           <span style="margin: 15%;"> is classified as “official” and shall be used for reviewing the facts. An exact </span><br>
          <span style="margin: 15%;"> chronological narration of events including the date, time, place and people  </span><br>
           <span style="margin: 15%;"> involved should be covered </span><br><br>

          <span style="margin: 15%;"> b. Any RBTC personnel or student may initiate the filing of the incident</span><br>
          <span style="margin: 15%;">report or complaint. </span><br><br>

          <span style="margin: 15%;"> c. Department-in-charge’s and Instructor’s Log shall also be accepted </span><br> 
          <span style="margin: 15%;"> as Incident Report whenever incidents occur within their  </span><br>
           <span style="margin: 15%;"> area of jurisdiction. </span><br><br>

          <span style="margin: 15%;"> d. Incident Reports/Complaints shall be filed at the office of </span><br>
          <span style="margin: 15%;"> the Head Dean. </span><br><br>
          <span style="margin: 15%;"> e. From the Head dean, Incident Reports/Complaints will be forwarded to </span><br>
          <span style="margin: 15%;">the Prefect of Discipline (PoD). </span><br><br>

          <span style="margin: 10%;"> <b> 2. Notice to Explain </b> </span><br><br>

          <span style="margin: 15%;"> a. The PoD shall issue a Notice to Explain to the alleged erring </span><br>
           <span style="margin: 15%;">student/s (respondent/s). </span><br><br>
          <span style="margin: 15%;"> b. The Respondent/s should submit his/her explanation letter to the </span><br>
          <span style="margin: 15%;">Prefect of Discipline within 24 hours after the receipt of the said notice.</span><br><br>
          <span style="margin: 15%;">c. Contents of the said explanation letter shall be carefully examined. (An </span><br>
           <span style="margin: 15%;">Investigation Committee may be formed by the PoD, as approved by the </span><br>
           <span style="margin: 15%;">Head Dean if needed). </span><br>
          <span style="margin: 20%;">• After careful examination and a thorough investigation and </span><br> 
          <span style="margin: 20%;"> respondent/s is/are not found violating RBTC Student’s Policies  </span><br> 
           <span style="margin: 20%;">and Procedures, case will be closed and the issue at hand will be  </span><br>
            <span style="margin: 20%;">settled in the Office of the  Prefect  of Discipline. </span><br>
           <span style="margin: 20%;">• If results of the examination and investigation prove that </span><br>
           <span style="margin: 20%;"> respondent/s is/are found in violation of the RBTC Student’s </span><br>
           <span style="margin: 20%;">Policies and Procedures, the procedural flow  </span><br>
           <span style="margin: 20%;">shall then proceed to the next level. </span><br><br>

            <span style="margin: 10%;"> <b> 3. Determine the Offense </b> </span><br><br>

          <span style="margin: 15%;"> a. Base on the level of Offenses and Sanctions Table (see page 10), </span><br>
           <span style="margin: 15%;"> the PoD shall then identify the nature and gravity of the offense to</span><br>
            <span style="margin: 15%;"> determine the appropriate penalty. </span><br><br>

          <span style="margin: 15%;">b. The PoD shall forward his/her report on the case to the Head </span><br>
          <span style="margin: 15%;">Dean with his/her recommendation as to the course of action to </span><br>
            <span style="margin: 15%;">be taken as stated in the RBTC Student’s Handbook </span><br><br>

            <span style="margin: 10%;"> <b> 4. Implementation of Disciplinary Action </b> </span><br><br>

          <span style="margin: 15%;">a. The Head Dean will then issue a directive to the Office of </span><br>
          <span style="margin: 15%;">the Prefect of Discipline to render appropriate sanction  </span><br>
          <span style="margin: 15%;"> to the erring student/s. </span><br><br>

          <span style="margin: 15%;">b. Disciplinary sanctions shall be served by the PoD,</span><br>
          <span style="margin: 15%;">noted by the Head Dean and approved by the School Director,</span><br>
          <span style="margin: 15%;">to the student/s concern.  </span><br><br>

           <span style="margin: 10%;"> <b> 5. Filing </b> </span><br><br>

          <span style="margin: 15%;">a. All files concerning a case shall be properly filed in the Office of </span><br>
          <span style="margin: 15%;"> the Prefect of Discipline. </span><br><br>

          <span style="margin: 15%;">b. Disciplinary Sanction Letters issued to the erring students </span><br>
          <span style="margin: 15%;">shall be attached to their own individual Student’s Personal </span><br>
          <span style="margin: 15%;">File and shall remain in its Prescribed Active Period until expiry. </span><br><br>

          <b><u> * COMPLAINT BY A STUDENT AGAINST RBTC PERSONNEL/MKMISTAFF. </u> </b><br><br>

          <span style="margin: 10%;"> a. While RBTC recognizes the student’s right to file for a complaint, the 
            Student is
          </span><br>
          <span style="margin: 10%;">encouraged to discuss his/her concerns with the Immediate Superior of </span><br>
          <span style="margin: 10%;">the personnel concern before filing a complaint.
          </span><br><br>

          <span style="margin: 10%;"> b. If the Immediate Superior is the alleged cause of grievance,the student will
          </span><br>
           <span style="margin: 10%;">  take the concern to the next level of authority.</span><br><br>

          <span style="margin: 5%;"> Note: </span><br>

           <span style="margin: 10%;">1. Experience shows that most concerns can be resolved informally at </span><br>
           <span style="margin: 10%;">the Immediate Superior level without the need to file for a formal complaint. </span><br><br>

            <span style="margin: 10%;">2. RBTC Administration will provide mediation services to assist students in </span><br>
            <span style="margin: 10%;">resolution of a problem or conflict in this nature. </span><br><br>

            <span style="margin: 10%;">3. If RBTC Personnel/MKMI Staff is found to be violating RBTC/MKMI Personnel </span><br>
            <span style="margin: 10%;">Policies; the Disciplinary Action may be taken against the erring personnel as </span><br>
            <span style="margin: 10%;">prescribed in the Administrative Manual. </span><br><br>


          <b><u> 2.4 Leaving the Compound/Visitation </u> </b><br><br>

          <span style="margin: 5%;"> 1. Secure Permission Slip from the Administrative Office </span><br>
          <span style="margin: 5%;"> 2. Complete the necessary information </span><br>
          <span style="margin: 5%;"> 3. Secure approval from the appropriate Dean: </span><br>
           <span style="margin: 10%;"> a. Women ask from Dean of Women. Men ask from the Dean of Men. </span><br>
           <span style="margin: 10%;"> b. No proxy approvals are to be given by other School faculty or officials, unless such  </span><br>
          <span style="margin: 10%;">approval is deemed an emergency.Present approved Permission Slip to the Security </span><br>
           <span style="margin: 10%;">Guard on duty at the front gate. </span><br>

         <span style="margin: 10%;"> d. Time indicated on the approved Permission Slip must be strictly observed. 
         </span><br>
          <span style="margin: 10%;"> Those coming in late will be disciplined according to school policy 
         </span><br>
         <span style="margin: 10%;">(see Article II, Compound Rules, Section 2.4)
         </span><br><br>

         <span style="margin: 5%;"> Note: Time indicated in the form must be strictly observed. </span><br><br>

         <b><u> CLOSING: </u> </b><br><br>

         <span style="margin: 5%;"> Your relationship with Rhema Bible Training Center, Ozamiz City, Philippines is a relationship that is voluntary, freely entered into by and between you and the school. </span><br><br>

          <span style="margin: 5%;"> As in any relationship, each party has responsibilities and obligations towards each other. In the same way that RBTC guarantees liberal student privileges to its students, you, in turn, are expected to fulfill your responsibility as students of the Bible to RBTC diligently and conscientiously, to the best of your ability. </span><br><br>

  </p>
</div>

<div class="tab"> 
    <p style="margin:7%;"><b><u> REMINDER: </u></b> <br><br>

       <span style="margin: 5%;"> Upon submitting, you hereby attest that you have read all the instructions and policies of the said institution. </span><br>
       <br>

       <h5> <u>HERE IS YOUR INITIAL CREDENTIALS: </u> </h5>
      <b> YOUR USERNAME: </b> 
        <span> <?php echo "RS".$oldtrimester.$oldyearenrolled.$temporaryold.$temporarypwold; ?></span> <br>
      <b> YOUR PASSWORD: </b>
         <span> <?php echo $oldlastname.$temporarypwold; ?> </span> 
      <br><br>
      <div class="alert border-dark alert-dismissible fade show" role="alert">
              <code><i class="bi bi-exclamation-octagon me-1"></i></code>
              <span style="font-size: 15px;"> Kindly take note of your login details. More blessings!  </span>
            </div>         
    </p>
  </div>



  <div style="overflow:auto;">
    <div style="float:right;">
      <button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button>
      <button type="button" id="nextBtn" name="newregister" onclick="nextPrev(1)">Next</button>
    </div>
  </div>
  <!-- Circles which indicates the steps of the form: -->
  <div style="text-align:center;margin-top:40px;">
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
    <span class="step"></span>
     <span class="step"></span>
  </div>

</form>

<?php } }?>
<!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span> RHEMA </span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
      <!-- Designed by <a href="https://www.facebook.com/samitanggggg/"> JME</a> -->
    </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <script src="https://code.jquery.com/jquery-3.7.0.js" integrity="sha256-JlqSTELeR4TLqP0OG9dxM7yDPqX1ox/HfgiSLBj8+kM=" crossorigin="anonymous"></script>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.umd.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>

<script type="text/javascript" src="simplelightbox-master/dist/simple-lightbox.jquery.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>


<script>
var currentTab = 0; // Current tab is set to be the first tab (0)
showTab(currentTab); // Display the current tab

function showTab(n) {
  // This function will display the specified tab of the form...
  var x = document.getElementsByClassName("tab");
  x[n].style.display = "block";
  //... and fix the Previous/Next buttons:
  if (n == 0) {
    document.getElementById("prevBtn").style.display = "none";
  } else {
    document.getElementById("prevBtn").style.display = "inline";
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn").innerHTML = "Submit";
  } else {
    document.getElementById("nextBtn").innerHTML = "Next";
  }
  //... and run a function that will display the correct step indicator:
  fixStepIndicator(n)
}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab");
  // Exit the function if any field in the current tab is invalid:
  if (n == 1 && !validateForm()) return false;
  // Hide the current tab:
  x[currentTab].style.display = "none";
  // Increase or decrease the current tab by 1:
  currentTab = currentTab + n;
  // if you have reached the end of the form...
  if (currentTab >= x.length) {
    // ... the form gets submitted:
    document.getElementById("handbookForm").submit();
     var formData=$(this).serialize();
    return false;
  }
  // Otherwise, display the correct tab:
  showTab(currentTab);
}

function validateForm() {
  // This function deals with validation of the form fields
  var x, y, i, valid = true;
  x = document.getElementsByClassName("tab");
  y = x[currentTab].getElementsByTagName("input");
  // A loop that checks every input field in the current tab:
  for (i = 0; i < y.length; i++) {
    // If a field is empty...
    if (y[i].value == "") {
      // add an "invalid" class to the field:
      y[i].className += " invalid";
      // and set the current valid status to false
      valid = false;
    }
  }
  // If the valid status is true, mark the step as finished and valid:
  if (valid) {
    document.getElementsByClassName("step")[currentTab].className += " finish";
  }
  return valid; // return the valid status
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class on the current step:
  x[n].className += " active";
}
</script>




