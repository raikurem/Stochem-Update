<?php
session_start();
$display_user = isset($_SESSION['username']) ? $_SESSION['username'] : "User0128";

// ==========================================
// DATABASE CONNECTION
// ==========================================
$servername = "localhost";
$username = "root";
$password = "";
$database = "data_chemistry";

$connection = new mysqli($servername, $username, $password, $database);

// I-check kung may connection error
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// ==========================================
// FORM VARIABLES INITIALIZATION
// ==========================================
$fname = ""; $lname = ""; $age = ""; $date = ""; $item_name = "";
$error_msg = ""; $success_msg = "";

// ==========================================
// BORROW FORM SUBMISSION HANDLER
// ==========================================
// ==========================================
// BORROW FORM SUBMISSION HANDLER (Updated for Multiple Items)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['borrow_btn'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $age = $_POST['age'];
    $date = $_POST['date'];
    $returnDate = $_POST['returnDate']; // Bagong field
    
    // Kunin ang arrays mula sa form
    $items = $_POST['item_names']; // Array ng mga napiling items
    $quantities = $_POST['quantities']; // Array ng mga quantity bawat item

    if (empty($fname) || empty($items)) {
        $error_msg = "Please fill in all details and select at least one item.";
    } else {
        $has_error = false;
        
        // Simulan ang Loop para sa bawat item na hihiramin
        foreach ($items as $index => $item_name) {
            $qty_to_borrow = (int)$quantities[$index];

            // 1. I-check ang stock
            $checkStock = "SELECT quantity FROM items WHERE item = '$item_name' LIMIT 1";
            $stockResult = $connection->query($checkStock);
            $row = $stockResult->fetch_assoc();

            if ($row && $row['quantity'] >= $qty_to_borrow) {
                // 2. I-insert sa clients table
                $sqlInsert = "INSERT INTO clients (First_Name, Last_Name, Age, Item_Borrowed, quantity_borrowed, Date, returnDate) 
                              VALUES ('$fname', '$lname', '$age', '$item_name', '$qty_to_borrow', '$date', '$returnDate')";
                
                if ($connection->query($sqlInsert)) {
                    // 3. Bawasan ang stock
                    $sqlUpdate = "UPDATE items SET quantity = quantity - $qty_to_borrow WHERE item = '$item_name'";
                    $connection->query($sqlUpdate);
                }
            } else {
                $has_error = true;
                $error_msg .= " Not enough stock for: " . $item_name . ".";
            }
        }

        if (!$has_error) {
            $success_msg = "All items borrowed successfully!";
            // Reset fields
            $fname = $lname = $age = $date = "";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Equipments - StoChem</title>
    
    <!-- Bootstrap & External Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    
    <!-- Custom Styles -->
    <style>
        :root {
            --stochem-navy: #001d3d;
            --stochem-blue: #003566;
            --stochem-accent: #0077b6;
        }

        /* Datatable Selector Styling */
        .datatable-selector {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23003566' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.75rem center !important;
            background-size: 16px 12px !important;
            border-radius: 10px !important;
            padding: 5px 35px 5px 12px !important;
            border: 1px solid #003566 !important;
            color: #003566 !important;
            background-color: #ffffff !important;
            cursor: pointer;
            outline: none !important;
        }

        /* Body Styling */
        body {
            background-color: #f0f2f5;
            font-family: 'Inter', sans-serif;
        }

        /* Sidebar & Navbar Color */
        .bg-stochem-dark {
            background-color: var(--stochem-navy) !important;
        }

        .sb-sidenav-dark {
            background: linear-gradient(180deg, var(--stochem-navy) 0%, #000814 100%);
        }

        /* Card Styling */
        .custom-glass-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            border: none;
        }

        .stochem-header {
            background-color: var(--stochem-blue);
            color: white;
            padding: 1.2rem;
        }

        /* Table Styling */
        .table thead th {
            background-color: #f8f9fa;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
            font-weight: 700;
            color: #555;
            border-bottom: 2px solid #edf2f7;
        }

        /* Status Badges */
        .status-pill {
            padding: 5px 12px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .bg-excellent {
            background-color: #e0f7fa;
            color: #00838f;
        }

        .bg-good {
            background-color: #e3f2fd;
            color: #1565c0;
        }

        .bg-poor {
            background-color: #fff3e0;
            color: #ef6c00;
        }

        /* Modal Styling */
        .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }

        .modal-header {
            background-color: var(--stochem-blue);
            border: none;
        }

        .form-control {
            border-radius: 10px;
            padding: 10px;
            border: 1px solid #dee2e6;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 119, 182, 0.15);
            border-color: var(--stochem-accent);
        }
    </style>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-stochem-dark shadow">
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <a class="navbar-brand ps-3 d-flex align-items-center fw-bold fs-4" href="Dashboard.php">
    <img src="assets\img\stochem logo.png" alt="Logo" width="30" height="30" class="d-inline-block align-top me-2">
    <span>StoChem <span class="text-info">System</span></span>
    </a>
</nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Core</div>
                        <a class="nav-link" href="Dashboard.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-chart-line text-info"></i></div>DASHBOARD
                        </a>
                        <a class="nav-link active text-white" href="Available_items.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-vials text-info"></i></div>EQUIPMENTS
                        </a>
                         <a class="nav-link" href="Borrowers.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-tag text-info"></i></div>BORROWERS
                        </a>
                        <a class="nav-link" href="charts.php"><div class="sb-nav-link-icon"><i class="fas fa-file-alt text-info"></i></div>REPORTS</a>

                        <a class="nav-link" href="Aboutus.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-info-circle text-info"></i></div>ABOUT US
                        </a>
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
                        <h1 class="mt-4 fw-bold text-navy">Equipment Inventory</h1>
                        <div class="mt-4">
                            <?php if (!empty($success_msg)) { ?>
                                <div class='alert alert-success alert-dismissible fade show' role='alert'>
                                    <strong><?php echo $success_msg; ?></strong>
                                    <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <hr class="mb-4">

                    <div class="card custom-glass-card mb-4">
                        <div class="stochem-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold"><i class="fas fa-clipboard-list me-2 text-info"></i>Available Items List</h5>
                        </div>
                        <div class="card-body p-4">
                            <table id="datatablesSimple" class="table table-hover align-middle">
                                <thead>
                                    <tr>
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
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>
                                            <td>" . $row['item'] . "</td>
                                            <td class='text-center'>" . $row['quantity'] . "</td>
                                            <td class='text-center'>" . $row['condition'] . "</td>
                                            <td class='text-center'>" . $row['status'] . "</td>
                                            <td class='text-center'>
                                                <button class='btn btn-outline-primary btn-sm rounded-pill px-3' data-bs-toggle='modal' data-bs-target='#borrowModal' data-item='" . $row['item'] . "'>Borrow</button>
                                            </td>
                                        </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

    <div class="card custom-glass-card mb-4">
    <div class="stochem-header bg-primary text-white p-3">
        <h5 class="mb-0 fw-bold"><i class="fas fa-microscope me-2"></i>APPARATUS</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 180px;" class="ps-4">Picture</th>
                        <th style="width: 200px;">Item Name</th>
                        <th class="pe-4">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Electrolysis apparatus.jpg" alt="Electrolysis" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Electrolysis Apparatus</td>
                        <td class="text-muted small pe-4">A device designed to break down chemical compounds using direct electric current...</td>
                    </tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Hoffman Electrolysis Apparatus.jpg" alt="Hoffman" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Student Type Glass Part of Hoffman for Electrolysis Apparatus</td>
                        <td class="text-muted small pe-4">An "H"-shaped unit typically constructed from borosilicate glass for chemical resistance...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card custom-glass-card mb-4">
    <div class="stochem-header bg-info text-white p-3">
        <h5 class="mb-0 fw-bold"><i class="fas fa-tools me-2"></i>EQUIPMENTS</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 180px;" class="ps-4">Picture</th>
                        <th style="width: 200px;">Item Name</th>
                        <th class="pe-4">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Dual-Display-One-thousand-Electronic-Balance.jpg" alt="Electronic Balance" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Electronic Balance</td>
                        <td class="text-muted small pe-4">A high-precision lab instrument used to measure the mass of materials with high accuracy, typically utilizing a load cell with a strain gauge or electromagnetic force restoration.</td>
                    </tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Electronic pocket scale.jpg" alt="Pocket Scale" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Electronic Pocket Scale</td>
                        <td class="text-muted small pe-4">A compact, high-precision, battery-powered weighing device designed for portability and accuracy.</td>
                    </tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Stopwatch(Digitaal).jpg" alt="Stopwatch" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Stopwatch (Digital)</td>
                        <td class="text-muted small pe-4">A battery-powered electronic timing device that measures elapsed time with high precision, typically displaying results in numerical format on an LCD or LED screen.</td>
                    </tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Molecular Model set.webp" alt="Molecular Model" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Student Organic Chemistry Molecular Model Set</td>
                        <td class="text-muted small pe-4">A hands-on, physical tool comprising color-coded plastic atoms and connectors (bonds) used to construct 3D representations of molecules.</td>
                    </tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Orbital Atom model.jpg" alt="Atom Model" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Sublevels Orbital of the Atom Models Tools</td>
                        <td class="text-muted small pe-4"> A 3D educational tool designed for students to construct atomic structures, specifically focusing on (s) and (p) orbitals and their electron configurations. It uses color-coded components and 12, often reusable, models to help students visualize electron positions along \(x\), \(y\), and \(z\) axes.</td>
                    </tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Cork borer.jpg" alt="Cork" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Cork Borers</td>
                        <td class="text-muted small pe-4">A metal tool, typically made of brass or nickel-plated brass, used in laboratories to cut precise, cylindrical holes through cork or rubber stoppers. They are essential for inserting glass tubing, thermometers, or funnels into stoppers, often sold in nested sets of various diameters with a solid pin for removing the bored material. </td>
                    </tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets/img/mortar-and-pestle.jpg" alt="Mortar" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Mortar and Pestle</td>
                        <td class="text-muted small pe-4">Used for crushing and grinding ingredients into a fine powder or paste.</td>
                    </tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Test tubes Brush.jpg" alt="Tube Brush" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Test Tube Brush</td>
                        <td class="text-muted small pe-4">A specialized cleaning tool designed to scrub the interior of test tubes and narrow-mouthed laboratory glassware.</td>
                    </tr>
                    </tbody>
            </table>
        </div>
    </div>
</div>
<div class="card custom-glass-card mb-4">
    <div class="stochem-header bg-secondary text-white p-3">
        <h5 class="mb-0 fw-bold"><i class="fas fa-vial me-2"></i>GLASSWARE</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 180px;" class="ps-4">Picture</th>
                        <th style="width: 200px;">Item Name</th>
                        <th class="pe-4">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center py-3">
                             <img src="assets/img/1.jpg" alt="Beaker" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Beakers (25ml, 50ml, 100ml, 150ml)</td>
                        <td class="text-muted small pe-4">A cylindrical container used for mixing, stirring, and heating liquids in laboratories.</td>
                    </tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets/img/Erlenmeyer Flask.jpg" alt="Erlenmeyer Flask" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Erlenmeyer Flask 250mL</td>
                        <td class="text-muted small pe-4">A conical flasks with wide flat bottoms and tapered necks. The flasks are designed for a variety of laboratory liquid handling applications, including pouring, mixing, storage, and suspension cell culture.</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Volumetric Flask 250 mL.jpg" alt="Volumetric Flask" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Volumetric Flask 250ml </td>
                        <td class="text-muted small pe-4"> Also called graduated flasks or measuring flasks, are items of laboratory glassware or plasticware calibrated and labelled to contain a specified volume of reagents, solvents, or other liquids.</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Graduated-Cylinder.jpg" alt="Graduated Cylinder" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Graduated Cylinder (10mL, 100mL)</td>
                        <td class="text-muted small pe-4">Essential laboratory tools used for precise liquid volume measurements, featuring narrow, calibrated, and often spouted designs. 10 mL cylinders offer (0.1mL) graduations for high accuracy, while 100 mL versions use (1mL) graduations, typically made from borosilicate glass or polypropylene.</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets/img/2.webp" alt="Test Tube" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Test Tubes</td>
                        <td class="text-muted small pe-4">Slender containers used to hold small amounts of material for experiments or analysis.</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Watch Glass.jpg" alt="Watch Glass" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Watch Glass</td>
                        <td class="text-muted small pe-4">A shallow, circular, concave piece of glass (or plastic) used in laboratories to evaporate liquids, weigh solids, heat small substances, or cover beakers to prevent contamination while allowing gas exchange.</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Petri Dish.jpg" alt="Petri Dish" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Petri Dish</td>
                        <td class="text-muted small pe-4">A shallow, cylindrical, lidded container—typically 5–14 cm in diameter, made of clear glass or plastic—used by biologists to culture microorganisms and cells on nutrient-rich agar, as well as to observe growth, conduct experiments, or handle samples.</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Evaporating Dish 75 mL.jpg" alt="Evaporating Dish" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Evaporating Dish 75mL</td>
                        <td class="text-muted small pe-4">A  laboratory vessel designed to evaporate excess solvents—usually water—from solutions to produce concentrated solutions or solid precipitates.</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\VIAL.jpeg" alt="Vial" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Vial (25mL, 50mL)</td>
                        <td class="text-muted small pe-4">A small container, typically made of borosilicate glass or plastic (like polypropylene), designed for the sterile storage, transport, or measurement of liquids, powders, or injectable medications.</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Reagent Bottle (Amber).webp" alt="Reagent Bottle" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Reagent Bottle (Amber)</td>
                        <td class="text-muted small pe-4">A container used to store reagents, typically made of amber glass to protect sensitive chemicals from light exposure.</td>
                    </tr>


                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Reagent Bottle Transparent Glass (250 mL).webp" alt="Reagent Bottle" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Reagent Bottle (Transparent Glass, 250 mL)</td>
                        <td class="text-muted small pe-4">A 250 ml transparent (clear) glass reagent bottle is a durable, heat-resistant borosilicate glass container designed for storing, mixing, and handling laboratory chemicals.</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                             <img src="assets\img\12.jpg" alt="Glass Funnels" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Glass Funnels</td>
                        <td class="text-muted small pe-4">A conical-shaped glass tool used for transferring liquids into narrow containers and for filtering solutions when used with filter paper.
                        </td>
                     </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\3.jpg" alt="Test Tube" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Wash Bottles</td>
                        <td class="text-muted small pe-4">A squeezable, typically LDPE plastic laboratory bottle with a nozzle used to dispense precise streams of liquids like distilled water, ethanol, or acetone for rinsing glassware and cleaning equipment. </td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Alcohol Thermometer.jpg" alt="Test Tube" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Alcohol Thermometer</td>
                        <td class="text-muted small pe-4">A lcohol thermometer, or spirit thermometer, is a non-toxic alternative to mercury thermometers, using colored alcohol (like ethanol) in a sealed glass tube to measure temperature; the liquid expands and rises up a narrow capillary as it heats, indicating the temperature on an etched scale, making it ideal for low-temperature ranges but less so for very high heat due to alcohol's boiling point..</td>
                    </tr>

                     <tr>
                         <td class="text-center py-3">
                             <img src="assets\img\stirring rod.jpg" alt="Weighing Scale " class="img-thumbnail shadow-sm">
                         </td>
                         <td class="fw-bold text-navy">Stirring Rod</td>
                         <td class="text-muted small pe-4">A long, thin rod used to mix solutions or suspend particles in a liquid, ensuring uniform distribution of chemicals.
                        </td>
                    </tr>
        <tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Bunsen Burner (Glass Type).jpg" alt="bunsen burner (glass type)" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Bunsen Burner (Glass Type)</td>
                        <td class="text-muted small pe-4">Burners have a number of applications in the lab, such as heating, sterilization, and combustion. A wide variety of alcohol and gas burners are available, as well as lighters and burner accessories (such as burner brakes and tripods).</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Alcohol Burner (Glass, 150 mL).jpg" alt="Alcohol Burner (Glass, 150 mL)" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Alcohol Burner (Glass, 150 mL)</td>
                        <td class="text-muted small pe-4">A glass alcohol burner with a capacity of 150 mL, used for heating substances in laboratory settings.</td>
                    </tr>

                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Hexagonal Weigh Dishes Set (50 mL).jpg" alt="Hexagonal Weigh Dishes Set (50 mL)" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Hexagonal Weigh Dishes Set (50 mL)</td>
                        <td class="text-muted small pe-4">A set of hexagonal weighing dishes, typically made of glass or ceramic, used for weighing and measuring substances in laboratory settings.</td>
                    </tr>

                    
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="card custom-glass-card mb-4">
    <div class="stochem-header bg-danger text-white p-3">
        <h5 class="mb-0 fw-bold"><i class="fas fa-shield-alt me-2"></i>SAFETY EQUIPMENT</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 180px;" class="ps-4">Picture</th>
                        <th style="width: 200px;">Item Name</th>
                        <th class="pe-4">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Safety Goggles.jpg" alt="Electrolysis" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Safety Goggles</td>
                        <td class="text-muted small pe-4">Tight-fitting eye protection that completely cover the eyes, eye sockets and the facial area around the eyes and provide protection from impact, dust,, mists, and splashes.</td>
                    </tr>
                    <tr>
                        <td class="text-center py-3">
                            <img src="assets\img\Hand Gloves for Solvent and Acid.jpg" alt="Hoffman" width="120" height="100" class="img-thumbnail shadow-sm">
                        </td>
                        <td class="fw-bold text-navy">Hand Gloves for Solvent and Acid</td>
                        <td class="text-muted small pe-4"> commonly known as chemical-resistant gloves, are specialized personal protective equipment (PPE) designed to act as a barrier between the skin and hazardous liquids, preventing chemical burns, skin absorption, and irritation.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
                </div> 
            </main>

            <footer class="py-4 bg-white mt-auto border-top">
                <div class="container-fluid px-4 text-center small text-muted">
                    Copyright &copy; StoChem Inventory 2026
                </div>
            </footer>
        </div> 
    </div>
        <!-- Borrow modal -->
        <div class="modal fade" id="borrowModal" tabindex="-1" aria-labelledby="borrowModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-stochem-blue text-white">
                <h5 class="modal-title fw-bold" id="borrowModalLabel">
                    <i class="fas fa-hand-holding-heart me-2"></i>Borrow Equipment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">First Name</label>
                            <input type="text" name="fname" class="form-control" placeholder="Enter first name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Last Name</label>
                            <input type="text" name="lname" class="form-control" placeholder="Enter last name" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Age</label>
                            <input type="number" name="age" class="form-control" placeholder="Age" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Borrow Date</label>
                            <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Return Date</label>
                            <input type="date" name="returnDate" class="form-control" required>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-list me-2"></i>Items to Borrow</h6>
                    
                    <div id="items-container">
                        <div class="item-row card p-3 mb-2 shadow-sm border-0 bg-light">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
                                    <img src="assets/img/placeholder.png" class="item-preview img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold">Select Item</label>
                                    <select name="item_names[]" class="form-select item-selector" required onchange="updateItemPreview(this)">
                                        <option value="" data-img="assets/img/placeholder.png">-- Select Item --</option>
                                        <?php
                                        // Muling i-fetch ang items para sa dropdown
                                        $items_sql = "SELECT item, quantity FROM items WHERE quantity > 0";
                                        $items_res = $connection->query($items_sql);
                                        
                                        // Mapping ng Images (Siguraduhin na ang key ay tugma sa pangalan sa database)
                                        $image_map = [
                                            "Electrolysis Apparatus" => "assets/img/Electrolysis apparatus.jpg",
                                            "Student Type Glass Part of Hoffman for Electrolysis Apparatus" => "assets/img/Hoffman Electrolysis Apparatus.jpg",
                                            "Electronic Balance" => "assets/img/Dual-Display-One-thousand-Electronic-Balance.jpg",
                                            "Electronic Pocket Scale" => "assets/img/Electronic pocket scale.jpg",
                                            "Stopwatch (Digital)" => "assets/img/Stopwatch(Digitaal).jpg",
                                            "Student Organic Chemistry Molecular Model Set" => "assets/img/Molecular Model set.webp",
                                            "Sublevels Orbital of the Atom Models Tools" => "assets/img/Orbital Atom model.jpg",
                                            "Cork Borers" => "assets/img/Cork borer.jpg",
                                            "Mortar and Pestle" => "assets/img/mortar-and-pestle.jpg",
                                            "Test Tube Brush" => "assets/img/Test tubes Brush.jpg",
                                            "Beakers (25ml, 50ml, 100ml, 150ml)" => "assets/img/1.jpg",
                                            "Erlenmeyer Flask 250mL" => "assets/img/Erlenmeyer Flask.jpg",
                                            "Volumetric Flask 250ml" => "assets/img/Volumetric Flask 250 mL.jpg",
                                            "Graduated Cylinder (10mL, 100mL)" => "assets/img/Graduated-Cylinder.jpg",
                                            "Test Tubes" => "assets/img/2.webp",
                                            "Watch Glass" => "assets/img/Watch Glass.jpg",
                                            "Petri Dish" => "assets/img/Petri Dish.jpg",
                                            "Evaporating Dish 75mL" => "assets/img/Evaporating Dish 75 mL.jpg",
                                            "Vial (25mL, 50mL)" => "assets/img/VIAL.jpeg",
                                            "Reagent Bottle (Amber)" => "assets/img/Reagent Bottle (Amber).webp",
                                            "Reagent Bottle (Transparent Glass, 250 mL)" => "assets/img/Reagent Bottle Transparent Glass (250 mL).webp",
                                            "Glass Funnels" => "assets/img/12.jpg",
                                            "Wash Bottles" => "assets/img/3.jpg",
                                            "Alcohol Thermometer" => "assets/img/Alcohol Thermometer.jpg",
                                            "Stirring Rod" => "assets/img/stirring rod.jpg",
                                            "Bunsen Burner (Glass Type)" => "assets/img/Bunsen Burner (Glass Type).jpg",
                                            "Alcohol Burner (Glass, 150 mL)" => "assets/img/Alcohol Burner (Glass, 150 mL).jpg",
                                            "Hexagonal Weigh Dishes Set (50 mL)" => "assets/img/Hexagonal Weigh Dishes Set (50 mL).jpg"
                                        ];

                                        while($item = $items_res->fetch_assoc()) {
                                            $img_path = isset($image_map[$item['item']]) ? $image_map[$item['item']] : "assets/img/placeholder.png";
                                            echo "<option value='{$item['item']}' data-img='{$img_path}'>{$item['item']} (Stock: {$item['quantity']})</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="small fw-bold">Qty</label>
                                    <input type="number" name="quantities[]" class="form-control" min="1" value="1" required>
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-outline-danger btn-sm border-0 mt-3 remove-item-btn"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-more-items">
                        <i class="fas fa-plus me-1"></i> Add Another Item
                    </button>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="borrow_btn" class="btn btn-primary rounded-pill px-4 shadow">Confirm Borrowing</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Function para i-update ang image preview kapag pumili sa dropdown
function updateItemPreview(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const imgPath = selectedOption.getAttribute('data-img');
    const row = selectElement.closest('.item-row');
    const previewImg = row.querySelector('.item-preview');
    previewImg.src = imgPath;
}

document.addEventListener('DOMContentLoaded', function() {
    const itemsContainer = document.getElementById('items-container');
    const addBtn = document.getElementById('add-more-items');

    // Magdagdag ng bagong row
    addBtn.addEventListener('click', function() {
        const firstRow = document.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);
        
        // I-reset ang mga values sa bagong row
        newRow.querySelector('select').selectedIndex = 0;
        newRow.querySelector('input[type="number"]').value = 1;
        newRow.querySelector('.item-preview').src = 'assets/img/placeholder.png';
        
        itemsContainer.appendChild(newRow);
    });

    // Tanggalin ang row (Event Delegation)
    itemsContainer.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item-btn')) {
            const rows = document.querySelectorAll('.item-row');
            if (rows.length > 1) {
                e.target.closest('.item-row').remove();
            } else {
                alert("At least one item is required.");
            }
        }
    });

    // Auto-select item kapag kinlik ang "Borrow" button sa table
    const borrowButtons = document.querySelectorAll('[data-bs-target="#borrowModal"]');
    borrowButtons.forEach(button => {
        button.addEventListener('click', function() {
            const itemName = this.getAttribute('data-item');
            const select = document.querySelector('.item-selector');
            select.value = itemName;
            updateItemPreview(select);
        });
    });
});
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Add new item row
    $(document).on('click', '.add-item', function() {
        var newRow = $('.item-row:first').clone();
        newRow.find('input').val(''); // Clear quantity input
        newRow.find('.add-item').removeClass('btn-success add-item').addClass('btn-danger remove-item').html('<i class="fas fa-trash"></i>');
        $('#item-list').append(newRow);
    });

    // Remove item row
    $(document).on('click', '.remove-item', function() {
        $(this).closest('.item-row').remove();
    });
});
</script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    
    <script>
        window.addEventListener('DOMContentLoaded', event => {
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                    localStorage.setItem('sb|sidebar-toggle', document.body.classList.contains('sb-sidenav-toggled'));
                });
            }
        });

        const datatablesSimple = document.getElementById('datatablesSimple');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }

        // Populate borrow modal with item data from clicked button
        var borrowModalEl = document.getElementById('borrowModal');
        if (borrowModalEl) {
            borrowModalEl.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var item = '';
                if (button) item = button.getAttribute('data-item') || '';
                var disp = document.getElementById('modal_item_name_display');
                var hidden = document.getElementById('modal_item_name');
                if (disp) disp.value = item;
                if (hidden) hidden.value = item;
            });
        }
    </script>
</body>
</html>