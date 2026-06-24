<?php
namespace ItemSetSelections;

use ItemSetSelections\Controller\Site\SelectionController;
use ItemSetSelections\Service\SelectionService;
use ItemSetSelections\Site\BlockLayout\ItemSetSelection;
use Laminas\ServiceManager\Factory\InvokableFactory;
use Psr\Container\ContainerInterface;

return [
    'controllers' => [
        'factories' => [
            SelectionController::class => InvokableFactory::class,
        ],
    ],
    'service_manager' => [
        'factories' => [
            SelectionService::class => function (ContainerInterface $services) {
                return new SelectionService($services);
            },
        ],
    ],
    'block_layouts' => [
        'factories' => [
            'itemSetSelections' => function (ContainerInterface $services) {
                return new ItemSetSelection($services->get(SelectionService::class));
            },
        ],
    ],
    'router' => [
        'routes' => [
            'site' => [
                'child_routes' => [
                    'item-set-selections' => [
                        'type' => 'Segment',
                        'options' => [
                            'route' => '/item-set-selections/:action',
                            'defaults' => [
                                '__NAMESPACE__' => 'ItemSetSelections\Controller\Site',
                                'controller' => SelectionController::class,
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
    'view_manager' => [
        'template_path_stack' => [
            __DIR__ . '/../view',
        ],
    ],
];
