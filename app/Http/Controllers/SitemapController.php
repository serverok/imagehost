<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Page;
use Illuminate\Support\Facades\Response;

/**
 * /sitemap.xml lists the pages of the site and points to /sitemap-1.xml,
 * /sitemap-2.xml ... with the images that are shown in the gallery.
 */
class SitemapController extends Controller
{
    const IMAGES_PER_FILE = 10000;

    public function index()
    {
        $files = (int) ceil($this->publicImages()->count() / self::IMAGES_PER_FILE);
        $xml = '<sitemap><loc>' . $this->escape(url('/sitemap-0.xml')) . "</loc></sitemap>\n";

        for ($i = 1; $i <= $files; $i++) {
            $xml .= '<sitemap><loc>' . $this->escape(url('/sitemap-' . $i . '.xml')) . "</loc></sitemap>\n";
        }

        return $this->xml('sitemapindex', $xml);
    }

    public function images($number)
    {
        $xml = '';

        if ($number == 0) {
            foreach (['/', '/gallery'] as $path) {
                $xml .= '<url><loc>' . $this->escape(url($path)) . "</loc></url>\n";
            }
            foreach (Page::orderBy('id')->pluck('name') as $name) {
                $xml .= '<url><loc>' . $this->escape(url('/p/' . rawurlencode($name))) . "</loc></url>\n";
            }

            return $this->xml('urlset', $xml);
        }

        $ids = $this->publicImages()->orderBy('id')->forPage((int) $number, self::IMAGES_PER_FILE)->pluck('id');

        if ($ids->isEmpty()) {
            abort(404);
        }

        foreach ($ids as $id) {
            $xml .= '<url><loc>' . $this->escape(url('/v/' . $id)) . "</loc></url>\n";
        }

        return $this->xml('urlset', $xml);
    }

    private function publicImages()
    {
        return Image::where('type', 'public')->where('status', 'active')->where('adult', 0);
    }

    private function escape($value)
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function xml($root, $body)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<' . $root . ' xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n" . $body . '</' . $root . ">\n";

        return Response::make($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
