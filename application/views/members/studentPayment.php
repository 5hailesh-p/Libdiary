<?php $this->load->view('members/dash-header') ?>

<!--**********************************
            Content body start
        ***********************************-->
<div class="content-body ">
    <div class="container-fluid">
        <div class="page-titles">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Students</a></li>
                <li class="breadcrumb-item active"><a href="#">Students Fees</a></li>
            </ol>
        </div>
        <!-- row -->


        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Students Fees</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example4" class="display table-responsive-md">
                                <thead>
                                    <tr>
                                        <th>S. no.</th>
                                        <th>PID</th>
                                        <th> Name</th>
                                        <th>Desk_No </th>
                                        <th>Type </th>
                                        <th>Status </th>
                                        <th>Pay Date</th>
                                        <th>Amount</th>
                                        <th>Edit </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    // print_r($pay_data);
                                    if (!empty($pay_data)) {
                                        $i = 0;
                                        foreach ($pay_data as $st) { ?>
                                            <tr>
                                                <td><?php echo ++$i; ?></td>
                                                <td><?php echo $st->p_id; ?></td>
                                                <td><?php echo $st->s_name; ?></td>
                                                <td><?php echo get_month_name($st->p_month); ?></td>
                                                <td><?php
                                                    if ($st->p_method == 'online') {
                                                        echo '<span class="badge light badge-info">' . $st->p_method . '</span>';
                                                    } elseif ($st->p_method == 'cash') {
                                                        echo '<span class="badge light badge-primary">' . $st->p_method . '</span>';
                                                    } else {
                                                        echo '<span class="badge light badge-danger">' . $st->p_method . '</span>';
                                                    }
                                                    ?></td>
                                                <td><?php
                                                    if ($st->p_status == 'pending') {
                                                        echo '<span class="badge light badge-warning">' . $st->p_status . '</span>';
                                                    } elseif ($st->p_status == 'paid') {
                                                        echo '<span class="badge light badge-success">' . $st->p_status . '</span>';
                                                    } else {
                                                        echo '<span class="badge light badge-danger">' . $st->p_status . '</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td><?php echo $st->p_date ?></td>
                                                <td><strong>₹ <?php echo $st->p_amt ?></strong></td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="#" id="<?php echo 'p' . $st->s_id; ?>"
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