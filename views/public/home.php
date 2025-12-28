<!-- Search Section -->
<div class="card shadow mb-4">
    <div class="card-body">
        <h2 class="mb-4">Find Your Perfect Ride</h2>
        <form method="GET" action="">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="pickup_date" class="form-label">Pickup Date</label>
                    <input type="date" class="form-control" id="pickup_date" name="pickup_date" 
                           value="<?= e($pickupDate) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="return_date" class="form-label">Return Date</label>
                    <input type="date" class="form-control" id="return_date" name="return_date" 
                           value="<?= e($returnDate) ?>" min="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>
                </div>
                <div class="col-md-3">
                    <label for="location_id" class="form-label">Location</label>
                    <select class="form-select" id="location_id" name="location_id">
                        <option value="">All Locations</option>
                        <?php foreach ($locations as $location): ?>
                            <option value="<?= $location['location_id'] ?>" 
                                    <?= $locationId == $location['location_id'] ? 'selected' : '' ?>>
                                <?= e($location['city'] . ' - ' . $location['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="brand_id" class="form-label">Brand</label>
                    <select class="form-select" id="brand_id" name="brand_id">
                        <option value="">All Brands</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?= $brand['brand_id'] ?>" 
                                    <?= $brandId == $brand['brand_id'] ? 'selected' : '' ?>>
                                <?= e($brand['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="min_price" class="form-label">Min Price</label>
                    <input type="number" class="form-control" id="min_price" name="min_price" 
                           value="<?= e($minPrice ?? '') ?>" placeholder="0" step="0.01">
                </div>
                <div class="col-md-3">
                    <label for="max_price" class="form-label">Max Price</label>
                    <input type="number" class="form-control" id="max_price" name="max_price" 
                           value="<?= e($maxPrice ?? '') ?>" placeholder="1000" step="0.01">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Search Cars
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Results Section -->
<?php if (empty($cars)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No cars available for the selected criteria. Please try different dates or filters.
    </div>
<?php else: ?>
    <h3 class="mb-3">Available Cars (<?= count($cars) ?>)</h3>
    <div class="row g-4">
        <?php foreach ($cars as $car): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <?php if ($car['image_url']): ?>
                        <img src="<?= e($car['image_url']) ?>" class="card-img-top" alt="<?= e($car['brand_name'] . ' ' . $car['model_name']) ?>" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="bi bi-car-front" style="font-size: 4rem; color: white;"></i>
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= e($car['brand_name'] . ' ' . $car['model_name']) ?></h5>
                        <p class="card-text text-muted">
                            <i class="bi bi-calendar"></i> <?= e($car['model_year']) ?> | 
                            <i class="bi bi-geo-alt"></i> <?= e($car['location_city']) ?>
                        </p>
                        <p class="card-text">
                            <small class="text-muted">
                                <i class="bi bi-fuel-pump"></i> <?= e(ucfirst($car['fuel_type'])) ?> | 
                                <i class="bi bi-gear"></i> <?= e(ucfirst($car['transmission'])) ?> | 
                                <i class="bi bi-people"></i> <?= $car['seats'] ?> seats
                            </small>
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 text-primary mb-0"><?= formatCurrency($car['daily_rate']) ?>/day</span>
                            <a href="<?= BASE_URL ?>/car-details.php?id=<?= $car['car_id'] ?>&pickup_date=<?= urlencode($pickupDate) ?>&return_date=<?= urlencode($returnDate) ?>" 
                               class="btn btn-primary btn-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

