<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Livraison</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Header -->
    <header class="bg-white shadow-md">
        <div class="container mx-auto flex justify-center items-center py-4 px-6">
            <h1 class="text-2xl font-bold text-indigo-600">
                <i class="fa-solid fa-truck-fast mr-2"></i>Gestion Livraison
            </h1>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="text-center py-20 bg-gradient-to-r from-indigo-500 to-purple-600 text-white">
        <h2 class="text-4xl font-bold mb-4">Simplifiez votre gestion de livraison</h2>
        <p class="text-lg mb-6">Suivez vos colis, gérez vos livreurs et optimisez vos opérations en un seul endroit.</p>
        
        <!-- Bouton vers Login -->
        <a href="{{ route('login') }}" 
           class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold shadow hover:bg-gray-100">
            <i class="fa-solid fa-right-to-bracket mr-2"></i> Se connecter
        </a>
    </section>

    <!-- Features Section -->
    <section class="py-16 container mx-auto px-6 grid md:grid-cols-3 gap-10 text-center">
        <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
            <i class="fa-solid fa-box text-indigo-600 text-4xl mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">Suivi des Colis</h3>
            <p class="text-gray-600">Suivez vos expéditions en temps réel et informez vos clients rapidement.</p>
        </div>
        <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
            <i class="fa-solid fa-users text-indigo-600 text-4xl mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">Gestion des Livreurs</h3>
            <p class="text-gray-600">Attribuez des missions, planifiez les horaires et optimisez vos équipes.</p>
        </div>
        <div class="p-6 bg-white shadow rounded-lg hover:shadow-lg transition">
            <i class="fa-solid fa-chart-line text-indigo-600 text-4xl mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">Rapports & Statistiques</h3>
            <p class="text-gray-600">Analysez vos performances et optimisez vos coûts de livraison.</p>
        </div>
    </section>

    <!-- Footer -->
   <footer class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-6 mt-10">
    <div class="container mx-auto text-center">
        <p>&copy; {{ date('Y') }} Gestion Livraison. Tous droits réservés.</p>
    </div>
</footer>


</body>
</html>
