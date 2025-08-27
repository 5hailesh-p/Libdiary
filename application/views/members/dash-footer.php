<!--**********************************
            Footer start
        ***********************************-->
<div class="footer">
    <div class="copyright">
        <p>Copyright Designed &amp; Developed by <a href="#" target="_blank">Angel of Codes</a> 2024</p>
    </div>
</div> <!--**********************************
            Footer end
        ***********************************-->


</div>
<!--**********************************
        Main wrapper end
    ***********************************-->

<!--**********************************
        Scripts
    ***********************************-->
<!-- Required vendors -->
<script src="<?php echo asset_url(); ?>vendor/global/global.min.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>vendor/bootstrap-select/dist/js/bootstrap-select.min.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>vendor/chart.js/Chart.bundle.min.js" type="text/javascript"></script>

<script src="<?php echo asset_url(); ?>vendor/toastr/js/toastr.min.js" type="text/javascript"></script>

<script src="<?php echo asset_url(); ?>vendor/owl-carousel/owl.carousel.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>vendor/peity/jquery.peity.min.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>js/dashboard/dashboard-1.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>js/custom.min.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>js/deznav-init.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>js/demo.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>js/styleSwitcher.js" type="text/javascript"></script>

<!-- datatable js -->
<script src="<?php echo asset_url(); ?>vendor/datatables/js/jquery.dataTables.min.js" type="text/javascript"></script>
<script src="<?php echo asset_url(); ?>js/plugins-init/datatables.init.js" type="text/javascript"></script>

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

    <?php if ($this->session->flashdata('subscrip')): ?>
        sub('<?php echo $this->session->flashdata('subscrip'); ?>');
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        err('<?php echo $this->session->flashdata('error'); ?>');
    <?php endif; ?>
</script>

<script>
    function carouselReview() {
        /*  testimonial one function by = owl.carousel.js */
        function checkDirection() {
            var htmlClassName = document.getElementsByTagName('html')[0].getAttribute('class');
            if (htmlClassName == 'rtl') {
                return true;
            } else {
                return false;

            }
        }
        jQuery('.testimonial-one').owlCarousel({
            loop: true,
            autoplay: true,
            margin: 15,
            nav: false,
            dots: false,
            left: true,
            rtl: checkDirection(),
            navText: ['', ''],
            responsive: {
                0: {
                    items: 1
                },
                800: {
                    items: 2
                },
                991: {
                    items: 2
                },

                1200: {
                    items: 2
                },
                1600: {
                    items: 2
                }
            }
        })
        jQuery('.testimonial-two').owlCarousel({
            loop: true,
            autoplay: true,
            margin: 15,
            nav: false,
            dots: true,
            left: true,
            rtl: checkDirection(),
            navText: ['', ''],
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                991: {
                    items: 3
                },

                1200: {
                    items: 3
                },
                1600: {
                    items: 4
                }
            }
        })
    }
    jQuery(window).on('load', function() {
        setTimeout(function() {
            carouselReview();
        }, 1000);
    });
</script>

</body>

</html>