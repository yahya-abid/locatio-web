<h2>Manage Reservations</h2>

<div class="card mb-3">
    <div class="card-body">
        <div class="btn-group" role="group">
            <a href="<?= BASE_URL ?>/employee/reservations.php" class="btn btn-outline-primary <?= !$status ? 'active' : '' ?>">All</a>
            <a href="<?= BASE_URL ?>/employee/reservations.php?status=pending" class="btn btn-outline-primary <?= $status == 'pending' ? 'active' : '' ?>">Pending</a>
            <a href="<?= BASE_URL ?>/employee/reservations.php?status=confirmed" class="btn btn-outline-primary <?= $status == 'confirmed' ? 'active' : '' ?>">Confirmed</a>
            <a href="<?= BASE_URL ?>/employee/reservations.php?status=cancelled" class="btn btn-outline-primary <?= $status == 'cancelled' ? 'active' : '' ?>">Cancelled</a>
        </div>
    </div>
</div>

<?php if (empty($reservations)): ?>
    <div class="alert alert-info">No reservations found.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Car</th>
                    <th>Pickup Date</th>
                    <th>Return Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $res): ?>
                    <tr>
                        <td>#<?= $res['reservation_id'] ?></td>
                        <td><?= e($res['first_name'] . ' ' . $res['last_name']) ?><br><small class="text-muted"><?= e($res['email']) ?></small></td>
                        <td><?= e($res['brand_name'] . ' ' . $res['model_name']) ?></td>
                        <td><?= formatDateTime($res['pickup_date']) ?></td>
                        <td><?= formatDateTime($res['return_date']) ?></td>
                        <td><?= formatCurrency($res['total_amount']) ?></td>
                        <td>
                            <span class="badge bg-<?= $res['status'] == 'confirmed' ? 'success' : ($res['status'] == 'cancelled' ? 'danger' : 'warning') ?>">
                                <?= ucfirst($res['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($res['status'] == 'pending'): ?>
                                <form method="POST" action="<?= BASE_URL ?>/employee/confirm-reservation.php" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                    <input type="hidden" name="reservation_id" value="<?= $res['reservation_id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-success">Confirm</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($res['status'] == 'confirmed'): ?>
                                <a href="<?= BASE_URL ?>/employee/create-contract.php?reservation_id=<?= $res['reservation_id'] ?>" class="btn btn-sm btn-primary">Create Contract</a>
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

