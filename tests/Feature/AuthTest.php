<?php

it('deve retornar a tela de login quando o usuário não estiver autenticado', function () {
    $resultado = $this->get('/')->assertRedirect('/login');

    expect($resultado->status())->toBe(302);
    
    expect($this->get('/login')->status())->toBe(200);

    expect($this->get('/login')->content())->toContain('Esqueceu a sua senha?');
});