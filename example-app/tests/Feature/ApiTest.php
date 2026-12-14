<?php

test('api version endpoint returns laravel version', function () {
    $this->getJson('/api/version')
        ->assertOk()
        ->assertJsonStructure(['laravel']);
});
