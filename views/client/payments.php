<h2>Payment History</h2>

<?php if (empty($payments)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No payment history found.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Contract</th>
                    <th>Car</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td>#<?= $payment['payment_id'] ?></td>
                        <td>Contract #<?= $payment['contract_id'] ?></td>
                        <td><?= e($payment['brand_name'] . ' ' . $payment['model_name']) ?></td>
                        <td><?= formatCurrency($payment['amount']) ?></td>
                        <td><?= ucfirst(str_replace('_', ' ', $payment['payment_method'])) ?></td>
                        <td>
                            <span class="badge bg-<?= $payment['payment_status'] == 'completed' ? 'success' : ($payment['payment_status'] == 'failed' ? 'danger' : 'warning') ?>">
                                <?= ucfirst($payment['payment_status']) ?>
                            </span>
                        </td>
                        <td><?= $payment['payment_date'] ? formatDateTime($payment['payment_date']) : formatDateTime($payment['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

</div>
</div>

