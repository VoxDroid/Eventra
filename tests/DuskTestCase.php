<?php

/*
 * Eventra (EMS)
 *
 * Copyright (C) 2026 VoxDroid
 * Licensed under the GNU General Public License v3.0.
 */

namespace Tests;

use Facebook\WebDriver\Chrome\ChromeOptions;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Illuminate\Support\Collection;
use Laravel\Dusk\TestCase as BaseTestCase;
use PHPUnit\Framework\Attributes\BeforeClass;

abstract class DuskTestCase extends BaseTestCase
{
    /**
     * Prepare for Dusk test execution.
     */
    #[BeforeClass]
    public static function prepare(): void
    {
        if (!static::runningInSail()) {
            static::startChromeDriver(['--port=9515']);
        }
    }

    /**
     * Create the RemoteWebDriver instance.
     */
    #[\Override]
    protected function driver(): RemoteWebDriver
    {
        $options = (new ChromeOptions)->addArguments(collect([
            $this->shouldStartMaximized() ? '--start-maximized' : '--window-size=1920,1080',
            '--disable-search-engine-choice-screen',
            '--disable-smooth-scrolling',
            '--no-sandbox',
            '--disable-dev-shm-usage',
        ])->unless($this->hasHeadlessDisabled(), fn (Collection $items) => $items->merge([
            '--disable-gpu',
            '--headless',
            '--disable-software-rasterizer',
        ]))->all());

        // Prefer an explicit DUSK_CHROME_BINARY env var, otherwise try Puppeteer's
        // downloaded Chromium in the user's cache or the node_modules folder.
        $chromeBinary = $_ENV['DUSK_CHROME_BINARY'] ?? env('DUSK_CHROME_BINARY') ?? null;

        if (!$chromeBinary) {
            $home = $_SERVER['HOME'] ?? getenv('HOME');

            // Puppeteer cache location: choose the newest Chromium binary available.
            $candidates = [];
            if ($home) {
                $dirs = glob($home.'/.cache/puppeteer/chrome/*', GLOB_ONLYDIR) ?: [];
                foreach ($dirs as $dir) {
                    // common layout: .../chrome/linux-<version>/chrome-linux*/chrome
                    $paths = glob($dir.DIRECTORY_SEPARATOR.'chrome-linux*'.DIRECTORY_SEPARATOR.'chrome') ?: glob($dir.DIRECTORY_SEPARATOR.'chrome'.DIRECTORY_SEPARATOR.'chrome') ?: [];
                    foreach ($paths as $p) {
                        $candidates[$dir] = $p;
                    }
                }
            }

            // Fallback to node_modules (if Puppeteer used local install)
            if (empty($candidates)) {
                $dirs = glob(base_path('node_modules/puppeteer/.local-chromium/*'), GLOB_ONLYDIR) ?: [];
                foreach ($dirs as $dir) {
                    $paths = glob($dir.DIRECTORY_SEPARATOR.'chrome-linux*'.DIRECTORY_SEPARATOR.'chrome') ?: glob($dir.DIRECTORY_SEPARATOR.'chrome'.DIRECTORY_SEPARATOR.'chrome') ?: [];
                    foreach ($paths as $p) {
                        $candidates[$dir] = $p;
                    }
                }
            }

            if (!empty($candidates)) {
                // Sort candidates by directory name (version-like), prefer highest
                uksort($candidates, function ($a, $b) {
                    // Extract numeric part from dirname, e.g. linux-146.0.7680.153
                    $va = preg_replace('/^.*?(\d[\d\.]*).*$/', '$1', basename($a));
                    $vb = preg_replace('/^.*?(\d[\d\.]*).*$/', '$1', basename($b));

                    return version_compare($vb, $va);
                });

                $chromeBinary = reset($candidates);
            }
        }

        if ($chromeBinary && file_exists($chromeBinary)) {
            $options->setBinary($chromeBinary);
        }

        $driver = RemoteWebDriver::create(
            config('dusk.driver_url', 'http://localhost:9515'),
            DesiredCapabilities::chrome()->setCapability(
                ChromeOptions::CAPABILITY, $options,
            ),
        );

        // Increase timeouts to accommodate heavy admin pages and slow rendering
        try {
            $driver->manage()->timeouts()->implicitlyWait(5);
            $driver->manage()->timeouts()->pageLoadTimeout(240);
            $driver->manage()->timeouts()->setScriptTimeout(240);
        } catch (\Throwable $e) {
            // Some WebDriver versions may not support all timeout methods; ignore safely.
        }

        return $driver;
    }
}
