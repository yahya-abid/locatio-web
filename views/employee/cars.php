<h2>Manage Cars</h2>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All Statuses</option>
                    <option value="available" <?= ($filters['status'] ?? '') == 'available' ? 'selected' : '' ?>>Available</option>
                    <option value="rented" <?= ($filters['status'] ?? '') == 'rented' ? 'selected' : '' ?>>Rented</option>
                    <option value="maintenance" <?= ($filters['status'] ?? '') == 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="location_id" class="form-label">Location</label>
                <select class="form-select" id="location_id" name="location_id">
                    <option value="">All Locations</option>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?= $loc['location_id'] ?>" <?= ($filters['location_id'] ?? '') == $loc['location_id'] ? 'selected' : '' ?>>
                            <?= e($loc['city'] . ' - ' . $loc['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="brand_id" class="form-label">Brand</label>
                <select class="form-select" id="brand_id" name="brand_id">
                    <option value="">All Brands</option>
                    <?php foreach ($brands as $brand): ?>
                        <option value="<?= $brand['brand_id'] ?>" <?= ($filters['brand_id'] ?? '') == $brand['brand_id'] ? 'selected' : '' ?>>
                            <?= e($brand['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Car</th>
                <th>License Plate</th>
                <th>Location</th>
                <th>Daily Rate</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cars as $car): ?>
                <tr>
                    <td>#<?= $car['car_id'] ?></td>
                    <td>
                        <strong><?= e($car['brand_name'] . ' ' . $car['model_name']) ?></strong><br>
                        <small class="text-muted"><?= e($car['model_year']) ?></small>
                    </td>
                    <td><?= e($car['license_plate']) ?></td>
                    <td><?= e($car['location_name']) ?></td>
                    <td><?= formatCurrency($car['daily_rate']) ?></td>
                    <td>
                        <span class="badge bg-<?= $car['status'] == 'available' ? 'success' : ($car['status'] == 'rented' ? 'primary' : 'warning') ?>">
                            <?= ucfirst($car['status']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="<?= BASE_URL ?>/car-details.php?id=<?= $car['car_id'] ?>" class="btn btn-sm btn-outline-primary">View</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
    <?= generatePagination($page, $totalPages, BASE_URL . '/employee/cars.php?' . http_build_query($filters)) ?>
<?php endif; ?>

</div>
</div>

