<?php

declare(strict_types=1);

namespace App\Controller\AQL;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HistoryController extends AbstractController
{
    #[Route('/history', name: 'aql_history_index')]
    public function index(): Response
    {
        return $this->render('aql/history/index.html.twig');
    }
}
