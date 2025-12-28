<h2>Welcome, <?= e($user['first_name']) ?>!</h2>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Active Reservations</h5>
                <h2><?= count(array_filter($recentReservations, fn($r) => in_array($r['status'], ['pending', 'confirmed']))) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Active Contracts</h5>
                <h2><?= count($activeContracts) ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Unread Notifications</h5>
                <h2><?= count($notifications) ?></h2>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($notifications)): ?>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Notifications</h5>
            <a href="<?= BASE_URL ?>/client/notifications.php" class="btn btn-sm btn-outline-primary">View All</a>
        </div>
        <div class="list-group list-group-flush">
            <?php foreach ($notifications as $notif): ?>
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="mb-1"><?= e($notif['title']) ?></h6>
                            <p class="mb-1"><?= e($notif['message']) ?></p>
                            <small class="text-muted"><?= formatDateTime($notif['created_at']) ?></small>
                        </div>
                        <span class="badge bg-<?= $notif['type'] == 'success' ? 'success' : ($notif['type'] == 'error' ? 'danger' : 'info') ?>">
                            <?= ucfirst($notif['type']) ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Recent Reservations</h5>
    </div>
    <div class="card-body">
        <?php if (empty($recentReservations)): ?>
            <p class="text-muted">No reservations yet. <a href="<?= BASE_URL ?>/index.php">Browse cars</a> to make your first reservation!</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Car</th>
                            <th>Pickup Date</th>
                            <th>Return Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($recentReservations, 0, 5) as $res): ?>
                            <tr>
                                <td><?= e($res['brand_name'] . ' ' . $res['model_name']) ?></td>
                                <td><?= formatDate($res['pickup_date']) ?></td>
                                <td><?= formatDate($res['return_date']) ?></td>
                                <td><?= formatCurrency($res['total_amount']) ?></td>
                                <td>
                                    <span class="badge bg-<?= $res['status'] == 'confirmed' ? 'success' : ($res['status'] == 'cancelled' ? 'danger' : 'warning') ?>">
                                        <?= ucfirst($res['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/client/reservations.php?id=<?= $res['reservation_id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-center mt-3">
                <a href="<?= BASE_URL ?>/client/reservations.php" class="btn btn-primary">View All Reservations</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</div>
</div>

