<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about-us');
    }

    public function contact()
    {
        return view('pages.contact-us');
    }

    public function faq()
    {
        return view('pages.faq');
    }

    public function terms()
    {
        return view('pages.policies.terms');
    }

    public function privacy()
    {
        return view('pages.policies.privacy');
    }

    public function scrapPolicy()
    {
        return view('pages.policies.scrap-recycling');
    }

    public function refundPolicy()
    {
        return view('pages.policies.refund-cancellation');
    }

    public function warrantyPolicy()
    {
        return view('pages.policies.warranty');
    }
}
