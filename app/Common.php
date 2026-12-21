<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

if (! function_exists('app_path')) {
    function app_path(string $path = ''): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (! function_exists('app_redirect')) {
    function app_redirect(string $path): \CodeIgniter\HTTP\RedirectResponse
    {
        return redirect()->redirect(app_path($path));
    }
}
