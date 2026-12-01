<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Prescription | Pharmacy Portal 2.0</title>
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
        <h2>Add Prescription</h2>
        <p>Enter the patient and medication information below.</p>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="index.php?action=addPrescription">

            <label for="patient_username">Patient Username</label>
            <input type="text" id="patient_username" name="patient_username" placeholder="Enter patient name"
                maxlength="100" required>

            <label for="medication_id">Medication ID</label>
            <input type="number" id="medication_id" name="medication_id" placeholder="Enter medication ID" min="1"
                required>

            <label for="dosage_instructions">Dosage Instructions</label>
            <textarea id="dosage_instructions" name="dosage_instructions" placeholder="Enter dosage instructions"
                maxlength="255" rows="4" required></textarea>

            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" placeholder="Enter quantity" min="1" required>

            <button type="submit">Add Prescription</button>

        </form>
    </main>

    <footer>
        <p>Pharmacy Portal 2.0 | CIS 344 Final Project</p>
    </footer>

</body>

</html>