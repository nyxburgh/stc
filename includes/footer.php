<?php
// ============================================================
//  includes/footer.php
// ============================================================
$B = SITE_URL;
$L = lang();
?>

            <!-- Footer Start -->
            <div class="footer wow fadeIn" data-wow-delay="0.3s">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 col-lg-4">
                            <div class="footer-contact">
                                <h2>Office Contact</h2>
                                <p><i class="fa fa-map-marker-alt"></i><?= h(get_setting('address')) ?></p>
                                <p><i class="fa fa-phone-alt"></i><?= h(get_setting('phone')) ?></p>
                                <p><i class="fa fa-envelope"></i><?= h(get_setting('email')) ?></p>
                                <div class="footer-social">
                                    <?php if ($tw = get_setting('twitter_url')): ?>
                                    <a href="<?= h($tw) ?>"><i class="fab fa-twitter"></i></a>
                                    <?php else: ?><a href="#"><i class="fab fa-twitter"></i></a><?php endif; ?>
                                    <?php if ($fb = get_setting('facebook_url')): ?>
                                    <a href="<?= h($fb) ?>"><i class="fab fa-facebook-f"></i></a>
                                    <?php else: ?><a href="#"><i class="fab fa-facebook-f"></i></a><?php endif; ?>
                                    <?php if ($yt = get_setting('youtube_url')): ?>
                                    <a href="<?= h($yt) ?>"><i class="fab fa-youtube"></i></a>
                                    <?php else: ?><a href="#"><i class="fab fa-youtube"></i></a><?php endif; ?>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="footer-link">
                                <h2>Courses Offered</h2>
                                <a href="<?= $B ?>/courses_offered.php">UG Program</a>
                                <a href="<?= $B ?>/courses_offered.php">P.G. Program</a>
                                <a href="<?= $B ?>/courses_offered.php">Research Program</a>
                                <a href="<?= $B ?>/courses_offered.php">Certificate Courses</a>
                                <a href="<?= $B ?>/courses_offered.php">Diploma Courses</a>
                                <a href="<?= $B ?>/courses_offered.php">Value Added Courses</a>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="footer-link">
                                <h2>Useful Pages</h2>
                                <a href="<?= $B ?>/about.php">About Us</a>
                                <a href="<?= $B ?>/contact_us.php">Contact Us</a>
                                <a href="<?= $B ?>/faculty.php">Our Team</a>
                                <a href="<?= $B ?>/gallery.php">Gallery</a>
                                <a href="<?= $B ?>/alumni.php">Alumni</a>
                                <a href="<?= $B ?>/rti.php">RTI</a>
                                <a href="<?= $B ?>/feedback.php">Feedback</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container footer-menu">
                    <div class="f-menu">
                        <a href="<?= $B ?>/rti.php">Terms of use</a>
                        <a href="#">Privacy policy</a>
                        <a href="#">Cookies</a>
                        <a href="<?= $B ?>/contact_us.php">Help</a>
                        <a href="#">FAQs</a>
                    </div>
                </div>
                <div class="container copyright">
                    <div class="row">
                        <div class="col-md-6">
                            <p>&copy; <a href="<?= $B ?>/index.php">Senthamil College</a>, All Right Reserved.</p>
                        </div>
                        <div class="col-md-6">
                            <p>Designed By <a href="https://phoenixwebinfo.com" target="_blank">Phoenix Web Info</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->

            <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
        </div><!-- /.wrapper -->

        <!-- JavaScript Libraries -->
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
        <script src="<?= $B ?>/assets/lib/easing/easing.min.js"></script>
        <script src="<?= $B ?>/assets/lib/wow/wow.min.js"></script>
        <script src="<?= $B ?>/assets/lib/owlcarousel/owl.carousel.min.js"></script>
        <script src="<?= $B ?>/assets/lib/isotope/isotope.pkgd.min.js"></script>
        <script src="<?= $B ?>/assets/lib/lightbox/js/lightbox.min.js"></script>
        <script src="<?= $B ?>/assets/lib/waypoints/waypoints.min.js"></script>
        <script src="<?= $B ?>/assets/lib/counterup/counterup.min.js"></script>
        <script src="<?= $B ?>/assets/lib/slick/slick.min.js"></script>

        <!-- Template Javascript -->
        <script src="<?= $B ?>/assets/js/main.js"></script>

        <!-- Language toggle JS -->
        <script>
        (function() {
            var lang = '<?= $lang ?>';
            document.querySelectorAll('.lang-en').forEach(function(el) {
                el.style.display = lang === 'en' ? '' : 'none';
            });
            document.querySelectorAll('.lang-ta').forEach(function(el) {
                el.style.display = lang === 'ta' ? '' : 'none';
            });
        })();
        </script>

        <?php if (isset($extra_js)) echo $extra_js; ?>
    </body>
</html>