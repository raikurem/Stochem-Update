<?php
// 1. DATABASE CONNECTION
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "data_chemistry";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. ADD RECORD LOGIC
if (isset($_POST['add_borrower'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lname = mysqli_real_escape_string($conn, $_POST['last_name']);
    $age = $_POST['age'];
    $date = $_POST['date_borrowed'];
    $item = mysqli_real_escape_string($conn, $_POST['item_borrowed']);

    // Dinagdagan ng 'id' handler sa database side via AUTO_INCREMENT
    $sql = "INSERT INTO clients (First_Name, Last_Name, Age, Item_Borrowed, Date) 
            VALUES ('$fname', '$lname', '$age', '$item', '$date')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: Borrowers(admin).php?msg=added");
        exit();
    }
}

// 3. DELETE RECORD LOGIC
if (isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    // Dito gagamitin ang 'id' na in-add natin sa database
    $sql = "DELETE FROM clients WHERE id = '$id'"; 
    if (mysqli_query($conn, $sql)) {
        header("Location: Borrowers(admin).php?msg=deleted");
        exit();
    }
}

// 2. ADD RECORD LOGIC (Updated para mabawasan ang inventory)
if (isset($_POST['add_borrower'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lname = mysqli_real_escape_string($conn, $_POST['last_name']);
    $age = $_POST['age'];
    $date = $_POST['date_borrowed'];
    $item = mysqli_real_escape_string($conn, $_POST['item_borrowed']);

    mysqli_begin_transaction($conn);
    try {
        // A. Insert sa clients table
        $sql = "INSERT INTO clients (First_Name, Last_Name, Age, Item_Borrowed, Date) 
                VALUES ('$fname', '$lname', '$age', '$item', '$date')";
        mysqli_query($conn, $sql);

        // B. Bawasan ang inventory ng 1
        $update_inv = "UPDATE items SET quantity = quantity - 1 WHERE item_name = '$item'";
        mysqli_query($conn, $update_inv);

        mysqli_commit($conn);
        header("Location: Borrowers(admin).php?msg=added");
        exit();
    } catch (Exception $e) {
        mysqli_rollback($conn);
        echo "Error: " . $e->getMessage();
    }
}

// 5. RETURN ITEM LOGIC (Updated to sync with Available_items inventory)
if (isset($_GET['return_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['return_id']);
    
    // Simulan ang Transaction
    mysqli_begin_transaction($conn);

    try {
        // A. Kunin muna ang detalye ng hinaram (Item name at Quantity)
        $info_query = "SELECT Item_Borrowed, quantity_borrowed FROM clients WHERE id = '$id' LIMIT 1";
        $info_result = mysqli_query($conn, $info_query);
        $borrow_data = mysqli_fetch_assoc($info_result);

        if ($borrow_data) {
            $item_name = $borrow_data['Item_Borrowed'];
            $qty_to_return = $borrow_data['quantity_borrowed'];

            // B. Ibalik ang quantity sa 'items' table (Available_items inventory)
            // Tandaan: 'item' ang column name mo sa items table base sa Available_items.php
            $sql_update_stock = "UPDATE items SET quantity = quantity + $qty_to_return WHERE item = '$item_name'";
            mysqli_query($conn, $sql_update_stock);

            // C. Burahin ang record sa clients table
            $sql_delete_client = "DELETE FROM clients WHERE id = '$id'";
            mysqli_query($conn, $sql_delete_client);

            mysqli_commit($conn);
            header("Location: Borrowers(admin).php?msg=returned");
            exit();
        } else {
            throw new Exception("Record not found.");
        }
    } catch (Exception $e) {
        mysqli_rollback($conn);
        header("Location: Borrowers(admin).php?msg=error");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Borrowers - StoChem Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    
    <style>
        :root {
            --stochem-navy: #001d3d;
            --stochem-blue: #003566;
            --stochem-accent: #0077b6;
        }
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .bg-stochem-dark { background-color: var(--stochem-navy) !important; }
        .sb-sidenav-dark { background: linear-gradient(180deg, var(--stochem-navy) 0%, #000814 100%); }
        .custom-glass-card { background: #ffffff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: none; }
        .stochem-header { background-color: var(--stochem-blue); color: white; padding: 1.2rem; border-radius: 20px 20px 0 0; }
        .btn-action { padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; transition: 0.2s; text-decoration: none; }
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
                        <a class="nav-link" href="Equipment(admin).php"><div class="sb-nav-link-icon"><i class="fas fa-vials text-info"></i></div>EQUIPMENTS</a>
                        <a class="nav-link  active text-white" href="Borrowers(admin).php"><div class="sb-nav-link-icon"><i class="fas fa-user-tag text-info"></i></div>BORROWERS</a>
                        <a class="nav-link" href="charts(Admin).php"><div class="sb-nav-link-icon"><i class="fas fa-file-alt text-info"></i></div>REPORTS</a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    <span class="text-info fw-bold"><?php session_start(); echo isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'User'; ?></span>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h1 class="mt-4 fw-bold" style="color: var(--stochem-navy);">Borrower Management</h1>
                        <div class="mt-4 d-flex gap-2">
                            <button class="btn btn-outline-primary shadow-sm rounded-pill px-4" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Print List
                            </button>
                            <button class="btn btn-success shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addBorrowerModal">
                                <i class="fas fa-plus me-2"></i>Add Borrower
                            </button>
                        </div>
                    </div>
                    <hr class="mb-4">

                    <div class="card custom-glass-card mb-4">
                        <div class="stochem-header">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i>Master Records</h5>
                        </div>
                        <div class="card-body p-4">
                            <table id="datatablesSimple" class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Item Borrowed</th>
                                        <th class="text-center">Date Borrowed</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Inayos ang query: SELECT lahat pero siguraduhin na ang table ay may 'Date' column
                                    $query = "SELECT * FROM clients ORDER BY Date DESC";
                                    $result = mysqli_query($conn, $query);
                                    if($result) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <tr>
                                        <td class="fw-bold" style="color: var(--stochem-blue);"><?php echo $row['First_Name']; ?></td>
                                        <td class="fw-bold" style="color: var(--stochem-blue);"><?php echo $row['Last_Name']; ?></td>
                                        <td><span class="badge bg-info text-dark"><?php echo $row['Item_Borrowed']; ?></span></td>
                                        <td class="text-center"><?php echo $row['Date']; ?></td>
                                        <td class="text-center">
  <a href="Borrowers(admin).php?return_id=<?php echo $row['id']; ?>" 
   class="btn btn-info btn-sm btn-action me-1 text-white" 
   onclick="return confirm('Confirm return? This will add <?php echo $row['quantity_borrowed']; ?> units back to inventory.');">
    <i class="fas fa-undo"></i> Return
</a>

    <button class="btn btn-warning btn-sm btn-action me-1" 
            data-bs-toggle="modal" data-bs-target="#editBorrowerModal"
            onclick='populateEditModal(<?php echo json_encode($row); ?>)'>
        <i class="fas fa-edit"></i> Edit
    </button>
    
    <a href="Borrowers(admin).php?delete_id=<?php echo $row['id']; ?>" 
       class="btn btn-danger btn-sm btn-action" 
       onclick="return confirm('Warning: Deleting this will NOT restock the item. Continue?');">
        <i class="fas fa-trash"></i> Delete
    </a>
</td>
                                    </tr>
                                    <?php 
                                        }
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

    <div class="modal fade" id="addBorrowerModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="stochem-header bg-success">
                    <h5 class="modal-title fw-bold text-white"><i class="fas fa-user-plus me-2"></i>New Borrower Record</h5>
                </div>
                <form method="POST">
                    <div class="modal-body p-4 row g-3">
                        <div class="col-md-6"><label class="small fw-bold">First Name</label><input type="text" name="first_name" class="form-control" required></div>
                        <div class="col-md-6"><label class="small fw-bold">Last Name</label><input type="text" name="last_name" class="form-control" required></div>
                        <div class="col-12"><label class="small fw-bold">Age</label><input type="number" name="age" class="form-control" required></div>
                        <div class="col-12"><label class="small fw-bold">Date Borrowed</label><input type="date" name="date_borrowed" class="form-control" required></div>
                        <div class="col-12"><label class="small fw-bold">Item Borrowed</label><input type="text" name="item_borrowed" class="form-control" required></div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_borrower" class="btn btn-success rounded-pill px-4">Save Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editBorrowerModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="stochem-header">
                    <h5 class="modal-title fw-bold text-white"><i class="fas fa-user-edit me-2"></i>Edit Record</h5>
                </div>
                <form method="POST">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body p-4 row g-3">
                        <div class="col-md-6"><label class="small fw-bold">First Name</label><input type="text" name="first_name" id="edit_fname" class="form-control" required></div>
                        <div class="col-md-6"><label class="small fw-bold">Last Name</label><input type="text" name="last_name" id="edit_lname" class="form-control" required></div>
                        <div class="col-12"><label class="small fw-bold">Age</label><input type="number" name="age" id="edit_age" class="form-control" required></div>
                        <div class="col-12"><label class="small fw-bold">Date Borrowed</label><input type="date" name="date_borrowed" id="edit_date" class="form-control" required></div>
                        <div class="col-12"><label class="small fw-bold">Item Borrowed</label><input type="text" name="item_borrowed" id="edit_item" class="form-control" required></div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_borrower" class="btn btn-primary rounded-pill px-4">Update Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.getElementById('datatablesSimple');
            if (datatablesSimple) { new simpleDatatables.DataTable(datatablesSimple); }
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                });
            }
        });

        function populateEditModal(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_fname').value = data.First_Name;
            document.getElementById('edit_lname').value = data.Last_Name;
            document.getElementById('edit_age').value = data.Age;
            document.getElementById('edit_date').value = data.Date;
            document.getElementById('edit_item').value = data.Item_Borrowed;
        }
    </script>
</body>
</html>