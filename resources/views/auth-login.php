<?php include('partial/header.php'); ?>

<div class="container-fluid p-0">
    <div class=" row m-0">
        <div class="col-12 p-0">
            <div class="login-card">
                <!-- Logo -->
                <div class="logo-area">
                    <img src="images/dashboard/logo1.png" alt="Logo">
                </div>
                <!-- Title -->
                <div class="hero-text">
                    <h1 class="hris-title ">HRIS</h1>

                    <h2 class="hris-subtitle">
                        HUMAN RESOURCE <br>
                        INFORMATION SYSTEM
                    </h2>

                    <div class="line"></div>

                    <p class="hris-description">
                        Sistem informasi terintegrasi untuk membantu pengelolaan sumber daya manusia
                        secara modern, efisien, dan transparan.
                    </p>

                    <!-- Quote Box -->
                    <div class="quote-box d-flex align-items-start gap-3">
                        <div class="quote-icon">❝</div>

                        <p>
                            Meningkatkan produktivitas tim, <br>
                            mempermudah pengelolaan SDM, <br>
                            dan mendukung transformasi digital perusahaan.
                        </p>
                    </div>

                </div>
                <div class="row w-100">
                    <div class="col-12 d-flex justify-content-end align-items-center">

                        <div class="login-main" style="
                                background-color: #011a55;
                                margin-right: 60px;">
                            <form class="theme-form">
                                <h4 class="text-center fw-bold text-light">SIGN IN</h4>

                                <div class="form-group">
                                    <input class="form-control" type="text" required placeholder="Username">
                                </div>

                                <div class="form-group">

                                    <div class="form-input position-relative">
                                        <input class="form-control"
                                            type="password"
                                            name="login[password]"
                                            required
                                            placeholder="Password">

                                        <div class="show-hide">
                                            <span class="show text-secondary"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-0">
                                    <div class="text-end mt-3">
                                        <button class="btn btn-info w-100 fw-bold text-light" type="submit">
                                            LOGIN
                                        </button>
                                    </div>
                                </div>

                                <p class="text-center text-light mt-4">
                                    Lupa Password? Silahkan hubungi Dept IT
                                </p>
                            </form>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('partial/scripts.php'); ?>
</div>

<?php include('partial/footer-end.php'); ?>