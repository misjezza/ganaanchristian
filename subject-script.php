<?php

//print_r($_GET);

function fetch_data(){
  include 'conn.php';

$query ="SELECT sj.*,CONCAT(ins.Firstname,' ',ins.Lastname) as Name
                    FROM `tbl_subjects` sj
                    INNER join tbl_instructors ins on sj.instructors = ins.instructorID
                    WHERE instructorID='".$_GET['instructors ']."'
                    ORDER BY `ID` ASC";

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
         $datadetails = array('instructors ' => $_POST['instructors'],'title' => $data['title'],'instructors' => $data['instructors'], 'Name' => $data['Name'], 'triperiod' => $data['triperiod']);

    echo "<form action='updatesubj.php' method='POST'>
      <div class='modal-body'>

      <div class='table-responsive'>
              <table class='display dataTable' id='subjects'>
                <thead>
                  <tr>
                    <th scope='col'>#</th>
                    <th scope='col'>trimester Period</th>
                    <th scope='col'>Course</th>
                    <!-- <th scope='col'> </th> -->
                  </tr>
                </thead>
                <tbody>
                    <?php
                    $subjlist ='SELECT sj.*,ins.Firstname
                    FROM `tbl_subjects` sj
                    INNER join tbl_instructors ins on sj.instructors = ins.instructorID
                    WHERE instructorID=''
                    ORDER BY `ID` ASC';

                    $query_subj = mysqli_query($conn,$subjlist) or 
                      die (mysqli_error($conn));
                    while($rowsub=$query_subj->fetch_assoc())
                    {
                  ?>
                  <tr>
                    <th scope='row'><?= $rowsub['id'];?></th>
                    <td><?= utf8_encode($rowsub['triperiod']);?></td>
                    <td><?= utf8_encode($rowsub['title']);?></td>
                   <!--  <td> <button type='button' id='addsubject' class='btn btn-primary addsubjectbtn' data-bs-toggle='modal' data-bs-target='#addsubjectbtnmodal'><i class='ri-drag-drop-fill"></i></button>
                    </td> -->
                  </tr>
                    <?php
                }

                  ?>
                </tbody>
              </table>
            </div>

            
        
      </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" name="approveapplicant" class="btn btn-primary"> APPROVE </button>
        </div>
      </form> ";
    }
      
  }
  else{
       
    echo "<div class='row'>
      <div class='col-sm'> No Data Found </div> </div>"; 
  }
}

?>