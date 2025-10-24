<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full bg-gradient-to-br from-indigo-50 via-white to-cyan-50">
    <div class="flex min-h-screen items-center justify-center px-4">
        <div class="w-full max-w-sm space-y-6">
            <div class="text-center">
                <div class="mx-auto h-14 w-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center mb-4 shadow-lg">
                    <svg class="h-7 w-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-1">Réinitialiser</h2>
                <p class="text-sm text-gray-600">Entrez vos nouvelles infos</p>
            </div>

            <div class="bg-white/80 backdrop-blur-sm rounded-xl shadow-lg p-6 border border-white/20">
                <form class="space-y-4" method="POST" action="#">
                    <input type="hidden" name="token" value="reset-token">

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                        <input id="email" name="email" type="email" required autofocus 
                               class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white/60" 
                               placeholder="exemple@email.com">
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Nouveau mot de passe</label>
                        <input id="password" name="password" type="password" required 
                               class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white/60" 
                               placeholder="••••••••">
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">Confirmer</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required 
                               class="w-full px-3 py-2.5 border border-gray-200 rounded-lg text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white/60" 
                               placeholder="••••••••">
                    </div>

                    <!-- Submit -->
                    <button type="submit" 
                            class="w-full py-2.5 px-4 text-sm font-semibold text-white bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-md hover:from-indigo-700 hover:to-purple-700 transition-all duration-200">
                        Réinitialiser
                    </button>

                    <div class="text-center pt-2">
                        <a href="#" class="text-xs text-indigo-600 hover:text-indigo-500 font-medium">← Retour à la connexion</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
