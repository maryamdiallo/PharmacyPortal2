<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Patient History | Pharmacy Portal 2.0</title>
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
        <h2>Patient Prescription History</h2>
        <p>Enter a patient ID to view their prescription records.</p>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="get" action="index.php">

            <input type="hidden" name="action" value="patientHistory">

            <label for="patient_id">Patient ID</label>

            <input type="number" id="patient_id" name="patient_id" min="1" placeholder="Enter patient ID"
                value="<?= htmlspecialchars((string) $patientId) ?>" required>

            <button type="submit">Search Patient</button>

        </form>

        <?php if ($patientId !== null && empty($error)): ?>

            <h2>Search Results</h2>

            <?php if (empty($history)): ?>

                <p>No prescription records found for this patient ID.</p>

            <?php else: ?>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Prescription ID</th>
                                <th>Patient Name</th>
                                <th>Medication</th>
                                <th>Dosage</th>
                                <th>Prescribed Date</th>
                                <th>Instructions</th>
                                <th>Quantity</th>
                                <th>Refills</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($history as $record): ?>
                                <tr>
                                    <td><?= htmlspecialchars($record['prescriptionId']) ?></td>
                                    <td><?= htmlspecialchars($record['userName']) ?></td>
                                    <td><?= htmlspecialchars($record['medicationName']) ?></td>
                                    <td><?= htmlspecialchars($record['dosage']) ?></td>
                                    <td><?= htmlspecialchars($record['prescribedDate']) ?></td>
                                    <td><?= htmlspecialchars($record['dosageInstructions']) ?></td>
                                    <td><?= htmlspecialchars($record['quantity']) ?></td>
                                    <td><?= htmlspecialchars($record['refillCount']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        <?php endif; ?>

    </main>

    <footer>
        <p>Pharmacy Portal 2.0 | CIS 344 Final Project</p>
    </footer>

</body>

</html>