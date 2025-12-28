<h2>Manage Contracts</h2>

<div class="card mb-3">
    <div class="card-body">
        <div class="btn-group" role="group">
            <a href="<?= BASE_URL ?>/employee/contracts.php" class="btn btn-outline-primary <?= !$status ? 'active' : '' ?>">All</a>
            <a href="<?= BASE_URL ?>/employee/contracts.php?status=draft" class="btn btn-outline-primary <?= $status == 'draft' ? 'active' : '' ?>">Draft</a>
            <a href="<?= BASE_URL ?>/employee/contracts.php?status=active" class="btn btn-outline-primary <?= $status == 'active' ? 'active' : '' ?>">Active</a>
            <a href="<?= BASE_URL ?>/employee/contracts.php?status=completed" class="btn btn-outline-primary <?= $status == 'completed' ? 'active' : '' ?>">Completed</a>
        </div>
    </div>
</div>

<?php if (empty($contracts)): ?>
    <div class="alert alert-info">No contracts found.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Contract ID</th>
                    <th>Client</th>
                    <th>Car</th>
                    <th>Pickup Date</th>
                    <th>Return Date</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contracts as $contract): ?>
                    <tr>
                        <td>#<?= $contract['contract_id'] ?></td>
                        <td><?= e($contract['client_first_name'] . ' ' . $contract['client_last_name']) ?></td>
                        <td><?= e($contract['brand_name'] . ' ' . $contract['model_name']) ?></td>
                        <td><?= formatDateTime($contract['pickup_date']) ?></td>
                        <td><?= formatDateTime($contract['return_date']) ?></td>
                        <td><?= formatCurrency($contract['total_amount']) ?></td>
                        <td>
                            <span class="badge bg-<?= $contract['status'] == 'active' ? 'success' : ($contract['status'] == 'completed' ? 'info' : 'secondary') ?>">
                                <?= ucfirst($contract['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>/employee/contract-details.php?id=<?= $contract['contract_id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

</div>
</div>

