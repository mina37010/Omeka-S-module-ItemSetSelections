<?php
namespace ItemSetSelections\Controller\Site;

use ItemSetSelections\Service\SelectionService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class SelectionController extends AbstractActionController
{
    public function collectionsAction(): ViewModel
    {
        $services = $this->getEvent()->getApplication()->getServiceManager();
        $service = $services->get(SelectionService::class);
        $query = $service->normalizeQueryString((string) $this->params()->fromQuery('query', ''));
        $minimumItems = (int) $this->params()->fromQuery('minimum_items', 0);
        $heading = trim((string) $this->params()->fromQuery('heading', ''));
        if ($heading === '') {
            $heading = 'Collections';
        }

        $view = new ViewModel([
            'heading' => $heading,
            'collections' => $service->selectionsFromQuery($query, 0, $minimumItems, false),
            'siteSlug' => (string) $this->params()->fromRoute('site-slug', ''),
        ]);
        $view->setTemplate('item-set-selections/site/collections');
        return $view;
    }

    public function fragmentAction(): ViewModel
    {
        $services = $this->getEvent()->getApplication()->getServiceManager();
        $service = $services->get(SelectionService::class);
        $query = $service->normalizeQueryString((string) $this->params()->fromQuery('query', ''));
        $limit = (int) $this->params()->fromQuery('limit', 4);
        $minimumItems = (int) $this->params()->fromQuery('minimum_items', 0);
        $randomize = (bool) $this->params()->fromQuery('randomize', false);

        $view = new ViewModel([
            'collections' => $service->selectionsFromQuery($query, $limit, $minimumItems, $randomize),
            'siteSlug' => (string) $this->params()->fromRoute('site-slug', ''),
        ]);
        $view->setTerminal(true);
        $view->setTemplate('item-set-selections/site/_cards');
        return $view;
    }
}
