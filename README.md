# Adoção de animais

Site de adoção de animais e abrigos (Laravel 13, PHP 8.5, SQLite).

## Como correr

```
composer install
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate:fresh --seed
npm install && npm run build
php artisan serve
```

O ficheiro da base de dados (`database.sqlite`) não está no repositório.
Cria-se com os comandos acima.