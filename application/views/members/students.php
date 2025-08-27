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
                                                <td><span class="badge light text-capitalize w-100 <?php if($st->s_shift == 'morning') echo 'badge-warning'; elseif($st->s_shift == 'evening') echo 'badge-primary'; else echo 'badge-success'; ?> "><?php echo $st->s_shift ?> </span></td>
                                                <td><span class="  text-capitalize fw-bold  <?php if($st->s_gender == 'female') echo 'text-pink';  else echo 'text-success'; ?> "><?php echo $st->s_gender ?> </span></td>
                                                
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
    </div>
</div>
<!--**********************************
            Content body end
        ***********************************-->

<?php $this->load->view('members/dash-footer') ?>