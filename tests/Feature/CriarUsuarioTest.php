<?php

it('deve permitir que um adminstrador adicione um novo usuário RH', function () {
    $usuario = criarUsuarioAdmin();

    criarDepartamento('adminstração'); // id -> 1
    criarDepartamento('Recursos Humanos'); // id -> 2

    $response = $this->post('/login', [
        'email' => $usuario->email,
        'password' => '123'
    ])->assertRedirect('/home');

    expect($response->status())->toBe(302);

    $response = $this->post('/rh-users/create-colaborator', [
        'name' => 'Usuário RH 01',
        'email' => 'rhUser@gmail.com',
        'select_department' => 2, // id do departamento do RH
        'address' => 'R.',
        'zip_code' => '123321',
        'city' => 'SP',
        'phone' => '1111111',
        'salary' => '1000.00',
        'admission_date' => '1111-11-11',
        'role' => 'rh',
        'permissions' => ['rh']
    ]);

    $this->assertDatabaseHas('users', [
        'name' => 'Usuário RH 01',
        'email' => 'rhUser@gmail.com',
        'role' => 'rh',
        'permissions' => json_encode(['rh'])
    ]);
});
