<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class DefaultController
{
    #[Route("/")]
    public function number(Request $request): Response
    {
        $request->getSession()->start();
        return new Response((string) $request->getSession()->getMetadataBag()->getLifetime());
    }
}
