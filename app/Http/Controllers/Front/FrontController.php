<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;

abstract class FrontController extends Controller
{
    /** Render a public view; $seo feeds the meta tags (title, description, image, breadcrumbs…). */
    protected function render(string $view, array $data, array $seo = [])
    {
        return response()->view($view, $data + ['seo' => $seo]);
    }
}
