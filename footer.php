<footer class="ftco-footer">
    <div class="container">
        <div class="row mb-5">
            <div class="col-sm-12 col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2 logo"><a href="#">Posyandu <span></span></a></h2>

                    <ul class="ftco-footer-social list-unstyled mt-2">
                        <li class="ftco-animate"><a href="#"><span class="fa fa-twitter"></span></a></li>
                        <li class="ftco-animate"><a href="#"><span class="fa fa-facebook"></span></a></li>
                        <li class="ftco-animate"><a href="#"><span class="fa fa-instagram"></span></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-sm-12 col-md">
                <div class="ftco-footer-widget mb-4">
                    <h2 class="ftco-heading-2">Kontak</h2>
                    <div class="block-23 mb-3">
                        <ul>
                            <li><span class="icon fa fa-map marker"></span><span class="text"> Jln. Lintas Sumatra, Guguk nenas, Kec. Tanjung gadang, Sumatra barat.</span></li>
                            <li><span class="icon fa fa-phone"></span><span class="text">0812345678</span></li>
                            <li><span class="icon fa fa-paper-plane pr-4"></span><span class="text">Posyandu@gmail.com</span></li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="container-fluid px-0 py-5 bg-black">
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                    <p class="mb-0" style="color: rgba(255,255,255,.5);">
                    <center>© Hellena Saiba Hendesvi 2025</center>
                       <p>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- WhatsApp Icon -->
<style>
    .whatsapp-icon {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
        background-color: #25D366;
        border-radius: 50%;
        padding: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        display: none;
    }

    .whatsapp-icon img {
        width: 40px;
        height: 40px;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-100%);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }

        to {
            opacity: 0;
            transform: translateY(-100%);
        }
    }
</style>



<script src="home/js/jquery.min.js"></script>
<script src="home/js/jquery-migrate-3.0.1.min.js"></script>
<script src="home/js/popper.min.js"></script>
<script src="home/js/bootstrap.min.js"></script>
<script src="home/js/jquery.easing.1.3.js"></script>
<script src="home/js/jquery.waypoints.min.js"></script>
<script src="home/js/jquery.stellar.min.js"></script>
<script src="home/js/owl.carousel.min.js"></script>
<script src="home/js/jquery.magnific-popup.min.js"></script>
<script src="home/js/jquery.animateNumber.min.js"></script>
<script src="home/js/scrollax.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
<script src="home/js/google-map.js"></script>
<script src="home/js/main.js"></script>

<script>
    $(document).ready(function() {
        var $whatsappIcon = $('.whatsapp-icon');
        var $heroSection = $('.hero-wrap');
        var heroBottom = $heroSection.offset().top + $heroSection.outerHeight();

        $(window).scroll(function() {
            var scrollTop = $(this).scrollTop();
            if (scrollTop > heroBottom) {
                if (!$whatsappIcon.is(':visible')) {
                    $whatsappIcon
                        .removeClass('slideOut')
                        .fadeIn()
                        .css('animation', 'slideIn 0.5s forwards');
                }
            } else {
                if ($whatsappIcon.is(':visible')) {
                    $whatsappIcon
                        .css('animation', 'slideOut 0.5s forwards')
                        .fadeOut();
                }
            }
        });
    });
</script>
</body>

</html>