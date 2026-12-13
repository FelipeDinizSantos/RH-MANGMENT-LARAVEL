<?php

it('deve permitir que um usuário admin visualize a página dos usuário do RH', function () {
    $usuario = criarUsuarioAdmin();
    auth()->loginUsingId($usuario->id);

    $response = $this->get('/rh-users');

    expect($response->status())->toBe(200);
    expect($response->content())->toContain('Colaboradores dos Recursos Humanos');
});

it('não deve permitir que um usuário convidado acesse a página home', function () {
    $response = $this->get('/home')->assertRedirect('/login');
    expect($response->status())->toBe(302);
});

it('não deve permitir que um usuário logado acesse a página de login novamente', function () {
    $usuario = criarUsuarioAdmin();
    auth()->loginUsingId($usuario->id);

    $response = $this->get('/login');
    expect($response->status())->toBe(302);
});

it('não deve permitir que um usuário logado acesse a página de recuperação de senha', function () {
    $usuario = criarUsuarioAdmin();
    auth()->loginUsingId($usuario->id);

    $response = $this->get('/forgot-password');
    expect($response->status())->toBe(302);
});