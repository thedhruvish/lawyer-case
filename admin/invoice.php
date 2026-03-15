<?php
require_once '../db_connect.php';

if (!isset($_GET['id'])) {
    die("Invoice ID not provided.");
}

$billing_id = intval($_GET['id']);

$invoice_query = mysqli_query($conn, "
    SELECT b.*, c.title AS case_title, c.case_number, c.client_name, c.client_email, c.client_phone 
    FROM billings b 
    LEFT JOIN cases c ON b.case_id = c.id 
    WHERE b.id = $billing_id
");

$invoice = mysqli_fetch_assoc($invoice_query);

if (!$invoice) {
    die("Invoice not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo $invoice['id']; ?></title>
    <link rel="stylesheet" href="../static/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .invoice-card {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .invoice-header {
            border-bottom: 2px solid #dee2e6;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .invoice-title {
            font-size: 2.5rem;
            font-weight: bold;
            color: #343a40;
        }
        @media print {
            body { background-color: #fff; }
            .no-print { display: none; }
            .invoice-card { box-shadow: none; border: none; padding: 0; }
        }
    </style>
</head>
<body class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="invoice-card">
                    <!-- Header -->
                    <div class="row invoice-header">
                        <div class="col-sm-6">
                            <h2 class="invoice-title">INVOICE</h2>
                            <p class="text-muted">Invoice #INV-<?php echo str_pad($invoice['id'], 6, '0', STR_PAD_LEFT); ?></p>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <h4 class="mb-0">Lawyer Case Management</h4>
                            <p class="text-muted mb-0">123 Legal Avenue, Law City</p>
                            <p class="text-muted mb-0">contact@lawyercase.com</p>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="mb-3">Billed To:</h6>
                            <div><strong><?php echo htmlspecialchars($invoice['client_name']); ?></strong></div>
                            <?php if($invoice['client_email']) echo "<div>{$invoice['client_email']}</div>"; ?>
                            <?php if($invoice['client_phone']) echo "<div>{$invoice['client_phone']}</div>"; ?>
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            <h6 class="mb-3">Invoice Details:</h6>
                            <div><strong>Date:</strong> <?php echo date('F j, Y', strtotime($invoice['date'])); ?></div>
                            <div><strong>Due Date:</strong> <?php echo $invoice['due_date'] ? date('F j, Y', strtotime($invoice['due_date'])) : 'N/A'; ?></div>
                            <div><strong>Case:</strong> <?php echo htmlspecialchars($invoice['case_number']); ?> - <?php echo htmlspecialchars($invoice['case_title']); ?></div>
                            <div><strong>Status:</strong> 
                                <span class="badge <?php echo $invoice['status'] == 'Paid' ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                    <?php echo $invoice['status']; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Description</th>
                                    <th class="text-end" style="width: 150px;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        Legal Services Rendered<br>
                                        <small class="text-muted"><?php echo nl2br(htmlspecialchars($invoice['note'])); ?></small>
                                    </td>
                                    <td class="text-end align-middle">
                                        ₹<?php echo number_format($invoice['amount'], 2); ?>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th class="text-end">Total Due:</th>
                                    <th class="text-end fs-5 text-danger">₹<?php echo number_format($invoice['amount'], 2); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Terms -->
                    <div class="mt-5 text-muted small">
                        <strong>Terms & Conditions:</strong><br>
                        Please pay within 15 days of receiving this invoice. Payments can be made via bank transfer or check. Thank you for your business.
                    </div>

                    <!-- Actions -->
                    <div class="text-center mt-5 pt-3 border-top no-print">
                        <button onclick="window.print()" class="btn btn-primary d-inline-flex align-items-center me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer me-2" viewBox="0 0 16 16">
                                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
                            </svg>
                            Print Invoice
                        </button>
                        <a href="billing.php" class="btn btn-secondary">Back to Billings</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
