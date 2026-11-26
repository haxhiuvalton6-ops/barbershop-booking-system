<?php
$pageTitle = 'Rezervo';
require_once __DIR__ . '/includes/header.php';
$barbers = getBarbers();
$services = getServices();

$selBarber = isset($_GET['barber']) ? (int)$_GET['barber'] : '';
$selService = isset($_GET['service']) ? (int)$_GET['service'] : '';

$minDate = date('Y-m-d');
?>

<section class="py-5 bg-dark text-white text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Book Appointment</h1>
        <p class="opacity-75">Zgjidhni berberin, shërbimin dhe orarin</p>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="booking-card p-4 p-md-5">
                    <?php $flash = getFlash(); if ($flash): ?>
                    <div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
                    <?php endif; ?>
                    <form action="actions/book.php" method="POST" id="bookForm">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Berberi *</label>
                            <select name="barber_id" id="barber_id" class="form-select form-select-lg" required>
                                <option value="">Zgjidh berberin...</option>
                                <?php foreach($barbers as $b) { ?>
                                <option value="<?php echo $b['id']; ?>" <?php echo $selBarber==$b['id']?'selected':''; ?>>
                                    <?php echo htmlspecialchars($b['name']); ?> — <?php echo htmlspecialchars($b['specialty']); ?>
                                </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Shërbimi *</label>
                            <select name="service_id" class="form-select form-select-lg" required>
                                <option value="">Zgjidh shërbimin...</option>
                                <?php foreach($services as $s) { ?>
                                <option value="<?php echo $s['id']; ?>" <?php echo $selService==$s['id']?'selected':''; ?>>
                                    <?php echo htmlspecialchars($s['name']); ?> — <?php echo number_format($s['price'], 2); ?>€
                                </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Data *</label>
                            <input type="date" name="appointment_date" id="appointment_date" class="form-control form-control-lg" min="<?php echo $minDate; ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Ora *</label>
                            <input type="hidden" name="appointment_time" id="appointment_time" required>
                            <div id="timeSlots">
                                <p class="text-muted small">Zgjidh berberin dhe datën për të parë oraret.</p>
                            </div>
                        </div>

                        <hr>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Emri *</label>
                                <input name="client_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Telefoni *</label>
                                <input name="client_phone" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-gold btn-lg w-100">Konfirmo Takimin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
