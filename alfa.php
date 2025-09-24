<?php
if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

function alfa_MetaData()
{
    return [
        'DisplayName' => 'Alfa Payment Gateway',
        'APIVersion' => '1.1',
        'DisableLocalCredtCardInput' => true,
        'TokenisedStorage' => false,
    ];
}

function alfa_config()
{
    return [
        'FriendlyName' => [
            'Type' => 'System',
            'Value' => 'Alfa Payment Gateway',
        ],
        'merchant_id' => [
            'FriendlyName' => 'Merchant ID',
            'Type' => 'text',
            'Size' => '25',
            'Description' => 'Enter your Alfa Merchant ID here',
        ],
        'secret_key' => [
            'FriendlyName' => 'Secret Key',
            'Type' => 'password',
            'Size' => '50',
            'Description' => 'Enter your Alfa Secret Key here',
        ],
        'test_mode' => [
            'FriendlyName' => 'Test Mode',
            'Type' => 'yesno',
            'Description' => 'Tick to enable sandbox/test mode',
        ],
    ];
}

function alfa_link($params)
{
    $currency = $params['currency'];
    $amount = $params['amount'];
    $invoiceId = $params['invoiceid'];
    $description = $params['description'];
    $merchantId = $params['merchant_id'];
    $secretKey = $params['secret_key'];
    $callbackUrl = $params['systemurl'] . 'modules/gateways/callback/alfa.php';

    $url = $params['test_mode'] ? "https://sandbox.alfa.com/payment" : "https://secure.alfa.com/payment";

    $html = '<form method="post" action="' . $url . '" id="alfa_payment_form">
        <input type="hidden" name="merchant_id" value="' . $merchantId . '">
        <input type="hidden" name="amount" value="' . $amount . '">
        <input type="hidden" name="currency" value="' . $currency . '">
        <input type="hidden" name="invoice_id" value="' . $invoiceId . '">
        <input type="hidden" name="description" value="' . $description . '">
        <input type="hidden" name="callback_url" value="' . $callbackUrl . '">
        <button type="submit">Pay Now</button>
    </form>';

    $html .= '<script>
        document.getElementById("alfa_payment_form").submit();
    </script>';

    return $html;
}
?>
