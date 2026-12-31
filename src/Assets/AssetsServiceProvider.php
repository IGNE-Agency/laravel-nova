<?php

declare(strict_types=1);

namespace Igne\Nova\Assets;

use Illuminate\Config\Repository as Config;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;
use Laravel\Nova\Nova;

/**
 * The app's own Nova stylesheets and scripts, the 403 page, the lazy images
 * script and the form component of the DependentRepeater field.
 */
final class AssetsServiceProvider extends ServiceProvider
{
    public function boot(Config $config): void
    {
        /** @var array<string, string> $styles */
        $styles = $config->array('igne-nova.assets.styles', []);
        /** @var array<string, string> $scripts */
        $scripts = $config->array('igne-nova.assets.scripts', []);

        $scripts = ['igne-nova-error-403' => $this->path('dist/js/error-403.js'), ...$scripts];

        if ($config->boolean('igne-nova.assets.lazy_images')) {
            $scripts = ['igne-nova-lazy-images' => $this->path('resources/js/lazy-images.js'), ...$scripts];
        }

        if ($config->boolean('igne-nova.assets.dependent_repeater', true)) {
            $scripts = ['igne-nova-dependent-repeater-field' => $this->path('resources/js/dependent-repeater-field.js'), ...$scripts];
        }

        foreach ($styles as $name => $path) {
            Nova::style($name, $this->existing($path));
        }

        foreach ($scripts as $name => $path) {
            Nova::script($name, $this->existing($path));
        }
    }

    private function path(string $path): string
    {
        return \dirname(__DIR__, 2).'/'.$path;
    }

    private function existing(string $path): string
    {
        if (! is_file($path)) {
            throw new InvalidArgumentException(\sprintf('The Nova asset [%s] in config igne-nova.assets does not exist.', $path));
        }

        return $path;
    }
}
