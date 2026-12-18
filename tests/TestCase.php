<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();
        $config = $app['config'];
        $database = $config->get('database.connections.mysql.database');

        // RefreshDatabase may drop tables. Require a dedicated, explicitly named test schema.
        if ($app->configurationIsCached()
            || ! $app->environment('testing')
            || $config->get('database.default') !== 'mysql'
            || $config->get('database.connections.mysql.url')
            || ! is_string($database)
            || ! preg_match('/^[a-zA-Z0-9_]+_testing$/D', $database)) {
            throw new RuntimeException('Configure a dedicated MySQL database ending in _testing in .env.testing and clear the configuration cache.');
        }

        return $app;
    }
}
