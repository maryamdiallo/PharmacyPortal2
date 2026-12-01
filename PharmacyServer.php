<?php
/**
 * CIS 344 - Pharmacy Portal 2.0
 * Controller and routing layer
 */

require_once __DIR__ . '/PharmacyDatabase.php';

class PharmacyPortal
{
    private PharmacyDatabase $db;

    public function __construct()
    {
        $this->db = new PharmacyDatabase();
    }

    public function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'home';

        try {
            switch ($action) {
                case 'addPrescription':
                    $this->addPrescription();
                    break;

                case 'viewPrescription':
                    $this->viewPrescriptions();
                    break;

                case 'viewInventory':
                    $this->viewInventory();
                    break;

                case 'addUser':
                    $this->addUser();
                    break;

                case 'patientHistory':
                    $this->patientHistory();
                    break;

                case 'lowStock':
                    $this->lowStock();
                    break;

                case 'processSale':
                    $this->processSale();
                    break;

                default:
                    $this->home();
            }
        } catch (Throwable $error) {
            http_response_code(500);
            error_log($error->getMessage());
            echo 'Unable to complete the request. Please try again.';
        }
    }

    // Display homepage
    private function home(): void
    {
        include __DIR__ . '/templates/home.php';
    }

    // Display all prescriptions
    private function viewPrescriptions(): void
    {
        $prescriptions = $this->db->getAllPrescriptions();

        include __DIR__ . '/templates/viewPrescription.php';
    }

    // Add a prescription
    private function addPrescription(): void
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $patientUserName = trim($_POST['patient_username'] ?? '');
            $medicationId = filter_var(
                $_POST['medication_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantity = filter_var(
                $_POST['quantity'] ?? null,
                FILTER_VALIDATE_INT
            );

            $instructions = trim($_POST['dosage_instructions'] ?? '');

            if (
                $patientUserName === '' ||
                $medicationId < 1 ||
                $quantity < 1 ||
                $instructions === ''
            ) {

                $error = 'Please complete all fields correctly.';

            } else {
                try {
                    $this->db->addPrescription(
                        $patientUserName,
                        $medicationId,
                        $instructions,
                        $quantity
                    );

                    header('Location: index.php?action=viewPrescription');
                    exit;

                } catch (mysqli_sql_exception $e) {
                    error_log($e->getMessage());
                    $error = 'Unable to save prescription.';
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        include __DIR__ . '/templates/addPrescription.php';
    }

    // Display medication inventory
    private function viewInventory(): void
    {
        $inventory = $this->db->medicationInventory();

        include __DIR__ . '/templates/viewInventory.php';
    }

    // Add a new user
    private function addUser(): void
    {
        $error = '';
        $success = isset($_GET['success'])
            ? 'User created successfully.' : '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userName = trim($_POST['user_name'] ?? '');
            $contactInfo = trim($_POST['contact_info'] ?? '');
            $userType = $_POST['user_type'] ?? '';

            if ($userName === '' || $contactInfo === '') {
                $error = 'Please complete all fields.';

            } elseif (!in_array($userType, ['patient', 'pharmacist'], true)) {
                $error = 'Invalid user type.';

            } else {
                try {
                    $this->db->addUser(
                        $userName,
                        $contactInfo,
                        $userType
                    );

                    header('Location: index.php?action=addUser&success=1');
                    exit;

                } catch (mysqli_sql_exception $e) {
                    error_log($e->getMessage());
                    $error = 'Unable to create user.';
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        include __DIR__ . '/templates/addUser.php';
    }

    // Display patient prescription history
    private function patientHistory(): void
    {
        $history = [];
        $error = '';
        $patientId = null;

        if (isset($_GET['patient_id'])) {
            $patientId = filter_var(
                $_GET['patient_id'],
                FILTER_VALIDATE_INT
            );

            if ($patientId === false || $patientId < 1) {
                $error = 'Please enter a valid patient ID.';

            } else {
                $history = $this->db
                    ->getPatientPrescriptionHistory($patientId);
            }
        }

        include __DIR__ . '/templates/patientHistory.php';
    }

    // Display low-stock medications
    private function lowStock(): void
    {
        $error = '';
        $lowStock = [];

        $threshold = filter_var(
            $_GET['threshold'] ?? 10,
            FILTER_VALIDATE_INT
        );

        if ($threshold === false || $threshold < 0) {
            $error = 'Please enter a valid threshold.';

        } else {
            $lowStock = $this->db
                ->getLowStockMedications($threshold);
        }

        include __DIR__ . '/templates/lowStock.php';
    }

    // Process a sale
    private function processSale(): void
    {
        $error = '';
        $success = isset($_GET['success'])
            ? 'Sale processed successfully. Inventory updated.' : '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $prescriptionId = filter_var(
                $_POST['prescription_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $quantitySold = filter_var(
                $_POST['quantity_sold'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $prescriptionId === false ||
                $prescriptionId < 1 ||
                $quantitySold === false ||
                $quantitySold < 1
            ) {

                $error = 'Enter a valid prescription ID and quantity.';

            } else {
                try {
                    $this->db->processSale(
                        $prescriptionId,
                        $quantitySold
                    );

                    header('Location: index.php?action=processSale&success=1');
                    exit;

                } catch (mysqli_sql_exception $e) {
                    error_log($e->getMessage());

                    if ($e->getCode() === 1644) {
                        $allowedMessages = [
                            'Insufficient inventory',
                            'Prescription not found',
                            'Quantity must be positive'
                        ];

                        $error = in_array(
                            $e->getMessage(),
                            $allowedMessages,
                            true
                        ) ? $e->getMessage() : 'Sale rejected.';
                    } else {
                        $error = 'Unable to process sale.';
                    }
                }
            }
        }

        include __DIR__ . '/templates/processSale.php';
    }
}

$portal = new PharmacyPortal();
$portal->handleRequest();
