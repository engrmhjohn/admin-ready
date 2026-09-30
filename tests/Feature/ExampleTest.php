<?php

it('returns a redirect response from root', function () {
    $response = $this->get('/');

    $response->assertRedirect('/login');
});
