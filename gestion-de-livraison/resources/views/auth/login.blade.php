<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome CDN pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts - Poppins pour un look moderne -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Définition de la police pour tout le corps du document */
        body {
            font-family: 'Poppins', sans-serif;
        }
        /* Animation pour les champs de saisie */
        .input-focus-animation:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5); /* ring-blue-500 avec opacité */
            border-color: #3b82f6; /* blue-500 */
        }

        /* Animation pour le bouton de soumission */
        .button-hover-animation:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body class="bg-blue-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white bg-opacity-90 rounded-3xl shadow-2xl p-8 md:p-10 text-gray-800 space-y-8 transform transition-all duration-300 scale-95 md:scale-100">
        
        <!-- En-tête de la carte -->
        <div class="text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-2">Bienvenue !</h2>
            <p class="text-gray-600 text-lg">Connectez-vous à votre compte</p>
        </div>

        <!-- Formulaire de connexion -->
       <form method="POST" action="{{ route('login') }}" class="space-y-6">
    @csrf

    <!-- Champ Email -->
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
            <i class="fas fa-at mr-2 text-blue-500"></i>Adresse Email
        </label>
        <div class="relative">
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl placeholder-gray-400 text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-blue-500 input-focus-animation transition-all duration-200"
                placeholder="votre.email@exemple.com">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-envelope text-gray-400"></i>
            </div>
        </div>
        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600 text-sm" />
    </div>

    <!-- Champ Mot de passe -->
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
            <i class="fas fa-lock mr-2 text-blue-500"></i>Mot de passe
        </label>
        <div class="relative">
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl placeholder-gray-400 text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-blue-500 input-focus-animation transition-all duration-200"
                placeholder="••••••••">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-key text-gray-400"></i>
            </div>
        </div>
        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600 text-sm" />
    </div>

    <!-- Souvenir de moi + Mot de passe oublié -->
    <div class="flex items-center justify-between text-sm">
        <label for="remember_me" class="flex items-center cursor-pointer">
            <input id="remember_me" type="checkbox" name="remember"
                class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
            <span class="ml-2 text-gray-700">Se souvenir de moi</span>
        </label>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" 
               class="font-medium text-blue-600 hover:text-blue-800 hover:underline transition-colors duration-200">Mot de passe oublié ?</a>
        @endif
    </div>

    <!-- Bouton -->
    <div>
        <button type="submit"
            class="w-full bg-gradient-to-r from-blue-600 to-cyan-600 text-white font-bold py-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 ease-in-out button-hover-animation flex items-center justify-center space-x-2">
            <i class="fas fa-sign-in-alt"></i>
            <span>Se connecter</span>
        </button>
    </div>
 </form>


       
    </div>
</body>
</html>