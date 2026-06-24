<?php
namespace ItemSetSelections\Site\BlockLayout;

use ItemSetSelections\Service\SelectionService;
use Laminas\Form\Element;
use Laminas\Form\Form;
use Laminas\View\Renderer\PhpRenderer;
use Omeka\Api\Representation\SitePageBlockRepresentation;
use Omeka\Api\Representation\SitePageRepresentation;
use Omeka\Api\Representation\SiteRepresentation;
use Omeka\Entity\SitePageBlock;
use Omeka\Form\Element as OmekaElement;
use Omeka\Site\BlockLayout\AbstractBlockLayout;
use Omeka\Stdlib\ErrorStore;

class ItemSetSelection extends AbstractBlockLayout
{
    private SelectionService $service;

    public function __construct(SelectionService $service)
    {
        $this->service = $service;
    }

    public function getLabel()
    {
        return 'Item Set Selections'; // @translate
    }

    public function prepareForm(PhpRenderer $view)
    {
        $view->headLink()->prependStylesheet($view->assetUrl('css/advanced-search.css', 'Omeka'));
        $view->headScript()->appendFile($view->assetUrl('js/advanced-search.js', 'Omeka'));
        $view->headScript()->appendFile($view->assetUrl('js/query-form.js', 'Omeka'));
    }

    public function prepareRender(PhpRenderer $view)
    {
        $view->headLink()->appendStylesheet($view->assetUrl('css/item-set-selections.css', 'ItemSetSelections'));
        $view->headScript()->appendFile($view->assetUrl('js/item-set-selections.js', 'ItemSetSelections'));
    }

    public function form(PhpRenderer $view, SiteRepresentation $site, ?SitePageRepresentation $page = null, ?SitePageBlockRepresentation $block = null)
    {
        $data = $block ? $block->data() + $this->defaultData() : $this->defaultData();

        $form = new Form();
        $form->add([
            'name' => 'o:block[__blockIndex__][o:data][heading]',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Heading', // @translate
            ],
        ]);
        $form->add([
            'name' => 'o:block[__blockIndex__][o:data][query]',
            'type' => OmekaElement\Query::class,
            'options' => [
                'label' => 'Item set query', // @translate
                'info' => 'Filter and sort item sets using the standard advanced search query.', // @translate
                'query_resource_type' => 'item_sets',
                'query_partial_excludelist' => ['common/advanced-search/site'],
            ],
        ]);
        $form->add([
            'name' => 'o:block[__blockIndex__][o:data][limit]',
            'type' => Element\Number::class,
            'options' => [
                'label' => 'Limit', // @translate
            ],
            'attributes' => [
                'min' => 0,
            ],
        ]);
        $form->add([
            'name' => 'o:block[__blockIndex__][o:data][minimum_items]',
            'type' => Element\Number::class,
            'options' => [
                'label' => 'Minimum item count', // @translate
            ],
            'attributes' => [
                'min' => 0,
            ],
        ]);
        $form->add([
            'name' => 'o:block[__blockIndex__][o:data][randomize]',
            'type' => Element\Checkbox::class,
            'options' => [
                'label' => 'Randomize block display', // @translate
                'info' => 'Shuffle the matching item sets before applying the display limit.', // @translate
                'use_hidden_element' => true,
                'checked_value' => '1',
                'unchecked_value' => '0',
            ],
        ]);
        $form->add([
            'name' => 'o:block[__blockIndex__][o:data][reload_label]',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Reload label', // @translate
            ],
        ]);
        $form->add([
            'name' => 'o:block[__blockIndex__][o:data][link_text]',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Browse link text', // @translate
            ],
        ]);

        $form->setData([
            'o:block[__blockIndex__][o:data][heading]' => $data['heading'],
            'o:block[__blockIndex__][o:data][query]' => $data['query'],
            'o:block[__blockIndex__][o:data][limit]' => $data['limit'],
            'o:block[__blockIndex__][o:data][minimum_items]' => $data['minimum_items'],
            'o:block[__blockIndex__][o:data][randomize]' => $data['randomize'],
            'o:block[__blockIndex__][o:data][reload_label]' => $data['reload_label'],
            'o:block[__blockIndex__][o:data][link_text]' => $data['link_text'],
        ]);

        return $view->formCollection($form);
    }

    public function onHydrate(SitePageBlock $block, ErrorStore $errorStore)
    {
        $block->setData(($block->getData() ?: []) + $this->defaultData());
    }

    public function render(PhpRenderer $view, SitePageBlockRepresentation $block)
    {
        $data = $block->data() + $this->defaultData();
        $query = $this->service->normalizeQueryString((string) $data['query']);
        $limit = (int) $data['limit'];
        $minimumItems = (int) $data['minimum_items'];
        $randomize = (bool) $data['randomize'];

        return $view->partial('item-set-selections/site/block/item-set-selection', [
            'heading' => $data['heading'],
            'collections' => $this->service->selectionsFromQuery($query, $limit, $minimumItems, $randomize),
            'siteSlug' => $block->page()->site()->slug(),
            'reloadLabel' => $data['reload_label'],
            'reloadUrl' => $view->url('site/item-set-selections', ['action' => 'fragment'], [
                'query' => [
                    'query' => (string) $data['query'],
                    'limit' => $limit,
                    'minimum_items' => $minimumItems,
                    'randomize' => $randomize ? '1' : '0',
                ],
            ], true),
            'moreUrl' => $view->url('site/item-set-selections', ['action' => 'collections'], [
                'query' => [
                    'query' => (string) $data['query'],
                    'minimum_items' => $minimumItems,
                    'heading' => (string) $data['heading'],
                ],
            ], true),
            'linkText' => $data['link_text'],
            'blockId' => $block->id(),
        ]);
    }

    private function defaultData(): array
    {
        return [
            'heading' => '',
            'query' => '',
            'limit' => 4,
            'minimum_items' => 0,
            'randomize' => '1',
            'reload_label' => 'Reload', // @translate
            'link_text' => 'もっと見る',
        ];
    }
}
