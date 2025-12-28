<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <?php if ($car['image_url']): ?>
                <img src="<?= e($car['image_url']) ?>" class="card-img-top" alt="<?= e($car['brand_name'] . ' ' . $car['model_name']) ?>" style="max-height: 400px; object-fit: cover;">
            <?php else: ?>
                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 400px;">
                    <i class="bi bi-car-front" style="font-size: 8rem; color: white;"></i>
                </div>
            <?php endif; ?>
            <div class="card-body">
                <h2 class="card-title"><?= e($car['brand_name'] . ' ' . $car['model_name'] . ' ' . $car['model_year']) ?></h2>
                <p class="text-muted">
                    <i class="bi bi-geo-alt"></i> <?= e($car['location_name']) ?>, <?= e($car['location_city']) ?>
                </p>
                
                <hr>
                
                <h5>Specifications</h5>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>License Plate:</strong> <?= e($car['license_plate']) ?></p>
                        <p><strong>Color:</strong> <?= e(ucfirst($car['color'])) ?></p>
                        <p><strong>Fuel Type:</strong> <?= e(ucfirst($car['fuel_type'])) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Transmission:</strong> <?= e(ucfirst($car['transmission'])) ?></p>
                        <p><strong>Seats:</strong> <?= $car['seats'] ?></p>
                        <p><strong>Mileage:</strong> <?= number_format($car['mileage']) ?> miles</p>
                    </div>
                </div>
                
                <?php if ($car['description']): ?>
                    <h5>Description</h5>
                    <p><?= nl2br(e($car['description'])) ?></p>
                <?php endif; ?>
                
                <?php if ($car['avg_rating']): ?>
                    <h5>Reviews</h5>
                    <p>
                        <span class="badge bg-warning text-dark">
                            <i class="bi bi-star-fill"></i> <?= number_format($car['avg_rating'], 1) ?>
                        </span>
                        <span class="text-muted">(<?= $car['review_count'] ?> reviews)</span>
                    </p>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if (!empty($reviews)): ?>
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0">Customer Reviews</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($reviews as $review): ?>
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex justify-content-between">
                                <strong><?= e($review['first_name'] . ' ' . $review['last_name']) ?></strong>
                                <span class="text-warning">
                                    <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                        <i class="bi bi-star-fill"></i>
                                    <?php endfor; ?>
                                </span>
                            </div>
                            <p class="mb-0 mt-1"><?= nl2br(e($review['comment'])) ?></p>
                            <small class="text-muted"><?= formatDate($review['created_at'], 'M d, Y') ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="col-md-4">
        <div class="card shadow sticky-top" style="top: 20px;">
            <div class="card-body">
                <h4 class="card-title"><?= formatCurrency($car['daily_rate']) ?>/day</h4>
                
                <?php if (!$isAvailable): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i> This car is not available for the selected dates.
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="<?= BASE_URL ?>/client/create-reservation.php">
                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                    <input type="hidden" name="car_id" value="<?= $car['car_id'] ?>">
                    <input type="hidden" name="pickup_location_id" value="<?= $car['location_id'] ?>">
                    
                    <div class="mb-3">
                        <label for="pickup_date" class="form-label">Pickup Date</label>
                        <input type="date" class="form-control" id="pickup_date" name="pickup_date" 
                               value="<?= e($pickupDate) ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="return_date" class="form-label">Return Date</label>
                        <input type="date" class="form-control" id="return_date" name="return_date" 
                               value="<?= e($returnDate) ?>" min="<?= date('Y-m-d', strtotime('+2 days')) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="return_location_id" class="form-label">Return Location</label>
                        <select class="form-select" id="return_location_id" name="return_location_id" required>
                            <?php 
                            $allLocations = fetchAll("SELECT * FROM locations WHERE is_active = 1 ORDER BY city, name");
                            foreach ($allLocations as $loc): 
                            ?>
                                <option value="<?= $loc['location_id'] ?>" 
                                        <?= $loc['location_id'] == $car['location_id'] ? 'selected' : '' ?>>
                                    <?= e($loc['city'] . ' - ' . $loc['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="special_requests" class="form-label">Special Requests (Optional)</label>
                        <textarea class="form-control" id="special_requests" name="special_requests" rows="3"></textarea>
                    </div>
                    
                    <?php if (!isLoggedIn()): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> Please <a href="<?= BASE_URL ?>/login.php">login</a> to make a reservation.
                        </div>
                    <?php elseif (!hasRole('client')): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> Only clients can make reservations.
                        </div>
                    <?php elseif (!$isAvailable): ?>
                        <button type="button" class="btn btn-secondary w-100" disabled>Not Available</button>
                    <?php else: ?>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-calendar-check"></i> Request Reservation
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
</div>

