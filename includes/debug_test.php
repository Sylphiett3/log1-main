<?php
echo json_encode([
    'success' => true,
    'message' => 'PHP is executing',
    'data' => [
        ['test' => 'value1'],
        ['test' => 'value2']
    ]
]);
?>
