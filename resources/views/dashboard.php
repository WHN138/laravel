<?php include('partial/header.php') ?>
<?php include('partial/loader.php') ?>
<!-- page-wrapper Start-->
<div class="page compact">
    <!-- Page Header Start-->
    <?php include('partial/topbar.php') ?>
    <!-- Page Header Ends-->
    <!-- Page Body Start-->
    <div class="page-body">
        <div class="page-body">
            <!-- Container-fluid starts-->
            <div class="container-fluid">
                <div class="row widget-grid">

                </div>
            </div>
            <!-- Container-fluid Ends-->
        </div>
        <!-- footer start-->
        <?php include('partial/footer.php') ?>
    </div>
</div>
<?php include('partial/scripts.php') ?>
<!-- Plugins JS start-->
<script src="js/clock.js"></script>
<script src="js/chart/apex-chart/moment.min.js"></script>
<script src="js/notify/bootstrap-notify.min.js"></script>
<script src="js/dashboard/default.js"></script>
<script src="js/notify/index.js"></script>
<script src="js/typeahead/handlebars.js"></script>
<script src="js/typeahead/typeahead.bundle.js"></script>
<script src="js/typeahead/typeahead.custom.js"></script>
<script src="js/typeahead-search/handlebars.js"></script>
<!-- <script src="js/typeahead-search/typeahead-custom.js"></script> -->
<script src="js/height-equal.js"></script>
<script src="js/animation/wow/wow.min.js"></script>
<!-- Plugins JS Ends-->
<script>
    new WOW().init();
</script>
<?php include('partial/footer-end.php') ?>