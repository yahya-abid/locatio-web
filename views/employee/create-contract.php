<h2>Create Contract from Reservation #<?= $reservationId ?></h2>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Reservation Details</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Client:</strong> <?= e($reservation['first_name'] . ' ' . $reservation['last_name']) ?></p>
                <p><strong>Email:</strong> <?= e($reservation['email']) ?></p>
                <p><strong>Car:</strong> <?= e($reservation['brand_name'] . ' ' . $reservation['model_name']) ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Pickup Date:</strong> <?= formatDateTime($reservation['pickup_date']) ?></p>
                <p><strong>Return Date:</strong> <?= formatDateTime($reservation['return_date']) ?></p>
                <p><strong>Days:</strong> <?= $reservation['total_days'] ?></p>
                <p><strong>Subtotal:</strong> <?= formatCurrency($reservation['total_amount']) ?></p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Contract Information</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>/employee/create-contract.php">
            <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
            <input type="hidden" name="reservation_id" value="<?= $reservationId ?>">
            
            <div class="mb-3">
                <label for="insurance_type" class="form-label">Insurance Type</label>
                <select class="form-select" id="insurance_type" name="insurance_type" required>
                    <option value="basic">Basic ($5/day) - Coverage up to $50,000</option>
                    <option value="premium">Premium ($10/day) - Coverage up to $100,000</option>
                    <option value="full_coverage">Full Coverage ($15/day) - Coverage up to $250,000</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="additional_fees" class="form-label">Additional Fees</label>
                <input type="number" class="form-control" id="additional_fees" name="additional_fees" 
                       value="0" step="0.01" min="0">
            </div>
            
            <div class="mb-3">
                <label for="discount" class="form-label">Discount</label>
                <input type="number" class="form-control" id="discount" name="discount" 
                       value="0" step="0.01" min="0">
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <a href="<?= BASE_URL ?>/employee/reservations.php" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Contract</button>
            </div>
        </form>
    </div>
</div>

