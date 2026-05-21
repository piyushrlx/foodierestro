<?php

header('Content-Type: application/json');

require_once 'config.php';

/* GET JSON DATA */

$data = json_decode(

    file_get_contents('php://input'),

    true
);

/* VALIDATION */

if(

    empty($data['customer_name']) ||

    empty($data['customer_phone']) ||

    empty($data['guests']) ||

    empty($data['reservation_date']) ||

    empty($data['reservation_time'])

){

    echo json_encode([

        'success' => false,

        'message' => 'Please fill all required fields'
    ]);

    exit;
}

try{

    $stmt = $pdo->prepare(

    "INSERT INTO reservations
    (
        customer_name,
        customer_phone,
        guests,
        reservation_date,
        reservation_time,
        special_request
    )

    VALUES
    (
        ?, ?, ?, ?, ?, ?
    )"
    );

    $stmt->execute([

        $data['customer_name'],

        $data['customer_phone'],

        $data['guests'],

        $data['reservation_date'],

        $data['reservation_time'],

        $data['special_request'] ?? ''
    ]);

    echo json_encode([

        'success' => true,

        'message' => 'Table booked successfully'
    ]);

}catch(Exception $e){

    echo json_encode([

        'success' => false,

        'message' => $e->getMessage()
    ]);
}
?>
