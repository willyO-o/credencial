<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/velzon/{file?}', function (string $file = 'index') {
    return view('velzon.' . $file);
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



Route::group(['prefix' => 'admin', 'namespace' => 'App\Http\Controllers\Admin'], function () {
    // Route::get('/dashboard', 'DashboardController@index');
    // Route::get('/users', 'UserController@index');

    Route::resource('personas', 'PersonaController');
    Route::post('/personas-listar', 'PersonaController@getAll')->name('personas.listar');

    Route::post('/personas-actualizar-foto/{id}', 'PersonaController@updatePhoto')->name('personas.actualizar.foto');
    Route::post('/persona-buscar', 'PersonaController@searchPersona')->name('persona.buscar');



    Route::resource('categorias', 'CategoriaController');

    Route::resource('inscripciones', 'InscripcionController');
    Route::post('/inscripciones-listar', 'InscripcionController@getAll')->name('inscripciones.listar');
    Route::post('/inscripciones-parametrico', 'InscripcionController@getParametrico')->name('inscripciones.param');

    Route::get('/pagos-inscripcion/{id}', 'InscripcionController@getPagosInscripcion')->name('pagos.inscripcion');

    Route::resource('pagos-mes-gestion', 'PagoMesGestionController');

    // persona-buscar

    Route::resource('sucursales', 'SucursalController');
    Route::post('/sucursales-listar', 'SucursalController@getAll')->name('sucursales.listar');
    Route::get('/sucursales-parametrico', 'SucursalController@getParametrico')->name('sucursales.param');




    Route::get('/tarjeta-control/{id}', 'PdfController@tarjetaControl')->name('tarjeta.control');
    Route::get('/credencial/{id}', 'PdfController@credencialInscripcion')->name('credencial');
    Route::get('/pagos-inscripcion-pdf/{id}', 'PdfController@pagosInscripcion')->name('pagos.inscripcion.pdf');

    Route::get('/reporte-seguimiento/{id}', 'PdfController@seguimiento')->name('reporte.seguimiento');


    Route::resource('seguimientos', 'ValoracionController');
    Route::post('/seguimientos-listar', 'ValoracionController@getAll')->name('seguimientos.listar');
    Route::get('/seguimientos-caracteristicas-atributo', 'ValoracionController@getCaracteristicasAtributo')->name('seguimientos.caracteristicas.atributo');


});
