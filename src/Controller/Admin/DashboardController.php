<?php

namespace App\Controller\Admin;

use App\Entity\Setting;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractDashboardController
{
    public function __construct(
        public readonly string $projectDir
    ) {
    }

    #[Route('/', name: 'admin')]
    public function index(): Response
    {
         return $this->render('aql/query/index.html.twig');
    }

    public function configureAssets(): Assets
    {
        return Assets::new()
            ->addJsFile('js/admin.js');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('<img src="/admin/logo.png" alt="Logo" style="height: 50px;"/> AQL');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkToRoute('Chat', 'fa-brands fa-rocketchat', 'aql_chat');
        yield MenuItem::linkToRoute('Query', 'fa fa-map', 'aql_query');


        yield MenuItem::section('Infrastructure');
        yield MenuItem::linkToRoute('Settings', 'fa-solid fa-gear', 'aql_agent_settings');
        yield MenuItem::linkToRoute('Agents', 'fa fa-person', 'aql_agent');
        yield MenuItem::linkToRoute('Tools', 'fa-solid fa-screwdriver', 'aql_agent_tools');

        yield MenuItem::section('Functions');
        yield MenuItem::linkToRoute('Manage Functions', 'fa-solid fa-rocket', 'aql_function_list');

        yield MenuItem::section('Repository');
        yield MenuItem::linkToRoute('Manage plugins', 'fa-solid fa-piggy-bank', 'aql_repository_index');

        yield MenuItem::section('History');
        yield MenuItem::linkToRoute('Histories', 'fa-solid fa-clock-rotate-left', 'aql_history_index');

        yield MenuItem::section('Documentation');
        yield MenuItem::linkToRoute('Documents', 'fa-solid fa-folder-open', 'aql_document_index');

        yield MenuItem::section('API');
        yield MenuItem::linkToRoute("API's", 'fa-solid fa-jet-fighter-up', 'api_entrypoint');
    }
}
