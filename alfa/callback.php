<?php
require "../../../init.php";
require "../../../includes/gatewayfunctions.php";
require "../../../includes/invoicefunctions.php";

$gatewayModule = "alfa";
$gateway = getGatewayVariables($gatewayModule);

if (!$gateway['type']) die("Module Not Activated");

$invoiceId = $_POST['invoice_id'] ?? 0;
$transactionId = $_POST['transaction_id'] ?? '';
$status = $_POST['status'] ?? '';
$amount = $_POST['amount'] ?? '';
$currency = $_POST['currency'] ?? '';

$invoiceId = (int)$invoiceId;

$invoice = localAPI('GetInvoice', ['invoiceid' => $invoiceId], 'admin');

if ($status === 'success') {
    addInvoicePayment(
        $invoiceId,
        $transactionId,
        $amount,
        0,
        $gatewayModule
    );
    logTransaction($gateway['name'], $_POST, 'Successful');
} else {
    logTransaction($gateway['name'], $_POST, 'Failed');
}
?>
