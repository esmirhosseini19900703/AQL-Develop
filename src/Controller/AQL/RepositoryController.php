<?php

declare(strict_types=1);

namespace App\Controller\AQL;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RepositoryController extends AbstractController
{
    #[Route('/repository', name: 'aql_repository_index')]
    public function index(): Response
    {
        return $this->render('aql/repository/index.html.twig');
    }
}
