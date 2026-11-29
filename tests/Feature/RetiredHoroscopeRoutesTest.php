<?php

namespace Tests\Feature;

use Tests\TestCase;

class RetiredHoroscopeRoutesTest extends TestCase
{
    public function test_retired_horoscope_endpoints_are_not_available(): void
    {
        $this->get('/burclar')->assertNotFound();
        $this->post('/burclar/gun-hazirla')->assertNotFound();
        $this->get('/burclar/1/duzenle')->assertNotFound();
        $this->put('/burclar/1')->assertNotFound();
    }
}
