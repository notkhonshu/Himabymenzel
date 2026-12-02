<?php

namespace App\Http\Controllers;

use App\Support\DetailPage;
use App\Support\Seo;

class LandingController extends Controller
{
    public function index()
    {
        return view('pages.landings.index', [
            'seo' => Seo::page('home', ['schema' => Seo::hotelSchema()]),
        ]);
    }

    public function page(string $slug)
    {
        $view = 'pages.landings.' . $slug;

        abort_unless(view()->exists($view), 404);

        $data = match ($slug) {
            'restaurant'  => ['detail' => $this->facilityDetail('restaurant')],
            'experience'  => ['experiences' => DetailPage::experiences(config('data.experiences', []))],
            default       => [],
        };

        return view($view, $data + ['seo' => Seo::page($slug)]);
    }

    private function facilityDetail(string $slug): array
    {
        $facility = collect(config('data.facilities', []))->firstWhere('slug', $slug);

        abort_if(! $facility, 404);

        return DetailPage::facility($facility);
    }
}