# Information System Strategic Planning

This is a project of DOST to manage all IS.

## Tech stack

-   Laravel 10
-   Vue
-   Jetstream Inertia
-   Tailwind css

## Prerequisites

- Install [Xampp](https://www.apachefriends.org/download.html)
- PHP version must be >= 8.0
- Install [VS Code](https://code.visualstudio.com/Download)
- Install [Composer](https://getcomposer.org/download/)
- Install [Node](https://nodejs.org/en/) (Recommended latest version)
- Install [Postman](https://www.postman.com/downloads/)
- Refer to this documentation of Laravel: https://laravel.com/docs/9.x/installation

## Setup Visual Studio code

- Laravel Blade Snippets
- Laravel Snippets
- Prettier - code formatter

## Setup Local Environment

- Clone the project
- Go to the project path/directory
- Run in terminal

```bash
composer install
```
- Ask your mentor for a .sql file and import it in the phpyadmin panel
- Ask your mentor for an .env file
- Add APP_KEY
- Run in terminal

```bash
php artisan migrate
php artisan key:generate
php artisan storage:link
php artisan optimize
npm install
npm run dev
npm run watch
```
- To run the system locally
```bash
php artisan serve
```

## Git 
-   type: git config --global user.email "you@example.com" // Type your email inside the String 
-   type: git config --global user.name "Your Name" // Type you user name inside the string
-   type: git status // To see all the changes you make (text must be red)
-   type: git add . // Add your changes
-   type: git status // check if the changes is added (text must be green)
-   type: git commit -m " " //Type the messege inside the string 
-   type: git push origin development // it push your changes in the github 

## Contributor

-   Stephen
-   Terrence
-   Aaron
"# dost-isspv" 
