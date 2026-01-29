<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "data_chemistry";

$connection = new mysqli($servername, $username, $password, $database);

if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

$error_msg = "";
$success_msg = "";

// --- LOGIC PARA SA ADD, UPDATE, AT DELETE ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. ADD ITEM
    if (isset($_POST['add_item_action'])) {
        $item = $connection->real_escape_string($_POST['item']);
        $quantity = $connection->real_escape_string($_POST['quantity']);
        $condition = $connection->real_escape_string($_POST['condition']);
        // Force uppercase sa PHP level para sigurado
        $status = strtoupper($connection->real_escape_string($_POST['status']));

        if (!empty($item)) {
            $sql = "INSERT INTO items (item, quantity, `condition`, status) VALUES ('$item', '$quantity', '$condition', '$status')";
            if ($connection->query($sql)) {
                header("Location: " . $_SERVER['PHP_SELF'] . "?msg=added");
                exit;
            }
        }
    }

    // 2. UPDATE ITEM
    if (isset($_POST['update_id'])) {
        $update_id = $_POST['update_id'];
        $item = $connection->real_escape_string($_POST['item']);
        $quantity = $connection->real_escape_string($_POST['quantity']);
        $condition = $connection->real_escape_string($_POST['condition']);
        // Force uppercase sa PHP level
        $status = strtoupper($connection->real_escape_string($_POST['status']));

        $sql = "UPDATE items SET item = '$item', quantity = '$quantity', `condition` = '$condition', status = '$status' WHERE id = '$update_id'";
        if ($connection->query($sql)) {
            header("Location: " . $_SERVER['PHP_SELF'] . "?msg=updated");
            exit;
        }
    }
}

// 3. DELETE ITEM
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $sql = "DELETE FROM items WHERE id = '$delete_id'";
    if ($connection->query($sql)) {
        header("Location: " . $_SERVER['PHP_SELF'] . "?msg=deleted");
        exit;
    }
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'added') $success_msg = "Item added successfully.";
    if ($_GET['msg'] == 'updated') $success_msg = "Item updated successfully.";
    if ($_GET['msg'] == 'deleted') $success_msg = "Item deleted successfully.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Equipments - StoChem Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        :root { --stochem-navy: #001d3d; --stochem-blue: #003566; --stochem-accent: #0077b6; }
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .bg-stochem-dark { background-color: var(--stochem-navy) !important; }
        .sb-sidenav-dark { background: linear-gradient(180deg, var(--stochem-navy) 0%, #000814 100%); }
        .custom-glass-card { background: #ffffff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; border: none; }
        .stochem-header { background-color: var(--stochem-blue); color: white; padding: 1.2rem; }
        .status-pill { padding: 5px 12px; border-radius: 10px; font-size: 0.75rem; font-weight: 700; }
        
        /* Dynamic Badge Colors */
        .bg-excellent { background-color: #e0f7fa; color: #00838f; }
        .bg-poor { background-color: #fff3e0; color: #ef6c00; } 
        .bg-normal { background-color: #f0f2f5; color: #6c757d; }

        /* Status Badge Colors */
        .badge-available { background-color: #198754; color: white; } 
        .badge-unavailable { background-color: #dc3545; color: white; }

        /* CSS para maging uppercase ang tina-type */
        .uppercase-input { text-transform: uppercase; }

        .btn-edit-custom { background-color: #ffc107; color: #000; border: none; font-weight: bold; border-radius: 8px; padding: 6px 15px; transition: 0.3s; }
        .btn-delete-custom { background-color: #dc3545; color: #fff; border: none; font-weight: bold; border-radius: 8px; padding: 6px 15px; transition: 0.3s; }
        .modal-content { border-radius: 20px; border: none; }
    </style>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-stochem-dark shadow">
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <a class="navbar-brand ps-3 d-flex align-items-center fw-bold fs-4" href="Dashboard.php">
    <img src="assets\img\stochem logo.png" alt="Logo" width="30" height="30" class="d-inline-block align-top me-2">
    <span>StoChem <span class="text-info">System</span></span>
    
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading text-white-50">Core</div>
                        <a class="nav-link" href="Account(admin).php"><div class="sb-nav-link-icon"><i class="fas fa-users-cog text-info"></i></div>ACCOUNTS</a>
                        <a class="nav-link active text-white" href="Equipment(admin).php"><div class="sb-nav-link-icon"><i class="fas fa-vials text-info"></i></div>EQUIPMENTS</a>
                        <a class="nav-link" href="Borrowers(admin).php"><div class="sb-nav-link-icon"><i class="fas fa-user-tag text-info"></i></div>BORROWERS</a>
                        <a class="nav-link" href="charts(Admin).php"><div class="sb-nav-link-icon"><i class="fas fa-file-alt text-info"></i></div>REPORTS</a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <span class="text-info fw-bold"><?php echo isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Admin'; ?></span>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="mt-4 fw-bold text-navy">Equipment Inventory (Admin)</h1>
                        <button class="btn btn-success shadow-sm rounded-pill px-4 mt-4" data-bs-toggle="modal" data-bs-target="#addItemModal">
                            <i class="fas fa-plus me-2"></i>Add New Item
                        </button>
                    </div>
                    <hr class="mb-4">

                    <?php if(!empty($success_msg)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> <?php echo $success_msg; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="card custom-glass-card mb-4">
                        <div class="stochem-header">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-clipboard-list me-2 text-info"></i>Available Items List</h5>
                        </div>
                        <div class="card-body p-4">
                            <table id="datatablesSimple" class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Item Name</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Condition</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT * FROM items";
                                    $result = $connection->query($sql);
                                    while($row = $result->fetch_assoc()){
                                        // Condition Colors
                                        $c = strtolower($row['condition']);
                                        $condClass = "bg-normal";
                                        if(strpos($c,'exce')!==false || strpos($c,'good')!==false || strpos($c,'new')!==false) $condClass = "bg-excellent";
                                        if(strpos($c,'poor')!==false || strpos($c,'broken')!==false || strpos($c,'damage')!==false) $condClass = "bg-poor";

                                        // Status Colors
                                        $s = strtoupper($row['status']);
                                        $statClass = "badge-available";
                                        if($s == 'UNAVAILABLE' || strpos($s,'OUT')!==false) $statClass = "badge-unavailable";

                                        $js = "editItem('".$row['ID']."','".addslashes($row['item'])."','".$row['quantity']."','".addslashes($row['condition'])."','".addslashes($row['status'])."')";
                                        echo "<tr>
                                            <td class='fw-bold'>".$row['ID']."</td>
                                            <td>".$row['item']."</td>
                                            <td class='text-center'>".$row['quantity']."</td>
                                            <td class='text-center'><span class='status-pill $condClass'>".$row['condition']."</span></td>
                                            <td class='text-center'><span class='badge $statClass'>".$s."</span></td>
                                            <td class='text-center'>
                                                <div class='d-flex justify-content-center gap-2'>
                                                    <button class='btn-edit-custom' data-bs-toggle='modal' data-bs-target='#editItemModal' onclick=\"$js\"><i class='fas fa-edit'></i> Edit</button>
                                                    <a href='?delete_id=".$row['ID']."' class='btn-delete-custom' onclick=\"return confirm('Delete item?')\"><i class='fas fa-trash'></i> Delete</a>
                                                </div>
                                            </td>
                                        </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold">Add New Equipment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="post">
                    <input type="hidden" name="add_item_action" value="1">
                    <div class="modal-body p-4">
                        <div class="mb-3"><label class="form-label fw-bold small">Item Name</label><input type="text" class="form-control" name="item" required></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label fw-bold small">Quantity</label><input type="number" class="form-control" name="quantity" required></div>
                            <div class="col-6 mb-3"><label class="form-label fw-bold small">Condition</label><input type="text" class="form-control" name="condition" required></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Status</label>
                            <input type="text" class="form-control uppercase-input" name="status" oninput="this.value = this.value.toUpperCase()" required>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-success rounded-pill px-4">Save Item</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">Edit Equipment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body p-4">
                        <input type="hidden" id="update_id" name="update_id">
                        <div class="mb-3"><label class="form-label fw-bold small">Item Name</label><input type="text" class="form-control" id="edit_item" name="item" required></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label fw-bold small">Quantity</label><input type="number" class="form-control" id="edit_quantity" name="quantity" required></div>
                            <div class="col-6 mb-3"><label class="form-label fw-bold small">Condition</label><input type="text" class="form-control" id="edit_condition" name="condition" required></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Status</label>
                            <input type="text" class="form-control uppercase-input" id="edit_status" name="status" oninput="this.value = this.value.toUpperCase()" required>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary rounded-pill px-4">Update Changes</button></div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script>
        function editItem(id, item, quantity, condition, status) {
            document.getElementById('update_id').value = id;
            document.getElementById('edit_item').value = item;
            document.getElementById('edit_quantity').value = quantity;
            document.getElementById('edit_condition').value = condition;
            // Siguraduhing uppercase ang ilalagay sa modal field
            document.getElementById('edit_status').value = status.toUpperCase();
        }
        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.getElementById('datatablesSimple');
            if (datatablesSimple) new simpleDatatables.DataTable(datatablesSimple);
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                });
            }
        });
    </script>
</body>
</html>