<?php
/**
 * MatomoVisitsSummary
 *
 * Copyright 2013-2022 by Christian Seel <hallo@chsmedien.de>
 * Copyright 2022-2026 by Thomas Jakobi <office@treehillstudio.com>
 *
 * @package matomovisitssummary
 * @subpackage classfile
 */

namespace TreehillStudio\MatomoVisitsSummary;

use modX;

/**
 * Class MatomoVisitsSummary
 */
class MatomoVisitsSummary
{
    /**
     * A reference to the modX instance
     * @var modX $modx
     */
    public modX $modx;

    /**
     * The namespace
     * @var string $namespace
     */
    public $namespace = 'matomovisitssummary';

    /**
     * The package name
     * @var string $packageName
     */
    public string $packageName = 'MatomoVisitsSummary';

    /**
     * The version
     * @var string $version
     */
    public string $version = '1.2.0';

    /**
     * The class options
     * @var array $options
     */
    public array $options = [];

    /**
     * MatomoVisitsSummary constructor
     *
     * @param modX $modx A reference to the modX instance.
     * @param array $options An array of options. Optional.
     */
    public function __construct(modX &$modx, array $options = [])
    {
        $this->modx =& $modx;

        $corePath = $this->getOption('core_path', $options, $this->modx->getOption('core_path', null, MODX_CORE_PATH) . 'components/' . $this->namespace . '/');
        $assetsPath = $this->getOption('assets_path', $options, $this->modx->getOption('assets_path', null, MODX_ASSETS_PATH) . 'components/' . $this->namespace . '/');
        $assetsUrl = $this->getOption('assets_url', $options, $this->modx->getOption('assets_url', null, MODX_ASSETS_URL) . 'components/' . $this->namespace . '/');
        $modxversion = $this->modx->getVersionData();

        // Load some default paths for easier management
        $this->options = array_merge([
            'namespace' => $this->namespace,
            'version' => $this->version,
            'corePath' => $corePath,
            'modelPath' => $corePath . 'model/',
            'vendorPath' => $corePath . 'vendor/',
            'chunksPath' => $corePath . 'elements/chunks/',
            'pagesPath' => $corePath . 'elements/pages/',
            'snippetsPath' => $corePath . 'elements/snippets/',
            'pluginsPath' => $corePath . 'elements/plugins/',
            'controllersPath' => $corePath . 'controllers/',
            'processorsPath' => $corePath . 'processors/',
            'templatesPath' => $corePath . 'templates/',
            'assetsPath' => $assetsPath,
            'assetsUrl' => $assetsUrl,
            'jsUrl' => $assetsUrl . 'js/',
            'cssUrl' => $assetsUrl . 'css/',
            'imagesUrl' => $assetsUrl . 'images/',
            'connectorUrl' => $assetsUrl . 'connector.php'
        ], $options);

        $lexicon = $this->modx->getService('lexicon', 'modLexicon');
        $lexicon->load($this->namespace . ':default');

        $this->packageName = $this->modx->lexicon('matomovisitssummary');

        $this->modx->addPackage($this->namespace, $this->getOption('modelPath'));

        // Add default options
        $this->options = array_merge($this->options, [
            'debug' => $this->getBooleanOption('debug', $options, false),
            'modxversion' => $modxversion['version'],
            'url' => $this->getOption('url', $options, ''),
            'siteid' => $this->getOption('siteid', $options, ''),
            'key' => $this->getOption('key', $options, ''),
            'user' => $this->getOption('user', $options, ''),
            'password' => $this->getOption('password', $options, ''),
            'date' => $this->getOption('date', $options, ''),
        ]);
    }

    /**
     * Get a local configuration option or a namespaced system setting by key.
     *
     * @param string $key The option key to search for.
     * @param array $options An array of options that override local options.
     * @param mixed $default The default value returned if the option is not found locally or as a
     * namespaced system setting; by default this value is null.
     * @return mixed The option value or the default value specified.
     */
    public function getOption(string $key, array $options = [], $default = null)
    {
        $option = $default;
        if (!empty($key)) {
            if ($options != null && array_key_exists($key, $options)) {
                $option = $options[$key];
            } elseif (array_key_exists($key, $this->options)) {
                $option = $this->options[$key];
            } elseif (array_key_exists("$this->namespace.$key", $this->modx->config)) {
                $option = $this->modx->getOption("$this->namespace.$key");
            }
        }
        return $option;
    }

    /**
     * Get Boolean Option
     *
     * @param string $key
     * @param array $options
     * @param mixed $default
     * @return bool
     */
    public function getBooleanOption(string $key, array $options = [], $default = null): bool
    {
        $option = $this->getOption($key, $options, $default);
        return ($option === 'true' || $option === true || $option === '1' || $option === 1);
    }

    /**
     * Get the options used by the manager scripts, so that no server paths are output in the manager
     *
     * @param array|null $options Options to filter instead of the class options
     * @return array
     */
    public function getManagerOptions(?array $options = null): array
    {
        return array_intersect_key($options ?? $this->options, array_flip([
            'assetsUrl',
            'connectorUrl',
            'debug',
            'modxversion',
            'version',
        ]));
    }

    /**
     * Render the widget for a dashboard widget of the type PHP, which does not
     * add the classes and the about logo to the dashboard block itself
     *
     * @param array $properties Options that override the system settings, e.g. siteid. Optional.
     * @return string
     */
    public function renderWidget(array $properties = []): string
    {
        $this->modx->controller->addLexiconTopic($this->namespace . ':default');

        $imagesUrl = $this->getOption('assetsUrl') . 'img/mgr/';
        $about = '<span class="treehillstudio-widget-about"><img width="91" height="25" src="' . $imagesUrl . 'treehill-studio-mini.png" srcset="' . $imagesUrl . 'treehill-studio-mini@2x.png 2x" alt="Treehill Studio"></span>';

        // The script moves the about logo into the title of the dashboard block
        return '<div class="matomovisitssummary-widget" data-modx="' . (int)$this->getOption('modxversion') . '">' . $about . $this->renderContent($properties) . '</div>';
    }

    /**
     * Register the assets and render the content of the widget
     *
     * @param array $properties Options that override the system settings. Optional.
     * @return string
     */
    public function renderContent(array $properties = []): string
    {
        $assetsUrl = $this->getOption('assetsUrl');
        $jsUrl = $this->getOption('jsUrl') . 'mgr/';
        $jsSourceUrl = $assetsUrl . '../../../source/js/mgr/';
        $cssUrl = $this->getOption('cssUrl') . 'mgr/';
        $cssSourceUrl = $assetsUrl . '../../../source/css/mgr/';
        // Don't use cached files of a previous version after an upgrade
        $query = '?v=' . $this->version;

        if ($this->getOption('debug') && ($assetsUrl != MODX_ASSETS_URL . 'components/matomovisitssummary/')) {
            $this->modx->controller->addJavascript($jsSourceUrl . 'matomovisitssummary.js' . $query);
            $this->modx->controller->addCss($cssSourceUrl . 'matomovisitssummary.css' . $query);
        } else {
            $this->modx->controller->addJavascript($jsUrl . 'matomovisitssummary.min.js' . $query);
            $this->modx->controller->addCss($cssUrl . 'matomovisitssummary.min.css' . $query);
        }
        $this->modx->controller->addHtml('<script type="text/javascript">
        Ext.onReady(function() {
            MatomoVisitsSummary.config = ' . json_encode($this->getManagerOptions(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . ';
        });
        </script>');

        // The chunk adds the protocol, so remove an entered one
        $url = trim((string)$this->getOption('url', $properties, ''));
        $url = rtrim(preg_replace('#^(https?:)?//#i', '', $url), '/');

        $settings = [
            'url' => ($url !== '') ? $url . '/' : '',
            'siteid' => $this->getOption('siteid', $properties, false),
            'token_auth' => $this->getOption('token_auth', $properties, false),
            'user' => $this->getOption('user', $properties, false),
            'password' => $this->getOption('password', $properties, false),
            'date' => $this->getOption('date', $properties, 'today') ?: 'today',
        ];

        $tpl = $this->getOption('tpl', $properties, 'matomovisitssummary.iframe');

        if (!$settings['url'] || !$settings['siteid'] || !$settings['token_auth']) {
            return $this->modx->lexicon('matomovisitssummary.settings_not_found');
        }

        return $this->modx->getChunk($tpl, $settings);
    }
}
