<?php $this->extend('dashboard/partials/layout') ?>
<?= $this->section('main') ?>
<div class="h-100">


<?php $r = $receipt; ?>

<?php
    $qrData = urlencode(
        "Receipt No: " . str_pad($r['pmtId'], 5, '0', STR_PAD_LEFT) .
        ", Name: " . $r['studentName'] .
        ", Paid: $" . $r['pmtAmt'] .
        ", Item: " . $r['reqName'] .
        ", Date: " . date('F d, Y', strtotime($r['pmtRecDate']))
    );
    $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?data=$qrData&size=80x80";
?>

<!-- Toolbar (hidden when printing) -->
<div class="d-flex container mt-4 justify-content-between align-items-center mb-2 d-print-none">
    <h4 class="fw-bold text-primary mb-0">Payment Receipt</h4>
    <div class="btn-group">
        <button class="btn btn-primary" id="printbtn">
            <i class="bi bi-printer me-1"></i> Print
        </button>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#mailReceiptModal">
            <i class="bi bi-envelope me-1"></i> Mail
        </button>
        <a href="#" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#createPaymentModal">
            <i class="bi bi-pencil-square me-1"></i> Edit
        </a>
        <a href="#" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal">
            <i class="bi bi-trash me-1"></i> Delete
        </a>
    </div>
</div>

<!-- Mail Receipt Modal -->
<div class="modal fade" id="mailReceiptModal" tabindex="-1" aria-labelledby="mailReceiptModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mailReceiptModalLabel">Send Receipt via Email</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="mailForm" action="/dashboard/mail_receipt" method="POST">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <div class="mb-3">
                        <label for="recipientEmail" class="form-label">Recipient Email</label>
                        <input type="email" class="form-control" id="recipientEmail" name="recipientEmail" required
                               pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$" title="Please enter a valid email address">
                        <input name="pmtId" value="<?= $r['pmtId'] ?>" type="hidden">
                    </div>
                    <button type="submit" class="btn btn-success">Send Receipt</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Please enter the 5-character confirmation code to delete this receipt.</p>
                <form id="deleteForm" action="/dashboard/payments/delete" method="POST">
                    <div class="mb-3">
                        <label for="confirmCode" class="form-label">Confirmation Code</label>
                       <input type="text" 
                            class="form-control" 
                            id="confirmCode" 
                            name="schoolDeleteCode" 
                            minlength="5" 
                            required
                            pattern="[A-Za-z0-9]{5,}" 
                            title="Please enter at least 5 characters (letters or numbers)">

                        <input name="paymentId" value="<?= $r['pmtId'] ?>" type="hidden">
                    </div>
                    <button type="submit" class="btn btn-danger">Delete Receipt</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Receipt Area -->
<div class="container py-2" id="receiptArea">
    <!-- School Header -->
    <div class="text-center mb-2 border-bottom pb-1">
        <img src="<?= base_url('public_assets/img/logo.png') ?>" alt="School Logo" style="height: 40px;" class="mb-1">
        <h4 class="fw-bold text-uppercase mb-0">St. Philip's High School</h4>
        <small class="d-block">Gardnersville, Montserrado, Liberia</small>
        <small>Email: info@stphilip.edu.lr | +231-770-000-000</small>
    </div>

    <!-- Receipt Title & QR -->
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="fw-bold text-primary mb-0">Payment Receipt</h5>
        <div>
            <img src="<?= $qrUrl ?>" alt="QR Code" style="width: 60px;">
            <p class="text-muted small text-center mb-0"><i class="bi bi-qr-code-scan me-1"></i>Verify</p>
        </div>
    </div>

    <!-- Receipt Details -->
    <table class="table table-bordered">
        <tbody>
            <tr>
                <th style="width: 35%;">Receipt No:</th>
                <td><?= str_pad($r['pmtId'], 5, '0', STR_PAD_LEFT) ?></td>
            </tr>
            <tr>
                <th>Item Paid For:</th>
                <td><?= esc($r['reqName']) ?> (<?= ucfirst($r['requirementType']) ?>)</td>
            </tr>
            <tr>
                <th>Amount Paid:</th>
                <td><strong class="text-success">$<?= esc($r['pmtAmt'] . ' ' . $r['reqCurrency']) ?></strong></td>
            </tr>
            <tr>
                <th>Total Paid for <?= esc($r['reqName']) ?>:</th>
                <td><strong class="text-dark">$<?= esc($totalPaid) ?></strong></td>
            </tr>
            <tr>
                <th>Amount Balance:</th>
                <td><strong class="text-danger">$<?= esc($totalMtToPay - $totalPaid) ?></strong></td>
            </tr>
            <tr>
                <th>Payment Date:</th>
                <td><?= date('F d, Y', strtotime($r['pmtRecDate'])) ?></td>
            </tr>
            <tr>
                <th>Received By:</th>
                <td><?= esc($r['fullName']) ?> (<?= esc($r['position']) ?>)</td>
            </tr>
        </tbody>
    </table>

    <!-- Student Details -->
    <h6 class="mt-2 fw-bold text-primary">Student Information</h6>
    <table class="table table-sm table-borderless">
        <tbody>
            <tr>
                <td><strong>Name:</strong> <?= esc($r['studentName']) ?></td>
                <td><strong>Gender:</strong> <?= esc($r['studentGender']) ?></td>
            </tr>
            <tr>
                <td><strong>Class:</strong> Grade <?= esc($r['studClass']) ?></td>
                <td><strong>Academic Year:</strong> <?= esc($r['studAcademicYear']) ?></td>
            </tr>
            <tr>
                <td><strong>Ref ID:</strong> <?= esc($r['studentRefId']) ?></td>
                <td>
                    <img src="<?= base_url('public_assets/img/students/profiles/' . $r['studentProfilePic']) ?>" alt="Student Photo" style="height: 40px;" class="rounded border">
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Policy Note -->
    <div class="mt-2 p-4 border bg-light">
        <h6 class="fw-bold text-primary mb-1"><i class="bi bi-info-circle me-1"></i>Policy Note</h6>
        <ul class="small mb-0 ps-2">
            <li>All payments are final, non-refunded.</li>
            <li>Present receipt for disputes.</li>
            <li>Keep Ref ID secure.</li>
            <li>Verify via QR code.</li>
        </ul>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
    const printBtn = document.querySelector("#printbtn");

    if (printBtn) {
        printBtn.addEventListener("click", function (event) {
            event.preventDefault();

            // Get receipt content including images
            const receiptContent = document.getElementById("receiptArea").outerHTML;

            // Open a new window for printing
            const printWindow = window.open('', '', 'width=800,height=600');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Receipt</title>
                        <style>
                            @page { size: A5; margin: 5mm; }
                            body { 
                                font-family: Arial, sans-serif; 
                                font-size: 8pt; 
                                line-height: 1.2; 
                                -webkit-print-color-adjust: exact; 
                                print-color-adjust: exact; 
                            }
                            table { 
                                width: 100%; 
                                border-collapse: collapse; 
                                font-size: 8pt; 
                            }
                            th, td { 
                                border: 1px solid #000; 
                                padding: 3px; 
                            }
                            th { 
                                background-color: #f8f9fa; 
                                font-weight: 600; 
                                width: 35%; 
                            }
                            img, .qrcode { 
                                max-width: 75px; 
                                height: auto; 
                                display: block; 
                                -webkit-print-color-adjust: exact; 
                                print-color-adjust: exact; 
                            }
                            h4, h5, h6 { 
                                margin: 0; 
                            }
                            ul { 
                                padding-left: 12px; 
                                margin: 0; 
                            }
                            .border { 
                                padding: 3px; 
                            }
                            @media print {
                                img, .qrcode { 
                                    visibility: visible !important; 
                                    display: block !important; 
                                    max-width: 75px !important; 
                                    height: auto !important; 
                                }
                                #receiptArea { 
                                    width: 100%; 
                                    overflow: visible !important; 
                                }
                            }
                        </style>
                    </head>
                    <body>
                        <div id="receiptArea">${receiptContent}</div>
                    </body>
                </html>
            `);
            printWindow.document.close();

            // Give the new window a moment to render
            setTimeout(() => {
                printWindow.focus();
                printWindow.print();
                printWindow.close();
            }, 500);
        });
    }
});
</script>


<!-- Print Styling for A5 -->
<style>
@media print {
    @page {
        size: A5;
        margin: 5mm;
    }

    body.printing * {
        visibility: hidden;
        margin: 0;
        padding: 0;
    }

    body.printing #receiptArea,
    body.printing #receiptArea * {
        visibility: visible;
    }

    #receiptArea {
        position: absolute;
        top: 0;
        left: 0;
        width: 100% !important;
        box-sizing: border-box;
        font-size: 8pt;
        line-height: 1.1;
    }

    .d-print-none {
        display: none !important;
    }

    .card, .card-body, .row {
        page-break-inside: avoid;
    }

    /* Reset Bootstrap container */
    .container {
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: none !important;
    }

    /* Optimize images and tables */
    img {
        max-width: 60px;
        height: auto;
    }

    table {
        width: 100% !important;
        border-collapse: collapse;
    }

    /* Tighten table spacing */
    #receiptArea table {
        font-size: 8pt;
    }

    #receiptArea th,
    #receiptArea td {
        padding: 3px 5px;
    }

    #receiptArea th {
        width: 35%;
        background-color: #f8f9fa;
        font-weight: 600;
    }

    /* Reduce heading sizes */
    #receiptArea h4 {
        font-size: 10pt;
        margin: 0;
    }

    #receiptArea h5 {
        font-size: 9pt;
        margin: 0;
    }

    #receiptArea h6 {
        font-size: 8pt;
        margin: 0;
    }

    /* Tighten policy note and other spacing */
    #receiptArea .border {
        padding: 3px !important;
    }

    #receiptArea ul {
        padding-left: 10px !important;
        margin: 0;
    }

    #receiptArea small {
        font-size: 7pt;
    }
}

#receiptArea table {
    font-size: 8pt;
}

#receiptArea th {
    background-color: #f8f9fa;
    font-weight: 600;
    width: 35%;
}

#receiptArea td,
#receiptArea th {
    vertical-align: middle;
    padding: 3px 5px;
}
</style>

</div>
<?php include('partials/forms/edit_receipt.php'); ?>

<?= $this->endSection() ?>