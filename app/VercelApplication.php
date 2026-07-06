<?php

namespace App;

use Illuminate\Foundation\Application;

/**
 * Custom Application class for Vercel serverless deployment.
 *
 * Vercel's filesystem is read-only except for /tmp. Laravel needs
 * to write the compiled services manifest (services.php) to the
 * bootstrap/cache directory on first boot. This class redirects
 * that to /tmp/laravel/bootstrap/cache/ which is writable.
 */
class VercelApplication extends Application
{
    /**
     * Get the path to the bootstrap directory.
     *
     * On Vercel, redirect to /tmp so Laravel can write its cache files.
     *
     * @param  string  $path
     * @return string
     */
    public function bootstrapPath($path = '')
    {
        if (getenv('VERCEL')) {
            $base = '/tmp/laravel/bootstrap';
        } else {
            $base = $this->basePath . DIRECTORY_SEPARATOR . 'bootstrap';
        }

        return $base . ($path ? DIRECTORY_SEPARATOR . $path : $path);
    }
}
