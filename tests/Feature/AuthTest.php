<?php

use App\Models\User;

function criaUsuarioAdmin()
{
    return User::create([
        'department_id' => 1,   // Administração
        'name' => 'Administrador',
        'email' => 'admin@rhmangnt.com',
        'email_verified_at' => now(),
        'password' => bcrypt('123'),
        'role' => 'admin',
        'permissions' => json_encode(['admin']),
    ]);
}

function criaUsuarioRH()
{
    return User::create([
        'department_id' => 2,   
        'name' => 'Colaborador RH',
        'email' => 'rh1@rhmangnt.com',
        'email_verified_at' => now(),
        'password' => bcrypt('123'),
        'role' => 'rh',
        'permissions' => json_encode(['rh']),
    ]);
}

function criaUsuarioColaborador()
{
    return User::create([
        'department_id' => 3,   
        'name' => 'Colaborador',
        'email' => 'worker1@rhmangnt.com',
        'email_verified_at' => now(),
        'password' => bcrypt('123'),
        'role' => 'colaborator',
        'permissions' => json_encode(['colaborator']),
    ]);
}

it('deve retornar a tela de login quando o usuário não estiver autenticado', function () {
    $response = $this->get('/')->assertRedirect('/login');

    expect($response->status())->toBe(302);

    expect($this->get('/login')->status())->toBe(200);

    expect($this->get('/login')->content())->toContain('Esqueceu a sua senha?');
});

it('deve retornar a tela para recuperação de senha', function () {
    $response = $this->get('/forgot-password');

    expect($response->status())
        ->toBe(200)
        ->and($response->content())
        ->toContain('Já sei a minha senha?');
});

it('deve possibilitar o usuário fazer login em um perfil de administrador com sucesso', function () {
    $usuario = criaUsuarioAdmin();

    $response = $this->post('/login', [
        'email' => $usuario->email,
        'password' => '123'
    ])->assertRedirect('/home');

    expect($response->status())->toBe(302);
});

it('deve possibilitar o usuário fazer login em um perfil de RH com sucesso', function () {
    $usuario = criaUsuarioRH();

    $response = $this->post('/login', [
        'email' => $usuario->email,
        'password' => '123'
    ])->assertRedirect('/home');
    
    expect($response->status())->toBe(302);

    expect($this->get('/rh-users/management/home')->status())->tobe(200);
});

it('deve possibilitar o usuário fazer login em um perfil de colaborador com sucesso', function () {
    $usuario = criaUsuarioColaborador();

    $response = $this->post('/login', [
        'email' => $usuario->email,
        'password' => '123'
    ])->assertRedirect('/home');

    expect($response->status())->toBe(302);
    expect($this->get('/departmens')->status())->not->toBe(200);
});