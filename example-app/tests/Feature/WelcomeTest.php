<?php

use Inertia\Testing\AssertableInertia as Assert;

test('welcome page renders', function () {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('laravelVersion'));
});
