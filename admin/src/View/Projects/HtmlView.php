<?php

namespace Piedpiper\Component\Spm\Administrator\View\Projects;

\defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\GenericDataException;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;

class HtmlView extends BaseHtmlView
{
    protected $items;
    protected $state;
    protected $pagination;
    protected $filterForm;
    protected $activeFilters;

    public function display($tpl = null): void
    {
        // $this is the View object (instance of HtmlView)
        // $this->get() is calling the INHERITED get() method
        // $this->items = is setting a property on this object

        $this->state = $this->get('State');       // calls model->getState()
        $this->items = $this->get('Items');       // calls model->getItems()
        $this->pagination = $this->get('Pagination');  // calls model->getPagination()
        $this->filterForm = $this->get('FilterForm');  // calls model->getFilterForm()
        $this->activeFilters = $this->get('ActiveFilters');// calls model->getActiveFilters()

        parent::display($tpl);  // ← also inherited, "do the actual rendering"
    }
}