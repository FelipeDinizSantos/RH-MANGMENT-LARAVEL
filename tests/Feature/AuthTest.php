<?php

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