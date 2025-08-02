<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../register.php');
    exit();
}


if (isset($_POST['ajouter_produit'])) {
    // Récupérer les données du formulaire
    $nom_produit = $_POST['nom_produit'];
    $prix = $_POST['prix'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $type = $_POST['type'];

    if (isset($_FILES['photo'])) {
        $photo = $_FILES['photo'];

        // Déplacer le fichier vers le dossier d'images
        $target_file = basename($photo['name']);
        move_uploaded_file($photo['tmp_name'], $target_file);

        // Enregistrer le produit dans la base de données
        try {
            $connection = new PDO('mysql:host=localhost;dbname=urbain_db', 'root', '');
            $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $query = "INSERT INTO product (nom_produit, prix, description, photo, category, type) VALUES (:nom_produit, :prix, :description, :photo, :category, :type)";
            $stmt = $connection->prepare($query);
            $stmt->bindParam(':nom_produit', $nom_produit);
            $stmt->bindParam(':prix', $prix);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':photo', $target_file);
            $stmt->bindParam(':category', $category);
            $stmt->bindParam(':type', $type);
            $stmt->execute();

            // Rediriger vers la page de succès ou une autre page d'administration
            header('Location: admin_success.php');
            exit();
        } catch (PDOException $e) {
            echo 'Erreur de connexion à la base de données : ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Produit - Urbain Store</title>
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

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        /* Style personnalisé pour l'input file */
        .form-group .file-input-container {
            position: relative;
            overflow: hidden;
            display: inline-block;
            width: 100%;
        }

        .form-group .file-input-container input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
            z-index: 2;
        }

        .form-group .file-input-container .file-input-trigger {
            display: block;
            background: #f8f9fa;
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            color: #666;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-group .file-input-container:hover .file-input-trigger {
            background: #fff;
            border-color: #ff7831;
            color: #ff7831;
        }

        .form-group .file-input-container .file-input-trigger i {
            font-size: 2em;
            margin-bottom: 10px;
            color: #ff7831;
        }

        .form-group .file-input-container .file-name {
            margin-top: 10px;
            font-size: 0.9em;
            color: #666;
            text-align: center;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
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
        <h1>Ajouter un Produit</h1>

        <form action="admin.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nom_produit">Nom du produit:</label>
                <input type="text" id="nom_produit" name="nom_produit" required>
            </div>

            <div class="form-group">
                <label for="prix">Prix:</label>
                <input type="number" id="prix" name="prix" required>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" required></textarea>
            </div>

            <div class="form-group">
                <label for="category">Catégorie:</label>
                <select id="category" name="category" required>
                    <option value="adultes">Adultes</option>
                    <option value="enfants">Enfants</option>
                </select>
            </div>

            <div class="form-group">
                <label for="type">Type de produit:</label>
                <select id="type" name="type" required>
                    <option value="ballon">Ballon</option>
                    <option value="tenue">Tenue</option>
                    <option value="gant">Gant</option>
                    <option value="chaussure">Chaussure</option>
                    <option value="sac">Sac</option>
                    <option value="protege">Protège</option>
                    <option value="autre">Autre</option>
                </select>
            </div>

            <div class="form-group">
                <label for="photo">Photo:</label>
                <div class="file-input-container">
                    <input type="file" id="photo" name="photo" required accept="image/*">
                    <div class="file-input-trigger">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <div>Glissez et déposez votre image ici</div>
                        <div>ou</div>
                        <div style="color: #ff7831;">Cliquez pour choisir un fichier</div>
                    </div>
                    <div class="file-name"></div>
                </div>
            </div>

            <button type="submit" class="btn" name="ajouter_produit">Ajouter le produit</button>
        </form>
    </div>

    <script>
        let menu = document.querySelector('#menu-btn');
        let navbar = document.querySelector('.header .navbar');

        menu.onclick = () => {
            menu.classList.toggle('fa-times');
            navbar.classList.toggle('active');
        };

        window.onscroll = () => {
            menu.classList.remove('fa-times');
            navbar.classList.remove('active');
        };

        // Nouveau script pour l'affichage du nom du fichier
        document.getElementById('photo').addEventListener('change', function(e) {
            let fileName = e.target.files[0] ? e.target.files[0].name : 'Aucun fichier sélectionné';
            let fileNameDisplay = this.closest('.file-input-container').querySelector('.file-name');
            fileNameDisplay.textContent = fileName;
            
            if (e.target.files[0]) {
                fileNameDisplay.style.color = '#155724';
                this.closest('.file-input-container').querySelector('.file-input-trigger').style.borderColor = '#ff7831';
            }
        });
    </script>
</body>
</html>
