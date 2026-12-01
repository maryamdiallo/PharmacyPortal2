<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>All Prescriptions | Pharmacy Portal 2.0</title>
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
        <h2>All Prescriptions</h2>
        <p>View and manage existing patient prescriptions.</p>

        <p>
            <a class="btn" href="index.php?action=addPrescription">
                + Add New Prescription
            </a>
        </p>

        <?php if (empty($prescriptions)): ?>

            <p>No prescriptions found.</p>

        <?php else: ?>

            <p>
                Total Prescriptions:
                <strong><?= count($prescriptions) ?></strong>
            </p>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Prescription ID</th>
                            <th>Patient ID</th>
                            <th>Medication ID</th>
                            <th>Medication</th>
                            <th>Prescribed Date</th>
                            <th>Dosage Instructions</th>
                            <th>Quantity</th>
                            <th>Refills</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($prescriptions as $p): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) $p['prescriptionId']) ?></td>
                                <td><?= htmlspecialchars((string) $p['userId']) ?></td>
                                <td><?= htmlspecialchars((string) $p['medicationId']) ?></td>
                                <td><?= htmlspecialchars((string) $p['medicationName']) ?></td>
                                <td><?= htmlspecialchars((string) $p['prescribedDate']) ?></td>
                                <td><?= htmlspecialchars((string) $p['dosageInstructions']) ?></td>
                                <td><?= htmlspecialchars((string) $p['quantity']) ?></td>
                                <td><?= htmlspecialchars((string) $p['refillCount']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>

    </main>

    <footer>
        <p>Pharmacy Portal 2.0 | CIS 344 Final Project</p>
    </footer>

</body>

</html>