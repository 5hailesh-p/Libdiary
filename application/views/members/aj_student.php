<?php $this->load->view('members/dash-header') ?>

<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body ">
    <div class="container-fluid">
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Students</a></li>
                <li class="breadcrumb-item active"><a href="#">All Students</a></li>
            </ol>
        </div>
        <!-- row -->


        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">All Students </h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example4" class="display table-responsive-md">
                                <thead>
                                    <tr>
                                        <th>S. no.</th>
                                        <th>SID</th>
                                        <th>Student Name</th>
                                        <th>Desk_No </th>
                                        <th>Shift </th>
                                        <th>Gender </th>
                                        <th>Join Date</th>
                                        <th>Fee</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    // print_r($allData);
                                    if (!empty($allData)) {
                                        $i = 0;
                                        foreach ($allData as $st) { ?>
                                            <tr>
                                                <td><?php echo ++$i; ?></td>
                                                <td><?php echo $st->s_id; ?></td>
                                                <td><?php echo $st->s_name; ?></td>
                                                <td><?php echo $st->s_desk; ?></td>
                                                <td><span class="badge light text-capitalize w-100 <?php if ($st->s_shift == 'morning') echo 'badge-warning';
                                                                                                    elseif ($st->s_shift == 'evening') echo 'badge-primary';
                                                                                                    else echo 'badge-success'; ?> "><?php echo $st->s_shift ?> </span></td>
                                                <td><span class="  text-capitalize fw-bold  <?php if ($st->s_gender == 'female') echo 'text-pink';
                                                                                            else echo 'text-success'; ?> "><?php echo $st->s_gender ?> </span></td>

                                                <td><?php echo $st->s_joindate ?></td>
                                                <td><strong>₹ <?php echo $st->s_fees ?></strong></td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">All Students </h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="studentsTable" class="display table-responsive-md">
                                <thead>
                                    <tr>
                                        <th>S. No.</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                    </tr>
                                </thead>
                                <tbody id="studentsBody">
                                    <?php
                                    // Display the initial set of students from the controller
                                    if (!empty($students)) {
                                        $i = 0;
                                        foreach ($students as $student) {
                                            echo "<tr>
                            <td>" . (++$i) . "</td>
                            <td>" . $student->s_name . "</td>
                            <td>" . $student->s_email . "</td>
                            <td>" . $student->s_phone . "</td>
                        </tr>";
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                            <div id="pagination">
                                <?php
                                // Create pagination buttons based on the total number of students
                                $total_pages = ceil($total_students / 10);
                                for ($i = 1; $i <= $total_pages; $i++) {
                                    echo "<button class='page-link' data-page='$i'>$i</button>";
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--**********************************
            Content body end
        ***********************************-->

<?php $this->load->view('members/dash-footer') ?>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#studentsTable').DataTable();

        // Handle pagination clicks
        $('.page-link').click(function() {
            var page = $(this).data('page');

            // Make AJAX call to fetch next set of students
            $.ajax({
                url: '<?php echo base_url("student10/load_more_students"); ?>',
                type: 'GET',
                data: {
                    page: page
                },
                success: function(response) {
                    var students = JSON.parse(response);

                    // Clear the table body and add new rows
                    $('#studentsBody').empty();
                    $.each(students, function(index, student) {
                        $('#studentsBody').append("<tr><td>" + (index + 1) + "</td><td>" + student.s_name + "</td><td>" + student.s_email + "</td><td>" + student.s_phone + "</td></tr>");
                    });
                }
            });
        });
    });
</script>