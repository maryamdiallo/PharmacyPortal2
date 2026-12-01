<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Medication Inventory | Pharmacy Portal 2.0</title>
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
        <h2>Medication Inventory</h2>
        <p>View available medications, prices, and stock levels.</p>

        <?php if (empty($inventory)): ?>

            <p>No medications found in the inventory.</p>

        <?php else: ?>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <?php foreach (array_keys($inventory[0]) as $column): ?>
                                <th><?= htmlspecialchars($column) ?></th>
                            <?php endforeach; ?>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($inventory as $medication): ?>
                            <tr>
                                <?php foreach ($medication as $value): ?>
                                    <td><?= htmlspecialchars((string) $value) ?></td>
                                <?php endforeach; ?>

                                <td>
                                    <?php if ($medication['quantityAvailable'] == 0): ?>

                                        <span class="low-stock">Out of Stock</span>

                                    <?php elseif ($medication['quantityAvailable'] < 10): ?>

                                        <span class="low-stock">Low Stock</span>

                                    <?php else: ?>

                                        <span class="in-stock">In Stock</span>

                                    <?php endif; ?>
                                </td>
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