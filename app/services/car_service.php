<?php
/**
 * Car Service - Business logic for car management
 */

require_once __DIR__ . '/../core/db.php';
require_once __DIR__ . '/../core/helpers.php';

class CarService {
    /**
     * Check if car is available for given date range
     */
    public static function isCarAvailable($carId, $startDate, $endDate, $excludeContractId = null) {
        // Check if car exists and is not retired
        $car = fetchOne(
            "SELECT car_id, status FROM cars WHERE car_id = ? AND status != 'retired'",
            [$carId]
        );
        
        if (!$car) {
            return false;
        }
        
        // Check if car is in maintenance during the period
        $maintenance = fetchOne(
            "SELECT maintenance_id FROM maintenance 
             WHERE car_id = ? 
             AND status IN ('scheduled', 'in_progress')
             AND (
                 (start_date <= ? AND (end_date IS NULL OR end_date >= ?))
                 OR (start_date <= ? AND (end_date IS NULL OR end_date >= ?))
                 OR (start_date >= ? AND (end_date IS NOT NULL AND end_date <= ?))
             )",
            [$carId, $startDate, $startDate, $endDate, $endDate, $startDate, $endDate]
        );
        
        if ($maintenance) {
            return false;
        }
        
        // Check active contracts
        $contract = fetchOne(
            "SELECT contract_id FROM contracts 
             WHERE car_id = ? 
             AND status = 'active'
             AND (
                 (pickup_date <= ? AND return_date >= ?)
                 OR (pickup_date <= ? AND return_date >= ?)
                 OR (pickup_date >= ? AND return_date <= ?)
             )
             " . ($excludeContractId ? "AND contract_id != ?" : ""),
            $excludeContractId 
                ? [$carId, $startDate, $startDate, $endDate, $endDate, $startDate, $endDate, $excludeContractId]
                : [$carId, $startDate, $startDate, $endDate, $endDate, $startDate, $endDate]
        );
        
        if ($contract) {
            return false;
        }
        
        // Check confirmed reservations
        $reservation = fetchOne(
            "SELECT reservation_id FROM reservations 
             WHERE car_id = ? 
             AND status = 'confirmed'
             AND (
                 (pickup_date <= ? AND return_date >= ?)
                 OR (pickup_date <= ? AND return_date >= ?)
                 OR (pickup_date >= ? AND return_date <= ?)
             )",
            [$carId, $startDate, $startDate, $endDate, $endDate, $startDate, $endDate]
        );
        
        if ($reservation) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Get available cars for date range
     */
    public static function getAvailableCars($startDate, $endDate, $locationId = null, $filters = []) {
        $sql = "SELECT DISTINCT c.*, 
                cm.name as model_name, 
                cm.year as model_year,
                cb.name as brand_name,
                l.name as location_name,
                l.city as location_city
                FROM cars c
                INNER JOIN car_models cm ON c.model_id = cm.model_id
                INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
                INNER JOIN locations l ON c.location_id = l.location_id
                WHERE c.status = 'available'
                AND c.car_id NOT IN (
                    SELECT DISTINCT car_id FROM contracts 
                    WHERE status = 'active'
                    AND (
                        (pickup_date <= ? AND return_date >= ?)
                        OR (pickup_date <= ? AND return_date >= ?)
                        OR (pickup_date >= ? AND return_date <= ?)
                    )
                )
                AND c.car_id NOT IN (
                    SELECT DISTINCT car_id FROM reservations 
                    WHERE status = 'confirmed'
                    AND (
                        (pickup_date <= ? AND return_date >= ?)
                        OR (pickup_date <= ? AND return_date >= ?)
                        OR (pickup_date >= ? AND return_date <= ?)
                    )
                )
                AND c.car_id NOT IN (
                    SELECT DISTINCT car_id FROM maintenance 
                    WHERE status IN ('scheduled', 'in_progress')
                    AND (
                        (start_date <= ? AND (end_date IS NULL OR end_date >= ?))
                        OR (start_date <= ? AND (end_date IS NULL OR end_date >= ?))
                        OR (start_date >= ? AND (end_date IS NOT NULL AND end_date <= ?))
                    )
                )";
        
        $params = [
            $startDate, $startDate, $endDate, $endDate, $startDate, $endDate,
            $startDate, $startDate, $endDate, $endDate, $startDate, $endDate,
            $startDate, $startDate, $endDate, $endDate, $startDate, $endDate
        ];
        
        if ($locationId) {
            $sql .= " AND c.location_id = ?";
            $params[] = $locationId;
        }
        
        // Apply filters
        if (!empty($filters['brand_id'])) {
            $sql .= " AND cb.brand_id = ?";
            $params[] = $filters['brand_id'];
        }
        
        if (!empty($filters['min_price'])) {
            $sql .= " AND c.daily_rate >= ?";
            $params[] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $sql .= " AND c.daily_rate <= ?";
            $params[] = $filters['max_price'];
        }
        
        if (!empty($filters['fuel_type'])) {
            $sql .= " AND c.fuel_type = ?";
            $params[] = $filters['fuel_type'];
        }
        
        if (!empty($filters['transmission'])) {
            $sql .= " AND c.transmission = ?";
            $params[] = $filters['transmission'];
        }
        
        if (!empty($filters['seats'])) {
            $sql .= " AND c.seats >= ?";
            $params[] = $filters['seats'];
        }
        
        $sql .= " ORDER BY c.daily_rate ASC";
        
        return fetchAll($sql, $params);
    }
    
    /**
     * Get car details with full information
     */
    public static function getCarDetails($carId) {
        return fetchOne(
            "SELECT c.*, 
             cm.name as model_name, 
             cm.year as model_year,
             cb.name as brand_name,
             cb.brand_id,
             l.name as location_name,
             l.address as location_address,
             l.city as location_city,
             l.state as location_state,
             l.phone as location_phone,
             (SELECT AVG(rating) FROM reviews WHERE car_id = c.car_id AND is_approved = 1) as avg_rating,
             (SELECT COUNT(*) FROM reviews WHERE car_id = c.car_id AND is_approved = 1) as review_count
             FROM cars c
             INNER JOIN car_models cm ON c.model_id = cm.model_id
             INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
             INNER JOIN locations l ON c.location_id = l.location_id
             WHERE c.car_id = ?",
            [$carId]
        );
    }
    
    /**
     * Get all cars with pagination
     */
    public static function getAllCars($page = 1, $filters = []) {
        $pagination = getPaginationParams($page);
        
        $sql = "SELECT c.*, 
                cm.name as model_name, 
                cm.year as model_year,
                cb.name as brand_name,
                l.name as location_name
                FROM cars c
                INNER JOIN car_models cm ON c.model_id = cm.model_id
                INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
                INNER JOIN locations l ON c.location_id = l.location_id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['status'])) {
            $sql .= " AND c.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['location_id'])) {
            $sql .= " AND c.location_id = ?";
            $params[] = $filters['location_id'];
        }
        
        if (!empty($filters['brand_id'])) {
            $sql .= " AND cb.brand_id = ?";
            $params[] = $filters['brand_id'];
        }
        
        $sql .= " ORDER BY c.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $pagination['limit'];
        $params[] = $pagination['offset'];
        
        return fetchAll($sql, $params);
    }
    
    /**
     * Get total cars count
     */
    public static function getTotalCarsCount($filters = []) {
        $sql = "SELECT COUNT(*) as total
                FROM cars c
                INNER JOIN car_models cm ON c.model_id = cm.model_id
                INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
                WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['status'])) {
            $sql .= " AND c.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['location_id'])) {
            $sql .= " AND c.location_id = ?";
            $params[] = $filters['location_id'];
        }
        
        if (!empty($filters['brand_id'])) {
            $sql .= " AND cb.brand_id = ?";
            $params[] = $filters['brand_id'];
        }
        
        $result = fetchOne($sql, $params);
        return $result['total'] ?? 0;
    }
}

