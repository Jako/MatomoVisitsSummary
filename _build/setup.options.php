<?php
/**
 * Setup options
 *
 * @package matomovisitssummary
 * @subpackage build
 *
 * @var array $options
 */

$output = '<style type="text/css">
    #modx-setupoptions-panel { display: none; }
    #modx-setupoptions-form p { margin-bottom: 10px; }
    #modx-setupoptions-form h2 { margin-bottom: 15px; }
</style>';

$values = [];
switch ($options[xPDOTransport::PACKAGE_ACTION]) {
    case xPDOTransport::ACTION_INSTALL:
        $output .= '<h2>Install MatomoVisitsSummary</h2>

        <p>Thanks for installing MatomoVisitsSummary. This open source extra was
        developed by Treehill Studio - MODX development in Münsterland.</p>

        <p>During the installation, we will collect some statistical data (the
        hostname, the MODX UUID, the PHP version, the MODX version and the
        manager language of your MODX installation, the old and new package
        version, the installation type and the time). The data is also sent
        when the package is uninstalled. Your data will be kept confidential and under no
        circumstances be used for promotional purposes or disclosed to third
        parties. We only like to know the usage count of this package.</p>
        
        <p>If you install this package, you are giving us your permission to
        collect, process and use that data for statistical purposes.</p>';
        break;
    case xPDOTransport::ACTION_UPGRADE:
        $output .= '<h2>Upgrade MatomoVisitsSummary</h2>

        <p>MatomoVisitsSummary will be upgraded. This open source extra was
        developed by Treehill Studio - MODX development in Münsterland.</p>
        
        <p>During the installation, we will collect some statistical data (the
        hostname, the MODX UUID, the PHP version, the MODX version and the
        manager language of your MODX installation, the old and new package
        version, the installation type and the time). The data is also sent
        when the package is uninstalled. Your data will be kept confidential and under no
        circumstances be used for promotional purposes or disclosed to third
        parties. We only like to know the usage count of this package.</p>

        <p>If you upgrade this package, you are giving us your permission to
        collect, process and use that data for statistical purposes.</p>';
        break;
    case xPDOTransport::ACTION_UNINSTALL:
        break;
}

return $output;
