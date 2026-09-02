<?php

namespace Tests\Feature;

use Tests\TestCase;

class CartRouteTest extends TestCase
{
    public function test_cart_index_route_is_registered(): void
    {
        $this->assertSame('/cart', route('cart.index', absolute: false));
    }
}
