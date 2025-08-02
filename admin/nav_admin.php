<?php if (session_status() == PHP_SESSION_NONE) {
    session_start();
} ?>

<section class="header">
<a href="admin_dashboard.php" class="logo"><img src="img/logo1.png" alt="" class="logo"  >  </a>

    <nav class="navbar">
        <a href="admin.php">ajouter un produit</a>
        <a href="gestion_produit.php">gestion des produit</a>
        <a href="commande.php">commandes </a>
        <a href="reservations.php">Reservation</a>
        <a href="register.php"><span class="log"><i class="fa-solid fa-user" style=" margin-right: 10px; " ></i>Ajout admin</span></a>



        <?php
        if (isset($_SESSION['firstname_ad'])) {
            echo '<div class="dropdown">';
            echo '<div class="circle">';
            echo '<span class="initial">' . substr($_SESSION['firstname_ad'], 0, 1) . '</span>';
            echo '<i class="fas fa-chevron-down" style=" color: white; font-weight: 700; margin-left: 2px;" ></i>'; 
            echo '</div>';
            echo '<div class="dropdown-content">';
            echo '<a class="">' . $_SESSION['firstname_ad'] . '</a>';
            echo '<a href="contact.php"> <i class="fa-solid fa-envelope"  style=" margin-right: 10px; " ></i> Contact</a>';
            echo '<a href="logout.php" style=" background: #f1f1f1; color: var(--main-color); " > <i class="fa-solid fa-right-from-bracket"></i> Logout</a>';
            echo '</div>';
            echo '</div>';
        }
       else {
            echo '<a href="registre.php"><span class="log"><i class="fa-solid fa-user" style=" margin-right: 10px; " ></i>Ajout admin</span></a>';
        }
        ?>
    </nav>

    <div id="menu-btn" class="fas fa-bars"></div>
</section>