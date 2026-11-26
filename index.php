<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
$services = getServices();
$barbers = getBarbers();
$todayCount = getDB()->query("SELECT COUNT(*) FROM appointments WHERE appointment_date=CURDATE() AND status!='cancelled'")->fetchColumn();
?>

<section class="hero-barber">
    <div class="container text-center">
        <p class="text-uppercase mb-2" style="letter-spacing:4px;color:#d4af37">Premium Barber Shop</p>
        <h1 class="display-3 fw-bold mb-3">STILI YT.<br>REZERVIMI YT.</h1>
        <p class="lead col-lg-7 mx-auto mb-4">Rezervoni takimin tuaj online — pa pritje, pa stres. Berberë profesionalë, shërbime cilësore.</p>
        <a href="book.php" class="btn btn-gold btn-lg px-5 me-2">Book Appointment</a>
        <a href="services.php" class="btn btn-outline-light btn-lg px-4">Shiko Çmimet</a>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="stat-box">
                    <div class="fs-2 fw-bold"><?php echo count($barbers); ?></div>
                    <small class="text-muted">Berberë Profesionalë</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <div class="fs-2 fw-bold"><?php echo count($services); ?></div>
                    <small class="text-muted">Shërbime</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-box">
                    <div class="fs-2 fw-bold"><?php echo (int)$todayCount; ?></div>
                    <small class="text-muted">Takime Sot</small>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="font-size:2.5rem">Shërbimet Tona</h2>
        <div class="row g-3">
            <?php
            $count = 0;
            foreach($services as $s) {
                if($count >= 4) break;
                $count++;
            ?>
            <div class="col-md-6 col-lg-3">
                <div class="service-card p-4 text-center">
                    <div class="fs-2 mb-2"><?php echo htmlspecialchars($s['icon']); ?></div>
                    <h6 class="fw-bold"><?php echo htmlspecialchars($s['name']); ?></h6>
                    <span class="price"><?php echo number_format($s['price'], 2); ?>€</span>
                    <div class="small text-muted"><?php echo $s['duration_minutes']; ?> min</div>
                </div>
            </div>
            <?php } ?>
        </div>
        <div class="text-center mt-4">
            <a href="services.php" class="btn btn-dark">Të Gjitha Shërbimet</a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold" style="font-size:2.5rem">Berberët Tanë</h2>
        <div class="row g-4 justify-content-center">
            <?php foreach($barbers as $b) { ?>
            <div class="col-md-4">
                <div class="barber-card p-4 text-center">
                    <div class="fs-1 mb-3">💈</div>
                    <h5 class="fw-bold"><?php echo htmlspecialchars($b['name']); ?></h5>
                    <p class="text-muted small mb-3"><?php echo htmlspecialchars($b['specialty']); ?></p>
                    <a href="book.php?barber=<?php echo $b['id']; ?>" class="btn btn-gold btn-sm">Rezervo</a>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<section class="py-5 bg-dark text-white text-center">
    <h3 class="mb-3 fw-bold" style="font-size:2rem">Gati për prerje të re?</h3>
    <p class="opacity-75 mb-4">Rezervoni tani — e Hënë deri e Shtunë, 09:00 - 19:00</p>
    <a href="book.php" class="btn btn-gold btn-lg px-5">Rezervo Takimin</a>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
