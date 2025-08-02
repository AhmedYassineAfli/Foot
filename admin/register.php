<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../register.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname_ad'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $telephone = $_POST['telephone'];

    try {
        // Vérifier si l'email existe déjà
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM adminn WHERE email = ?");
        $checkStmt->execute([$email]);
        $count = $checkStmt->fetchColumn();

        if ($count > 0) {
            $_SESSION['error'] = "Cet email est déjà utilisé.";
        } else {
            // Insérer le nouvel admin
            $stmt = $conn->prepare("INSERT INTO adminn (firstname_ad, lastname, email, password, telephone) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$firstname, $lastname, $email, $password, $telephone]);
            $_SESSION['success'] = "Administrateur ajouté avec succès.";
        }
    } catch(PDOException $e) {
        $_SESSION['error'] = "Erreur: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Administrateur - Urbain_foot</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="stylenav.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: url('../img/bernabeu.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            border-color: #ff7831;
            outline: none;
        }

        .btn {
            background: #ff7831;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.2em;
            cursor: pointer;
            transition: background 0.3s;
            width: 100%;
            max-width: 300px;
            margin: 0 auto;
            display: block;
        }

        .btn:hover {
            background: #e65c1f;
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 15px;
            }

            h1 {
                font-size: 2em;
            }
        }
    </style>
</head>
<body>
    <?php include 'nav_admin.php'; ?>

    <div class="container">
        <h1>Ajouter un Administrateur</h1>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php 
                echo $_SESSION['success'];
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php 
                echo $_SESSION['error'];
                unset($_SESSION['error']);
                ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="firstname_ad">Prénom :</label>
                <input type="text" id="firstname_ad" name="firstname_ad" required pattern="^[A-Za-zÀ-ÿ' -]{2,30}$" title="Le prénom doit contenir uniquement des lettres, espaces ou tirets (2 à 30 caractères)">
            </div>
            <div class="form-group">
                <label for="lastname">Nom :</label>
                <input type="text" id="lastname" name="lastname" required pattern="^[A-Za-zÀ-ÿ' -]{2,30}$" title="Le nom doit contenir uniquement des lettres, espaces ou tirets (2 à 30 caractères)">
            </div>
            <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" title="Veuillez entrer une adresse email valide">
            </div>
            <div class="form-group">
                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" required
                       pattern="^[A-Za-zÀ-ÿ' -].{8,}$"
                       title="Au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial">
            </div>
            <div class="form-group">
                <label for="telephone">Téléphone :</label>
                <input type="tel" id="telephone" name="telephone" required pattern="^[0-9]{8}$" title="Le numéro doit contenir exactement 8 chiffres">
            </div>
            <button type="submit" class="btn" name="ajouter_admin">Ajouter l'administrateur</button>
        </form>
    </div>
</body>
</html> 