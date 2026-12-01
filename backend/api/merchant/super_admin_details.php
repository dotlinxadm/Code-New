<?php
    include("importer.php");
                
    $output['responseData']['poc_name'] = 'Moving Bazaar';
    $output['responseData']['poc_email'] = 'info@dotlinx.com';
    $output['responseData']['poc_mobile'] = '+971508600250';
    $output['responseData']['poc_whatsapp'] = '+971508600250';
    $output['responseData']['support_email'] = 'info@dotlinx.com';

    $output['responseData']['about_us'] = 'https://shepto.techboys.tech/manager-policy/about-us/';
    $output['responseData']['contact_us'] = 'https://shepto.techboys.tech/manager-policy/contact_us/';
    $output['responseData']['privacy_policy'] = 'https://shepto.techboys.tech/manager-policy/privacy-policy/';
    $output['responseData']['refund_policy'] = 'https://shepto.techboys.tech/manager-policy/refund_policy/';
    $output['responseData']['terms_conditions'] = 'https://shepto.techboys.tech/manager-policy/terms-conditions/';

    http_response_code(200);
    $output['status'] = true;
    $output['message'] = 'Ok';

    echo json_encode($output);
?>