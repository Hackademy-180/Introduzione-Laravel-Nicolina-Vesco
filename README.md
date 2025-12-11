<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).



Scaffolding- come un framework è strutturato tra cartelle file, le dipendenze devono trovarsi in punti specifici per funzionare, non spostare mai i file

Regole per lavorare in laravel:
Convention over Configuration: seguire le regole del framework è più importante della nostra implementazione

Memoria > Logica

cartella app- è prevista tutta la parte della logica del nostro appplicativo

cartella bootsrap- è una cartella che contiene le dipendeze per quanto riguardano le cache

cartella config-ci sono tutti i file che servono per la config del nostro porgetto

cartella database- andremo a gestire tutti i file dedicate a database, le migrations->dei file che serviranno per la configurazione delle tabelle del nostro database

cartella public-tutto quello che l'utente può vedere sul browser

cartella resources- ci sono tutte le risorse che possiamo utilizzare lato frontend, views->pagine del nostro sito

cartella routes- file più utilizzato web.php dentro al quale sono salvate tutte le nostre rotte, le richieste che potranno essere implementate

cartella storage - permette di storare dei file

.env uno dei file più importante, gestisce l'ambiente del lavoro, prestare molta attenzione

env.example è il clone di env ma non contiene valori, serve per riuscire a clonare, quindi si clona questo e si rinomina a .env e poi aggiungi i valori

gitignore - se inseriscono tutti i file che vogliamo che siano ignorati dal git push

artisan-assistente all'interno del progetto laravel, solo i laravel hanno artisan

composer.json- lista delle dipendenze che sono state instalate sul nostro progetto, tutte le librarie 
composer.lock- lista più dettagliata

vite.config- troviamo la configurazione del nostro builder->un applicativo che si occupa di prendere tutto il nostro codice front end e di compottarlo in un unico file minificato in modo che quando andiamo online dovrà vedere il nostro browser index.php

blade(cartella resources->views)->è una estensione tramite qualhe puoi scrivere html e php insieme