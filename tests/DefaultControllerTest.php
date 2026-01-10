<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class DefaultControllerTest extends WebTestCase
{
    public function testLifetime(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        $this->assertNotEquals('0', $client->getResponse()->getContent());
    }
}
