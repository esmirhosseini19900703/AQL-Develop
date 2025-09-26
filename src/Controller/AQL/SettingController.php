<?php

declare(strict_types=1);

namespace App\Controller\AQL;

use App\Service\Settings\SettingProcessor;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SettingController extends AbstractController
{
    public function __construct(
        private readonly SettingProcessor $settingProcessor,
    ) {
    }

    #[Route('/aql/agent/settings', name: 'aql_agent_settings')]
    public function index(): Response
    {
        return $this->render(
            'aql/settings/index.html.twig',
            [
                'agents' => $this->settingProcessor->getSettings(),
            ]
        );
    }

    #[Route('/aql/agent/settings/names', name: 'aql_agent_settings_names')]
    public function getNames(): Response
    {
        return $this->json($this->settingProcessor->getSettingNames());
    }
}
