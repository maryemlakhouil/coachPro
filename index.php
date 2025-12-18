<?php
// index.php
session_start();
?>
<!-- La Partie Front End -->

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>CoachPro | Trouvez votre coach sportif</title>

        <!-- Tailwind CDN -->
        <script src="https://cdn.tailwindcss.com"></script>

        <!-- Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Fonts & Custom Style -->
        <style>

         /* importe la police "Inter" */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * { 
            font-family: 'Inter', sans-serif; 
        }

        .gradient-bg {
            background: linear-gradient(135deg, #3E54AC 0%, #AD7BE9 100%);
        }
        .gradient-text {
            background: linear-gradient(135deg, #3E54AC 0%, #AD7BE9 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        </style>
    </head>

    <body class="bg-gray-50">

    <!--navbar -->
    <nav class="bg-white shadow fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            
            <!-- Logo -->
            <div class="flex items-center gap-3">
            <span class="text-2xl font-bold gradient-text">CoachPro</span>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-8">
            <a href="#accueil" class="text-gray-700 hover:text-purple-600">Accueil</a>
            <a href="./sportif/dashbord.php" class="text-gray-700 hover:text-purple-600">Sportifs</a>
            <a href="./coach/dashbord.php" class="text-gray-700 hover:text-purple-600">Coachs</a>

           <?php if (!isset($_SESSION['user_id'])): ?>
                <a href="auth/login.php" class="text-purple-600 font-medium">Connexion</a>
                <a href="auth/register.php" class="gradient-bg text-white px-5 py-2 rounded-lg">Inscription</a>
            <?php else: ?>
                <a href="auth/logout.php" class="text-red-500">Déconnexion</a>
            <?php endif; ?>


        </div>
    </nav>

    <!-- HERO  -->
    <section id="accueil" class="pt-32 pb-20">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">

            <!-- Text -->
            <div>
            <h1 class="text-5xl font-bold mb-6">
                Trouvez le coach sportif
                <span class="gradient-text">idéal</span>
            </h1>
            <p class="text-xl text-gray-600 mb-8">
                Football, fitness, natation, arts martiaux…  
                Réservez vos séances avec des coachs certifiés.
            </p>

            <div class="flex gap-4">
                <a href="auth/register.php" class="gradient-bg text-white px-8 py-4 rounded-lg font-semibold">
                Commencer
                </a>
                <a href="#coachs" class="border-2 border-purple-600 text-purple-600 px-8 py-4 rounded-lg">
                Voir les coachs
                </a>
            </div>
            </div>

            <!-- Image -->
            <div>
            <img src="./images/image2.jpg" class="rounded-3xl shadow-xl">
            </div>
        </div>
    </section>

    <!--  SPORTS  -->

    <section id="sports" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-4xl font-bold mb-12">Disciplines disponibles</h2>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            <?php
            $sports = ['Football','Tennis','Natation','Athlétisme','Combat','Fitness'];
            foreach ($sports as $sport):
            ?>
            <div class="bg-gray-50 p-6 rounded-2xl card-hover">
                <i class="fas fa-dumbbell text-3xl text-purple-600 mb-3"></i>
                <h3 class="font-semibold"><?= $sport ?></h3>
            </div>
            <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!--  Partie des coaches -->
    <section id="coachs" class="py-20 bg-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-4xl font-bold text-center mb-12">Nos coachs</h2>

        <div class="grid md:grid-cols-3 gap-8">
        <!-- Card -->
        <div class="bg-white rounded-2xl shadow card-hover overflow-hidden">
            <img src="https://images.unsplash.com/photo-1567013127542-490d757e51fc?w=400"
                class="h-64 w-full object-cover">
            <div class="p-6">
            <h3 class="font-bold text-xl">Mohamed Alami</h3>
            <p class="text-purple-600">Football & Fitness</p>
            <button class="mt-4 w-full gradient-bg text-white py-3 rounded-lg">
                Réserver
            </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow card-hover overflow-hidden">
            <img src="https://images.unsplash.com/photo-1567013127542-490d757e51fc?w=400"
                class="h-64 w-full object-cover">
            <div class="p-6">
            <h3 class="font-bold text-xl">Mohamed Alami</h3>
            <p class="text-purple-600">Football & Fitness</p>
            <button class="mt-4 w-full gradient-bg text-white py-3 rounded-lg">
                Réserver
            </button>
            </div>
        </div>

        <!-- dupliquer dynamiquement -->
        </div>
    </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-gray-900 text-white py-10 text-center">
    <p class="text-gray-400">© 2024 CoachPro — Plateforme de réservation sportive</p>
    </footer>

    </body>
</html>
