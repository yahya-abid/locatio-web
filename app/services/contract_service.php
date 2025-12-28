<?php
/**
 * Contract Service - Business logic for contracts
 */

require_once __DIR__ . '/../core/db.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/car_service.php';

class ContractService {
    /**
     * Create contract from reservation
     */
    public static function createContractFromReservation($reservationId, $employeeId, $insuranceType = 'basic', $additionalFees = 0, $discount = 0) {
        $reservation = fetchOne(
            "SELECT * FROM reservations WHERE reservation_id = ? AND status = 'confirmed'",
            [$reservationId]
        );
        
        if (!$reservation) {
            return ['success' => false, 'error' => 'Reservation not found or not confirmed'];
        }
        
        // Check availability
        if (!CarService::isCarAvailable($reservation['car_id'], $reservation['pickup_date'], $reservation['return_date'])) {
            return ['success' => false, 'error' => 'Car is no longer available'];
        }
        
        // Calculate insurance fee
        $insuranceRates = [
            'basic' => 5.00,
            'premium' => 10.00,
            'full_coverage' => 15.00
        ];
        $insuranceDailyRate = $insuranceRates[$insuranceType] ?? 5.00;
        $insuranceTotal = $insuranceDailyRate * $reservation['total_days'];
        
        // Calculate totals
        $subtotal = $reservation['total_amount'];
        $totalAmount = $subtotal + $insuranceTotal + $additionalFees - $discount;
        
        try {
            $contractId = insert(
                "INSERT INTO contracts 
                 (reservation_id, client_id, car_id, employee_id, pickup_location_id, return_location_id, 
                  pickup_date, return_date, daily_rate, total_days, subtotal, insurance_fee, additional_fees, discount, total_amount, status) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'draft')",
                [
                    $reservationId,
                    $reservation['client_id'],
                    $reservation['car_id'],
                    $employeeId,
                    $reservation['pickup_location_id'],
                    $reservation['return_location_id'],
                    $reservation['pickup_date'],
                    $reservation['return_date'],
                    $reservation['daily_rate'],
                    $reservation['total_days'],
                    $subtotal,
                    $insuranceTotal,
                    $additionalFees,
                    $discount,
                    $totalAmount
                ]
            );
            
            // Create insurance record
            insert(
                "INSERT INTO insurance (contract_id, insurance_type, daily_rate, total_amount, coverage_details) 
                 VALUES (?, ?, ?, ?, ?)",
                [
                    $contractId,
                    $insuranceType,
                    $insuranceDailyRate,
                    $insuranceTotal,
                    self::getInsuranceDetails($insuranceType)
                ]
            );
            
            // Update reservation status
            execute(
                "UPDATE reservations SET status = 'completed' WHERE reservation_id = ?",
                [$reservationId]
            );
            
            // Update car status to rented
            execute(
                "UPDATE cars SET status = 'rented' WHERE car_id = ?",
                [$reservation['car_id']]
            );
            
            createNotification(
                $reservation['client_id'],
                'Contract Created',
                'A contract has been created for your reservation. Please review and complete payment.',
                'success',
                BASE_URL . '/client/contracts.php'
            );
            
            return ['success' => true, 'contract_id' => $contractId];
        } catch (Exception $e) {
            error_log("Contract creation failed: " . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to create contract'];
        }
    }
    
    /**
     * Activate contract (when car is picked up)
     */
    public static function activateContract($contractId, $employeeId) {
        $contract = fetchOne(
            "SELECT * FROM contracts WHERE contract_id = ?",
            [$contractId]
        );
        
        if (!$contract) {
            return ['success' => false, 'error' => 'Contract not found'];
        }
        
        if ($contract['status'] != 'draft') {
            return ['success' => false, 'error' => 'Contract cannot be activated'];
        }
        
        try {
            execute(
                "UPDATE contracts SET status = 'active', actual_pickup_date = NOW() WHERE contract_id = ?",
                [$contractId]
            );
            
            createNotification(
                $contract['client_id'],
                'Contract Activated',
                'Your rental contract has been activated. Enjoy your rental!',
                'success',
                BASE_URL . '/client/contracts.php'
            );
            
            return ['success' => true];
        } catch (Exception $e) {
            error_log("Contract activation failed: " . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to activate contract'];
        }
    }
    
    /**
     * Complete contract (when car is returned)
     */
    public static function completeContract($contractId, $employeeId, $notes = null) {
        $contract = fetchOne(
            "SELECT * FROM contracts WHERE contract_id = ?",
            [$contractId]
        );
        
        if (!$contract) {
            return ['success' => false, 'error' => 'Contract not found'];
        }
        
        if ($contract['status'] != 'active') {
            return ['success' => false, 'error' => 'Contract is not active'];
        }
        
        try {
            execute(
                "UPDATE contracts SET status = 'completed', actual_return_date = NOW(), notes = ? WHERE contract_id = ?",
                [$notes, $contractId]
            );
            
            // Update car status back to available
            execute(
                "UPDATE cars SET status = 'available' WHERE car_id = ?",
                [$contract['car_id']]
            );
            
            createNotification(
                $contract['client_id'],
                'Contract Completed',
                'Your rental contract has been completed. Thank you for choosing us!',
                'success',
                BASE_URL . '/client/contracts.php'
            );
            
            return ['success' => true];
        } catch (Exception $e) {
            error_log("Contract completion failed: " . $e->getMessage());
            return ['success' => false, 'error' => 'Failed to complete contract'];
        }
    }
    
    /**
     * Get user contracts
     */
    public static function getUserContracts($userId, $status = null) {
        $sql = "SELECT c.*, 
                car.license_plate, car.color,
                cm.name as model_name,
                cb.name as brand_name,
                lp.name as pickup_location_name,
                lr.name as return_location_name,
                e.first_name as employee_first_name,
                e.last_name as employee_last_name
                FROM contracts c
                INNER JOIN cars car ON c.car_id = car.car_id
                INNER JOIN car_models cm ON car.model_id = cm.model_id
                INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
                INNER JOIN locations lp ON c.pickup_location_id = lp.location_id
                INNER JOIN locations lr ON c.return_location_id = lr.location_id
                LEFT JOIN users e ON c.employee_id = e.user_id
                WHERE c.client_id = ?";
        
        $params = [$userId];
        
        if ($status) {
            $sql .= " AND c.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY c.created_at DESC";
        
        return fetchAll($sql, $params);
    }
    
    /**
     * Get contract details
     */
    public static function getContractDetails($contractId) {
        return fetchOne(
            "SELECT c.*, 
             u.first_name as client_first_name, u.last_name as client_last_name, u.email as client_email, u.phone as client_phone,
             car.license_plate, car.color, car.vin,
             cm.name as model_name, cm.year as model_year,
             cb.name as brand_name,
             lp.name as pickup_location_name, lp.address as pickup_location_address,
             lr.name as return_location_name, lr.address as return_location_address,
             e.first_name as employee_first_name, e.last_name as employee_last_name
             FROM contracts c
             INNER JOIN users u ON c.client_id = u.user_id
             INNER JOIN cars car ON c.car_id = car.car_id
             INNER JOIN car_models cm ON car.model_id = cm.model_id
             INNER JOIN car_brands cb ON cm.brand_id = cb.brand_id
             INNER JOIN locations lp ON c.pickup_location_id = lp.location_id
             INNER JOIN locations lr ON c.return_location_id = lr.location_id
             LEFT JOIN users e ON c.employee_id = e.user_id
             WHERE c.contract_id = ?",
            [$contractId]
        );
    }
    
    /**
     * Get insurance details text
     */
    private static function getInsuranceDetails($type) {
        $details = [
            'basic' => 'Basic liability coverage up to $50,000',
            'premium' => 'Premium coverage up to $100,000 with collision protection',
            'full_coverage' => 'Full coverage up to $250,000 with comprehensive protection'
        ];
        return $details[$type] ?? $details['basic'];
    }
}

