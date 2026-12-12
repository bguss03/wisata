<?php

use App\Models\User;
use App\Models\Wisata;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    User::create([
        'name' => 'admin',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('admin'),
    ]);
});

test('user can login with valid credentials and receives jwt token', function (): void {
    $response = $this->postJson('/api/login', [
        'email' => 'admin@gmail.com',
        'password' => 'admin',
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'access_token',
            'token_type',
            'user' => ['id', 'name', 'email'],
            'expires_in',
        ])
        ->assertJsonPath('token_type', 'bearer')
        ->assertJsonPath('user.email', 'admin@gmail.com')
        ->assertJsonPath('expires_in', 86400);
});

test('login fails with invalid credentials', function (): void {
    $response = $this->postJson('/api/login', [
        'email' => 'admin@gmail.com',
        'password' => 'wrong-password',
    ]);

    $response->assertStatus(401)
        ->assertJson(['message' => 'Unauthorized']);
});

test('authenticated user can fetch user profile', function (): void {
    $this->postJson('/api/user-profile')
        ->assertStatus(401);

    $token = $this->postJson('/api/login', [
        'email' => 'admin@gmail.com',
        'password' => 'admin',
    ])->json('access_token');

    $this->app['auth']->forgetGuards();

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/user-profile')
        ->assertOk()
        ->assertJsonPath('email', 'admin@gmail.com')
        ->assertJsonPath('name', 'admin');
});

test('authenticated user can refresh jwt token', function (): void {
    $token = $this->postJson('/api/login', [
        'email' => 'admin@gmail.com',
        'password' => 'admin',
    ])->json('access_token');

    $response = $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/refresh');

    $response->assertOk()
        ->assertJsonStructure(['access_token', 'token_type', 'user', 'expires_in'])
        ->assertJsonPath('token_type', 'bearer');

    expect($response->json('access_token'))->not->toBe($token);
});

test('authenticated user can logout and token is invalidated', function (): void {
    $token = $this->postJson('/api/login', [
        'email' => 'admin@gmail.com',
        'password' => 'admin',
    ])->json('access_token');

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/logout')
        ->assertOk()
        ->assertJson(['message' => 'Successfully logged out']);

    $this->withHeader('Authorization', "Bearer {$token}")
        ->postJson('/api/user-profile')
        ->assertStatus(401);
});

test('wisata endpoints require authentication', function (): void {
    $this->getJson('/api/wisata')
        ->assertStatus(401);

    $this->postJson('/api/wisata', [
        'kota' => 'SEMARANG',
        'landmark' => 'LAWANG SEWU',
        'tarif' => '20000',
    ])->assertStatus(401);
});

test('authenticated user can perform full crud on wisata', function (): void {
    $token = $this->postJson('/api/login', [
        'email' => 'admin@gmail.com',
        'password' => 'admin',
    ])->json('access_token');

    $headers = ['Authorization' => "Bearer {$token}"];

    // Create
    $created = $this->withHeaders($headers)
        ->postJson('/api/wisata', [
            'kota' => 'SEMARANG',
            'landmark' => 'LAWANG SEWU',
            'tarif' => '20000',
        ])
        ->assertStatus(201)
        ->assertJsonPath('kota', 'SEMARANG')
        ->assertJsonPath('landmark', 'LAWANG SEWU');

    $id = $created->json('id_wisata');
    expect($id)->not->toBeNull();

    // Read all
    $this->withHeaders($headers)
        ->getJson('/api/wisata')
        ->assertOk()
        ->assertJsonCount(1);

    // Read one
    $this->withHeaders($headers)
        ->getJson("/api/wisata/{$id}")
        ->assertOk()
        ->assertJsonPath('landmark', 'LAWANG SEWU');

    // Update
    $this->withHeaders($headers)
        ->putJson("/api/wisata/{$id}", [
            'kota' => 'YOGYA',
            'landmark' => 'PRAMBANAN',
            'tarif' => '35000',
        ])
        ->assertOk()
        ->assertJsonPath('kota', 'YOGYA')
        ->assertJsonPath('landmark', 'PRAMBANAN');

    // Delete
    $this->withHeaders($headers)
        ->deleteJson("/api/wisata/{$id}")
        ->assertOk()
        ->assertSee('Deleted Successfully');

    expect(Wisata::find($id))->toBeNull();
});
