<?php

namespace App\Controller\Admin;

use App\Entity\Setting;
use Doctrine\Persistence\ManagerRegistry;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;

class SettingCrudController extends AbstractCrudController
{
    public function __construct(
        private ManagerRegistry $doctrine
    ) {
    }

    public static function getEntityFqcn(): string
    {
        return Setting::class;
    }

    public function configureActions(Actions $actions): Actions
    {
        $repo = $this->doctrine->getRepository(Setting::class);

        $count = $repo->count([]);
        if ($count >= 1) {
            $actions->disable(Action::NEW);
        }

        return $actions;
    }
}
