# igne-agency/laravel-nova

The [Laravel Nova](https://nova.laravel.com) features every IGNE project needs, in one package. Install it, and the panel is set up the way all our panels are; each feature is opt-in or can be turned off per project.

## Why

Every Nova project rebuilt the same pieces, each slightly differently: a grouped sidebar, a Dutch translation of Nova, brand colours converted to RGB by hand, a guard against sort links that crash the index, enum badges and period filters. This package is those pieces once, tested, and the same in every project.

## Features

| Feature | Default | Turn it on or off |
|---|---|---|
| Main menu grouped by your `NovaMenuGroup` enum, with cached badges | Off | Call `GroupedMenu` from `Nova::mainMenu()`; see [Main menu](docs/menu.md). |
| Breadcrumbs, initial path and the IGNE footer | On | `layout`; see [Layout](docs/layout.md). |
| The user's preferred locale and timezone | On | Laravel's `HasLocalePreference` and `IgneNova::resolveTimezoneUsing()`; see [Localization](docs/localization.md). |
| Logo and brand colour from one hex colour or a full scale | Off | `brand`; see [Branding](docs/branding.md). |
| The app's own Nova stylesheets and scripts | Off | `assets.styles`, `assets.scripts`; see [Assets](docs/assets.md). |
| Lazy loading of the images Nova renders | On | `assets.lazy_images`; see [Assets](docs/assets.md). |
| The app's own routes on Nova's path, from `routes/admin.php` | On when the file exists | `routes.file`; see [Routes](docs/routes.md). |
| Ignore sorts on unknown columns instead of a SQL error | Off | `IgnoresUnknownSortColumns` on the base resource; see [Resource helpers](docs/resources.md). |
| Resource labels from translations keyed by URI key | Off | `TranslatesLabels` on the base resource; see [Resource helpers](docs/resources.md). |
| Badge field driven by an enum's labels and colours | Off | `EnumBadge::make()`; see [Fields and filters](docs/fields-and-filters.md). |
| Dates written out, such as "1 juli 2026 14:00", in the user's language and timezone | Off | `ReadableDateTime::make()`; see [Fields and filters](docs/fields-and-filters.md#readabledatetime). |
| Repeater that depends on another field, with a maximum of rows | Off | `DependentRepeater::make()`, script `assets.dependent_repeater`; see [Fields and filters](docs/fields-and-filters.md#dependentrepeater). |
| Nova actions authorized by the app action class they run: `$user->can(PublishPost::class, $post)` | Off | `RunsAction` and `$this->runs(PublishPost::class)` on the Nova action; see [Actions](docs/actions.md). |
| Filter on a timestamp within the last days | Off | `new CreatedWithin`; see [Fields and filters](docs/fields-and-filters.md#createdwithin). |
| Nova in Dutch, overridable per key by the app | On | The app's `lang/vendor/nova/nl.json` wins; see [Translations](docs/translations.md). |
| A 403 page with "Go back" and "Log out" | On | See [Error pages](docs/error-pages.md). |

## Requirements

- PHP 8.4
- Laravel 13
- Laravel Nova 5.11 or later

## Install

```bash
composer require igne-agency/laravel-nova
```

Publish the config to change the defaults, and the translations to change the package's texts:

```bash
php artisan vendor:publish --tag=igne-nova-config
php artisan vendor:publish --tag=igne-nova-lang
```

Publish `routes/admin.php` to add the app's own routes on Nova's path:

```bash
php artisan vendor:publish --tag=igne-nova-routes
```

## Documentation

- [Main menu](docs/menu.md)
- [Actions](docs/actions.md)
- [Layout](docs/layout.md)
- [Localization](docs/localization.md)
- [Assets](docs/assets.md)
- [Routes](docs/routes.md)
- [Branding](docs/branding.md)
- [Resource helpers](docs/resources.md)
- [Fields and filters](docs/fields-and-filters.md)
- [Translations](docs/translations.md)
- [Error pages](docs/error-pages.md)
- [Development](docs/development.md)
