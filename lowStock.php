<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Low Stock | Pharmacy Portal 2.0</title>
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
        <h2>Low Stock Medications</h2>
        <p>Identify medications that need to be restocked.</p>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="get" action="index.php">

            <input type="hidden" name="action" value="lowStock">

            <label for="threshold">Stock Threshold</label>

            <input type="number" id="threshold" name="threshold" min="0"
                value="<?= htmlspecialchars((string) ($threshold === false ? 10 : $threshold)) ?>" required>

            <button type="submit">Show Low Stock</button>

        </form>

        <h2>Low Stock Report</h2>

        <?php if (empty($error)): ?>

            <?php if (empty($lowStock)): ?>

                <div class="success">
                    No medications are below the selected threshold.
                </div>

            <?php else: ?>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Medication ID</th>
                                <th>Medication Name</th>
                                <th>Dosage</th>
                                <th>Manufacturer</th>
                                <th>Available Stock</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($lowStock as $medication): ?>
                                <tr>
                                    <td><?= htmlspecialchars($medication['medicationId']) ?></td>
                                    <td><?= htmlspecialchars($medication['medicationName']) ?></td>
                                    <td><?= htmlspecialchars($medication['dosage']) ?></td>
                                    <td><?= htmlspecialchars($medication['manufacturer']) ?></td>
                                    <td><?= htmlspecialchars($medication['quantityAvailable']) ?></td>
                                    <td>
                                        <span class="low-stock">Low Stock</span>
                                    </td>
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