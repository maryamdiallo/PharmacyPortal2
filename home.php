<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home | Pharmacy Portal 2.0</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Pharmacy Portal 2.0</h1>

        <nav>
            <a href="index.php">Home</a>
            <a href="index.php?action=addPrescription">Add Prescription</a>
            <a href="index.php?action=viewPrescription">Prescriptions</a>
            <a href="index.php?action=viewInventory">Inventory</a>
            <a href="index.php?action=addUser">Add User</a>
            <a href="index.php?action=patientHistory">Patient History</a>
            <a href="index.php?action=lowStock">Low Stock</a>
            <a href="index.php?action=processSale">Process Sale</a>
        </nav>
    </header>

    <main>

        <section class="welcome">
            <h2>Welcome to Pharmacy Portal 2.0</h2>
            <p>Manage patients, prescriptions, medications,
                inventory, and sales in one place.</p>
        </section>

        <h2>Pharmacy Dashboard</h2>

        <div class="dashboard">

            <a class="dashboard-card" href="index.php?action=addUser">
                <span class="card-icon">👤</span>
                <h3>Add User</h3>
                <p>Register new patients and pharmacists.</p>
            </a>

            <a class="dashboard-card" href="index.php?action=addPrescription">
                <span class="card-icon">📝</span>
                <h3>Add Prescription</h3>
                <p>Create a new patient prescription.</p>
            </a>

            <a class="dashboard-card" href="index.php?action=viewPrescription">
                <span class="card-icon">📋</span>
                <h3>View Prescriptions</h3>
                <p>View all existing prescriptions.</p>
            </a>

            <a class="dashboard-card" href="index.php?action=viewInventory">
                <span class="card-icon">💊</span>
                <h3>Medication Inventory</h3>
                <p>View medications, prices, and available stock.</p>
            </a>

            <a class="dashboard-card" href="index.php?action=patientHistory">
                <span class="card-icon">📁</span>
                <h3>Patient History</h3>
                <p>Search patient prescription records.</p>
            </a>

            <a class="dashboard-card" href="index.php?action=lowStock">
                <span class="card-icon">⚠️</span>
                <h3>Low Stock</h3>
                <p>Identify medications that need restocking.</p>
            </a>

            <a class="dashboard-card" href="index.php?action=processSale">
                <span class="card-icon">🛒</span>
                <h3>Process Sale</h3>
                <p>Record medication sales and update inventory.</p>
            </a>

        </div>
    </main>

    <footer>
        <p>Pharmacy Portal 2.0 | CIS 344 Final Project</p>
    </footer>

</body>

</html>