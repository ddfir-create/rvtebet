<?php

namespace App\Http\Controllers;

use Spatie\Sitemap\Sitemap;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Sitemap\Tags\Url;

class SitemapController extends Controller
{
    public function generateSitemap()
    {
        $sitemap = Sitemap::create()
            ->add(url::create('http://127.0.0.1:8000/')->setPririty(1.0)->setLastModificationDate(now()))
            ->add(url::create('/profil')->setLastModificationDate(now()))
            ->add(url::create('/vaksin')->setLastModificationDate(now()))
            ->add(url::create('/jadwal')->setLastModificationDate(now()))
            ->add(url::create('/contact')->setLastModificationDate(now()))
            ->add(url::create('/pendaftaran-online')->setLastModificationDate(now()));
        $sitemap->writeToFile(public_path('sitemap.xml'));
        return response()->json([
            'success'   => true,
            'message'   => 'Sitemap berhasil dibuat!'
        ]);
    }
}