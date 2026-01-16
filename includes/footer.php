<footer class="text-light" style="background-color:#1C2833;padding:70px; ">
    <div class="container">
        <div class="row g-6">
            <!-- Column 1: Logo & Contact Info -->
            <div class="col-12 col-md-3">
                <div class="address-wrap">
                <a href="index.php" class="logo">
                        <h1 style="color:white">MTIS</h1>
                    </a>

                <div class="d-flex mb-4 mt-4">
                    <i class="bi bi-geo-alt-fill me-4"></i>
                    <div>
                        <strong>Address</strong>
                        <p class="mb-0 small">123 Medical Street, Chennai, India</p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <i class="bi bi-envelope-fill me-4"></i>
                    <div>
                        <strong>Email</strong>
                        <p class="mb-0 small">info@mtis.com</p>
                    </div>
                </div>

                <div class="d-flex">
                    <i class="bi bi-telephone-fill me-4"></i>
                    <div>
                        <strong>Phone</strong>
                        <p class="mb-0 small">+91 98765 43210</p>
                    </div>
                </div>
                </div>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="col-6 col-md-3 py-5">
                <div class="footer-menu-wrap">
                <h5 class="mb-4">Quick Links</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php"><span class="icon"><i class="bi bi-arrow-right"></i></span>Home</a></li>
                    <li><a href="about.php"><span class="icon"><i class="bi bi-arrow-right"></i></span>About Us</a></li>
                    <li><a href="services.php"><span class="icon"><i class="bi bi-arrow-right"></i></span>Services</a></li>
                    <li><a href="contact.php"><span class="icon"><i class="bi bi-arrow-right"></i></span>Contact Us</a></li>
                </ul>
                </div>
            </div>

            <!-- Column 3: Services -->
            <div class="col-6 col-md-3 py-5">
                <div class="footer-menu-wrap">
                <h5 class="mb-4">Our Services</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="#"><span class="icon"><i class="bi bi-arrow-right"></i></span></a></li>
                    <li><a href="#"><span class="icon"><i class="bi bi-arrow-right"></i></span>Clinical Chemistry</a></li>
                    <li><a href="#"><span class="icon"><i class="bi bi-arrow-right"></i></span>Microbiology</a></li>
                    <li><a href="#"><span class="icon"><i class="bi bi-arrow-right"></i></span>Immunology & Serology</a></li>
                </ul>
                </div>
            </div>

            <!-- Column 4: Newsletter & Social -->
            <div class="col-12 col-md-3 py-5">
                <h5 class="mb-4">Newsletter</h5>
                <form class="mb-3">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Enter your email">
                        <button class="btn btn-primary" type="submit">
                            Subscribe
                        </button>
                    </div>
                </form>
                <div class="d-flex mt-5 mb-2 align-items-center">
                <h6 class="mb-0">Social Media</h6>
                <div class="d-flex gap-3 ms-3">
                    <a href="#" class="text-light fs-6"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-light fs-6"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="text-light fs-6"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="text-light fs-6"><i class="bi bi-instagram"></i></a>
                </div>
                </div>
            </div>

        </div>

        <!-- Copyright -->
        <div class="row mt-4 pt-3">
            <div class="col-12 text-center">
                <p class="mb-0 small">
                    &copy; 2024 <strong>MTIS</strong>. All Rights Reserved.
                </p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll(".counter-number");
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.innerText.replace(/\D/g, '');
            let count = 0;
            const increment = target / 200; // speed
            const interval = setInterval(() => {
                count += increment;
                if(count >= target) {
                    counter.innerText = counter.innerText.includes('%') ? target + '%' : target + '+';
                    clearInterval(interval);
                } else {
                    counter.innerText = Math.floor(count) + (counter.innerText.includes('%') ? '%' : '+');
                }
            }, 10);
        };
        updateCount();
    });
});
</script>
</body>
</html>