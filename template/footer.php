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
<!-- <script src="hhttps://cdn.datatables.net/buttons/3.0.1/js/dataTables.buttons.js"></script> -->
<!-- <script src="https://cdn.datatables.net/buttons/3.0.1/js/buttons.dataTables.js"></script> -->
<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js"></script>
<script src="https://education.iupui.edu/tep_admin/Editor-PHP-1.9.4/js/dataTables.editor.min.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

  <script type='text/javascript'>
   $(document).ready(function(){

    
     $('#daterange').daterangepicker({
    opens: 'left',
    drops: 'down',
    autoApply: true,
    locale: {
      format: 'YYYY-MM-DD',
      separator: ' - ',
      applyLabel: 'Apply',
      cancelLabel: 'Cancel',
      fromLabel: 'From',
      toLabel: 'To',
      customRangeLabel: 'Custom',
      daysOfWeek: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
      monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
      firstDay: 0
    }
  });


var pending = $('#pendingstudents').DataTable({
     responsive: true,
    // "footerCallback": function ( row, data, start, end, display ) {
    //         var api = this.api(), data;

    //         // Remove the formatting to get integer data for summation
    //         var intVal = function ( i ) {
    //             return typeof i === 'string' ?
    //                 i.replace(/[\$,]/g, '')*1 :
    //                 typeof i === 'number' ?
    //                     i : 0;
    //         };



    //         // computing column Total of the complete result 
    //         var ordained = api
    //             .column( 2 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //   var licensed = api
    //             .column( 3 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //         var exhorter = api
    //             .column( 4 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //    var totalminister = api
    //             .column( 5 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
       
    //         // Update footer by showing the total with the reference of the column index 
    //   $( api.column( 1 ).footer() ).html('Total');
    //         $( api.column( 2 ).footer() ).html(ordained);
    //         $( api.column( 3 ).footer() ).html(licensed);
    //         $( api.column( 4 ).footer() ).html(exhorter);
    //         $( api.column( 5 ).footer() ).html(totalminister);
    //     }, 
            dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA NEW STUDENTS'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA NEW STUDENTS'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA NEW STUDENTS'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA NEW STUDENTS'
                        }
                    ]
    });
        $('#pendingstudents tbody').on( 'click', 'td button#viewmemberbtn', function () {
                    $('#viewmemberdetailsmodal').modal('show');

                    var data = pending.row( $(this).closest('tr') ).data();
                    $.ajax({    
                    type: "GET",
                    data: {
                      sID: data[0]
                    },
                    url: "memberdetails-script.php",             
                    dataType: "html",                  
                    success: function(data){                    
                        $("#memberdetails-container").html(data); 
                       
                    }
                });
                    // $('#id').val(data[0]);
                    $('#sID').val(data[0]);
                    $('#lastname').val(data[1]);
                    $('#Firstname').val(data[2]);
                    $('#MI').val(data[3]);
                    $('#birthdate').val(data[4]);
                    $('#remarks').val(data[5]);
                } );



var masterlist = $('#masterlist').DataTable({
     responsive: true,
    // "footerCallback": function ( row, data, start, end, display ) {
    //         var api = this.api(), data;

    //         // Remove the formatting to get integer data for summation
    //         var intVal = function ( i ) {
    //             return typeof i === 'string' ?
    //                 i.replace(/[\$,]/g, '')*1 :
    //                 typeof i === 'number' ?
    //                     i : 0;
    //         };



    //         // computing column Total of the complete result 
    //         var ordained = api
    //             .column( 2 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //   var licensed = api
    //             .column( 3 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //         var exhorter = api
    //             .column( 4 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //    var totalminister = api
    //             .column( 5 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
       
    //         // Update footer by showing the total with the reference of the column index 
    //   $( api.column( 1 ).footer() ).html('Total');
    //         $( api.column( 2 ).footer() ).html(ordained);
    //         $( api.column( 3 ).footer() ).html(licensed);
    //         $( api.column( 4 ).footer() ).html(exhorter);
    //         $( api.column( 5 ).footer() ).html(totalminister);
    //     }, 
            dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA MASTERLIST'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA MASTERLIST'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA MASTERLIST'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA MASTERLIST'
                        }
                    ]
    });


var masterlistrecord = $('#masterlistrecord').DataTable({
     responsive: true,
    order:[[ 1, "asc" ]],
    lengthMenu: [10, 25, 50, { label: 'All', value: -1 }],
    // "footerCallback": function ( row, data, start, end, display ) {
    //         var api = this.api(), data;

    //         // Remove the formatting to get integer data for summation
    //         var intVal = function ( i ) {
    //             return typeof i === 'string' ?
    //                 i.replace(/[\$,]/g, '')*1 :
    //                 typeof i === 'number' ?
    //                     i : 0;
    //         };



    //         // computing column Total of the complete result 
    //         var ordained = api
    //             .column( 2 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //   var licensed = api
    //             .column( 3 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //         var exhorter = api
    //             .column( 4 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //    var totalminister = api
    //             .column( 5 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
       
    //         // Update footer by showing the total with the reference of the column index 
    //   $( api.column( 1 ).footer() ).html('Total');
    //         $( api.column( 2 ).footer() ).html(ordained);
    //         $( api.column( 3 ).footer() ).html(licensed);
    //         $( api.column( 4 ).footer() ).html(exhorter);
    //         $( api.column( 5 ).footer() ).html(totalminister);
    //     }, 
            dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        }
                    ]
    });



var masterlistforthissem = $('#masterlistforthissem').DataTable({
     responsive: true,
    // "footerCallback": function ( row, data, start, end, display ) {
    //         var api = this.api(), data;

    //         // Remove the formatting to get integer data for summation
    //         var intVal = function ( i ) {
    //             return typeof i === 'string' ?
    //                 i.replace(/[\$,]/g, '')*1 :
    //                 typeof i === 'number' ?
    //                     i : 0;
    //         };



    //         // computing column Total of the complete result 
    //         var ordained = api
    //             .column( 2 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //   var licensed = api
    //             .column( 3 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //         var exhorter = api
    //             .column( 4 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //    var totalminister = api
    //             .column( 5 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
       
    //         // Update footer by showing the total with the reference of the column index 
    //   $( api.column( 1 ).footer() ).html('Total');
    //         $( api.column( 2 ).footer() ).html(ordained);
    //         $( api.column( 3 ).footer() ).html(licensed);
    //         $( api.column( 4 ).footer() ).html(exhorter);
    //         $( api.column( 5 ).footer() ).html(totalminister);
    //     }, 
            dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        }
                    ]
    });

    
var masterlistforthissem_RF = $('#masterlistforthissem_RF').DataTable({
     responsive: true,
    // "footerCallback": function ( row, data, start, end, display ) {
    //         var api = this.api(), data;

    //         // Remove the formatting to get integer data for summation
    //         var intVal = function ( i ) {
    //             return typeof i === 'string' ?
    //                 i.replace(/[\$,]/g, '')*1 :
    //                 typeof i === 'number' ?
    //                     i : 0;
    //         };



    //         // computing column Total of the complete result 
    //         var ordained = api
    //             .column( 2 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //   var licensed = api
    //             .column( 3 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //         var exhorter = api
    //             .column( 4 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
        
    //    var totalminister = api
    //             .column( 5 )
    //             .data()
    //             .reduce( function (a, b) {
    //                 return intVal(a) + intVal(b);
    //             }, 0 );
       
    //         // Update footer by showing the total with the reference of the column index 
    //   $( api.column( 1 ).footer() ).html('Total');
    //         $( api.column( 2 ).footer() ).html(ordained);
    //         $( api.column( 3 ).footer() ).html(licensed);
    //         $( api.column( 4 ).footer() ).html(exhorter);
    //         $( api.column( 5 ).footer() ).html(totalminister);
    //     }, 
            dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA OVERALL STUDENTS'
                        }
                    ]
    });




var groupColumn = 3;
var table = $('#studentgradesample').DataTable({
    // pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3]}],
    order: [[groupColumn, 'asc']],
     displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA SCORES'
                        }
                    ]

});


$('#studentgradesample tbody').on( 'click', 'td button#computebtn', function () {
                    $('#computemodal').modal('show');
 
                    var data = table.row( $(this).closest('tr') ).data();

                   
                    $.ajax({    
                    type: "GET",
                    data: {
                      studentID: data[1]
                    },
                    url: "computegrade-script.php",             
                    dataType: "html",                  
                    success: function(data){                    
                        // $("#computegrade-container").html(data); 
                        console.log(data);
                    }
                });

                    $('#ida').val(data[0]);
                     $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#scs').val(data[4]);
                } );

$('#studentgradesample tbody').on( 'click', 'td button#editdeletebtn', function () {
                    $('#editdeletemodal').modal('show');

                    var data1 = table.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data1[0]);
                     $('#studentID').val(data1[1]);
                    $('#title').val(data1[2]);
                    $('#scs').val(data1[4]);
                } );




// Order by the grouping
$('#studentgradesample tbody').on('click', 'tr.group', function () {
    var currentOrder = table.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


// table.on('click', 'tbody td:not(:first-child)', function (e) {
//     editor.inline(this, {
//         buttons: {
//             label: '&gt;',
//             fn: function () {
//                 this.submit();
//             }
//         }
//     });
// });


 $('#masterlistforthissem tbody').on( 'click', 'td button#viewmasterlistforthissembtn', function () {
                    $('#viewmasterlistforthissemmodal').modal('show');

                    var data = masterlistforthissem.row( $(this).closest('tr') ).data();
                    $.ajax({    
                    type: "GET",
                    data: {
                      sID: data[0]
                    },
                    url: "masterlistforthissem-script.php",             
                    dataType: "html",                  
                    success: function(data){                    
                        $("#masterlistforthissem-container").html(data); 
                       
                    }
                });
                    // $('#id').val(data[0]);
                    $('#sID').val(data[0]);
                    $('#lastname').val(data[1]);
                    $('#Firstname').val(data[2]);
                    $('#MI').val(data[3]);
                    $('#birthdate').val(data[4]);
                    $('#remarks').val(data[5]);
                } );


                
 $('#masterlistforthissem_RF tbody').on( 'click', 'td button#viewmasterlistforthissembtnRF', function () {
                    $('#viewmasterlistforthissemmodal_RF').modal('show');

                    var data = masterlistforthissem_RF.row( $(this).closest('tr') ).data();
                    $.ajax({    
                    type: "GET",
                    data: {
                      sID: data[0]
                    },
                    url: "masterlistforthissemRF-script.php",             
                    dataType: "html",                  
                    success: function(data){                    
                        $("#masterlistforthissemRF-container").html(data); 
                       
                    }
                });
                    // $('#id').val(data[0]);
                    $('#sID').val(data[0]);
                    $('#lastname').val(data[1]);
                    $('#Firstname').val(data[2]);
                    $('#MI').val(data[3]);
                    $('#birthdate').val(data[4]);
                    $('#remarks').val(data[5]);
                } );





 $('#masterlistrecord tbody').on( 'click', 'td button#viewmasterlistbtn', function () {
                    $('#viewmasterlistmodal').modal('show');

                    var data = masterlistrecord.row( $(this).closest('tr') ).data();
                    $.ajax({    
                    type: "GET",
                    data: {
                      sID: data[0]
                    },
                    url: "masterlist-script.php",             
                    dataType: "html",                  
                    success: function(data){                    
                        $("#masterlist-container").html(data); 
                       
                    }
                });
                    // $('#id').val(data[0]);
                    $('#sID').val(data[0]);
                    $('#lastname').val(data[1]);
                    $('#Firstname').val(data[2]);
                    $('#MI').val(data[3]);
                    $('#birthdate').val(data[4]);
                    $('#remarks').val(data[5]);
                } );



var rfmasterlist = $('#RFmasterlist').DataTable({
     responsive: true,
            dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA MASTERLIST'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA MASTERLIST'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA MASTERLIST'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA MASTERLIST'
                        }
                    ]
    });

 $('#RFmasterlist tbody').on( 'click', 'td button#viewrfmasterlistbtn', function () {
                    $('#viewrfmasterlistmodal').modal('show');

                    var data = rfmasterlist.row( $(this).closest('tr') ).data();
                    $.ajax({    
                    type: "GET",
                    data: {
                      sID: data[1]
                    },
                    url: "rfstudentdetails-script.php",             
                    dataType: "html",                  
                    success: function(data){                    
                        $("#rfmasterlist-container").html(data); 
                       
                    }
                });
                    $('#id').val(data[0]);
                    $('#sID').val(data[1]);
                    $('#lastname').val(data[2]);
                    $('#Firstname').val(data[3]);
                    $('#MI').val(data[4]);
                    $('#birthdate').val(data[5]);
                    $('#remarks').val(data[6]);
                } );



 var instructor = $('#adminexport').DataTable( {
        dom: 'Bfrtip',
         displayLength: 12,
        order:[[ 0, "DESC" ]],
         "columnDefs": 
     [
       {
             "targets": [3,4],
             "visible": false
         },
     ],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'Admin Masterlist'
            },
            {
                extend: 'csvHtml5',
                title: 'Admin Masterlist'
            },
            {
                extend: 'excelHtml5',
                title: 'Admin Masterlist'
            },
            {
                extend: 'pdfHtml5',
                title: 'Admin Masterlist'
            }
        ]
    } );


 $('#adminexport tbody').on( 'click', 'td button#editprofilebtn', function () {
                    $('#editinstructorprofilemodal').modal('show');

                    var data = instructor.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#id').val(data[0]);
                    $('#instructorID').val(data[1]);
                    $('#name').val(data[2]);
                    $('#Firstname').val(data[3]);
                    $('#Lastname').val(data[4]);
                } );





 var subjinstructor = $('#subjectsinstructor').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
         displayLength: 12,
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'SUBJECT FOR THIS TRIMESTER'
            },
            {
                extend: 'csvHtml5',
                title: 'SUBJECT FOR THIS TRIMESTER'
            },
            {
                extend: 'excelHtml5',
                title: 'SUBJECT FOR THIS TRIMESTER'
            },
            {
                extend: 'pdfHtml5',
                title: 'SUBJECT FOR THIS TRIMESTER'
            }
        ]
    } );

    

 $('#subjectsinstructor tbody').on( 'click', 'td button#updateinstructor', function () {
                    $('#addsubjectinstructorbtnmodal').modal('show');

                    var data = subjinstructor.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#id').val(data[0]);
                    $('#subjectid').val(data[1]);
                    $('#title').val(data[2]);
                } );





 $('#userlogin').DataTable( {
        //dom: 'Bfrtip',
        order:[[ 0, "asc" ]]
        // buttons: 
        // // [
        // //     'copy', 'csv', 'excel', 'pdf', 'print'
        // // ]
        // [
        //    {
        //         extend: 'copyHtml5',
        //         title: 'SUBJECT FOR THIS TRIMESTER'
        //     },
        //     {
        //         extend: 'csvHtml5',
        //         title: 'SUBJECT FOR THIS TRIMESTER'
        //     },
        //     {
        //         extend: 'excelHtml5',
        //         title: 'SUBJECT FOR THIS TRIMESTER'
        //     },
        //     {
        //         extend: 'pdfHtml5',
        //         title: 'SUBJECT FOR THIS TRIMESTER'
        //     }
        // ]
    } );





var grades = $('#grades').DataTable( {
        dom: 'Bfrtip',
        order:[[ 4, "asc" ]],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'SUBJECT FOR THIS TRIMESTER'
            },
            {
                extend: 'csvHtml5',
                title: 'SUBJECT FOR THIS TRIMESTER'
            },
            {
                extend: 'excelHtml5',
                title: 'SUBJECT FOR THIS TRIMESTER'
            },
            {
                extend: 'pdfHtml5',
                title: 'SUBJECT FOR THIS TRIMESTER'
            }
        ]
    } );


 $('#grades tbody').on( 'click', 'td button#gradestbtn', function () {
                    $('#grademodal').modal('show');

                    var data = grades.row( $(this).closest('tr') ).data();
                    $.ajax({    
                    type: "GET",
                    data: {
                      sID: data[0]
                    },
                    url: "masterlist-script.php",             
                    dataType: "html",                  
                    success: function(data){                    
                        $("#masterlist-container").html(data); 
                       
                    }
                });
                    // $('#id').val(data[0]);
                    $('#sID').val(data[0]);
                    $('#Firstname').val(data[1]);
                    $('#MI').val(data[2]);
                    $('#lastname').val(data[3]);
                } );





 $('#finalgrade').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'ASSESSMENTS'
            },
            {
                extend: 'csvHtml5',
                title: 'ASSESSMENTS'
            },
            {
                extend: 'excelHtml5',
                title: 'ASSESSMENTS'
            },
            {
                extend: 'pdfHtml5',
                title: 'ASSESSMENTS'
            }
        ]
    } );




 $('#assess').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'ASSESSMENTS'
            },
            {
                extend: 'csvHtml5',
                title: 'ASSESSMENTS'
            },
            {
                extend: 'excelHtml5',
                title: 'ASSESSMENTS'
            },
            {
                extend: 'pdfHtml5',
                title: 'ASSESSMENTS'
            }
        ]
    } );


 $('#assessments').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'ASSESSMENTS'
            },
            {
                extend: 'csvHtml5',
                title: 'ASSESSMENTS'
            },
            {
                extend: 'excelHtml5',
                title: 'ASSESSMENTS'
            },
            {
                extend: 'pdfHtml5',
                title: 'ASSESSMENTS'
            }
        ]
    } );


var finalgrade = $('#studentgrade_2nd').DataTable( {
        dom: 'Bfrtip',
         displayLength: 23,
        order:[[ 0, "asc" ]],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );

    
var stud1st = $('#studentgrade1st').DataTable({
    "footerCallback": function(row, data, start, end, display) {
        var api = this.api();

        // helper: convert to number if possible
        var intVal = function(i) {
            if (typeof i === 'string') {
                return isNaN(i) ? NaN : i * 1;
            }
            return typeof i === 'number' ? i : NaN;
        };

        // get current page data (GRADE column only)
        var grades = api
            .column(1, { page: 'current' })
            .data()
            .toArray();

        // filter only valid numeric values
        var numericGrades = grades.filter(function(v) {
            return !isNaN(intVal(v));
        });

        let footerValue;

        if (numericGrades.length > 0) {
            // compute average
            var total = numericGrades.reduce(function(a, b) {
                return intVal(a) + intVal(b);
            }, 0);

            var avg = (total / numericGrades.length).toFixed(2);
            footerValue = avg;
        } else {
            // if no numeric grades (all INC), show red text
            footerValue = '<span style="color:red;">INC</span>';
        }

        // update footer cell
        $(api.column(1).footer()).html(footerValue);
    },
    dom: 'Bfrtip',
    displayLength: 23,
    order: [[0, "asc"]],
    buttons: [
        { extend: 'copyHtml5', title: 'STUDENTS GRADE' },
        { extend: 'csvHtml5',  title: 'STUDENTS GRADE' },
        { extend: 'excelHtml5',title: 'STUDENTS GRADE' },
        { extend: 'pdfHtml5',  title: 'STUDENTS GRADE' }
    ]
});


var stud2nd = $('#studentgrade2ND').DataTable( {
 
    "footerCallback": function(row, data, start, end, display) {
        var api = this.api();

        // helper: convert to number if possible
        var intVal = function(i) {
            if (typeof i === 'string') {
                return isNaN(i) ? NaN : i * 1;
            }
            return typeof i === 'number' ? i : NaN;
        };

        // get current page data (GRADE column only)
        var grades = api
            .column(1, { page: 'current' })
            .data()
            .toArray();

        // filter only valid numeric values
        var numericGrades = grades.filter(function(v) {
            return !isNaN(intVal(v));
        });

        let footerValue;

        if (numericGrades.length > 0) {
            // compute average
            var total = numericGrades.reduce(function(a, b) {
                return intVal(a) + intVal(b);
            }, 0);

            var avg = (total / numericGrades.length).toFixed(2);
            footerValue = avg;
        } else {
            // if no numeric grades (all INC), show red text
            footerValue = '<span style="color:red;">INC</span>';
        }

        // update footer cell
        $(api.column(1).footer()).html(footerValue);
    },
    dom: 'Bfrtip',
    displayLength: 23,
    order: [[0, "asc"]],
    buttons: [
        { extend: 'copyHtml5', title: 'STUDENTS GRADE' },
        { extend: 'csvHtml5',  title: 'STUDENTS GRADE' },
        { extend: 'excelHtml5',title: 'STUDENTS GRADE' },
        { extend: 'pdfHtml5',  title: 'STUDENTS GRADE' }
    ]
});

var stud3RD = $('#studentgrade3RD').DataTable( {
    "footerCallback": function(row, data, start, end, display) {
        var api = this.api();

        // helper: convert to number if possible
        var intVal = function(i) {
            if (typeof i === 'string') {
                return isNaN(i) ? NaN : i * 1;
            }
            return typeof i === 'number' ? i : NaN;
        };

        // get current page data (GRADE column only)
        var grades = api
            .column(1, { page: 'current' })
            .data()
            .toArray();

        // filter only valid numeric values
        var numericGrades = grades.filter(function(v) {
            return !isNaN(intVal(v));
        });

        let footerValue;

        if (numericGrades.length > 0) {
            // compute average
            var total = numericGrades.reduce(function(a, b) {
                return intVal(a) + intVal(b);
            }, 0);

            var avg = (total / numericGrades.length).toFixed(2);
            footerValue = avg;
        } else {
            // if no numeric grades (all INC), show red text
            footerValue = '<span style="color:red;">INC</span>';
        }

        // update footer cell
        $(api.column(1).footer()).html(footerValue);
    },
    dom: 'Bfrtip',
    displayLength: 23,
    order: [[0, "asc"]],
    buttons: [
        { extend: 'copyHtml5', title: 'STUDENTS GRADE' },
        { extend: 'csvHtml5',  title: 'STUDENTS GRADE' },
        { extend: 'excelHtml5',title: 'STUDENTS GRADE' },
        { extend: 'pdfHtml5',  title: 'STUDENTS GRADE' }
    ]
});


var stud4TH = $('#studentgrade4TH').DataTable( {
    "footerCallback": function(row, data, start, end, display) {
        var api = this.api();

        // helper: convert to number if possible
        var intVal = function(i) {
            if (typeof i === 'string') {
                return isNaN(i) ? NaN : i * 1;
            }
            return typeof i === 'number' ? i : NaN;
        };

        // get current page data (GRADE column only)
        var grades = api
            .column(1, { page: 'current' })
            .data()
            .toArray();

        // filter only valid numeric values
        var numericGrades = grades.filter(function(v) {
            return !isNaN(intVal(v));
        });

        let footerValue;

        if (numericGrades.length > 0) {
            // compute average
            var total = numericGrades.reduce(function(a, b) {
                return intVal(a) + intVal(b);
            }, 0);

            var avg = (total / numericGrades.length).toFixed(2);
            footerValue = avg;
        } else {
            // if no numeric grades (all INC), show red text
            footerValue = '<span style="color:red;">INC</span>';
        }

        // update footer cell
        $(api.column(1).footer()).html(footerValue);
    },
    dom: 'Bfrtip',
    displayLength: 23,
    order: [[0, "asc"]],
    buttons: [
        { extend: 'copyHtml5', title: 'STUDENTS GRADE' },
        { extend: 'csvHtml5',  title: 'STUDENTS GRADE' },
        { extend: 'excelHtml5',title: 'STUDENTS GRADE' },
        { extend: 'pdfHtml5',  title: 'STUDENTS GRADE' }
    ]
});


var stud5TH = $('#studentgrade5TH').DataTable( {
    "footerCallback": function(row, data, start, end, display) {
        var api = this.api();

        // helper: convert to number if possible
        var intVal = function(i) {
            if (typeof i === 'string') {
                return isNaN(i) ? NaN : i * 1;
            }
            return typeof i === 'number' ? i : NaN;
        };

        // get current page data (GRADE column only)
        var grades = api
            .column(1, { page: 'current' })
            .data()
            .toArray();

        // filter only valid numeric values
        var numericGrades = grades.filter(function(v) {
            return !isNaN(intVal(v));
        });

        let footerValue;

        if (numericGrades.length > 0) {
            // compute average
            var total = numericGrades.reduce(function(a, b) {
                return intVal(a) + intVal(b);
            }, 0);

            var avg = (total / numericGrades.length).toFixed(2);
            footerValue = avg;
        } else {
            // if no numeric grades (all INC), show red text
            footerValue = '<span style="color:red;">INC</span>';
        }

        // update footer cell
        $(api.column(1).footer()).html(footerValue);
    },
    dom: 'Bfrtip',
    displayLength: 23,
    order: [[0, "asc"]],
    buttons: [
        { extend: 'copyHtml5', title: 'STUDENTS GRADE' },
        { extend: 'csvHtml5',  title: 'STUDENTS GRADE' },
        { extend: 'excelHtml5',title: 'STUDENTS GRADE' },
        { extend: 'pdfHtml5',  title: 'STUDENTS GRADE' }
    ]
});


var stud6TH = $('#studentgrade6TH').DataTable( {
    "footerCallback": function(row, data, start, end, display) {
        var api = this.api();

        // helper: convert to number if possible
        var intVal = function(i) {
            if (typeof i === 'string') {
                return isNaN(i) ? NaN : i * 1;
            }
            return typeof i === 'number' ? i : NaN;
        };

        // get current page data (GRADE column only)
        var grades = api
            .column(1, { page: 'current' })
            .data()
            .toArray();

        // filter only valid numeric values
        var numericGrades = grades.filter(function(v) {
            return !isNaN(intVal(v));
        });

        let footerValue;

        if (numericGrades.length > 0) {
            // compute average
            var total = numericGrades.reduce(function(a, b) {
                return intVal(a) + intVal(b);
            }, 0);

            var avg = (total / numericGrades.length).toFixed(2);
            footerValue = avg;
        } else {
            // if no numeric grades (all INC), show red text
            footerValue = '<span style="color:red;">INC</span>';
        }

        // update footer cell
        $(api.column(1).footer()).html(footerValue);
    },
    dom: 'Bfrtip',
    displayLength: 23,
    order: [[0, "asc"]],
    buttons: [
        { extend: 'copyHtml5', title: 'STUDENTS GRADE' },
        { extend: 'csvHtml5',  title: 'STUDENTS GRADE' },
        { extend: 'excelHtml5',title: 'STUDENTS GRADE' },
        { extend: 'pdfHtml5',  title: 'STUDENTS GRADE' }
    ]
});


var editdeleteRF = $('#studentfgradeforRF').DataTable({
    dom: 'Bfrtip',
    pageLength: 23,
    order: [[0, "asc"]],
    columnDefs: [
        { targets: [3], visible: false } // Hide SUBJECT ID column
    ],
    language: { emptyTable: "No students found for this subject." },
    buttons: [
        {
            extend: 'copyHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)' // exclude hidden + button col
            }
        },
        {
            extend: 'csvHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        },
        {
            extend: 'excelHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        },
        {
            extend: 'pdfHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        },
        {
            extend: 'print',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        }
    ]
});

// ✅ Click event for edit button
$('#studentfgradeforRF tbody').on('click', 'td button#editdeletebtnforRF', function () {
    $('#editdeletemodalforRF').modal('show');

    var data = editdeleteRF.row($(this).closest('tr')).data();

    // Fill modal fields
    $('#sIDRF').val(data[0]);   // STUDENT ID
    $('#NAMErf').val(data[1]);  // NAME
    $('#GradeRF').val(data[2]); // GRADE
    $('#subjRF').val(data[3]);  // SUBJECT ID (hidden but still available)
});


var editdeleteRF_2nd = $('#studentfgradeforRF_2nd').DataTable({
    dom: 'Bfrtip',
    pageLength: 23,
    order: [[0, "asc"]],
    columnDefs: [
        { targets: [3], visible: false } // Hide SUBJECT ID column
    ],
    language: { emptyTable: "No students found for this subject." },
    buttons: [
        {
            extend: 'copyHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)' // exclude hidden + button col
            }
        },
        {
            extend: 'csvHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        },
        {
            extend: 'excelHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        },
        {
            extend: 'pdfHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        },
        {
            extend: 'print',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        }
    ]
});

// ✅ Click event for edit button
$('#studentfgradeforRF_2nd tbody').on('click', 'td button#editdeletebtnforRF_2nd', function () {
    $('#editdeletemodalforRF_2nd').modal('show');

    var data = editdeleteRF_2nd.row($(this).closest('tr')).data();

    // Fill modal fields
    $('#sIDRF_2nd').val(data[0]);   // STUDENT ID
    $('#NAMErf_2nd').val(data[1]);  // NAME
    $('#GradeRF_2nd').val(data[2]); // GRADE
    $('#subjRF_2nd').val(data[3]);  // SUBJECT ID (hidden but still available)
});


var editdeleteRF_3rd = $('#studentfgradeforRF_3rd').DataTable({
    dom: 'Bfrtip',
    pageLength: 23,
    order: [[0, "asc"]],
    columnDefs: [
        { targets: [3], visible: false } // Hide SUBJECT ID column
    ],
    language: { emptyTable: "No students found for this subject." },
    buttons: [
        {
            extend: 'copyHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)' // exclude hidden + button col
            }
        },
        {
            extend: 'csvHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        },
        {
            extend: 'excelHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        },
        {
            extend: 'pdfHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        },
        {
            extend: 'print',
            title: 'STUDENTS GRADE',
            exportOptions: {
                columns: ':visible:not(:last-child)'
            }
        }
    ]
});

// ✅ Click event for edit button
$('#studentfgradeforRF_3rd tbody').on('click', 'td button#editdeletebtnforRF_3rd', function () {
    $('#editdeletemodalforRF_3rd').modal('show');

    var data = editdeleteRF_3rd.row($(this).closest('tr')).data();

    // Fill modal fields
    $('#sIDRF_3rd').val(data[0]);   // STUDENT ID
    $('#NAMErf_3rd').val(data[1]);  // NAME
    $('#GradeRF_3rd').val(data[2]); // GRADE
    $('#subjRF_3rd').val(data[3]);  // SUBJECT ID (hidden but still available)
});

var editdeleteRF_4th = $('#studentfgradeforRF_4th').DataTable({
    dom: 'Bfrtip',
    pageLength: 23,
    order: [[0, "asc"]],
    columnDefs: [
        { targets: [3], visible: false } // hide SUBJECT ID but keep it in DOM
    ],
    language: {
        emptyTable: "No students found for this subject."
    },
    buttons: [
        {
            extend: 'copyHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'csvHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'excelHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'pdfHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'print',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        }
    ]
});




// ✅ Click event for edit button
$('#studentfgradeforRF_4th tbody').on('click', 'td button#editdeletebtnforRF_4th', function () {
    $('#editdeletemodalforRF_4th').modal('show');

    var data = editdeleteRF_4th.row($(this).closest('tr')).data();

    // Fill modal fields
    $('#sIDRF_4th').val(data[0]);   // STUDENT ID
    $('#NAMErf_4th').val(data[1]);  // NAME
    $('#GradeRF_4th').val(data[2]); // GRADE
    $('#subjRF_4th').val(data[3]);  // SUBJECT ID (hidden but still available)
});


var editdeleteRF_5th = $('#studentfgradeforRF_5th').DataTable({
    dom: 'Bfrtip',
    pageLength: 23,
    order: [[0, "asc"]],
    columnDefs: [
        { targets: [3], visible: false } // hide SUBJECT ID but keep it in DOM
    ],
    language: {
        emptyTable: "No students found for this subject."
    },
    buttons: [
        {
            extend: 'copyHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'csvHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'excelHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'pdfHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'print',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        }
    ]
});


// ✅ Click event for edit button
$('#studentfgradeforRF_5th tbody').on('click', 'td button#editdeletebtnforRF_5th', function () {
    $('#editdeletemodalforRF_5th').modal('show');

    var data = editdeleteRF_5th.row($(this).closest('tr')).data();

    // Fill modal fields
    $('#sIDRF_5th').val(data[0]);   // STUDENT ID
    $('#NAMErf_5th').val(data[1]);  // NAME
    $('#GradeRF_5th').val(data[2]); // GRADE
    $('#subjRF_5th').val(data[3]);  // SUBJECT ID (hidden but still available)
});

// // 5th sem
// var editdeleteRF_5th = $('#studentfgradeforRF_5th').DataTable({
//     dom: 'Bfrtip',
//     pageLength: 23,
//     order: [[0, "asc"]],
//     columnDefs: [
//         { targets: [3], visible: false }
//     ],
//     language: {
//         emptyTable: "No students found for this subject."
//     },
//     buttons: [
//         { extend: 'copyHtml5', title: 'STUDENTS GRADE', exportOptions: { columns: ':visible:not(:last-child)' } },
//         { extend: 'csvHtml5',  title: 'STUDENTS GRADE', exportOptions: { columns: ':visible:not(:last-child)' } },
//         { extend: 'excelHtml5',title: 'STUDENTS GRADE', exportOptions: { columns: ':visible:not(:last-child)' } },
//         { extend: 'pdfHtml5',  title: 'STUDENTS GRADE', exportOptions: { columns: ':visible:not(:last-child)' } },
//         { extend: 'print',     title: 'STUDENTS GRADE', exportOptions: { columns: ':visible:not(:last-child)' } }
//     ]
// });

// 6th sem
// var editdeleteRF_6th = $('#studentfgradeforRF_6th').DataTable({
//     dom: 'Bfrtip',
//     pageLength: 23,
//     order: [[0, "asc"]],
//     columnDefs: [
//         { targets: [3], visible: false }
//     ],
//     language: {
//         emptyTable: "No students found for this subject."
//     },
//     buttons: [
//         { extend: 'copyHtml5', title: 'STUDENTS GRADE', exportOptions: { columns: ':visible:not(:last-child)' } },
//         { extend: 'csvHtml5',  title: 'STUDENTS GRADE', exportOptions: { columns: ':visible:not(:last-child)' } },
//         { extend: 'excelHtml5',title: 'STUDENTS GRADE', exportOptions: { columns: ':visible:not(:last-child)' } },
//         { extend: 'pdfHtml5',  title: 'STUDENTS GRADE', exportOptions: { columns: ':visible:not(:last-child)' } },
//         { extend: 'print',     title: 'STUDENTS GRADE', exportOptions: { columns: ':visible:not(:last-child)' } }
//     ]
// });



var editdeleteRF_6th = $('#studentfgradeforRF_6th').DataTable({
    dom: 'Bfrtip',
    pageLength: 23,
    order: [[0, "asc"]],
    columnDefs: [
        { targets: [3], visible: false } // hide SUBJECT ID but keep it in DOM
    ],
    language: {
        emptyTable: "No students found for this subject."
    },
    buttons: [
        {
            extend: 'copyHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'csvHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'excelHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'pdfHtml5',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        },
        {
            extend: 'print',
            title: 'STUDENTS GRADE',
            exportOptions: { columns: ':visible:not(:last-child)' }
        }
    ]
});

// ✅ Click event for edit button
$('#studentfgradeforRF_6th tbody').on('click', 'td button#editdeletebtnforRF_6th', function () {
    $('#editdeletemodalforRF_6th').modal('show');

    var data = editdeleteRF_6th.row($(this).closest('tr')).data();

    // Fill modal fields
    $('#sIDRF_6th').val(data[0]);   // STUDENT ID
    $('#NAMErf_6th').val(data[1]);  // NAME
    $('#GradeRF_6th').val(data[2]); // GRADE
    $('#subjRF_6th').val(data[3]);  // SUBJECT ID (hidden but still available)
});


var editdelete = $('#studentgrade').DataTable( {
        dom: 'Bfrtip',
         displayLength: 23,
        order:[[ 0, "asc" ]],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );


var finaleditdeleted = $('#finalstudentgrade').DataTable( {
        dom: 'Bfrtip',
         displayLength: 23,
        order:[[ 0, "asc" ]],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );



$('#finalstudentgrade tbody').on( 'click', 'td button#finaleditdeletebtn', function () {
                    $('#editdeletemodalfinal').modal('show');

                    var data = finaleditdeleted.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#idStud').val(data[0]);
                    $('#Stname').val(data[1]);
                    $('#FinalGrade').val(data[2]);
                } );

// 1ST TRIMESTER RA AND IT - FINAL GRADE and ASSESSMENT

var groupColumn = 1;
var raBI = $('#raBIBLE').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raBIBLE tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raBI.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA').val(data[1]);
                    $('#finalsRA').val(data[2]);
                    $('#studRA').val(data[3]);
                    $('#subjRA').val(data[4]);
                } );



var groupColumn = 1;
var raCMF = $('#raChristianMF').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA SCORES'
                        }
                    ]

});

$('#raCMF tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raCMF.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA').val(data[1]);
                    $('#finalsRA').val(data[2]);
                    $('#studRA').val(data[3]);
                    $('#subjRA').val(data[4]);
                } );



// Order by the grouping
$('#raChristianMF tbody').on('click', 'tr.group', function () {
    var currentOrder = raCMF.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raEPH = $('#raEphesians').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA SCORES'
                        }
                    ]

});


$('#raEPH tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raEPH.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA').val(data[1]);
                    $('#finalsRA').val(data[2]);
                    $('#studRA').val(data[3]);
                    $('#subjRA').val(data[4]);
                } );



// Order by the grouping
$('#raEphesians tbody').on('click', 'tr.group', function () {
    var currentOrder = raBI.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raME = $('#raMEthics').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA SCORES'
                        }
                    ]

});


$('#raMEthics tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raME.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA').val(data[1]);
                    $('#finalsRA').val(data[2]);
                    $('#studRA').val(data[3]);
                    $('#subjRA').val(data[4]);
                } );



// Order by the grouping
$('#raMEthics tbody').on('click', 'tr.group', function () {
    var currentOrder = raME.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raPWS = $('#raPractical').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA SCORES'
                        }
                    ]

});


$('#raPractical tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raPWS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                  $('#StudNameRA').val(data[1]);
                    $('#finalsRA').val(data[2]);
                    $('#studRA').val(data[3]);
                    $('#subjRA').val(data[4]);
                } );


// Order by the grouping
$('#raPractical tbody').on('click', 'tr.group', function () {
    var currentOrder = raPWS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raPS = $('#raPubSpeaking').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA SCORES'
                        }
                    ]

});



$('#raPubSpeaking tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raPS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA').val(data[1]);
                    $('#finalsRA').val(data[2]);
                    $('#studRA').val(data[3]);
                    $('#subjRA').val(data[4]);
                } );



// Order by the grouping
$('#raPubSpeaking tbody').on('click', 'tr.group', function () {
    var currentOrder = raPS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raPULS = $('#raPULSPEECH').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA SCORES'
                        }
                    ]

});




$('#raPULSPEECH tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raPULS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA').val(data[1]);
                    $('#finalsRA').val(data[2]);
                    $('#studRA').val(data[3]);
                    $('#subjRA').val(data[4]);
                } );



// Order by the grouping
$('#raPULSPEECH tbody').on('click', 'tr.group', function () {
    var currentOrder = raPULS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raTGC = $('#raTheGC').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA SCORES'
                        }
                    ]

});




$('#raTheGC tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raTGC.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA').val(data[1]);
                    $('#finalsRA').val(data[2]);
                    $('#studRA').val(data[3]);
                    $('#subjRA').val(data[4]);
                } );




// Order by the grouping
$('#raTheGC tbody').on('click', 'tr.group', function () {
    var currentOrder = raTGC.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raMC = $('#raMusiC').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA SCORES'
                        }
                    ]

});


$('#raMusiC tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raMC.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA').val(data[1]);
                    $('#finalsRA').val(data[2]);
                    $('#studRA').val(data[3]);
                    $('#subjRA').val(data[4]);
                } );


// Order by the grouping
$('#raMusiC tbody').on('click', 'tr.group', function () {
    var currentOrder = raMC.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});

// 2ND TRIMESTER - FINAL GRADE RA AND IT


var groupColumn = 1;
var raBRSM = $('#raBIBLERESEARCH').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raBIBLERESEARCH tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raBRSM.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#finalRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raBIBLERESEARCH tbody').on('click', 'tr.group', function () {
    var currentOrder = raBRSM.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raCMinSC = $('#raCHILDRENS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raCHILDRENS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raCMinSC.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#finalRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


var groupColumn = 1;
var raCAWR = $('#raChristianity').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});





$('#raChristianity tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raCAWR.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA2nd').val(data[1]);
                    $('#finalRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );



// Order by the grouping
$('#raChristianity tbody').on('click', 'tr.group', function () {
    var currentOrder = raCAWR.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});

var groupColumn = 1;
var raFL2 = $('#raFaithLanguage2').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raFaithLanguage2 tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raFL2.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA2nd').val(data[1]);
                    $('#finalRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );




// Order by the grouping
$('#raFaithLanguage2 tbody').on('click', 'tr.group', function () {
    var currentOrder = raFL2.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 1;
var raGSMD = $('#raGODS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raGODS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raGSMD.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA2nd').val(data[1]);
                    $('#finalRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );



// Order by the grouping
$('#raGODS tbody').on('click', 'tr.group', function () {
    var currentOrder = raGSMD.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 1;
var raMMALS = $('#raMakingmarriage').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raMakingmarriage tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raMMALS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA2nd').val(data[1]);
                    $('#finalRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );



// Order by the grouping
$('#raMakingmarriage tbody').on('click', 'tr.group', function () {
    var currentOrder = raMMALS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raRR = $('#raREDEMPTION').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});




$('#raREDEMPTION tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raRR.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#finalRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raREDEMPTION tbody').on('click', 'tr.group', function () {
    var currentOrder = raRR.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raSP = $('#raSPIRITOLOGY').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raSPIRITOLOGY tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raSP.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA2nd').val(data[1]);
                    $('#finalRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );



// Order by the grouping
$('#raSPIRITOLOGY tbody').on('click', 'tr.group', function () {
    var currentOrder = raSP.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});

var groupColumn = 1;
var raMC2nd = $('#raMusic2nd').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raMusic2nd tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raMC2nd.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA2nd').val(data[1]);
                    $('#finalRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


var groupColumn = 1;
var raSF = $('#raSUCCESS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raSUCCESS tbody').on( 'click', 'td button#editdeletebtnforRA', function () {
                    $('#editdeletemodalforRA').modal('show');

                    var data = raSF.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA2nd').val(data[1]);
                    $('#finalRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );

// END 2ND TRIMESTER - FINAL GRADE RA AND IT

// 3rd TRIMESTER - FINAL GRADE RA AND IT

var groupColumn = 1;
var angDe = $('#raangDe').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raangDe tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = angDe.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );



var groupColumn = 1;
var disMen = $('#radisMen').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#radisMen tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = disMen.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );


var groupColumn = 1;
var faithLib1 = $('#raFaithLib1').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raFaithLib1 tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = faithLib1.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                  $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );


var groupColumn = 1;
var fpentheo = $('#rafpentheo').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#rafpentheo tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = fpentheo.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );


var groupColumn = 1;
var intworldmission = $('#raintworldmission').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raintworldmission tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = intworldmission.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );


var groupColumn = 1;
var lprinciple = $('#raLprinciple').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raLprinciple tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = lprinciple.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );



var groupColumn = 1;
var pNTPrayers = $('#rapNTPrayers').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#rapNTPrayers tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = pNTPrayers.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );


var groupColumn = 1;
var spriorities = $('#raspriorities').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#raspriorities tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = spriorities.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                   $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );


var groupColumn = 1;
var subandauth = $('#rasubandauth').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#rasubandauth tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = subandauth.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );


$('#raspriorities tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = spriorities.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );


var groupColumn = 1;
var musicclass3rd = $('#ramusicclass3rd').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'RHEMA FINAL GRADE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'RHEMA FINAL GRADE'
                        }
                    ]

});


$('#ramusicclass3rd tbody').on( 'click', 'td button#editdeletebtnforRA3rd', function () {
                    $('#editdeletemodalforRA3rd').modal('show');

                    var data = musicclass3rd.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA3rd').val(data[1]);
                    $('#finalsRA3rd').val(data[2]);
                    $('#studRA3rd').val(data[3]);
                    $('#subjRA3rd').val(data[4]);
                } );

$(document).ready(function () {
  // Init DataTables (hide StudentID + SubjectID)
  $("table.display").each(function () {
    if (!$.fn.DataTable.isDataTable(this)) {
      $(this).DataTable({
        columnDefs: [
          { targets: [3, 4], visible: false, searchable: false }
        ]
      });
    }
  });

  // Load row values into modal (use DataTables API, not td:eq)
  $(document).on("click", ".editdeletebtn", function () {
    let table = $(this).closest("table").DataTable();
    let data = table.row($(this).closest("tr")).data();

    let modal = $("#gradeModalRA");
    modal.find(".StudNameRA").val(data[1]); // Student Name
    modal.find(".finalsRA").val(data[2]);   // Final Grade
    modal.find(".studRA").val(data[3]);     // StudentID (hidden col)
    modal.find(".subjRA").val(data[4]);     // SubjectID (hidden col)

    modal.modal("show");
  });

  // Save update
  $(document).on("click", ".save-grade", function () {
    let modal = $("#gradeModalRA");
    let studID = modal.find(".studRA").val();
    let subjID = modal.find(".subjRA").val();
    let finals = modal.find(".finalsRA").val();

    $.ajax({
      url: "editdelete_finalgrade.php",
      method: "POST",
      data: { action: "update", studentID: studID, subjectID: subjID, finals: finals },
      success: function (res) {
        alert(res || "Grade updated successfully!");
        modal.modal("hide");
        location.reload();
      },
      error: function () {
        alert("❌ Error updating grade.");
      }
    });
  });

  // Delete grade
  $(document).on("click", ".delete-grade", function () {
    let modal = $("#gradeModalRA");
    let studID = modal.find(".studRA").val();
    let subjID = modal.find(".subjRA").val();

    if (!confirm("⚠️ Delete this grade?")) return;

    $.ajax({
      url: "editdelete_finalgrade.php",
      method: "POST",
      data: { action: "delete", studentID: studID, subjectID: subjID },
      success: function (res) {
        alert(res || "Grade deleted successfully!");
        modal.modal("hide");
        location.reload();
      },
      error: function () {
        alert("❌ Error deleting grade.");
      }
    });
  });

  // Fix tab switching (adjust column widths)
  $('a[data-bs-toggle="tab"]').on("shown.bs.tab", function () {
    $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
  });
});

// 1ST TRIMESTER - RA AND IT - SCORES

var groupColumn = 3;
var raBInterS = $('#raBIBLEInterS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'BIBLE INTERPRETATION SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'BIBLE INTERPRETATION SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'BIBLE INTERPRETATION SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'BIBLE INTERPRETATION SCORES'
                        }
                    ]

});


$('#raBIBLEInterS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raBInterS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raBIBLEInterS tbody').on('click', 'tr.group', function () {
    var currentOrder = raBInterS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raCMFS = $('#raChristianMFS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Christian Marriage and Family SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Christian Marriage and Family SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Christian Marriage and Family SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Christian Marriage and Family SCORES'
                        }
                    ]

});


$('#raChristianMFS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raCMFS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raChristianMFS tbody').on('click', 'tr.group', function () {
    var currentOrder = raCMFS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 3;
var raEPHS = $('#raEphesiansS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Ephesians SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Ephesians SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Ephesians SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Ephesians SCORES'
                        }
                    ]

});


$('#raEphesiansS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raEPHS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raEphesiansS tbody').on('click', 'tr.group', function () {
    var currentOrder = raEPHS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raMES = $('#raMEthicsS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Ministerial Ethics SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Ministerial Ethics SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Ministerial Ethics SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Ministerial Ethics SCORES'
                        }
                    ]

});


$('#raMEthicsS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raMES.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raMEthicsS tbody').on('click', 'tr.group', function () {
    var currentOrder = raMES.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raPWSSS = $('#raPracticalSS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Practical Worship Skills SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Practical Worship Skills SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Practical Worship Skills SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Practical Worship Skills SCORES'
                        }
                    ]

});


$('#raPracticalSS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raPWSSS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raPracticalSS tbody').on('click', 'tr.group', function () {
    var currentOrder = raPWSSS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raPSS = $('#raPubSpeakingS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Public Speaking SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Public Speaking SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Public Speaking SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Public Speaking SCORES'
                        }
                    ]

});


$('#raPubSpeakingS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raPSS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raPubSpeakingS tbody').on('click', 'tr.group', function () {
    var currentOrder = raPSS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raPULSS = $('#raPULSPEECHS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Pulpit Speech SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Pulpit Speech SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Pulpit Speech SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Pulpit Speech SCORES'
                        }
                    ]

});


$('#raPULSPEECHS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raPULSS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raPULSPEECHS tbody').on('click', 'tr.group', function () {
    var currentOrder = raPULSS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 3;
var raTGCS = $('#raTheGCS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'The Great Commission SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'The Great Commission SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'The Great Commission SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'The Great Commission SCORES'
                        }
                    ]

});


$('#raTheGCS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raTGCS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raTheGCS tbody').on('click', 'tr.group', function () {
    var currentOrder = raTGCS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raMCS = $('#raMusiCS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Music Class SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Music Class SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Music Class SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Music Class SCORES'
                        }
                    ]

});


// 2ND TRIMESTER - RA AND IT - SCORES

var groupColumn = 3;
var raBRASTMS = $('#raBibleRASTMS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Bible Research and Study Methods SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Bible Research and Study Methods SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Bible Research and Study Methods SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Bible Research and Study Methods SCORES'
                        }
                    ]

});


$('#raBibleRASTMS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raBRASTMS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raBibleRASTMS tbody').on('click', 'tr.group', function () {
    var currentOrder = raBRASTMS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 3;
var raCMSCS = $('#raChildrenMinistrySCS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Childrens Ministry in Small Churches SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Childrens Ministry in Small Churches SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Childrens Ministry in Small Churches SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Childrens Ministry in Small Churches SCORES'
                        }
                    ]

});


$('#raChildrenMinistrySCS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raCMSCS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raChildrenMinistrySCS tbody').on('click', 'tr.group', function () {
    var currentOrder = raCMSCS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});





var groupColumn = 3;
var raCWRS = $('#raChristianityWorldRS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Christianity and World Religions SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Christianity and World Religions SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Christianity and World Religions SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Christianity and World Religions SCORES'
                        }
                    ]

});


$('#raChristianityWorldRS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raCWRS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raChristianityWorldRS tbody').on('click', 'tr.group', function () {
    var currentOrder = raCWRS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});





var groupColumn = 3;
var raFLS = $('#raFaithL2S').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Faith Library 2 SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Faith Library 2 SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Faith Library 2 SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Faith Library 2 SCORES'
                        }
                    ]

});


$('#raFaithL2S tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raFLS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raFaithL2S tbody').on('click', 'tr.group', function () {
    var currentOrder = raFLS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raGSMDS = $('#raGodsSMDS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Gods Sovereignty & Mans Dominion SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Gods Sovereignty & Mans Dominio SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Gods Sovereignty & Mans Dominio SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Gods Sovereignty & Mans Dominion SCORES'
                        }
                    ]

});


$('#raGodsSMDS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raGSMD.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raGodsSMDS tbody').on('click', 'tr.group', function () {
    var currentOrder = raGSMD.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raMMLS = $('#raMakingMLSS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Making Marriage A Love Story SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Making Marriage A Love Story SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Making Marriage A Love Story SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Making Marriage A Love Story SCORES'
                        }
                    ]

});


$('#raMakingMLSS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raMMLS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raMakingMLSS tbody').on('click', 'tr.group', function () {
    var currentOrder = raMMLS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 3;
var raRRS = $('#raRedemptiveRS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Redemptive Realities SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Redemptive Realities SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Redemptive Realities SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Redemptive Realities SCORES'
                        }
                    ]

});


$('#raRedemptiveRS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raRRS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raRedemptiveRS tbody').on('click', 'tr.group', function () {
    var currentOrder = raRRS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raSS = $('#raSpiritologyS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Spiritology SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Spiritology SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Spiritology SCORES'
                        }, 
                        {
                            extend: 'pdfHtml5',
                            title: 'Spiritology SCORES'
                        }
                    ]

});


$('#raSpiritologyS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raSS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raSpiritologyS tbody').on('click', 'tr.group', function () {
    var currentOrder = raSS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raSFS = $('#raSuccessFS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Success Foundation SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Success Foundation SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Success Foundation SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Success Foundation SCORES'
                        }
                    ]

});


$('#raSuccessFS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raSFS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raSuccessFS tbody').on('click', 'tr.group', function () {
    var currentOrder = raSFS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raMC2S = $('#raMusicC2S').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Music Class SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Music Class SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Music Class SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Music Class SCORES'
                        }
                    ]

});


$('#raMusicC2S tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raMC2S.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raMusicC2S tbody').on('click', 'tr.group', function () {
    var currentOrder = raMC2S.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});




// 3RD TRIMESTER - RA AND IT - SCORES

var groupColumn = 3;
var raADS = $('#raAnglesDS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Angels and Demons SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Angels and Demons SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Angels and Demons SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Angels and Demons SCORES'
                        }
                    ]

});


$('#raAnglesDS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raADS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raAnglesDS tbody').on('click', 'tr.group', function () {
    var currentOrder = raADS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 3;
var raDMS = $('#raDiscipleshipMS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Discipleship and Mentoring SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Discipleship and Mentoring SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Discipleship and Mentoring SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Discipleship and Mentoring SCORES'
                        }
                    ]

});


$('#raDiscipleshipMS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raDMS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raDiscipleshipMS tbody').on('click', 'tr.group', function () {
    var currentOrder = raDMS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});




var groupColumn = 3;
var raFL1S = $('#raFaithL1S').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Faith Library 1 SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Faith Library 1 SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Faith Library 1 SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Faith Library 1 SCORES'
                        }
                    ]

});


$('#raFaithL1S tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raFL1S.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raFaithL1S tbody').on('click', 'tr.group', function () {
    var currentOrder = raFL1S.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 3;
var raFPTS = $('#raFoundPTS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Foundation of Pentecostal Theology SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Foundation of Pentecostal Theology SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Foundation of Pentecostal Theology SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Foundation of Pentecostal Theology SCORES'
                        }
                    ]

});


$('#raFoundPTS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raFPTS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raFoundPTS tbody').on('click', 'tr.group', function () {
    var currentOrder = raFPTS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raIWMS = $('#raIntroWMS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Intro to World Missions SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Intro to World Missions SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Intro to World Missions SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Intro to World Missions SCORES'
                        }
                    ]

});


$('#raIntroWMS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raIWMS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raIntroWMS tbody').on('click', 'tr.group', function () {
    var currentOrder = raIWMS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 3;
var raLPS = $('#raLeadershipPS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Leadership Principles SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Leadership Principles SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Leadership Principles SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Leadership Principles SCORES'
                        }
                    ]

});


$('#raLeadershipPS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raLPS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raLeadershipPS tbody').on('click', 'tr.group', function () {
    var currentOrder = raLPS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raPNTPS = $('#raPrincipleNTPS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Principles of New Testament Prayers SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Principles of New Testament Prayers SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Principles of New Testament Prayers SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Principles of New Testament Prayers  SCORES'
                        }
                    ]

});


$('#raPrincipleNTPS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raPNTPS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raPrincipleNTPS tbody').on('click', 'tr.group', function () {
    var currentOrder = raPNTPS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 3;
var raSPS = $('#raSpiritualPS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Spiritual Priorities SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Spiritual Priorities SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Spiritual Priorities SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Spiritual Priorities SCORES'
                        }
                    ]

});


$('#raSpiritualPS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raSPS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raSpiritualPS tbody').on('click', 'tr.group', function () {
    var currentOrder = raSPS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 3;
var raSAS = $('#raSubmissionAS').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Submission and Authority SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Submission and Authority SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Submission and Authority SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Submission and Authority SCORES'
                        }
                    ]

});


$('#raSubmissionAS tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raSAS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raSubmissionAS tbody').on('click', 'tr.group', function () {
    var currentOrder = raSAS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 3;
var raMC3S = $('#raMusicC3S').DataTable({
    pagingType: "full_numbers",
     columnDefs: [{ visible: false, targets: [0,1,3]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    "render": function ( data, type, row, meta ) {
            return parseInt(row.column1,10) + parseInt(row.column2,10) + parseInt(row.column3,10);
   },
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Music Class SCORES'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Music Class SCORES'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Music Class SCORES'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Music Class SCORES'
                        }
                    ]

});


$('#raMusicC3S tbody').on( 'click', 'td button#editdeletebtnforRAgrades1st', function () {
                    $('#editdeletemodalforRAscores_1st').modal('show');

                    var data = raMC3S.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    $('#ida').val(data[0]);
                    $('#studentID').val(data[1]);
                    $('#title').val(data[2]);
                    $('#StudName').val(data[3]);
                    $('#scs').val(data[4]);
                } );


// Order by the grouping
$('#raMusicC3S tbody').on('click', 'tr.group', function () {
    var currentOrder = raMC3S.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


// 4th TRIMESTER -  RA AND IT - SCORES


var groupColumn = 1;
var raES = $('#raEschaS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Eschatology SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Eschatology SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Eschatology SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Eschatology SCORE'
                        }
                    ]

});


$('#raEschaS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raES.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raEschaS tbody').on('click', 'tr.group', function () {
    var currentOrder = raES.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raCHS = $('#raCurchHS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Church History SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Church History SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Church History SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Church History SCORE'
                        }
                    ]

});


$('#raCurchHS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raCHS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raCurchHS tbody').on('click', 'tr.group', function () {
    var currentOrder = raCHS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raCMS = $('#raChurchMngtS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Church Management SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Church Management SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Church Management SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Church Management SCORE'
                        }
                    ]

});


$('#raChurchMngtS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raCMS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raChurchMngtS tbody').on('click', 'tr.group', function () {
    var currentOrder = raCMS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raBVS = $('#raBloodVS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Blood Covenant SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Blood Covenant SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Blood Covenant SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Blood Covenant SCORE'
                        }
                    ]

});


$('#raBloodVS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raBVS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raBloodVS tbody').on('click', 'tr.group', function () {
    var currentOrder = raBVS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raOTSS = $('#raOldTSS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Old Testament Survey SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Old Testament Survey SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Old Testament Survey SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Old Testament Survey SCORE'
                        }
                    ]

});


$('#raOldTSS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raOTSS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raOldTSS tbody').on('click', 'tr.group', function () {
    var currentOrder = raOTSS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 1;
var raDRS = $('#raDoctrineRS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Doctrine of Righteousness SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Doctrine of Righteousness SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Doctrine of Righteousness SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Doctrine of Righteousness SCORE'
                        }
                    ]

});


$('#raDoctrineRS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raDRS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raDoctrineRS tbody').on('click', 'tr.group', function () {
    var currentOrder = raDRS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raSGPS = $('#raSpiritualGPS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Spiritual Growth Principles SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Spiritual Growth Principles SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Spiritual Growth Principles SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Spiritual Growth Principles SCORE'
                        }
                    ]

});


$('#raSpiritualGPS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raSGPS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raSpiritualGPS tbody').on('click', 'tr.group', function () {
    var currentOrder = raSGPS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raGJS = $('#raGospelJS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Gospel of John  SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Gospel of John  SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Gospel of John  SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Gospel of John  SCORE'
                        }
                    ]

});


$('#raGospelJS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raGJS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raGospelJS tbody').on('click', 'tr.group', function () {
    var currentOrder = raGJS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raLTS = $('#raLeadershipTS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Leadership and Teamwork  SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Leadership and Teamwork  SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Leadership and Teamwork  SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Leadership and Teamwork  SCORE'
                        }
                    ]

});


$('#raLeadershipTS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raLTS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raLeadershipTS tbody').on('click', 'tr.group', function () {
    var currentOrder = raLTS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



// 5TH TRIMESTER - RA AND IT - SCORES

var groupColumn = 1;
var raLHS = $('#raLifeHS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Life of Honor SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Life of Honor SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Life of Honor SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Life of Honor SCORE'
                        }
                    ]

});


$('#raLifeHS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raLHS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raLifeHS tbody').on('click', 'tr.group', function () {
    var currentOrder = raLHS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raHBS = $('#raHistoryBS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'History of the Bible SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'History of the Bible SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'History of the Bible SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'History of the Bible SCORE'
                        }
                    ]

});


$('#raHistoryBS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raHBS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raHistoryBS tbody').on('click', 'tr.group', function () {
    var currentOrder = raHBS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});




var groupColumn = 1;
var raDCS = $('#raDoctrineCS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Doctrine of Christ SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Doctrine of Christ SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Doctrine of Christ SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Doctrine of Christ SCORE'
                        }
                    ]

});


$('#raDoctrineCS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raDCS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raDoctrineCS tbody').on('click', 'tr.group', function () {
    var currentOrder = raDCS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 1;
var raCAS = $('#raChurchAdS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Church Administration SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Church Administration SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Church Administration SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Church Administration SCORE'
                        }
                    ]

});


$('#raChurchAdS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raCAS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raChurchAdS tbody').on('click', 'tr.group', function () {
    var currentOrder = raCAS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 1;
var raMHSS = $('#raMinstryHSS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Ministry of the Holy Spirit SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Ministry of the Holy Spirit SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Ministry of the Holy Spirit SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Ministry of the Holy Spirit SCORE'
                        }
                    ]

});


$('#raMinstryHSS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raMHSS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raMinstryHSS tbody').on('click', 'tr.group', function () {
    var currentOrder = raMHSS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});




var groupColumn = 1;
var raTGS = $('#raTheGospelS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'The Gospels SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'The Gospels SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'The Gospels SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'The Gospels SCORE'
                        }
                    ]

});


$('#raTheGospelS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raTGS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raTheGospelS tbody').on('click', 'tr.group', function () {
    var currentOrder = raTGS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});




var groupColumn = 1;
var raABS = $('#raAuthBS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Authority of the Believer SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Authority of the Believer SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Authority of the Believer SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Authority of the Believer SCORE'
                        }
                    ]

});


$('#raAuthBS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raABS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raAuthBS tbody').on('click', 'tr.group', function () {
    var currentOrder = raABS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 1;
var raUGS = $('#raUnderstandingGS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Understanding Grace SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Understanding Grace SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Understanding Grace SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Understanding Grace SCORE'
                        }
                    ]

});


$('#raUnderstandingGS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raUGS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raUnderstandingGS tbody').on('click', 'tr.group', function () {
    var currentOrder = raUGS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 1;
var raCsMS = $('#raChildrensMS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Children’s Ministry  SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Children’s Ministry  SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Children’s Ministry  SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Children’s Ministry  SCORE'
                        }
                    ]

});


$('#raChildrensMS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raCsMS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raChildrensMS tbody').on('click', 'tr.group', function () {
    var currentOrder = raCsMS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



// 6th TRIMESTER - RA AND IT - SCORES

var groupColumn = 1;
var raDHS = $('#raDivineHS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Divine Healing SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Divine Healing SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Divine Healing SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Divine Healing SCORE'
                        }
                    ]

});


$('#raDivineHS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raDHS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raDivineHS tbody').on('click', 'tr.group', function () {
    var currentOrder = raDHS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raBPS = $('#raBibleProsPS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Biblical Prosperity SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Biblical Prosperity SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Biblical Prosperity SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Biblical Prosperity SCORE'
                        }
                    ]

});


$('#raBibleProsPS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raBPS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raBibleProsPS tbody').on('click', 'tr.group', function () {
    var currentOrder = raBPS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raNTSS = $('#raNewTSS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'New Testament Survey SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'New Testament Survey SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'New Testament Survey SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'New Testament Survey SCORE'
                        }
                    ]

});


$('#raNewTSS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raNTSS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raNewTSS tbody').on('click', 'tr.group', function () {
    var currentOrder = raNTSS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raOPFS = $('#raOldPepFS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Old Testament People of Faith SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Old Testament People of Faith SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Old Testament People of Faith SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Old Testament People of Faith SCORE'
                        }
                    ]

});


$('#raOldPepFS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raOPFS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raOldPepFS tbody').on('click', 'tr.group', function () {
    var currentOrder = raOPFS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raBMS = $('#raBibleMinS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Business in Ministry SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Business in Ministry SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Business in Ministry SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Business in Ministry SCORE'
                        }
                    ]

});


$('#raBibleMinS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raBMS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raBibleMinS tbody').on('click', 'tr.group', function () {
    var currentOrder = raBMS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raMGS = $('#raMinistryGS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Ministry Gifts SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Ministry Gifts SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Ministry Gifts SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Ministry Gifts SCORE'
                        }
                    ]

});


$('#raMinistryGS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raMGS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raMinistryGS tbody').on('click', 'tr.group', function () {
    var currentOrder = raMGS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});


var groupColumn = 1;
var raSMS = $('#raSupportiveMS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Supportive Ministry SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Supportive Ministry SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Supportive Ministry SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Supportive Ministry SCORE'
                        }
                    ]

});


$('#raSupportiveMS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raSMS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raSupportiveMS tbody').on('click', 'tr.group', function () {
    var currentOrder = raSMS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});



var groupColumn = 1;
var raCYMS = $('#raChildrenYouthMS').DataTable({
    pagingType: "full_numbers",
    columnDefs: [{ visible: false, targets: [1,3,4]}],
    order: [[groupColumn, 'asc']],
    displayLength: 100,
    drawCallback: function (settings) {
        var api = this.api();
        var rows = api.rows({ page: 'current' }).nodes();
        var last = null;
 
        api.column(groupColumn, { page: 'current' })
            .data()
            .each(function (group, i) {
                if (last !== group) {
                    $(rows)
                        .eq(i)
                        .before(
                            '<tr class="group"><td colspan="5">' +
                                group +
                                '</td></tr>'
                        );
 
                    last = group;
                }
            });
    },
      dom: 'Bfrtip',
            buttons: [
                       {
                            extend: 'copyHtml5',
                            title: 'Children and Youth Ministry  SCORE'
                        },
                        {
                            extend: 'csvHtml5',
                            title: 'Children and Youth Ministry  SCORE'
                        },
                        {
                            extend: 'excelHtml5',
                            title: 'Children and Youth Ministry  SCORE'
                        },
                        {
                            extend: 'pdfHtml5',
                            title: 'Children and Youth Ministry  SCORE'
                        }
                    ]

});


$('#raChildrenYouthMS tbody').on( 'click', 'td button#editdeletebtnforRA2nd', function () {
                    $('#editdeletemodalforRA2nd').modal('show');

                    var data = raCYMS.row( $(this).closest('tr') ).data();
                //     $.ajax({    
                //     type: "GET",
                //     data: {
                //       sID: data[1]
                //     },
                //     url: "masterlist-script.php",             
                //     dataType: "html",                  
                //     success: function(data){                    
                //         $("#masterlist-container").html(data); 
                       
                //     }
                // });
                    // $('#ida').val(data[0]);
                    $('#StudNameRA2nd').val(data[1]);
                    $('#aveRA2nd').val(data[2]);
                    $('#studRA2nd').val(data[3]);
                    $('#subjRA2nd').val(data[4]);
                } );


// Order by the grouping
$('#raChildrenYouthMS tbody').on('click', 'tr.group', function () {
    var currentOrder = raCYMS.order()[0];
    if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        table.order([groupColumn, 'desc']).draw();
    }
    else {
        table.order([groupColumn, 'asc']).draw();
    }

    
});





//STUDENTS
var BI = $('#BIBLE').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
         columnDefs: [{ visible: false, targets: [0]}],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );


var PWS = $('#Practical').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
         columnDefs: [{ visible: false, targets: [0]}],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );


var CMF = $('#ChristianMF').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
         columnDefs: [{ visible: false, targets: [0]}],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );


var EPH = $('#Ephesians').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
         columnDefs: [{ visible: false, targets: [0]}],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );

var ME = $('#MEthics').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
         columnDefs: [{ visible: false, targets: [0]}],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );


var PS = $('#PubSpeaking').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
         columnDefs: [{ visible: false, targets: [0]}],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );


var PULS = $('#PULSPEECH').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
         columnDefs: [{ visible: false, targets: [0]}],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );


var TGC = $('#TheGC').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
         columnDefs: [{ visible: false, targets: [0]}],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );


var MC = $('#MusiC').DataTable( {
        dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
         columnDefs: [{ visible: false, targets: [0]}],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'csvHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'excelHtml5',
                title: 'STUDENTS GRADE'
            },
            {
                extend: 'pdfHtml5',
                title: 'STUDENTS GRADE'
            }
        ]
    } );

 $('#student').DataTable( {
        //dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
        // buttons: 
        // // [
        // //     'copy', 'csv', 'excel', 'pdf', 'print'
        // // ]
        // [
        //    {
        //         extend: 'copyHtml5',
        //         title: 'SUBJECT FOR THIS TRIMESTER'
        //     },
        //     {
        //         extend: 'csvHtml5',
        //         title: 'SUBJECT FOR THIS TRIMESTER'
        //     },
        //     {
        //         extend: 'excelHtml5',
        //         title: 'SUBJECT FOR THIS TRIMESTER'
        //     },
        //     {
        //         extend: 'pdfHtml5',
        //         title: 'SUBJECT FOR THIS TRIMESTER'
        //     }
        // ]
    } );

    

 $('#addfinalgradestudentRF').DataTable( {
      paging: false,
        //dom: 'Bfrtip',
        order:[[ 2, "DESC" ]],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'GRADE FOR THIS TRIMESTER'
            },
            {
                extend: 'csvHtml5',
                title: 'GRADE FOR THIS TRIMESTER'
            },
            {
                extend: 'excelHtml5',
                title: 'GRADE FOR THIS TRIMESTER'
            },
            {
                extend: 'pdfHtml5',
                title: 'GRADE FOR THIS TRIMESTER'
            }
        ]
    } );


 $('#example').DataTable( {
      paging: false,
        //dom: 'Bfrtip',
        order:[[ 2, "DESC" ]],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'GRADE FOR THIS TRIMESTER'
            },
            {
                extend: 'csvHtml5',
                title: 'GRADE FOR THIS TRIMESTER'
            },
            {
                extend: 'excelHtml5',
                title: 'GRADE FOR THIS TRIMESTER'
            },
            {
                extend: 'pdfHtml5',
                title: 'GRADE FOR THIS TRIMESTER'
            }
        ]
    } );

 $('#overallstudent').DataTable( {
        //dom: 'Bfrtip',
        order:[[ 0, "asc" ]],
        buttons: 
        // [
        //     'copy', 'csv', 'excel', 'pdf', 'print'
        // ]
        [
           {
                extend: 'copyHtml5',
                title: 'OVERALL SCORES FOR THIS TRIMESTER'
            },
            {
                extend: 'csvHtml5',
                title: 'OVERALL SCORES FOR THIS TRIMESTER'
            },
            {
                extend: 'excelHtml5',
                title: 'OVERALL SCORES FOR THIS TRIMESTER'
            },
            {
                extend: 'pdfHtml5',
                title: 'OVERALL SCORES FOR THIS TRIMESTER'
            }
        ]
    } );


});

$(document).ready(function() {
    $("td:first-child").each(function() {
        if ($(this).text() === "DROP OUT") {
            $(this).parent().addClass("green");
        }
        else {
            $(this).parent().addClass("red");
        }
    });
});

  </script>


</body>

</html>