<?php
include '../includes/header.php';
include 'data/services.php';

$slug = $_GET['service'] ?? '';

if (!isset($services[$slug])) {
    http_response_code(404);
    echo "<h2 class='text-center py-5'>Service not found</h2>";
    exit;
}

$service = $services[$slug];
?>

<section class="section-banner inner-page-banner text-center py-5">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-title mb-2"><?= $service['title']; ?></h1>

                <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/" class="breadcrumb-link">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Services
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="all-shapes">
        <img decoding="async" src="/assets/images/inner-page-shape11.png" class="inner-shape1" alt="Shape">
        <img decoding="async" src="/assets/images/inner-page-shape3.png" class="inner-shape2" alt="Shape">
    </div>
</section>
<section class="service-blog py-5 bg-light">
    <div class="container">
        <div class="row">

            <!-- Main Content -->
            <div class="col-lg-8">

                <!-- Featured Image -->
                <div class="mb-4 shadow-lg rounded overflow-hidden">
                    <img src="/assets/images/services/<?= $service['image']; ?>" class="img-fluid" alt="<?= $service['title']; ?>">
                </div>

                <!-- Service Content -->
                <div class="service-content px-3">
                    <h2 class="mb-3 text-primary fw-bold"><?= $service['title']; ?> Overview</h2>
                    <p class="lead text-secondary"><?= $service['description']; ?></p>

                    <h3 class="mt-4 text-success fw-semibold">Benefits of This Service</h3>
                    <ul class="service-benefits list-unstyled ps-3">
                        <?php foreach ($service['benefits'] as $benefit): ?>
                            <li class="mb-2 position-relative ps-4">
                                <i class="bi bi-check2-circle text-success position-absolute" style="left:0; top:0.2rem;"></i>
                                <?= $benefit; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <h3 class="mt-4 text-primary fw-semibold">How It Works</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis a metus ac nulla consequat aliquet id quis turpis.</p>

                    <h3 class="mt-4 text-primary fw-semibold">Why Choose Us?</h3>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed efficitur arcu sed leo placerat, nec lacinia sapien sagittis.</p>
                </div>

                <!-- CTA -->
                <div class="mt-5 p-5 rounded text-center text-white" style="background: linear-gradient(135deg,#0d6efd,#6610f2);">
                    <h4 class="fw-bold mb-2">Interested in this service?</h4>
                    <p class="mb-4">Contact us today and let our experts help you!</p>
                    <a href="/contact.php" class="btn btn-light btn-lg fw-bold shadow-sm">Contact Us</a>
                </div>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">

                <!-- Related Services -->
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-gradient text-white fw-bold">
                        <i class="bi bi-collection me-2"></i> Related Services
                    </div>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($services as $key => $s): ?>
                            <?php if ($key !== $slug): ?>
                                <li class="list-group-item hover-shadow">
                                    <a href="/services/service.php?service=<?= urlencode($key); ?>" class="text-decoration-none"><?= $s['title'] ?? $s ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Contact Widget -->
                <div class="card shadow-sm text-center border-0">
                    <div class="card-body p-4">
                        <i class="bi bi-headset text-primary fs-2 mb-2"></i>
                        <h5 class="fw-bold">Need Help?</h5>
                        <p>Our experts are ready to assist you.</p>
                        <a href="/contact.php" class="btn btn-primary btn-sm shadow-sm">Contact Now</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
