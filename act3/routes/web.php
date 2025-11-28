<?php


use Illuminate\Support\Facades\Route;

use App\Models\Disco;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/insertar', function () {
    $disco = new Disco();
    $disco->genero = 'Rap';
    $disco->autor = 'Santa fe Klan';
    $disco->album = ' Bendecido';
    $disco->paginas = 96;
    $disco->precio = 150.50;
    $disco->disponible = true;
    
    $disco->save();

    return $disco;
});

Route::get('/buscar', function () {

    $disco = Disco::find(1);
    return $disco;
});

Route::get('/actualizar', function () {

    $disco = Disco::where('genero', 'Rap')->first();

    if($disco) {
        $disco->precio = 5000.00;
        $disco->save();
    }

    return $disco;
});

Route::get('/borrar', function () {

    $disco = Disco::find(1);
    
    if($disco) {
        $disco->delete();
        return "El disco se elimino correctamente";
    } else {
        return "No se encontró el disco";
    }
});

Route::get('/todos', function () {
    $disco = Disco::all();
    return $disco;
});