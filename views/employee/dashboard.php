<h2>Employee Dashboard</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total Cars</h5>
                <h2><?= $totalCars ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Available Cars</h5>
                <h2><?= $availableCars ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Active Contracts</h5>
                <h2><?= $activeContracts ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <h5 class="card-title">Pending Reservations</h5>
                <h2><?= $pendingReservations ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pending Reservations</h5>
        <a href="<?= BASE_URL ?>/employee/reservations.php?status=pending" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    <div class="card-body">
        <?php if (empty($recentReservations)): ?>
            <p class="text-muted">No pending reservations.</p>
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
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentReservations as $res): ?>
                            <tr>
                                <td>#<?= $res['reservation_id'] ?></td>
                                <td><?= e($res['first_name'] . ' ' . $res['last_name']) ?></td>
                                <td><?= e($res['brand_name'] . ' ' . $res['model_name']) ?></td>
                                <td><?= formatDate($res['pickup_date']) ?></td>
                                <td><?= formatDate($res['return_date']) ?></td>
                                <td><?= formatCurrency($res['total_amount']) ?></td>
                                <td>
                                    <form method="POST" action="<?= BASE_URL ?>/employee/confirm-reservation.php" class="d-inline">
                                        <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                                        <input type="hidden" name="reservation_id" value="<?= $res['reservation_id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-success">Confirm</button>
                                    </form>
                                    <a href="<?= BASE_URL ?>/employee/create-contract.php?reservation_id=<?= $res['reservation_id'] ?>" class="btn btn-sm btn-primary">Create Contract</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

</div>
</div>

