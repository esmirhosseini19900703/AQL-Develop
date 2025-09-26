<?php

declare(strict_types=1);

namespace App\Controller\AQL;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DocumentController extends AbstractController
{
    #[Route('/document', name: 'aql_document_index')]
    public function index(): Response
    {
        return $this->render('aql/document/index.html.twig');
    }
}
