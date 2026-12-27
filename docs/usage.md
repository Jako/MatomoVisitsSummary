After the package is installed, populate the MODX system settings in the
namespace `matomovisitssummary` and install the widget(s) in the dashboard to
display the Matomo visits summary graph.

## Matomo Requirements

* The token in `matomovisitssummary.token_auth` is sent in the URL of the
  graph. Disable the option [Only allow secure
  requests](https://matomo.org/faq/general/faq_114/) for this token in Matomo,
  otherwise the graph is not loaded.
* Create the token for a user who [only has view
  access](https://matomo.org/faq/troubleshooting/how-do-i-fix-the-error-this-user-has-at-least-some-write-access-only-tokens-of-users-who-have-only-view-access-can-be-used/),
  because everyone who can see the widget can read the token.
* The link to the full statistics uses the Matomo login by URL, which is
  [disabled by default](https://matomo.org/faq/how-to/faq_30/). Set
  `login_allow_logme = 1` in the `[General]` section of the Matomo file
  `config/config.ini.php` to use it.

## Widget

MatomoVisitsSummary contains a dashboard widget to display the Matomo visits summary graph.

## System Settings

MatomoVisitsSummary uses the following system settings in the namespace
`matomovisitssummary`:

| Key                            | Name                           | Description                                                                                                                                | Default |
|:-------------------------------|--------------------------------|--------------------------------------------------------------------------------------------------------------------------------------------|---------|
| matomovisitssummary.debug      | Debug                          | Load the unminified CSS and JavaScript files, if the assets URL points to a development location.                                          | No      |
| matomovisitssummary.date       | Date for statistics            | Choose between "today" or "yesterday" as start for the "VisitsSummary" statistics.                                                         | today   |
| matomovisitssummary.password   | Matomo Password                | The MD5 encoded password of a Matomo user with view permission for the Matomo Site ID.                                                     | -       |
| matomovisitssummary.siteid     | Matomo Site ID                 | The Matomo Site ID.                                                                                                                        | -       |
| matomovisitssummary.token_auth | Matomo Token Auth              | The token auth of a Matomo user with view permission for the Matomo Site ID.                                                               | -       |
| matomovisitssummary.url        | URL of the Matomo installation | The URL of the Matomo installation without protocol.                                                                                       | -       |
| matomovisitssummary.user       | Matomo Username                | The username of a Matomo user with view permission for the Matomo Site ID. Leave empty if no link to full statistics should be generated. | -       |

## Widget Settings

In MODX 3, the widget can be modified with widget properties. These properties
are based on the system settings. They take precedence over the system settings
and must be added by editing the widget:

| Property   | Description                                                                                                                                | Default |
|:-----------|--------------------------------------------------------------------------------------------------------------------------------------------|---------|
| date       | Choose between "today" or "yesterday" as start for the "VisitsSummary" statistics.                                                         | the value of the system setting |
| password   | The MD5 encoded password of a Matomo user with view permission for the Matomo Site ID.                                                     | -       |
| siteid     | The Matomo Site ID.                                                                                                                        | -       |
| token_auth | The token auth of a Matomo user with view permission for the Matomo Site ID.                                                               | -       |
| tpl        | The template chunk for the Widget display.                                                                                                 | matomovisitssummary.iframe |
| url        | The URL of the Matomo installation without protocol.                                                                                       | -       |
| user       | The username of a Matomo user with view permission for the Matomo Site ID. Leave empty if no link to full statistics should be generated. | -       |

## Multiple Widgets

To display several sites in your dashboard, create a dashboard widget of the type
`PHP` for each site and enter the following code as widget content, with the
Matomo site id of the site:

```php
return $modx->getService('matomovisitssummary', 'MatomoVisitsSummary', $modx->getOption('matomovisitssummary.core_path', null, $modx->getOption('core_path') . 'components/matomovisitssummary/') . 'model/matomovisitssummary/')
    ->renderWidget(['siteid' => 1]);
```

This works in MODX 2 and MODX 3. All [widget properties](#widget-settings) can
be used in the array of `renderWidget`. Everything not set there is taken from
the system settings, so the token and the user need view access to all sites.

### Widget Properties in MODX 3

In MODX 3 all PHP widgets can have the same content, which reads the properties
of the widget:

```php
return $modx->getService('matomovisitssummary', 'MatomoVisitsSummary', $modx->getOption('matomovisitssummary.core_path', null, $modx->getOption('core_path') . 'components/matomovisitssummary/') . 'model/matomovisitssummary/')
    ->renderWidget($this->widget->get('properties') ?? []);
```

Then add a `siteid` property on the properties tab of each widget. All other
[widget properties](#widget-settings) can be added there too. This does not work
in MODX 2, because its widgets have no properties.

## Tracking Code

The package contains the chunk `matomovisitssummary.trackingcode` with the Matomo
tracking code. It uses the system settings `matomovisitssummary.url` and
`matomovisitssummary.siteid`. Add it to your template before the closing `</head>`
tag:

```
[[$matomovisitssummary.trackingcode]]
```
