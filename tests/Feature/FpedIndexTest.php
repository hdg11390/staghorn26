<?php

use App\Models\Fped;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;

uses(RefreshDatabase::class);

it('can toggle fped active status', function () {
    $user = User::factory()->create();
    $fped = Fped::create([
        'callName' => 'Test Female',
        'regName' => 'Test Female Registered',
        'sire' => 'Sire',
        'dame' => 'Dame',
        'is_active' => true,
    ]);

    $this->actingAs($user);

    Volt::test('pages.fped.index')
        ->call('toggleActive', $fped->id)
        ->assertOk();

    expect($fped->fresh()->is_active)->toBeFalse();

    Volt::test('pages.fped.index')
        ->call('toggleActive', $fped->id)
        ->assertOk();

    expect($fped->fresh()->is_active)->toBeTrue();
});

it('can search fpeds', function () {
    $user = User::factory()->create();
    Fped::create([
        'callName' => 'Alice',
        'regName' => 'Alice Reg',
        'sire' => 'Sire',
        'dame' => 'Dame',
    ]);
    Fped::create([
        'callName' => 'Bob',
        'regName' => 'Bob Reg',
        'sire' => 'Sire',
        'dame' => 'Dame',
    ]);

    $this->actingAs($user);

    Volt::test('pages.fped.index')
        ->set('search', 'Alice')
        ->assertSee('Alice')
        ->assertDontSee('Bob');
});
