<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ColaboradorController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PainelGeralController;
use App\Http\Controllers\CadastroVeiculoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Recuperar_senhaController;
use App\Http\Controllers\loginController;
use App\Http\Middleware\LogadoMiddleware;
use App\Http\Middleware\AdminLogadoMiddleware;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\sem_acesso_testeController;
use App\Http\Controllers\configController;
use App\Http\Controllers\CadastroUsuarioController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/CadastroColaborador', [ColaboradorController::class, 'CadastroController'])->middleware(AdminLogadoMiddleware::class)->name('CadastroColaborador');
Route::get('/CadastroUsuario', [CadastroUsuarioController::class, 'CadastroController'])->name('CadastroUsuario')->middleware(AdminLogadoMiddleware::class);
Route::get('/Index', [IndexController::class, 'Index'])->middleware(LogadoMiddleware::class)->name('Index');
Route::get('/dashboard', [DashboardController::class, 'tabela_html'])->middleware(AdminLogadoMiddleware::class)->name('dashboard');
Route::get('/PainelGeral', [PainelGeralController::class, 'Painel_Geral'])->middleware(AdminLogadoMiddleware::class)->name('PainelGeral');
Route::get('/CadastroVeiculo', [CadastroVeiculoController::class, 'CadastroVeiculoController'])->middleware(AdminLogadoMiddleware::class)->name('CadastroVeiculo');
Route::get('/Home', [HomeController::class, 'Home'])->name('Home')->middleware(AdminLogadoMiddleware::class);
Route::get('/Recuperar_senha', [Recuperar_senhaController::class, 'Recuperar_senha'])->name('Recuperar_senha');
Route::get('config', [configController::class, 'configuracoes'])->name('config');
Route::get('/sem_acesso', [sem_acesso_testeController::class, 'sem_acesso_teste'])->name('sem_acesso_teste');
Route::get('/editar_usuario/{id}', [UsuarioController::class, 'editar_usuario'])->middleware(AdminLogadoMiddleware::class)->name('editar_usuario');
Route::get('/editar_colaborador/{id}', [PainelGeralController::class, 'editar_colaborador'])->middleware(AdminLogadoMiddleware::class)->name('editar_colaborador');
Route::get('/editar_veiculo/{id}', [CadastroVeiculoController::class, 'editar_veiculo'])->middleware(AdminLogadoMiddleware::class)->name('editar_veiculo');
Route::get('/Tabela_veiculo', [CadastroVeiculoController::class, 'Tabela'])->middleware(AdminLogadoMiddleware::class)->name('Tabela_veiculo');


//testes 
Route::get('/Login', [loginController::class, 'Login'])->name('Login');
Route::get('/Hometeste', [HomeController::class, 'home_teste'])->middleware(LogadoMiddleware::class)->name('Hometeste');

Route::get('/painel_teste', [AdminController::class, 'PainelGeral'])->middleware(AdminLogadoMiddleware::class)->name('PainelGeral');
Route::get('/cadastrar_usuario',[CadastroUsuarioController::class, 'cadastrar_usuario'])->middleware(AdminLogadoMiddleware::class)->name('cadastrar_usuario');
Route::get('/tabela_html',[UsuarioController::class,'tabela_html']);
Route::get('/tabela_teste', [UsuarioController::class,'tabela_teste'])->name('tabela_teste')->middleware(LogadoMiddleware::class);