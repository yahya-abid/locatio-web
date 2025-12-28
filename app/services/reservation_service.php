<?php
/**
 * Reservation Service - Business logic for reservations
 */

require_once __DIR__ . '/../core/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/car_service.php';

class ReservationService {
    /**
     * Create a reservation
     */
    public static function createReservation($data) {
        $carId = $data['car_id'];
        $startDate = $data['pickup_date'];
        $endDate = $data['return_date'];
        
        // Check availability
        if (!CarService::isCarAvailable($carId, $startDate, $endDate)) {
            return ['success' => false, 'error' => 'Car is not available for the selected dates'];
        }
        
        // Get car details
        $car = CarService::getCarDetails($carId);
        if (!$car) {
            return ['success' => false, 'error' => 'Car not found'];
        }
        
        // Calculate days and total
        $totalDays = daysBetween($startDate, $endDate);
        if ($totalDays < 1) {
            return ['success' => false, 'error' => 'Invalid date range'];
        }
        
        $totalAmount = $car['daily_rate'] * $totalDays;
        
        try {
            $reservationId = insert(
                "INSERT INTO reservations 
                 (client_id, car_id, pickup_location_id, return_location_id, pickup_date, return_date, daily_rate, total_days, total_amount, status, special_requests) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)",
                [
                    $data['client_id'],
                    $carId,
                    $data['pickup_location_id'],
                    $data['return_location_id'] ?? $data['pickup_location_id'],
                    $startDate,
                    $endDate,
                    $car['daily_rate'],
                    $totalDays,
                    $totalAmount,
                    $data['special_requests'] ?? null
                ]
            );
            
            // Create notification
            createNotification(
                $data['client_id'],
                'Reservation Request Submitted',
                'Your reservation request has been submitted and is pending confirmation.',
                'info',
                BASE_URL . '/client/reservations.php'
            );
            
            return ['success' => true, 'reservation_id' => $reservationId];
        } catch (Exception $e) {
            error_log("Reservation creation failed: " . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to create reservation'];
        }
    }
    
    /**
     * Confirm a reservation
     */
    public static function confirmReservation($reservationId, $employeeId) {
        $reservation = fetchOne(
            "SELECT * FROM reservations WHERE reservation_id = ?",
            [$reservationId]
        );
        
        if (!$reservation) {
            return ['success' => false, 'error' => 'Reservation not found'];
        }
        
        if ($reservation['status'] != 'pending') {
            return ['success' => false, 'error' => 'Reservation cannot be confirmed'];
        }
        
        // Check availability again
        if (!CarService::isCarAvailable($reservation['car_id'], $reservation['pickup_date'], $reservation['return_date'])) {
            return ['success' => false, 'error' => 'Car is no longer available'];
        }
        
        try {
            execute(
                "UPDATE reservations SET status = 'confirmed' WHERE reservation_id = ?",
                [$reservationId]
            );
            
            // Create notification
            createNotification(
                $reservation['client_id'],
                'Reservation Confirmed',
                'Your reservation has been confirmed. You can now proceed to create a contract.',
                'success',
                BASE_URL . '/client/reservations.php'
            );
            
            return ['success' => true];
        } catch (Exception $e) {
            error_log("Reservation confirmation failed: " . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to confirm reservation'];
        }
    }
    
    /**
     * Cancel a reservation
     */
    public static function cancelReservation($reservationId, $userId, $userRole) {
        $reservation = fetchOne(
            "SELECT * FROM reservations WHERE reservation_id = ?",
            [$reservationId]
        );
        
        if (!$reservation) {
            return ['success' => false, 'error' => 'Reservation not found'];
        }
        
        // Check permissions
        if ($userRole != 'admin' && $userRole != 'employee' && $reservation['client_id'] != $userId) {
            return ['success' => false, 'error' => 'Unauthorized'];
        }
        
        if ($reservation['status'] == 'cancelled' || $reservation['status'] == 'completed') {
            return ['success' => false, 'error' => 'Reservation cannot be cancelled'];
        }
        
        try {
            execute(
                "UPDATE reservations SET status = 'cancelled' WHERE reservation_id = ?",
                [$reservationId]
            );
            
            createNotification(
                $reservation['client_id'],
                'Reservation Cancelled',
                'Your reservation has been cancelled.',
                'info',
                BASE_URL . '/client/reservations.php'
            );
            
            return ['success' => true];
        } catch (Exception $e) {
            error_log("Reservation cancellation failed: " . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to cancel reservation'];
        }
    }
    
    /**
     * Get user reservations
     */
    public static function getUserReservations($userId, $status = null) {
        $sql = "SELECT r.*, 
                c.license_plate, c.color,
                cm.name as model_name,
                cb.name as brand_name,
                lp.name as pickup_location_name,
                lr.name as return_location_name
                FROM reservations r
                INNER JOIN cars c ON r.car_id = c.car_id
                INNER JOIN car_models cm ON c.model_id = cm.model_id
                INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
                INNER JOIN locations lp ON r.pickup_location_id = lp.location_id
                INNER JOIN locations lr ON r.return_location_id = lr.location_id
                WHERE r.client_id = ?";
        
        $params = [$userId];
        
        if ($status) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY r.created_at DESC";
        
        return fetchAll($sql, $params);
    }
    
    /**
     * Get all reservations (for employees/admins)
     */
    public static function getAllReservations($status = null, $page = 1) {
        $pagination = getPaginationParams($page);
        
        $sql = "SELECT r.*, 
                u.first_name, u.last_name, u.email,
                c.license_plate, c.color,
                cm.name as model_name,
                cb.name as brand_name,
                lp.name as pickup_location_name,
                lr.name as return_location_name
                FROM reservations r
                INNER JOIN users u ON r.client_id = u.user_id
                INNER JOIN cars c ON r.car_id = c.car_id
                INNER JOIN car_models cm ON c.model_id = cm.model_id
                INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
                INNER JOIN locations lp ON r.pickup_location_id = lp.location_id
                INNER JOIN locations lr ON r.return_location_id = lr.location_id
                WHERE 1=1";
        
        $params = [];
        
        if ($status) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY r.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $pagination['limit'];
        $params[] = $pagination['offset'];
        
        return fetchAll($sql, $params);
    }
}

