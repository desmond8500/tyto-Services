# Tyto Services — Laravel 13 et Vue 3

PHP 8.3+ avec extensions Laravel et PDO SQLite, Composer 2 et Node 24. Depuis ce dossier, copier .env.example vers .env puis exécuter les commandes suivantes.

```sh
composer install
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate
npm ci
npm run build
php artisan test
php artisan serve
```

Ouvrir http://127.0.0.1:8000. Pour développer, lancer aussi npm run dev. Le site est servi par Laravel via resources/views/welcome.blade.php. Le composant principal est resources/js/App.vue.

Le formulaire POST /devis enregistre les demandes dans demandes_devis. Consulter les 20 dernières sur le serveur avec php artisan tyto:devis. Aucun envoi automatique de courriel. Les liens directs WhatsApp, téléphone et e-mail restent disponibles.

En production, configurer APP_URL, APP_ENV=production, APP_DEBUG=false, HTTPS et une base persistante. Pointer le serveur uniquement vers public/. Garder .env et la base hors accès web. Restreindre l’accès aux demandes et définir leur durée de conservation.

La commande facultative npm run preview:build produit un aperçu statique dans ../dist (dossier remplacé à chaque compilation). Y copier public/logo.webp et public/camera.webp. Cet aperçu utilise WhatsApp sans stockage.
