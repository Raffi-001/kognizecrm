<?php

declare(strict_types=1);

describe('Legal pages', function () {
    it('displays the terms of service page', function () {
        $response = $this->get('/terms-of-service');

        $response->assertStatus(200);
        $response->assertSee('Terms of Service');
    });

    it('displays the privacy policy page', function () {
        $response = $this->get('/privacy-policy');

        $response->assertStatus(200);
        $response->assertSee('Privacy Policy');
    });
});

describe('Documentation pages', function () {
    it('displays the documentation index', function () {
        $response = $this->get('/documentation');

        $response->assertStatus(200);
        $response->assertSee('Documentation');
    });

    it('returns 404 for non-existent documentation page', function () {
        $response = $this->get('/documentation/non-existent-page');

        $response->assertStatus(404);
    });

    it('can search documentation', function () {
        $response = $this->get('/documentation/search?query=test');

        $response->assertStatus(200);
    });
});

describe('Community redirects', function () {
    it('redirects to discord', function () {
        config(['services.discord.invite_url' => 'https://discord.gg/example']);

        $response = $this->get('/discord');

        $response->assertRedirect('https://discord.gg/example');
    });
});
