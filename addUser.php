<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add User | Pharmacy Portal 2.0</title>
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
        <h2>Add New User</h2>
        <p>Register a new patient or pharmacist.</p>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php?action=addUser">

            <label for="user_name">Full Name</label>
            <input type="text" id="user_name" name="user_name" placeholder="Enter full name" maxlength="100" required>

            <label for="contact_info">Contact Information</label>
            <input type="text" id="contact_info" name="contact_info" placeholder="Enter email or phone number"
                maxlength="255" required>

            <label for="user_type">User Role</label>
            <select id="user_type" name="user_type" required>
                <option value="">Select a role</option>
                <option value="patient">Patient</option>
                <option value="pharmacist">Pharmacist</option>
            </select>

            <button type="submit">Create User</button>

        </form>
    </main>

    <footer>
        <p>Pharmacy Portal 2.0 | CIS 344 Final Project</p>
    </footer>

</body>

</html>