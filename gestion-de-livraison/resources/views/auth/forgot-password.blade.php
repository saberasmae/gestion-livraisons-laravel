<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Récupération de mot de passe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'gradient': 'gradient 3s ease infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'shimmer': 'shimmer 0.5s ease-out'
                    },
                    keyframes: {
                        gradient: {
                            '0%, 100%': { 'background-position': '0% 50%' },
                            '50%': { 'background-position': '100% 50%' }
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px) rotate(0deg)' },
                            '50%': { transform: 'translateY(-20px) rotate(180deg)' }
                        },
                        shimmer: {
                            '0%': { left: '-100%' },
                            '100%': { left: '100%' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .bg-gradient-purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .bg-gradient-animated {
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb, #f5576c);
            background-size: 300% 100%;
        }
        
        .backdrop-blur-glass {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .btn-shimmer::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-shimmer:hover::before {
            left: 100%;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-purple font-sans flex items-center justify-center p-5">
    <!-- Formes flottantes -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-1/5 left-1/12 w-15 h-15 bg-indigo-500 rounded-full opacity-10 animate-float"></div>
        <div class="absolute top-3/5 right-1/6 w-10 h-10 bg-purple-600 rounded-full opacity-10 animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute bottom-1/5 left-1/5 w-8 h-8 bg-pink-400 rounded-full opacity-10 animate-float" style="animation-delay: 4s;"></div>
    </div>

    <!-- Container principal -->
    <div class="backdrop-blur-glass rounded-3xl shadow-2xl p-10 w-full max-w-md border border-white/20 relative overflow-hidden">
        <!-- Bordure animée -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-animated animate-gradient"></div>
        
        <!-- Header -->
        <div class="text-center mb-8">
            <!-- Icône -->
            <div class="w-15 h-15 bg-gradient-purple rounded-full flex items-center justify-center mx-auto mb-5 shadow-lg shadow-indigo-500/30">
                <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                </svg>
            </div>
            
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Mot de passe oublié ?</h1>
            <p class="text-sm text-gray-600 leading-relaxed">
                Aucun problème. Indiquez-nous votre adresse e-mail et nous vous enverrons un lien de réinitialisation de mot de passe qui vous permettra d'en choisir un nouveau.
            </p>
        </div>

        <!-- Message de statut -->
        <div id="statusMessage" class="hidden bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-5 text-sm">
            Un lien de réinitialisation a été envoyé à votre adresse e-mail.
        </div>

        <!-- Formulaire -->
        <form id="resetForm" class="space-y-6">
            <div class="space-y-2">
                <label for="email" class="block text-sm font-semibold text-gray-800">
                    Adresse e-mail
                </label>
                <div class="form-group-animated transition-transform duration-300">
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl text-base bg-white transition-all duration-300 outline-none focus:border-indigo-500 focus:shadow-lg focus:shadow-indigo-500/10 focus:-translate-y-0.5 hover:border-gray-300" 
                        required 
                        autofocus
                        placeholder="votre@email.com"
                    >
                </div>
                <div id="emailError" class="hidden bg-red-100 border border-red-200 text-red-600 px-3 py-2 rounded-md text-xs">
                    Veuillez saisir une adresse e-mail valide.
                </div>
            </div>

            <button 
                type="submit" 
                class="w-full btn-gradient btn-shimmer text-white border-none py-3.5 px-5 rounded-xl text-base font-semibold cursor-pointer transition-all duration-300 relative overflow-hidden hover:-translate-y-0.5 hover:shadow-xl hover:shadow-indigo-500/40 active:translate-y-0"
            >
                Envoyer le lien de réinitialisation
            </button>
        </form>

        <!-- Lien retour -->
        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-indigo-500 hover:text-purple-600 text-sm font-medium transition-colors duration-300 hover:underline">
                ← Retour à la connexion
            </a>
            
        </div>
    </div>

    <script>
        // Simulation du comportement du formulaire
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const emailError = document.getElementById('emailError');
            const statusMessage = document.getElementById('statusMessage');
            
            // Validation simple de l'email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (!emailRegex.test(email)) {
                emailError.classList.remove('hidden');
                return;
            } else {
                emailError.classList.add('hidden');
            }
            
            // Simulation de l'envoi
            const submitBtn = document.querySelector('button[type="submit"]');
            submitBtn.innerHTML = 'Envoi en cours...';
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75');
            
            setTimeout(() => {
                statusMessage.classList.remove('hidden');
                submitBtn.innerHTML = 'Envoyer le lien de réinitialisation';
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75');
                document.getElementById('email').value = '';
            }, 2000);
        });
        

        
        // Animation au focus sur l'input
        document.getElementById('email').addEventListener('focus', function() {
            this.closest('.form-group-animated').style.transform = 'scale(1.02)';
        });
        
        document.getElementById('email').addEventListener('blur', function() {
            this.closest('.form-group-animated').style.transform = 'scale(1)';
        });
    </script>
</body>
</html>