<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuditionRequest;
use App\Models\AuditionApplication;
use App\Models\MemberReview;
use App\Support\LocalizedCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuditionController extends Controller
{
    public function index(): View
    {
        return view('auditions.index', [
            'reviews' => MemberReview::latest()->get(),
            'faqItems' => LocalizedCatalog::faqItems(),
        ]);
    }

    public function create(): View
    {
        return view('auditions.apply', [
            'interestOptions' => LocalizedCatalog::optionMap('interests'),
            'experienceOptions' => LocalizedCatalog::optionMap('experiences'),
        ]);
    }

    public function store(StoreAuditionRequest $request): RedirectResponse
    {
        AuditionApplication::create($request->safe()->only([
            'full_name',
            'age',
            'city',
            'contact',
            'email',
            'interest',
            'experience',
            'why',
            'demo_url',
        ]));

        return redirect()
            ->route('auditions.apply')
            ->with('status', __('pages.apply.received'));
    }
}
