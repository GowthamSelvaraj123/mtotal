<?php $services = [
    'Robotics Training',
    'CNC Machining',
    'Hydraulic & Pneumatic Trainers',
    'Automation & Control Systems',
    'Instrumentation Labs',
    'Mechatronics',
    'Electronics & Electrical Labs',
    'Technical Skill Development'
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My PHP Page</title>
    <link rel="stylesheet" href="/assets/style.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'].'/assets/style.css'); ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

</head>

<body>
<header>
    <!-- Top slider (services) -->
    <div class="container-fluid top-header">
        <div class="row">
            <div class="top-header overflow-hidden">
                <div class="slider-track d-flex align-items-center">
                    <?php foreach ($services as $service): ?>
                        <span><?php echo htmlspecialchars($service); ?></span>
                        <img src="/assets/images/star1.svg" alt="*">
                    <?php endforeach; ?>
                    <?php foreach ($services as $service): ?>
                        <span><?php echo htmlspecialchars($service); ?></span>
                        <img src="/assets/images/star1.svg" alt="*">
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <div class="navbar-container">
        <div class="container d-flex align-items-center justify-content-between py-3">
            <a class="logo" href="index.php"><h1>MTIS</h1></a>

            <!-- Hamburger -->
            <button class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Desktop links -->
            <nav class="nav-desktop d-none d-md-flex">
                <ul class="nav mb-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                </ul>
            </nav>

            <a href="book-visit.php" class="primary-button">Book a Visit</a>
        </div>

        <!-- Mobile drawer menu -->
        <div class="mobile-drawer" id="mobileDrawer">
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
                <li class="nav-item mt-3"><a class="btn btn-primary w-100" href="book-visit.php">Book a Visit</a></li>
            </ul>
        </div>

        <!-- Overlay -->
        <div class="drawer-overlay" id="drawerOverlay"></div>
    </div>
</header>

<style>
/* Hamburger styling */
.hamburger {
    display: block;
    width: 30px;
    height: 22px;
    position: relative;
    border: none;
    background: none;
    cursor: pointer;
    z-index: 1002;
}

.hamburger span {
    display: block;
    height: 3px;
    width: 100%;
    background: #333;
    margin-bottom: 5px;
    border-radius: 2px;
    transition: all 0.3s;
}

/* Drawer menu */
.mobile-drawer {
    position: fixed;
    top: 0;
    left: -260px;
    width: 260px;
    height: 100%;
    background: #fff;
    box-shadow: 2px 0 10px rgba(0,0,0,0.3);
    padding: 60px 20px;
    transition: left 0.3s;
    z-index: 1001;
}

.mobile-drawer ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.mobile-drawer ul li {
    margin-bottom: 15px;
}

.mobile-drawer ul li a {
    color: #333;
    text-decoration: none;
    font-weight: 500;
    display: block;
}

/* Overlay */
.drawer-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s;
    z-index: 1000;
}

/* Active states */
.mobile-drawer.active {
    left: 0;
}

.drawer-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* Hide hamburger on desktop */
@media(min-width:768px){
    .hamburger { display: none; }
}
</style>

<script>
// Drawer toggle
const hamburger = document.getElementById('hamburger');
const mobileDrawer = document.getElementById('mobileDrawer');
const drawerOverlay = document.getElementById('drawerOverlay');

hamburger.addEventListener('click', () => {
    mobileDrawer.classList.add('active');
    drawerOverlay.classList.add('active');
});

drawerOverlay.addEventListener('click', () => {
    mobileDrawer.classList.remove('active');
    drawerOverlay.classList.remove('active');
});
</script>
