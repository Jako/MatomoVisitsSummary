# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.2.0] - 2026.12.27

### Added

- Widgets of the type PHP with an own site id and other own settings

### Changed

- Don't expose server paths in the manager page options

### Fixed

- No cached asset files after an upgrade
- The graph is not cut off and the logo is not covered in the widget
- Hint about empty settings and default date
- Import the PiwikVisitsSummary settings only on a new installation
- Matomo URL with protocol or trailing slash
- Encode the username in the statistics link
- Translations and documentation
    
## [1.1.2] - 2022.11.22

### Fixed

- Bugfix for not set widget settings in MODX3

## [1.1.1] - 2022.11.18

### Added

- Use Widget settings in MODX3
- Import PiwikVisitsSummary settings if they exist and the MatomoVisitsSummary settings are empty
- A possible tpl Widget setting to change the template chunk for the Widget display

## [1.1.0] - 2022.11.16

### Changed

- Rename to MatomoVisitsSummary
- Code refactoring
- Full MODX 3 compatibility

### Removed

- Removed system setting for default protocol

## [1.0.4] - 2013.11.06

### Changed

- Force trailing slash for Piwik url

## [1.0.3] - 2013.11.06

### Added

- Added setting for date parameter of widget

### Changed

- Moved login button into the widget header

## [1.0.2] - 2013.11.05

### Added

- Added system setting for default protocol

### Changed

- Increased iframe size to reduce unsed space
- Re-add possibility to scroll in the iframe to view annotations

## [1.0.1] - 2013.10.31

### Added

- Possible link to full statistics
- Language for system setings

### Changed

- No default entries in system settings

## [1.0.0] - 2013.02.12

### Added

- Added chunk with Piwik tracking code
- Inital MODX package release

## [0.1.0] - 2013.02.12

### Fixed

- Fixed some critical errors

## [0.0.1] - 2013.02.12

### Added

- Inital development release
