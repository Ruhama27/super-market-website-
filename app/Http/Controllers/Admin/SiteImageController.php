<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteImageRequest;
use App\Models\SiteImage;
use App\Services\SiteImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteImageController extends Controller
{
    public function __construct(private readonly SiteImageService $siteImageService) {}

    /**
     * Display all editable storefront image slots grouped by section.
     */
    public function index(): View
    {
        $this->siteImageService->syncDefaults();

        $images = SiteImage::query()
            ->orderBy('id')
            ->get()
            ->groupBy('group');

        return view('admin.images.index', [
            'groupedImages' => $images,
        ]);
    }

    /**
     * Replace a storefront image slot or reset it back to its default photo.
     */
    public function update(UpdateSiteImageRequest $request, SiteImage $siteImage): RedirectResponse
    {
        $this->siteImageService->update(
            $siteImage,
            $request->file('image'),
            $request->validated('alt_text'),
            $request->boolean('reset_to_default')
        );

        return back()->with('status', "\"{$siteImage->label}\" has been updated.");
    }
}
