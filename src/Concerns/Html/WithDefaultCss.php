<?php
namespace Sosupp\SlimDashboard\Concerns\Html;

trait WithDefaultCss
{
    public $tableWrapperCss = 'table-with-heading-wrapper';
    public $tableHeadingCss = 'table-heading-wrapper';
    public $tableActionsCss = 'table-actions-wrapper';

    public $cardItemMainWrapper = 'as-card-item-plain';
    public $cardListItemDetail = 'card-item-details';
    public $cardListItemCss = 'card-item-info card-item-info-detail';
}
