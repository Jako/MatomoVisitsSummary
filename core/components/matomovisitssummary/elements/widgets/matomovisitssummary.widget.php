<?php
/**
 * Matomo VisitsSummary Widget
 *
 * @package matomovisitssummary
 * @subpackage dashboard
 */

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

use TreehillStudio\MatomoVisitsSummary\Widgets\Widget;

// A copy of this file can be used for an additional widget, so don't declare the class twice
if (!class_exists('modDashboardWidgetMatomoVisitsSummary', false)) {
    class modDashboardWidgetMatomoVisitsSummary extends Widget
    {
        public $cssBlockClass = 'dashboard-block-treehillstudio dashboard-block-matomovisitssummary" id="dashboard-block-treehillstudio-matomovisitssummary';

        /**
         * @return string
         */
        public function render(): string
        {
            $widgetProperties = ($this->matomovisitssummary->getOption('modxversion') >= 3) ? $this->widget->get('properties') ?? [] : [];

            return $this->matomovisitssummary->renderContent($widgetProperties);
        }
    }
}

return 'modDashboardWidgetMatomoVisitsSummary';
