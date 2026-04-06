<?php

namespace Tests\Feature;

use Tests\TestCase;

class FeaturePageLinksTest extends TestCase
{
    public function test_feature_cards_have_links()
    {
        $response = $this->get('/fitur');
        $response->assertStatus(200);
        // check that anchors exist for home and parkir
        $response->assertSee('href="http://localhost:8000"', false);
        $response->assertSee('href="http://localhost:8000/parkir"', false);
        // ensure clickable elements present
        $response->assertSee('<a', false);
        $response->assertSee('Smart Location');
        $response->assertSee('Cashless Payment');
        $response->assertSee('Keamanan Kendaraan');
    }
}
