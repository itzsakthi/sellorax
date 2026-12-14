<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_all_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/buy-product',
            '/sell-scrap',
            '/sell-scrap/split-air-conditioner',
            '/sell-scrap/led-lcd-television',
            '/service-request',
            '/cart',
            '/login',
            '/about-us',
            '/contact-us',
            '/faq',
            '/terms-of-service',
            '/privacy-policy',
            '/scrap-recycling-policy',
            '/refund-and-cancellation',
            '/warranty-policy',
        ];

        foreach ($routes as $route) {
            $response = $this->get($route);
            $response->assertStatus(200);
        }
    }
}
