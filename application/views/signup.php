<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo COMPANY_NAME; ?> | Sign Up</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo asset_url(); ?>images/favicon.png">


    <link href="<?php echo asset_url(); ?>vendor/jqvmap/css/jqvmap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo asset_url(); ?>vendor/toastr/css/toastr.min.css" rel="stylesheet" type="text/css" />

    <link href="<?php echo asset_url(); ?>vendor/chartist/css/chartist.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo asset_url(); ?>vendor/owl-carousel/owl.carousel.css" rel="stylesheet" type="text/css" />



    <link href="<?php echo asset_url(); ?>vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet"
        type="text/css" />
    <link href="<?php echo asset_url(); ?>css/style.css" rel="stylesheet" type="text/css" />


</head>

<body class="h-100">


    <div class="authincation h-100" style="display: grid;place-items: center;min-height: 100vh;">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">

                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <div class="text-center mb-3">
                                        <a href="<?php echo base_url(); ?>"><img src="public/images/logo.png" alt=""></a>
                                    </div>
                                    <h4 class="text-center mb-4 text-white">Create New Account</h4>
                                    <form action="<?php echo base_url() . 'signup' ?>" method="post">
                                        <div class="form-group">
                                            <label class="mb-1 text-white"><strong>Name</strong></label>
                                            <input type="text" class="form-control" value="" name="v_name" placeholder="Full Name" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1 text-white"><strong>Email</strong></label>
                                            <input type="email" class="form-control" value="" name="v_email" placeholder="Valid Email" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1 text-white"><strong>Password</strong></label>
                                            <input type="password" class="form-control" value="" name="v_pass" placeholder="Strong Password" required>
                                        </div>
                                        <!-- <div class="form-row d-flex justify-content-between mt-4 mb-2">
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox ms-1 text-white">
                                                    <input type="checkbox" class="custom-control-input"
                                                        id="basic_checkbox_1">
                                                    <label class="custom-control-label" for="basic_checkbox_1">Remember
                                                        my preference</label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <a class="text-white" href="page-forgot-password.html">Forgot
                                                    Password?</a>
                                            </div>
                                        </div> -->
                                        <div class="text-center">
                                            <button type="submit" class="btn bg-white text-primary btn-block" name="signup">Register</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p class="text-white text-center">Don't have an account? <a class="text-white"
                                                href="<?php echo base_url().'login'; ?>">Sign in</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="<?php echo asset_url(); ?>vendor/global/global.min.js" type="text/javascript"></script>
    <script src="<?php echo asset_url(); ?>vendor/bootstrap-select/dist/js/bootstrap-select.min.js"
        type="text/javascript"></script>

    <script src="<?php echo asset_url(); ?>vendor/toastr/js/toastr.min.js" type="text/javascript"></script>
    <script src="<?php echo asset_url(); ?>vendor/chart.js/Chart.bundle.min.js" type="text/javascript"></script>
    <!-- <script src="<?php echo asset_url(); ?>vendor/owl-carousel/owl.carousel.js" type="text/javascript"></script> -->
    <script src="<?php echo asset_url(); ?>vendor/peity/jquery.peity.min.js" type="text/javascript"></script>
    <script src="<?php echo asset_url(); ?>js/dashboard/dashboard-1.js" type="text/javascript"></script>
    <script src="<?php echo asset_url(); ?>js/custom.min.js" type="text/javascript"></script>
    <script src="<?php echo asset_url(); ?>js/deznav-init.js" type="text/javascript"></script>
    <script src="<?php echo asset_url(); ?>js/demo.js" type="text/javascript"></script>
    <script src="<?php echo asset_url(); ?>js/styleSwitcher.js" type="text/javascript"></script>
    <script>
        function err(msg) {
            toastr.error(msg, "Error", {
                positionClass: "toast-top-right",
                timeOut: 5e3,
                closeButton: !0,
                debug: !1,
                newestOnTop: !0,
                progressBar: !0,
                preventDuplicates: !0,
                onclick: null,
                showDuration: "300",
                hideDuration: "1000",
                extendedTimeOut: "1000",
                showEasing: "swing",
                hideEasing: "linear",
                showMethod: "fadeIn",
                hideMethod: "fadeOut",
                tapToDismiss: !1
            })
        }

        function sub(msg) {
            toastr.warning(msg, "Expire", {
                positionClass: "toast-top-right",
                timeOut: 5e3,
                closeButton: !0,
                debug: !1,
                newestOnTop: !0,
                progressBar: !0,
                preventDuplicates: !0,
                onclick: null,
                showDuration: "300",
                hideDuration: "1000",
                extendedTimeOut: "1000",
                showEasing: "swing",
                hideEasing: "linear",
                showMethod: "fadeIn",
                hideMethod: "fadeOut",
                tapToDismiss: !1
            })
        }

        function suc(msg) {
            toastr.success(msg, "Success", {
                positionClass: "toast-top-right",
                timeOut: 5e3,
                closeButton: !0,
                debug: !1,
                newestOnTop: !0,
                progressBar: !0,
                preventDuplicates: !0,
                onclick: null,
                showDuration: "300",
                hideDuration: "1000",
                extendedTimeOut: "1000",
                showEasing: "swing",
                hideEasing: "linear",
                showMethod: "fadeIn",
                hideMethod: "fadeOut",
                tapToDismiss: !1
            })
        }
    </script>

    <script>
        <?php if ($this->session->flashdata('success')): ?>
            suc('<?php echo $this->session->flashdata('success'); ?>');
        <?php endif; ?>

        <?php if ($this->session->flashdata('warning')): ?>
            sub('<?php echo $this->session->flashdata('warning'); ?>');
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            err('<?php echo $this->session->flashdata('error'); ?>');
        <?php endif; ?>
    </script>


</body>

</html>