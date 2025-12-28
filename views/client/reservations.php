<h2>My Reservations</h2>

<div class="card mb-3">
    <div class="card-body">
        <div class="btn-group" role="group">
            <a href="<?= BASE_URL ?>/client/reservations.php" class="btn btn-outline-primary <?= !$status ? 'active' : '' ?>">All</a>
            <a href="<?= BASE_URL ?>/client/reservations.php?status=pending" class="btn btn-outline-primary <?= $status == 'pending' ? 'active' : '' ?>">Pending</a>
            <a href="<?= BASE_URL ?>/client/reservations.php?status=confirmed" class="btn btn-outline-primary <?= $status == 'confirmed' ? 'active' : '' ?>">Confirmed</a>
            <a href="<?= BASE_URL ?>/client/reservations.php?status=cancelled" class="btn btn-outline-primary <?= $status == 'cancelled' ? 'active' : '' ?>">Cancelled</a>
        </div>
    </div>
</div>

<?php if (empty($reservations)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No reservations found. <a href="<?= BASE_URL ?>/index.php">Browse cars</a> to make a reservation!
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Car</th>
                    <th>Pickup Location</th>
                    <th>Return Location</th>
                    <th>Pickup Date</th>
                    <th>Return Date</th>
                    <th>Days</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $res): ?>
                    <tr>
                        <td>
                            <strong><?= e($res['brand_name'] . ' ' . $res['model_name']) ?></strong><br>
                            <small class="text-muted"><?= e($res['license_plate']) ?></small>
                        </td>
                        <td><?= e($res['pickup_location_name']) ?></td>
                        <td><?= e($res['return_location_name']) ?></td>
                        <td><?= formatDateTime($res['pickup_date']) ?></td>
                        <td><?= formatDateTime($res['return_date']) ?></td>
                        <td><?= $res['total_days'] ?></td>
                        <td><?= formatCurrency($res['total_amount']) ?></td>
                        <td>
                            <span class="badge bg-<?= $res['status'] == 'confirmed' ? 'success' : ($res['status'] == 'cancelled' ? 'danger' : 'warning') ?>">
                                <?= ucfirst($res['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($res['status'] == 'pending' || $res['status'] == 'confirmed'): ?>
                                <form method="POST" action="<?= BASE_URL ?>/client/cancel-reservation.php" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this reservation?');">
                                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                    <input type="hidden" name="reservation_id" value="<?= $res['reservation_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

</div>
</div>

