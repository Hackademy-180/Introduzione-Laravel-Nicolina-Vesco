<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// '/' - uri: uniform resource  identifier
// get, post, put, delete accettano callback
// view: buil in function che va alla ricerca della vista specificata nelle tonde

Route::get("/chi-siamo", function(){
    $names=["Matteo", "Maurizio", "Leo"];
    // passare il contenuto della variabile ad una vista, non l avriabile stessa si passsa come secondo parametro della funzione view con un array chiave valore
    return view("chi-siamo", ["names"=>$names]); //si ggiunge nelle tonde nome del file creato. La chiave dell'array chiave valore diventa una variabile sulla vista ritornata


});

Route::get("/lavora-con-noi", function(){
    $jobs=["Front-end", "Back-end", "Full-stack"];
    return view("lavora-con-noi", ["jobs"=>$jobs]);

});