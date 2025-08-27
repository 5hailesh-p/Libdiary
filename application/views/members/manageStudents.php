<?php $this->load->view('members/dash-header') ?>

<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body ">
    <button type="button" class="btn btn-danger mb-2 d-none me-2" id="toastr-danger-top-right-ins-failed">Error</button>
    <div class="container-fluid">
        <div class="page-titles d-flex justify-content-between align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Students</a></li>
                <li class="breadcrumb-item active"><a href="#">Manage Students </a></li>
            </ol>
            <button type="button" class="btn btn-rounded btn-info" data-bs-toggle="modal" data-bs-target="#add_student">
                <span class="btn-icon-start text-info">
                    <i class="fa fa-plus color-info"></i>
                </span>Add New Student</button>
        </div>

        <!-- model for add new student -->
        <div class="modal fade" id="add_student">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Student</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>
                    </div>
                    <div class="modal-body">

                        <div class="row">
                            <div class="col-xl-12 col-xxl-12 col-lg-12">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="card profile-card">
                                            <div class="card-body">
                                                <form action="<?php echo base_url() . 'Members/Mstudent/addStudent' ?>" method="post">
                                                    <div class="mb-5">
                                                        <div class="title mb-4"><span class="fs-18 text-black font-w600">Generals</span></div>
                                                        <div class="row">
                                                            <div class="col-xl-4 col-sm-6">
                                                                <div class="form-group">
                                                                    <label> Name</label>
                                                                    <input type="text" class="form-control" placeholder="Enter Name" name="s_name" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-4 col-sm-6">
                                                                <div class="form-group">
                                                                    <label>Gender</label>
                                                                    <select class="form-control" name="s_gender" required>
                                                                        <option disabled selected>Choose...</option>
                                                                        <option value="male">male</option>
                                                                        <option value="female">Female</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-4 col-sm-6">
                                                                <div class="form-group">
                                                                    <label>Shift</label>
                                                                    <select class=" form-control" name="s_shift" required>
                                                                        <option disabled selected>Choose...</option>
                                                                        <option value="morning">Morning</option>
                                                                        <option value="evening">Evening</option>
                                                                        <option value="full">Full Shift</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-4 col-sm-6">
                                                                <div class="form-group">
                                                                    <label>Desk No.</label>
                                                                    <input type="text" class="form-control" placeholder="Type here" name="s_desk">
                                                                </div>
                                                            </div>

                                                            <div class="col-xl-4 col-sm-6">
                                                                <div class="form-group">
                                                                    <label>Fee</label>
                                                                    <input type="text" class="form-control" placeholder="Fee" name="s_fees" required>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-4 col-sm-6">
                                                                <div class="form-group form-material">
                                                                    <label>Join Date</label>
                                                                    <div class="input-group">
                                                                        <!-- <input type="text" class="form-control" placeholder="Enter adress" name="s_joindate"> -->
                                                                        <input type="text" class="form-control" placeholder="2017-06-04" id="mdate" name="s_joindate">
                                                                    </div>

                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                    <div class="mb-5">
                                                        <div class="title mb-4"><span class="fs-18 text-black font-w600">CONTACT</span></div>
                                                        <div class="row">
                                                            <div class="col-xl-4 col-sm-6">
                                                                <div class="form-group">
                                                                    <label>MobilePhone</label>
                                                                    <div class="input-group input-icon mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <span class="input-group-text" id="basic-addon1"><i class="fa fa-phone" aria-hidden="true"></i></span>
                                                                        </div>
                                                                        <input type="text" class="form-control" placeholder="Phone no." name="s_phone" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-4 col-sm-6">
                                                                <div class="form-group">
                                                                    <label>Email</label>
                                                                    <div class="input-group input-icon mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <span class="input-group-text" id="basic-addon3"><i class="las la-envelope"></i></span>
                                                                        </div>
                                                                        <input type="text" class="form-control" placeholder="Enter email" name="s_email" required>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-xl-4 col-sm-6">
                                                                <div class="form-group">
                                                                    <label>Address</label>
                                                                    <div class="input-group input-icon mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <span class="input-group-text" id="basic-addon2"><i class="fa fa-home" aria-hidden="true"></i></span>
                                                                        </div>
                                                                        <input type="text" class="form-control" placeholder="Address" name="s_address" required>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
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
        </div>
    </div>

    <!-- model for update student -->
    <div class="modal fade" id="updatestudent">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-capitalize">Student Name <b class="sname"></b></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <form action="<?php echo base_url() . 'Members/Mstudent/upStudent' ?>" method="post">
                    <div class="modal-body">
                        <div class="basic-form">
                            <div class="input-group mb-1 input-warning-o visually-hidden">
                                <span class="input-group-text">@</span>
                                <input id="up_id" type="text" class="form-control" name="s_id" value="" placeholder="id"
                                    required readonly>
                            </div>
                            <span class="text-warning ">Caution: </span><small>Please only fill in the fields you wish to update. Leave the others blank if you don't want to change them.</small> 
                            <strong class="d-block mt-2">Update Details</strong>
                            <div class="row mt-2">
                                <div class="col-sm-6">
                                    <input id="up_name" type="text" class="form-control" name="s_name" value="" placeholder="Name">
                                </div>
                                <div class="col-sm-6 mt-3 mt-sm-0 ">
                                    <input id="up_phone" type="tel" pattern="^\d+$" class="form-control" name="s_phone" value="" placeholder="Phone">
                                </div>
                                <div class="col-sm-6 mt-3 ">
                                    <input id="up_email" type="email" class="form-control" name="s_email" value="" placeholder="Email">
                                </div>
                                <div class="col-sm-6 mt-3 ">
                                    <input id="up_fee" type="tel" pattern="^\d+$" class="form-control" name="s_fee" value="" placeholder="Total Fee">
                                </div>
                                <div class="col-sm-6 mt-3 ">
                                <select id="up_gender" class="form-select wide form-control" name="s_gender"
                                    aria-label="Default select example">
                                    <option disabled selected>Gender...</option>
                                    <option value="male">male</option>
                                    <option value="female">Female</option>
                                </select>
                                </div>
                                <div class="col-sm-6 mt-3 ">
                                <select id="up_shift" class="form-select wide form-control" name="s_shift" 
                                    aria-label="Default select example">
                                    <option disabled selected>Shift...</option>
                                    <option value="morning">Morning</option>
                                    <option value="evening">Evening</option>
                                    <option value="full">Full Shift</option>
                                </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="update" class="btn btn-success light">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- model for delete student -->
    <div class="modal fade" id="deletestudent">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-capitalize">Delete Student <b class="sname"></b></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <form action="<?php echo base_url() . 'Members/Mstudent/delStudent' ?>" method="post">
                    <div class="modal-body">
                        <div class="basic-form">
                             
                            <div class="input-group mb-3 input-warning-o visually-hidden">
                                <span class="input-group-text">@</span>
                                <input id="in_id" type="text" class="form-control" name="dsid" value=""
                                    placeholder="Username" required readonly>
                            </div>
                            <span class="text-warning ">Caution: </span><small>Are you sure you want to delete? This action cannot be undone.</small> 
                            <strong class="d-block mt-2">Delete Student</strong>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control border-danger" placeholder="Enter the Name">
                                <button type="submit" class="btn btn-danger" name="delete">Delete</button>
                            </div>
                        </div>
                    </div>
                    
                </form>
            </div>
        </div>
    </div>


    <!-- row -->


    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Manage Students</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example3" class="display table-responsive-lg">
                            <thead>
                                <tr>
                                    <th>S. No.</th>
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
                                            <td><?php echo $st->s_desk; ?></td>
                                            <td><span class="  text-capitalize fw-bold  <?php if ($st->s_gender == 'female') echo 'text-pink';
                                                                                        else echo 'text-success'; ?> "><?php echo $st->s_gender ?> </span></td>
                                            <td><span class="badge light text-capitalize w-100 <?php if ($st->s_shift == 'morning') echo 'badge-warning';
                                                                                                elseif ($st->s_shift == 'evening') echo 'badge-primary';
                                                                                                else echo 'badge-success'; ?> "><?php echo $st->s_shift ?> </span></td>
                                            <td><a href="tel:<?php echo $st->s_phone; ?>"><strong><?php echo $st->s_phone; ?></strong></a>
                                            </td>
                                            <td><a href="mailto:<?php echo $st->s_email; ?>"><strong><?php echo $st->s_email; ?></strong></a></td>
                                            <td><?php echo $st->s_joindate; ?></td>
                                            <td>
                                                <div class="d-flex">
                                                    <a href="#" id="<?php echo 'u' . $st->s_id; ?>"
                                                        class="btn btn-primary shadow btn-xs sharp me-1 crud"
                                                        data-bs-toggle="modal" data-bs-target="#updatestudent"><i
                                                            class="fas fa-pencil-alt"></i></a>
                                                    <a href="#" id="<?php echo 'd' . $st->s_id; ?>"
                                                        class="btn btn-danger shadow btn-xs sharp crud" data-bs-toggle="modal"
                                                        data-bs-target="#deletestudent">
                                                        <i class="fa fa-trash"></i></a>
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
<!-- <td><img class="rounded-circle" width="35" src="<?php echo asset_url(); ?>images/profile/small/pic1.jpg" alt="">
</td> -->
<!--**********************************
            Content body end
        ***********************************-->

<?php $this->load->view('members/dash-footer') ?>
<link href="<?php echo asset_url(); ?>vendor/toastr/css/toastr.min.css" rel="stylesheet" type="text/css" />
<script src="<?php echo asset_url(); ?>vendor/toastr/js/toastr.min.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>js/plugins-init/toastr-init.js" type="text/javascript"></script>

<!-- date picker  -->
<link href="<?php echo asset_url(); ?>vendor/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" type="text/css" />
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css" />
<script src="<?php echo asset_url(); ?>vendor/moment/moment.min.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>js/plugins-init/material-date-picker-init.js" type="text/javascript"></script>

<?php if ($stat == '1') { ?><script>
        $('#toastr-danger-top-right-ins-failed').click();
    </script> <?php } ?>
<?php if ($stat == '2') { ?><script>
        $('#toastr-danger-top-right-ins-failed').click();
    </script> <?php } ?>
<script>
    $(document).ready(function() {
        // Attach the event listener dynamically to the table using event delegation
        $('#example3').on('click', '.crud', function() {
            let sid = $(this).attr("id");
            let name = $("#stname" + sid.slice(1)).text();

            // Check if the clicked button is for updating or deleting
            if (sid[0] == "u") {
                $("#up_id").val(sid.substring(1)); // Set the ID for updating
                console.log("update");
            } else if (sid[0] == "d") {
                $("#in_id").val(sid.substring(1)); // Set the ID for deletion
                console.log("delete");
            }

            // Set the student name to the modal title
            $('.sname').text(name);
        });
    });
</script>