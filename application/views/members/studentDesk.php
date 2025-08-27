<?php $this->load->view('members/dash-header') ?>

<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body ">
    <div class="container-fluid">
        <div class="page-titles d-flex justify-content-between align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Students</a></li>
                <li class="breadcrumb-item active"><a href="#">Students Desk</a></li>
            </ol>
            
        </div>

        <!-- model for add new student -->
        <div class="modal fade" id="add_student">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Student</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="card col-12">
                                <div class="card-body">
                                    <div class="basic-form">
                                        <form action="<?php echo base_url() . 'Mstudent/addStudent' ?>" method="post">
                                            <div class="input-group mb-3  input-primary">
                                                <span class="input-group-text">Name</span>
                                                <input type="text" class="form-control" name="s_name">
                                            </div>
                                            <div class="input-group  mb-3 input-primary">
                                                <span class="input-group-text">Mobile</span>
                                                <input type="tel" class="form-control" name="s_phone">
                                            </div>
                                            <div class="input-group  mb-3 input-primary">
                                                <span class="input-group-text">Email</span>
                                                <input type="email" class="form-control" name="s_email">
                                            </div>
                                            <div class="input-group  mb-3 input-primary">
                                                <span class="input-group-text">Password</span>
                                                <input type="password" class="form-control" name="s_pass">
                                            </div>
                                            <div class="input-group  mb-3 input-primary">
                                                <!-- <button class="btn btn-primary" type="button">Button</button> -->
                                                <span class="input-group-text">Shift</span>
                                                <select class="form-select wide form-control" name="s_shift"
                                                    aria-label="Default select example">
                                                    <option selected>Choose...</option>
                                                    <option value="morning">Morning</option>
                                                    <option value="evening">Evening</option>
                                                    <option value="full">Full Shift</option>
                                                </select>
                                            </div>
                                            <div class="input-group mb-3  input-primary">
                                                <span class="input-group-text">Desk_No</span>
                                                <input type="number" class="form-control" name="s_desk">
                                            </div>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <button type="button" class="btn btn-danger light"
                                                    data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-success" name="submit">Success
                                                    <span class="btn-icon-end"><i class="fa fa-check"></i></span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- model for update student -->
    <div class="modal fade" id="allot_desk">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-capitalize">Allot Desk to <b class="sname"></b></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="card col-12">
                            <div class="card-body">
                                <div class="basic-form">
                                    <form action="<?php echo base_url() . 'members/Mdesk/asign' ?>" method="post">
                                        <div class="input-group mb-3  input-primary">
                                            <span class="input-group-text">ID</span>
                                            <input type="text" id="in_id" class="form-control" value="" name="s_id" readonly>
                                        </div>
                                        <div class="input-group mb-3  input-primary">
                                            <span class="input-group-text">Name</span>
                                            <input type="text" id="stname" class="form-control" value="" name="s_name" readonly>
                                        </div>
                                        <div class="input-group  mb-3 input-primary">
                                            <span class="input-group-text">Shift</span>
                                            <input type="text" id="shift" class="form-control" name="s_shift" readonly>
                                        </div>
                                        
                                        <div class="input-group mb-3  input-primary">
                                            <span class="input-group-text">Desk_No</span>
                                            <input type="number" class="form-control" name="s_desk">
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <button type="button" class="btn btn-danger light"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-success" name="assign">Success
                                                <span class="btn-icon-end"><i class="fa fa-check"></i></span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                    <button type="button" name="delete" class="btn btn-primary">Update</button>
                </div> -->
            </div>
        </div>
    </div>



    <!-- row -->


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Profile Datatable</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example3" class="display table-responsive-lg">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Name</th>
                                    <th>Desk_No</th>
                                    <th>Gender</th>
                                    <th>Shift</th>
                                    <th>Mobile</th>
                                    <th>Email</th>
                                    <th>Joining Date</th>
                                    <th>Action</th>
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
                                            <td id="<?php echo 'stname' . $st->s_id; ?>"><?php echo $st->s_name; ?></td>
                                            <td><?php echo $st->s_desk ? $st->s_desk : '0'; ?></td>
                                            <td><span class="  text-capitalize fw-bold  <?php if($st->s_gender == 'female') echo 'text-pink';  else echo 'text-success'; ?> "><?php echo $st->s_gender ?> </span></td>
                                            <td><span class="badge light text-capitalize w-100 <?php if($st->s_shift == 'morning') echo 'badge-warning'; elseif($st->s_shift == 'evening') echo 'badge-primary'; else echo 'badge-success'; ?> "><?php echo $st->s_shift ?> </span></td>
                                            <td><a href="tel:<?php echo $st->s_phone; ?>"><strong><?php echo $st->s_phone; ?></strong></a>
                                            </td>
                                            <td><a href="mailto:<?php echo $st->s_email; ?>"><strong><?php echo $st->s_email; ?></strong></a>
                                            </td>
                                            <td><?php echo $st->s_joindate; ?></td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="#" id="<?php echo 'u' . $st->s_id; ?>"
                                                        class="btn btn-primary shadow btn-xs sharp me-1 crud"
                                                        data-bs-toggle="modal" data-bs-target="#allot_desk"><i
                                                            class="fas fa-plus"></i></a>

                                                </div>
                                            </td>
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
</div>
</div>
<!--**********************************
            Content body end
        ***********************************-->

<?php $this->load->view('members/dash-footer') ?>
<!-- //    let sid = $("<?php //echo 'd'.$st->s_id; ?>") -->

<script>
    // Use event delegation to make sure the event listener works for dynamically added content
$('#example3').on('click', '.crud', function () {
    let sid = $(this).attr("id");
    let name = $("#stname" + sid.slice(1)).text();
    let shift = $("#shift" + sid.slice(1)).text();

    if (sid[0] == "u") {
        $("#in_id").val(sid.substring(1));
        console.log("update");
    } else if (sid[0] == "d") {
        console.log("delete");
    }

    $('.sname').text(name);
    $('#stname').val(name);
    $('#shift').val(shift);
});

</script>