<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

require_student();
$pdo = database();
$student = student_summary($pdo, current_student_id());

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['receipt'])) {
    $studentId = current_student_id();
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $file = $_FILES['receipt'];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        $filename = time() . '-' . preg_replace('/[^a-zA-Z0-9\.\-_]/', '-', $file['name']);
        move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename);
        $stmt = $pdo->prepare('INSERT INTO receipts (student_id, file_name) VALUES (:student_id, :file_name)');
        $stmt->execute([
            'student_id' => $studentId,
            'file_name' => $filename,
        ]);
        set_flash('success', 'Receipt uploaded successfully for verification.');
    } else {
        set_flash('error', 'Please choose a valid receipt file.');
    }
    redirect('student-finance.php');
}

$transactionsStmt = $pdo->prepare('SELECT * FROM transactions WHERE student_id = :student_id ORDER BY transaction_date DESC');
$transactionsStmt->execute(['student_id' => current_student_id()]);
$transactions = $transactionsStmt->fetchAll();

$receiptsStmt = $pdo->prepare('SELECT * FROM receipts WHERE student_id = :student_id ORDER BY uploaded_at DESC');
$receiptsStmt->execute(['student_id' => current_student_id()]);
$receipts = $receiptsStmt->fetchAll();

render_header('Finance & Fees', '', ['role' => 'student']);
?>
<section class="page-title">
    <div>
        <h1>Finance & Fees</h1>
        <p>Track payments, balances, and upload receipts for verification.</p>
    </div>
    <span class="badge <?= e(fee_badge_class($student['fee_status'])) ?>"><?= e($student['fee_status']) ?></span>
</section>

<section class="dashboard-grid">
    <div class="metric-card span-4">
        <span class="metric-label">Total Fee</span>
        <div class="metric-value">Rs. <?= e(number_format((float) $student['total_fee'])) ?></div>
    </div>
    <div class="metric-card span-4">
        <span class="metric-label">Paid Amount</span>
        <div class="metric-value">Rs. <?= e(number_format((float) $student['paid_fee'])) ?></div>
    </div>
    <div class="metric-card span-4">
        <span class="metric-label">Outstanding Balance</span>
        <div class="metric-value">Rs. <?= e(number_format((float) $student['balance_fee'])) ?></div>
    </div>

    <div class="table-card span-8">
        <div class="card-head">
            <h3>Billing History</h3>
            <span class="chip"><?= count($transactions) ?> Transactions</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Reference</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?= e($transaction['transaction_date']) ?></td>
                            <td><?= e($transaction['reference_no']) ?></td>
                            <td><?= e($transaction['method']) ?></td>
                            <td>Rs. <?= e(number_format((float) $transaction['amount'])) ?></td>
                            <td><span class="badge badge-neutral"><?= e($transaction['status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card span-4">
        <div class="card-head"><h3>Upload Payment Receipt</h3></div>
        <form method="post" enctype="multipart/form-data" class="form-grid">
            <div class="field">
                <label for="receipt">Receipt File</label>
                <input id="receipt" name="receipt" type="file" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>
            <button class="btn" type="submit">Upload Receipt</button>
        </form>

        <div class="receipt-list" style="margin-top: 18px;">
            <?php if ($receipts): ?>
                <?php foreach ($receipts as $receipt): ?>
                    <div class="receipt-item">
                        <strong><?= e($receipt['file_name']) ?></strong>
                        <div class="subtle"><?= e($receipt['uploaded_at']) ?> • <?= e($receipt['status']) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">No uploaded receipts yet.</div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php render_footer(); ?>
