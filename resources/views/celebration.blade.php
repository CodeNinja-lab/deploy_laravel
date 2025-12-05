<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🚀 Mon Premier Déploiement !</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: white;
        }
        
        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            max-width: 800px;
            animation: fadeIn 1s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        h2 {
            font-size: 2rem;
            margin-bottom: 30px;
            font-weight: 300;
        }
        
        .success-message {
            background: rgba(255, 255, 255, 0.2);
            padding: 30px;
            border-radius: 15px;
            margin: 30px 0;
            font-size: 1.3rem;
            line-height: 1.8;
        }
        
        .info-box {
            background: rgba(255, 255, 255, 0.15);
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: left;
        }
        
        .info-box h3 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: #ffd700;
        }
        
        .info-box ul {
            list-style: none;
            padding-left: 0;
        }
        
        .info-box li {
            padding: 8px 0;
            font-size: 1rem;
        }
        
        .info-box li::before {
            content: "✓ ";
            color: #4ade80;
            font-weight: bold;
            margin-right: 10px;
        }
        
        .emoji {
            font-size: 4rem;
            margin: 20px 0;
            display: inline-block;
            animation: rotate 3s infinite;
        }
        
        @keyframes rotate {
            0%, 100% {
                transform: rotate(0deg);
            }
            50% {
                transform: rotate(360deg);
            }
        }
        
        .footer {
            margin-top: 40px;
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .laravel-badge {
            display: inline-block;
            background: #ff2d20;
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: bold;
            margin: 20px 0;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎉 FÉLICITATIONS ! 🎉</h1>
        <h2>Votre premier déploiement se passe bien !</h2>
        
        <div class="emoji">🚀</div>
        
        <div class="success-message">
            <p><strong>Bravo</strong>, vous venez de franchir une étape importante ! 🎯</p>
            <p>Votre application Laravel est maintenant <strong>EN LIGNE</strong> et accessible depuis Internet !</p>
        </div>
        
        <div class="laravel-badge">
            Laravel 12 - Powered by PHP
        </div>
        
        <div class="info-box">
            <h3>📊 Ce qui est configuré :</h3>
            <ul>
                <li>Serveur AWS avec Linux</li>
                <li>Nginx comme serveur web</li>
                <li>PHP 8.2+ installé</li>
                <li>Composer pour les dépendances</li>
                <li>Base de données SQLite (simple et efficace)</li>
            </ul>
        </div>
        
        <div class="info-box">
            <h3>🎓 Vous avez appris :</h3>
            <ul>
                <li>Préparer une application pour la production</li>
                <li>Utiliser Git pour le déploiement</li>
                <li>Configurer Nginx</li>
                <li>Gérer les variables d'environnement</li>
                <li>Déployer sur un serveur distant</li>
            </ul>
        </div>
        
        <div class="success-message" style="background: rgba(255, 215, 0, 0.2);">
            <p style="font-size: 1.5rem;">💪 Vous êtes maintenant un(e) développeur(se) qui sait déployer ! 💪</p>
        </div>
        
        <div class="footer">
            <p>🌍 Accessible depuis : http://15.237.185.178</p>
            <p>⏰ Déployé le : {{ now()->format('d/m/Y à H:i') }}</p>
        </div>
    </div>
</body>
</html>
