<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
pest()->use(RefreshDatabase::class);

test('example', function () {
    $response = $this->post('/api/movies', [
        'title' => 'Example Movie',
        'description' => 'An example movie for testing',
        'release_date' => '2024-01-01',
        'length' => '120',
        'showtimes' => ['18:00', '20:00'],
    ]);

    $response->assertStatus(201)
             ->assertJsonStructure([
                 'id',
                 'title',
                 'description',
                 'release_date',
                 'length',
                 'showtimes',
                 'created_at',
                 'updated_at',
             ]);
});
