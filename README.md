# Adoção de animais

Trabalho Prático 01 de Programação Web - Servidor I (CTeSP DWDM, ISLA).

- **Tema:** adoção de animais (animais e abrigos)
- **Autor:** Tiago Reis, número a22507469
- **Tecnologias:** Laravel 13, PHP 8.5, SQLite, Blade

Site público com a listagem de animais (filtro por espécie), o detalhe de cada animal
e a página de cada abrigo com os seus animais. Relação 1:N: um abrigo tem muitos animais.

## Como correr a partir de um clone

```
git clone https://github.com/tiagoreisfons-cloud/adocao-animais.git
cd adocao-animais
composer install
copy .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Abrir http://127.0.0.1:8000.

O ficheiro da base de dados (`database.sqlite`) e o `.env` não estão no repositório:
criam-se com os comandos acima.

## Declaração de uso de IA

Foi usada IA generativa (Claude) neste trabalho:

- para explicar conceitos e perceber erros (migrations, relações Eloquent, Blade);
- para rever o código;
- para gerar código de partes do projecto (migrations, modelos, seeders, controllers,
  views e CSS), que depois testei, li e adaptei ao tema, de acordo com o que o docente
  autorizou por email.