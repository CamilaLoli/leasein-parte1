<?php

namespace Tests\Feature;

use Database\Seeders\EquipoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipoApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(EquipoSeeder::class);
    }

    public function test_lista_todos_los_equipos(): void
    {
        $this->getJson('/api/equipos')->assertOk()->assertJsonCount(10);
    }

    public function test_separa_codigos_encontrados_y_no_encontrados(): void
    {
        $this->postJson('/api/validar-equipos', ['codigos' => ['EQ001', ' eq002 ', 'EQ999']])
            ->assertOk()
            ->assertExactJson([
                'encontrados' => ['EQ001', 'EQ002'],
                'no_encontrados' => ['EQ999'],
            ]);
    }

    public function test_rechaza_un_body_invalido(): void
    {
        $this->postJson('/api/validar-equipos', ['codigos' => 'EQ001'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('codigos');
    }
}