<?php

namespace Tests\Feature;

use Tests\TestCase;

class RetiredEditorialRoutesTest extends TestCase
{
    public function test_retired_horoscope_endpoints_are_not_available(): void
    {
        $this->get('/burclar')->assertNotFound();
        $this->post('/burclar/gun-hazirla')->assertNotFound();
        $this->get('/burclar/1/duzenle')->assertNotFound();
        $this->put('/burclar/1')->assertNotFound();
    }

    public function test_retired_recipe_endpoints_are_not_available(): void
    {
        $this->get('/tarifler')->assertNotFound();
        $this->post('/tarifler/uret')->assertNotFound();
        $this->post('/tarifler/1/yayin-merkezine-gonder')->assertNotFound();
    }
}
