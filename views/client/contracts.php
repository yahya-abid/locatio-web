<h2>My Contracts</h2>

<?php if (empty($contracts)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No contracts found.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Contract ID</th>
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
                        <td>
                            <strong><?= e($contract['brand_name'] . ' ' . $contract['model_name']) ?></strong><br>
                            <small class="text-muted"><?= e($contract['license_plate']) ?></small>
                        </td>
                        <td><?= formatDateTime($contract['pickup_date']) ?></td>
                        <td><?= formatDateTime($contract['return_date']) ?></td>
                        <td><?= formatCurrency($contract['total_amount']) ?></td>
                        <td>
                            <span class="badge bg-<?= $contract['status'] == 'active' ? 'success' : ($contract['status'] == 'completed' ? 'info' : 'secondary') ?>">
                                <?= ucfirst($contract['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>/client/contract-details.php?id=<?= $contract['contract_id'] ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

</div>
</div>

