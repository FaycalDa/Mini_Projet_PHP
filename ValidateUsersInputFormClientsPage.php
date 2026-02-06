<?php
$errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $name = trim($_POST['nom'] ?? '');
    if($name === ''){
        $errors[] = "Le nom est vide, veuillez en saisir un<br>";
    }
    elseif(preg_match('/\d/', $name)){
        $errors[] = "Veuillez saisir un nom sans chiffre<br>";
    }      

    $email = trim($_POST['email'] ?? '');
    if($email === ''){
        $errors[] = "L'email est vide, veuillez en saisir un correct<br>";
    }
    elseif(filter_var($email, FILTER_VALIDATE_EMAIL)=== false){
        $errors[] = "Veuillez saisir un email valide<br>";
    }

    $phone = trim($_POST['phone'] ?? '');
    if($phone === ''){
        $phone = null;
    }
    elseif(!preg_match('/^[0-9 +().-]{6,30}$/', $phone)){
        $errors[] = "Le numéro n'est pas correct (Nous vous rappelons qu'il est facultatif)<br>";
    }

    foreach($errors as $e){
        echo $e;
    }

    if(count($errors) === 0){
        $log = $pdo->prepare("INSERT INTO clients (nom, email, telephone) VALUES (:nom, :email, :phone)");
        $log->execute([':nom' => $name,':email' => $email,':phone' =>$phone != '' ? $phone : null]);
        header('Location: clients.php');
        exit;
}
}
?>