<?php
// Include configuration file
require_once 'config1.php';

// Function to create a database connection
function create_mysql_connection($host, $user, $password, $database) {
    try {
        $connection = new mysqli($host, $user, $password, $database);
        if ($connection->connect_error) {
            throw new Exception("Connection failed: " . $connection->connect_error);
        }
        return $connection;
    } catch (Exception $e) {
        return false;
    }
}

// Function to send Telegram message
// function send_telegram_message($message, $bot_token, $chat_id) {
//     $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";
//     $data = [
//         'chat_id' => $chat_id,
//         'text' => $message,
//         'parse_mode' => 'HTML'
//     ];
    
//     $options = [
//         'http' => [
//             'method' => 'POST',
//             'header' => 'Content-Type: application/x-www-form-urlencoded',
//             'content' => http_build_query($data)
//         ]
//     ];
    
//     $context = stream_context_create($options);
//     $result = file_get_contents($url, false, $context);
    
//     return $result;
// }

// Process form submission
$message = '';
$status = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $c_name = trim($_POST['c_name']);
    $c_name_caps = strtoupper($c_name);
    $d_name = isset($_POST['d_name']) ? trim($_POST['d_name']) : '';
    $lot_size = isset($_POST['lot_size']) ? trim($_POST['lot_size']) : '';
    $sector = isset($_POST['sector']) ? trim($_POST['sector']) : '';
    $market_cap = isset($_POST['market_cap']) ? trim($_POST['market_cap']) : '';
    $nifty50 = isset($_POST['nifty50']) ? trim($_POST['nifty50']) : '';
    $action = isset($_POST['action']) ? trim($_POST['action']) : '';
    
    // Validate input for new company
    $validation_errors = [];
    if ($action === 'add') {
        if (empty($c_name)) $validation_errors[] = "Company Name is required.";
        if (empty($d_name)) $validation_errors[] = "Display Name is required.";
        if (empty($lot_size)) $validation_errors[] = "Lot Size is required.";
        if (empty($sector)) $validation_errors[] = "Sector is required.";
        if (empty($market_cap)) $validation_errors[] = "Market Cap is required.";
        if ($nifty50 === '') $validation_errors[] = "Nifty50 status is required.";
        
        // Validate lot size is numeric
        if (!empty($lot_size) && !is_numeric($lot_size)) {
            $validation_errors[] = "Lot Size must be a number.";
        }
        
        // Validate market cap is one of the allowed values
        if (!empty($market_cap) && !in_array($market_cap, ['Small Cap', 'Mid Cap', 'Large Cap'])) {
            $validation_errors[] = "Invalid Market Cap value selected.";
        }
        
        // Validate Nifty50 is either "Yes" or "No"
        if (!empty($nifty50) && !in_array($nifty50, ['0', '1'])) {
            $validation_errors[] = "Invalid Nifty50 value selected.";
        }
    }
    
    if (!empty($validation_errors)) {
        $message = "Please correct the following errors:<br>" . implode("<br>", $validation_errors);
        $status = "danger";
    } else {
        // Process for both databases
        $databases = [
            ['host' => $DB_HOST_1, 'user' => $DB_USER_1, 'password' => $DB_PASSWORD_1, 'name' => $DB_NAME_1],
            ['host' => $DB_HOST_2, 'user' => $DB_USER_2, 'password' => $DB_PASSWORD_2, 'name' => $DB_NAME_2]
        ];
        
        $success = false;
        $partial_success = false;
        $action_message = "";
        $connected_dbs = 0;
        $successful_dbs = 0;
        
        foreach ($databases as $db) {
            $connection = create_mysql_connection($db['host'], $db['user'], $db['password'], $db['name']);
            
            if ($connection) {
                $connected_dbs++;
                $current_db_success = true;
                
                // Check if company exists
                $check_query = "SELECT * FROM companies WHERE c_name = ?";
                $stmt = $connection->prepare($check_query);
                $stmt->bind_param("s", $c_name);
                $stmt->execute();
                $result = $stmt->get_result();
                $existing_entry = $result->fetch_assoc();
                
                if ($action === 'update') {
                    if ($existing_entry) {
                        // If fields are empty in the form, keep existing values
                        $update_d_name = !empty($d_name) ? $d_name : $existing_entry['d_name'];
                        $update_lot_size = !empty($lot_size) ? $lot_size : $existing_entry['lot_size'];
                        $update_sector = !empty($sector) ? $sector : $existing_entry['Sector'];
                        $update_market_cap = !empty($market_cap) ? $market_cap : $existing_entry['Market_Cap'];
                        $update_nifty50 = $nifty50 !== '' ? $nifty50 : $existing_entry['Nifty50'];
                        
                        // Update existing company
                        $update_query = "UPDATE companies SET d_name = ?, lot_size = ?, Sector = ?, Market_Cap = ?, Nifty50 = ? WHERE c_name = ?";
                        $stmt = $connection->prepare($update_query);
                        $stmt->bind_param("ssssss", $update_d_name, $update_lot_size, $update_sector, $update_market_cap, $update_nifty50, $c_name);
                        
                        if ($stmt->execute()) {
                            $action_message .= "✓ Details updated for {$c_name} in database {$db['name']}.<br>";
                        } else {
                            $current_db_success = false;
                            $action_message .= "✗ Failed to update {$c_name} in database {$db['name']}.<br>";
                        }
                    } else {
                        $current_db_success = false;
                        $action_message .= "✗ Company {$c_name} not found in database {$db['name']}. Cannot update.<br>";
                    }
                } else { // action is add
                    if ($existing_entry) {
                        $current_db_success = false;
                        $action_message .= "✗ Company {$c_name} already exists in database {$db['name']}.<br>";
                    } else {
                        // Insert new company
                        $insert_query = "INSERT INTO companies (c_name, d_name, lot_size, Sector, Market_Cap, Nifty50) VALUES (?, ?, ?, ?, ?, ?)";
                        $stmt = $connection->prepare($insert_query);
                        $stmt->bind_param("ssssss", $c_name_caps, $d_name, $lot_size, $sector, $market_cap, $nifty50);
                        
                        if ($stmt->execute()) {
                            $action_message .= "✓ Data for {$c_name} added to companies table in database {$db['name']}.<br>";
                            
                            // Create related tables with lowercase company symbol
                            $lower_c_name = strtolower($c_name);
                            $table_names = ["fut_{$lower_c_name}", "nse_vol_{$lower_c_name}", "op_{$lower_c_name}", "vol_{$lower_c_name}"];
                            foreach ($table_names as $table_name) {
                                $sbin_table_name = str_replace("_{$lower_c_name}", "_sbin", $table_name);
                                
                                // Get schema from sbin table
                                $schema_query = "SHOW CREATE TABLE {$sbin_table_name}";
                                $schema_result = $connection->query($schema_query);
                                
                                if ($schema_result && $schema_row = $schema_result->fetch_assoc()) {
                                    $schema = $schema_row['Create Table'];
                                    $schema = str_replace($sbin_table_name, $table_name, $schema);
                                    
                                    if ($connection->query($schema)) {
                                        $action_message .= "✓ Table '{$table_name}' created in database {$db['name']}.<br>";
                                    } else {
                                        $current_db_success = false;
                                        $action_message .= "✗ Failed to create table '{$table_name}' in database {$db['name']}.<br>";
                                    }
                                } else {
                                    $current_db_success = false;
                                    $action_message .= "✗ Failed to get schema for table '{$sbin_table_name}' in database {$db['name']}.<br>";
                                }
                            }
                        } else {
                            $current_db_success = false;
                            $action_message .= "✗ Failed to add {$c_name} to companies table in database {$db['name']}.<br>";
                        }
                    }
                }
                
                if ($current_db_success) {
                    $successful_dbs++;
                }
                
                $connection->close();
            } else {
                $action_message .= "✗ Could not connect to database {$db['name']}.<br>";
            }
        }
        
        // Determine overall status
        if ($connected_dbs === 0) {
            $message = "Operation failed. Could not connect to any database.<br>" . $action_message;
            $status = "danger";
        } else if ($connected_dbs < count($databases)) {
            if ($successful_dbs > 0) {
                $message = "Operation partially completed. Some databases were not accessible.<br>" . $action_message;
                $status = "warning";
            } else {
                $message = "Operation failed. Connected to some databases but encountered errors.<br>" . $action_message;
                $status = "danger";
            }
        } else {
            if ($successful_dbs === count($databases)) {
                $message = "Operation completed successfully.<br>" . $action_message;
                $status = "success";
            } else if ($successful_dbs > 0) {
                $message = "Operation partially completed. Some operations failed.<br>" . $action_message;
                $status = "warning";
            } else {
                $message = "Operation failed. Connected to databases but all operations failed.<br>" . $action_message;
                $status = "danger";
            }
        }
        
        // Send Telegram notification
        // // if (!empty($TELEGRAM_BOT_TOKEN) && !empty($TELEGRAM_CHAT_ID)) {
        //     send_telegram_message($message, $TELEGRAM_BOT_TOKEN, $TELEGRAM_CHAT_ID);
        // }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add/Remove Company from FO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/company-management.css">
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-chart-line me-2"></i>F&O Company Management
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-building"></i>
                Add/Remove Company from F&O
            </h1>
        </div>
        
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $status == 'success' ? 'success' : ($status == 'warning' ? 'warning' : 'danger'); ?>">
                <i class="fas <?php echo $status == 'success' ? 'fa-check-circle' : ($status == 'warning' ? 'fa-exclamation-triangle' : 'fa-times-circle'); ?>"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="action-selector">
            <button class="btn btn-primary" onclick="showForm('add')">
                <i class="fas fa-plus-circle me-2"></i>Add New Company
            </button>
            <button class="btn btn-primary" onclick="showForm('update')">
                <i class="fas fa-edit me-2"></i>Update Existing Company
            </button>
        </div>
        
        <div class="card" id="addCompanyForm" style="display: none;">
            <div class="card-header">
                <i class="fas fa-plus-circle"></i>Add New Company
            </div>
            <div class="card-body">
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . '?action=add'); ?>" id="newCompanyForm" novalidate>
                    <input type="hidden" name="action" value="add">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="c_name" class="form-label">Company Name (Symbol)<span class="required-field">*</span></label>
                                <input type="text" class="form-control" id="c_name" name="c_name" required placeholder="Enter company symbol">
                                <i class="fas fa-building form-icon"></i>
                                <div class="invalid-feedback">Please enter company symbol.</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="d_name" class="form-label">Display Name<span class="required-field">*</span></label>
                                <input type="text" class="form-control" id="d_name" name="d_name" required placeholder="Enter display name">
                                <i class="fas fa-font form-icon"></i>
                                <div class="invalid-feedback">Please enter display name.</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="lot_size" class="form-label">Lot Size<span class="required-field">*</span></label>
                                <input type="number" class="form-control" id="lot_size" name="lot_size" required placeholder="Enter lot size">
                                <i class="fas fa-layer-group form-icon"></i>
                                <div class="invalid-feedback">Please enter a valid lot size (number only).</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sector" class="form-label">Sector<span class="required-field">*</span></label>
                                <input type="text" class="form-control" id="sector" name="sector" required placeholder="Enter sector">
                                <i class="fas fa-industry form-icon"></i>
                                <div class="invalid-feedback">Please enter sector.</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="market_cap" class="form-label">Market Cap<span class="required-field">*</span></label>
                                <select class="form-control" id="market_cap" name="market_cap" required>
                                    <option value="">Select Market Cap</option>
                                    <option value="Small Cap">Small Cap</option>
                                    <option value="Mid Cap">Mid Cap</option>
                                    <option value="Large Cap">Large Cap</option>
                                </select>
                                <i class="fas fa-chart-line form-icon"></i>
                                <div class="invalid-feedback">Please select market cap type.</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nifty50" class="form-label">Nifty50<span class="required-field">*</span></label>
                                <select class="form-control" id="nifty50" name="nifty50" required>
                                    <option value="">Select Nifty50 status</option>
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                </select>
                                <i class="fas fa-chart-bar form-icon"></i>
                                <div class="invalid-feedback">Please select Nifty50 status.</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save me-2"></i>Add Company
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card" id="updateCompanyForm" style="display: none;">
            <div class="card-header">
                <i class="fas fa-edit"></i>Update Existing Company
            </div>
            <div class="card-body">
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"] . '?action=update'); ?>" id="updateCompanyFormElement">
                    <input type="hidden" name="action" value="update">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="update_c_name" class="form-label">Company Name (Symbol)<span class="required-field">*</span></label>
                                <input type="text" class="form-control" id="update_c_name" name="c_name" required placeholder="Enter company symbol">
                                <i class="fas fa-building form-icon"></i>
                                <div class="invalid-feedback">Please enter company symbol.</div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="update_d_name" class="form-label">Display Name</label>
                                <input type="text" class="form-control" id="update_d_name" name="d_name" placeholder="Enter display name">
                                <i class="fas fa-font form-icon"></i>
                                <small class="form-text text-muted">Leave empty to keep existing value</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="update_lot_size" class="form-label">Lot Size</label>
                                <input type="number" class="form-control" id="update_lot_size" name="lot_size" placeholder="Enter lot size">
                                <i class="fas fa-layer-group form-icon"></i>
                                <small class="form-text text-muted">Leave empty to keep existing value</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="update_sector" class="form-label">Sector</label>
                                <input type="text" class="form-control" id="update_sector" name="sector" placeholder="Enter sector">
                                <i class="fas fa-industry form-icon"></i>
                                <small class="form-text text-muted">Leave empty to keep existing value</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="update_market_cap" class="form-label">Market Cap</label>
                                <!-- <select class="form-control" id="update_market_cap" name="market_cap">
                                    <option value="">Keep existing value</option>
                                    <option value="Small Cap">Small Cap</option>
                                    <option value="Mid Cap">Mid Cap</option>
                                    <option value="Large Cap">Large Cap</option>
                                </select> -->
                                <select class="form-control" id="update_nifty50" name="nifty50">
                                    <option value="">Keep existing value</option>
                                    <option value="0">No (0)</option>
                                    <option value="1">Yes (1)</option>
                                </select>
                                <i class="fas fa-chart-line form-icon"></i>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="update_nifty50" class="form-label">Nifty50</label>
                                <select class="form-control" id="update_nifty50" name="nifty50">
                                    <option value="">Keep existing value</option>
                                    <option value=0>0</option>
                                    <option value=1>1</option>
                                </select>
                                <i class="fas fa-chart-bar form-icon"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <button type="submit" class="btn btn-submit">
                            <i class="fas fa-save me-2"></i>Update Company
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        // Form validation for add form only
        document.getElementById('newCompanyForm').addEventListener('submit', function(event) {
            if (!this.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            this.classList.add('was-validated');
        });

        // Function to show/hide forms
        function showForm(type) {
            if (type === 'add') {
                document.getElementById('addCompanyForm').style.display = 'block';
                document.getElementById('updateCompanyForm').style.display = 'none';
                // Reset validation state when switching forms
                document.getElementById('newCompanyForm').classList.remove('was-validated');
            } else {
                document.getElementById('addCompanyForm').style.display = 'none';
                document.getElementById('updateCompanyForm').style.display = 'block';
            }
        }

        // Additional validation for lot size (add form only)
        document.getElementById('lot_size').addEventListener('input', function(e) {
            if (this.value && !this.value.match(/^\d+$/)) {
                this.setCustomValidity('Please enter a valid number');
            } else {
                this.setCustomValidity('');
            }
        });

        // Check URL parameters to determine which form to show
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const action = urlParams.get('action');
            
            if (action === 'update') {
                showForm('update');
            } else {
                showForm('add');
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>