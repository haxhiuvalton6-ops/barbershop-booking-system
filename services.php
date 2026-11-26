<?php
$pageTitle = 'Shërbimet';
require_once __DIR__ . '/includes/header.php';
$services = getServices();
?>

<section class="py-5 bg-dark text-white text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Services & Çmimet</h1>
        <p class="opacity-75">Çmimet tona — transparente dhe të drejta</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-3">
            <?php foreach($services as $s) { ?>
            <div class="col-md-6 col-lg-4">
                <div class="service-card p-4 d-flex align-items-center gap-3">
                    <div class="fs-1"><?php echo htmlspecialchars($s['icon']); ?></div>
                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($s['name']); ?></h5>
                        <small class="text-muted"><i class="bi bi-clock me-1"></i><?php echo $s['duration_minutes']; ?> min</small>
                    </div>
                    <div class="text-end">
                        <div class="price"><?php echo number_format($s['price'], 2); ?>€</div>
                        <a href="book.php?service=<?php echo $s['id']; ?>" class="btn btn-gold btn-sm mt-1">Book</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
