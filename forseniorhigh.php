  <?php
// We need to use sessions, so you should always start sessions using the below code.
include 'conn.php';
?>

  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title> GANAAN CHRISTIAN ACADEMY, INC.  </title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <!-- <link href="assets/img/atwoc.png" rel="icon">
    <link href="assets/img/atwoc.png" rel="apple-touch-icon"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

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

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">

    <!-- =======================================================
    * Template Name: NiceAdmin
    * Updated: May 30 2023 with Bootstrap v5.3.0
    * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
    * Author: BootstrapMade.com
    * License: https://bootstrapmade.com/license/
    ======================================================== -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

</head>
    <body>
      <main>
        <div class="container" style="margin-top:3%">
          <section class="section register align-items-center justify-content-center">
            <div class="card">
              <div class="card-body">
                <form action="authenticate.php" method="post">
                  <div class="row">
                    <div class="col">
                      
                    </div>
                    <div class="col">
                      
                    </div>
                    <div class="col">
                      
                    </div>
                  </div>
                  <div class="row">
                    <div class="col">
                     
                    </div>
                    <div class="col text-center">
                      <b>ENROLLMENT FORM </b>
                    </div>
                    <div class="col">
                     
                    </div>
                  </div>
                  <div class="row">
                    <div class="col">
                       <div class="form-group">
                        <label for="formGroupExampleInput"> DATE</label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="" value="<?PHP echo date('m-d-Y');?>">
                      </div>
                    </div>
                    <div class="col text-left">
                     
                    </div>
                     <div class="col">
                      
                    </div>
                    <div class="col">
                      
                    </div>
                  </div>
                  <div class="row">
                    <div class="col">
                        <div class="form-group">
                        <label for="formGroupExampleInput">  STUDENT ID NO:</label>
                        <input type="date" class="form-control" id="formGroupExampleInput" placeholder="">
                      </div>
                    </div>
                    <div class="col">
                    </div>
                     <div class="col">
                      Check the appropriate box only:
                    </div>
                    <div class="col">
                      
                    </div>
                  </div>
                  <div class="row">
                    <div class="col">
                      <div class="form-group">
                        <label for="formGroupExampleInput"> SCHOOL YEAR: </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="" value="<?PHP echo date('Y');?>">
                      </div>
                    </div>
                    <div class="col">
                      
                    </div>
                    <div class="col">
                      <div class="form-check form-check-inline">
                        <input class="form-check-input single-checkbox" type="checkbox" id="noLRN">
                        <label class="form-check-label" for="noLRN">NO LRN</label>
                      </div>

                      <div class="form-check form-check-inline">
                        <input class="form-check-input single-checkbox" type="checkbox" id="withLRN">
                        <label class="form-check-label" for="withLRN">WITH LRN</label>
                      </div>

                      <div class="form-check form-check-inline">
                        <input class="form-check-input single-checkbox" type="checkbox" id="returning">
                        <label class="form-check-label" for="returning">RETURNING (BALIK-ARAL)</label>
                      </div>
                    </div>
                    <div class="col">
                      
                    </div>
                  </div>
                  <div class="row" style="margin-top:3%;">
                    <div class="col text-center" style="background-color:skyblue;">
                        STUDENT INFORMATION
                    </div>
                  </div>
                  <div class="row" style="margin-top:2%;">
                    <div class="col">
                         GRADE LEVEL ENROLL:
                    </div>
                    <div class="col">
                       <input type="text" class="form-control" id="gradelevelenroll" placeholder="">
                    </div>
                    <div class="col text-center">
                      <div class="form-check form-check-inline">
                        <input class="form-check-input single-checkbox" type="checkbox" id="oldstudent">
                        <label class="form-check-label" for="oldstudent">OLD</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input single-checkbox" type="checkbox" id="newstudent">
                        <label class="form-check-label" for="newstudent">NEW</label>
                      </div>
                    </div>
                    <div class="col">
                        PSA BIRTH CERTIFICATE NO:
                    </div>
                    <div class="col">
                      <input type="text" class="form-control" id="" placeholder="">
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col-6">
                      <div class="row">
                        <label for="lrnno" class="col-5 col-form-label">LEARNER REFERENCE NO (LRN):</label>
                        <div class="col-7">
                          <input type="text" class="form-control" id="lrnno" placeholder="">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col text-center" style="background-color:skyblue;">
                        STUDENT DETAILS
                    </div>
                  </div>
                   <div class="row" style="margin-top:1%;">
                    <div class="col ">
                      <div class="form-group">
                        <label for="formGroupExampleInput"> LAST NAME</label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                      </div>
                    </div>
                    <div class="col ">
                        <div class="form-group">
                        <label for="formGroupExampleInput"> FIRST NAME</label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                      </div>
                    </div>
                    <div class="col ">
                        <div class="form-group">
                        <label for="formGroupExampleInput"> MIDDLE NAME</label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                      </div>
                    </div>
                    <div class="col ">
                        <div class="form-group">
                        <label for="formGroupExampleInput"> EXTENSION NAME <span style="font-size:11px;">e.g. Jr., III (If applicable)</span></label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                      </div>
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col">
                      <div class="form-group">
                        <label for="formGroupExampleInput"> DATE OF BIRTH</label>
                        <input type="date" class="form-control" id="formGroupExampleInput" placeholder="">
                      </div>
                    </div>
                    <div class="col">
                      <div class="form-group">
                        <label for="formGroupExampleInput">SEX</label>
                        <select class="custom-select" id="inputGroupSelect01">
                          <option selected> </option>
                          <option value="M">MALE</option>
                          <option value="F">FEMALE</option>
                        </select>
                      </div>
                    </div>
                    <div class="col">
                      <div class="form-group">
                        <label for="formGroupExampleInput"> AGE </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                      </div>
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col">
                      <div class="form-group">
                        <label for="formGroupExampleInput" >BELONGING TO ANY INDIGENOUS PEOPLE (IP) <br>
                      COMMUNITY/INDIGENOUS CULTURAL COMMUNITY? </label>
                        <select class="custom-select" id="inputGroupSelect01">
                          <option selected> </option>
                          <option value="NO">NO</option>
                          <option value="YES">YES</option>
                        </select>
                      </div>
                    </div>
                    <div class="col">
                      <div class="form-group">
                        <label for="formGroupExampleInput">If YES, PLEASE SPECIFY:</label>
                         <textarea class="form-control" placeholder="" id="floatingTextarea"></textarea>
                      </div>
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col">
                      <div class="form-group">
                        <label for="formGroupExampleInput"> MOTHER TONGUE: </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                      </div>
                    </div>
                    <div class="col">
                      <div class="form-group">
                        <label for="formGroupExampleInput"> RELIGION: </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                      </div>
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col text-center" style="background-color:skyblue;">
                        ADDRESS
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col">
                        <label for="formGroupExampleInput"> HOUSE NUMBER AND STREET </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                    </div>
                     <div class="col">
                        <label for="formGroupExampleInput"> BARANGAY </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                    </div>
                  </div>
                   <div class="row" style="margin-top:1%;">
                    <div class="col">
                        <label for="formGroupExampleInput"> CITY/MUNICIPALITY/PROVINCE/COUNTRY </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                    </div>
                  </div>
                   <div class="row" style="margin-top:1%;">
                    <div class="col text-center" style="background-color:skyblue;">
                         PARENT'S/GUARDIAN'S INFORMATION
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col">
                        <label for="formGroupExampleInput"> Father’s Name (Last Name, First Name, Middle Name) </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                    </div>
                     <div class="col">
                        <label for="formGroupExampleInput">  Mother’s Name (Last Name, First Name, Middle Name) </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col">
                        <label for="formGroupExampleInput"> Guardian’s Name (Last Name, First Name, Middle Name)  </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                    </div>
                     <div class="col">
                        <label for="formGroupExampleInput"> Contact Number (Mother) </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col">
                        <label for="formGroupExampleInput"> Telephone No. </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                    </div>
                     <div class="col">
                        <label for="formGroupExampleInput">   (Father): </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                    </div>
                  </div>
                  <div class="row" style="margin-top:1%;">
                    <div class="col">
                        <label for="formGroupExampleInput"> In-case of Emergency:  </label>
                         <select class="custom-select" id="inputGroupSelect01">
                          <option selected> </option>
                          <option value="MOTHER">MOTHER</option>
                          <option value="FATHER">FATHER</option>
                          <option value="GUARDIAN">GUARDIAN</option>
                        </select>
                    </div>
                     <div class="col">
                        <label for="formGroupExampleInput">   (Guardian):  </label>
                        <input type="text" class="form-control" id="formGroupExampleInput" placeholder="">
                    </div>
                  </div>

                  <div class="row" style="margin-top:2%;">
                    <div class="col text-right">
                      <a class="btn btn-outline-info" href="index.html" role="button"> <i class="bi bi-arrow-left-short"></i> LOGIN </a>
                    </div>
                    <div class="col text-left">
                          <button type="submit" class="btn btn-outline-primary">Submit <i class="bi bi-arrow-right-short"></i></button>
                    </div>
                  </div>
                  
                </form>
              </div>
            </div>
          </section>
       </div>
      </main>
    </body>
</html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>
<script>
  const checkboxes = document.querySelectorAll(".single-checkbox");
  const result = document.getElementById("result");

  checkboxes.forEach((checkbox) => {
    checkbox.addEventListener("change", function () {
      if (this.checked) {
        // Uncheck other checkboxes
        checkboxes.forEach((cb) => {
          if (cb !== this) cb.checked = false;
        });

        // Show which one is selected
        result.innerText = `✅ You selected: ${this.nextElementSibling.innerText}`;
      } else {
        result.innerText = "❌ No option selected";
      }
    });
  });
</script>