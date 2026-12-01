<?php

use App\Models\User;
use Database\Seeders\RolSeeder;

beforeEach(fn () => $this->seed(RolSeeder::class));

test('los ajustes de portada y acceso muestran el logo completo y mantienen la verificacion publica', function () {
    $logo = asset('img/cocosoft-logo.png');
    $respuesta = $this->get(route('home'))->assertOk()->assertSee($logo, false);
    expect(substr_count($respuesta->getContent(), 'Verificar constancia'))->toBe(1);
    expect(is_file(public_path('img/cocosoft-logo.png')))->toBeTrue();

    $this->get(route('login'))->assertOk()->assertSee($logo, false)
        ->assertSee('name="correo"', false)->assertDontSee('name="identificador"', false);
    $this->get(route('register'))->assertOk()->assertSee($logo, false);
    $this->get(route('constancias.verificar.formulario'))->assertOk()->assertSee($logo, false);
});

test('el logo completo aparece en los paneles de ambos roles', function () {
    $logo = asset('img/cocosoft-logo.png');
    $this->actingAs(User::factory()->create())->get(route('alumno.panel'))->assertOk()->assertSee($logo, false);
    $this->actingAs(User::factory()->coordinador()->create())->get(route('coordinador.panel'))->assertOk()->assertSee($logo, false);
});
