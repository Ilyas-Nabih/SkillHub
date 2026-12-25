<?php
require_once __DIR__ . '/config/database.php';
if($_SERVER['REQUEST_METHOD']==='POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]);

    if($id) {
        $stmt = $pdo->prepare(
            'DELETE FROM formations WHERE id = :id'
        );
        $stmt->execute(['id'=>$id]);

        header('Location: index.php?msg=deleted');
        exit;
    }
}
header('Location: index.php');
exit;
?>