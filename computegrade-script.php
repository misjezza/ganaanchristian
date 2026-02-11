<?php

//print_r($_GET);

function fetch_data(){
  include 'conn.php';

//'".$_GET['ministersidno']."'
$query ="SELECT g.*,ass.title,SUM(ass.totalscore)*.10 as Asspercent FROM `tbl_grades` g
inner join tbl_assessment ass on g.titleID=ass.titleID 
where g.studentID='".$_GET['studentID']."' and ass.title like '%ASSIGNMENT%'";

//   $query ="SELECT g.*,ass.title,SUM(ass.totalscore)*.30 as Quizpercent FROM `tbl_grades` g
// inner join tbl_assessment ass on g.titleID=ass.titleID 
// where g.studentID='".$_GET['studentID']."' and ass.title like '%QUIZ%'";

//     $query ="SELECT g.*,ass.title,SUM(ass.totalscore)*.20 as classpercent FROM `tbl_grades` g
// inner join tbl_assessment ass on g.titleID=ass.titleID 
// where g.studentID='".$_GET['studentID']."' and ass.title like '%CLASS%';";


//     $query ="SELECT g.*,ass.title,SUM(ass.totalscore)*.20 as projpercent FROM `tbl_grades` g
// inner join tbl_assessment ass on g.titleID=ass.titleID 
// where g.studentID='".$_GET['studentID']."' and ass.title like '%PROJ%'";

//  $query ="SELECT g.*,ass.title,SUM(ass.totalscore)*.20 as exampercent FROM `tbl_grades` g
// inner join tbl_assessment ass on g.titleID=ass.titleID 
// where g.studentID='".$_GET['studentID']."' and ass.title like '%EXAM%';";

  $exec=mysqli_query($conn, $query);
  if(mysqli_num_rows($exec)>0){
    $row= mysqli_fetch_all($exec, MYSQLI_ASSOC);
    return $row;  
        
  }else{
    return $row=[];
  }
}

$fetchData= fetch_data();
// print_r($fetchData);

show_data($fetchData);
function show_data($fetchData){
 


 if(count($fetchData)>0){

      // $sn=1;
  foreach($fetchData as $data){ 
    // print_r($data);
         $datadetails = array('studentID' => $_GET['studentID'],'title' => $data['title'],'score' => $data['score'],'Asspercent' => $data['Asspercent'],'Quizpercent' => $data['Quizpercent'],'classpercent' => $data['classpercent'],'projpercent' => $data['projpercent'],'exampercent' => $data['exampercent']);



           echo "<form action='computegrade.php' method='POST'>
          <div class='modal-body'>
             <table class='table table-bordered'>
              <thead>
                <tr>
                  <th scope='col'> ASSIGNMENT</th>
                  <th scope='col'>SCORE</th>
                   <th scope='col'> 10%</th>
              </thead>
              <tbody>
                <tr>
                  <td>'.$title.'</th>
                  <td>'.$score.'</td>
                  <td>'.$Asspercent.'</td>
                </tr>
              </tbody>
            </table>
          </div>
                  <div class='modal-footer'>
            <button type='button' class='btn btn-secondary' data-dismiss='modal'> CLOSE </button>
            <button type='submit' name='addscore' class='btn btn-success'> Compute </button>
          </div>
                </form>";
    }
      
  }
  else{
       
    echo "<div class='row'>
      <div class='col-sm'> No Data Found </div> </div>"; 
  }
}

?>