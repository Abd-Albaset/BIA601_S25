<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSlideRequest;
use App\Http\Requests\UpdateSlideRequest;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SlideController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $slidesQuery = Slide::query();

        $currentLocale = app()->getLocale();
        $searchColumn = ($currentLocale === 'ar') ? 'title_ar' : 'title';

        // 🔍 البحث
        if ($request->has('search') && $request->get('search')) {
            $slidesQuery->where($searchColumn, 'LIKE', '%' . $request->get('search') . '%');
        }

        // 📄 pagination
        $slides = $slidesQuery->paginate(15)->withQueryString();

        // AJAX → رجّع الجدول فقط
        if ($request->ajax()) {
            return view('admin.slides.partials.slides_table', compact('slides'))->render();
        }

        // عرض الصفحة كاملة
        return view('admin.slides', [
            'slides' => $slides,
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $slides = Slide::all();
        return view('admin.slides.create',[
            'slides' => $slides
            ]
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSlideRequest $request)
    {
        $data = $request->validated();
        $slideFile = $request->file('slide');
        $slidePath = null;
        try {
            DB::transaction(function () use ($data, $slideFile, &$slidePath) {

                $slide = Slide::create([
                    'title' => $data['title'],
                    'title_ar' => $data['title_ar'],
                    'slogan' => $data['slogan'],
                    'slogan_ar' => $data['slogan_ar'],
                ]);

                $slidePath = saveImg($slideFile, 'slides');

                $slide->update([
                    'slide' => $slidePath
                ]);

            });

        } catch (\Throwable $e) {
            if(!empty($slidePath))
                Storage::disk('public')->delete($slidePath);

            throw $e;
        }

        return redirect()->route('admin.slide', ['locale' => app()->getLocale()])
            ->with('success', 'Slide created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Slide $slide)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Slide $slide)
    {
        return view('admin.slides.edit',[
            'slide' => $slide
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSlideRequest $request, $locale, Slide $slide)
    {
        $data = $request->validated();
        $slideFile = $request->hasFile('slide')? $request->file('slide'): false ;
        $slidePath = null; // to pass it to catch scope
        try {
            DB::transaction(function () use ($slide, $data, $slideFile, &$slidePath) {

                $slide->update([
                    'title' => $data['title'],
                    'title_ar' => $data['title_ar'],
                    'slogan' => $data['slogan'],
                    'slogan_ar' => $data['slogan_ar'],
                ]);

                if ($slideFile) {
                    $oldSlidePath =  $slide->slide;

                    $slidePath = saveImg($slideFile, 'slides');

                    $slide->update([
                        'slide' => $slidePath,
                    ]);

                    deleteImg($oldSlidePath);

                }

            });

        } catch (\Throwable $e) {
            if(!empty($slidePath))
                deleteImg($slidePath);

            throw $e;
        }

        return redirect()->route('admin.slide', ['locale' => app()->getLocale()])
            ->with('success', 'Slide created successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale ,Slide $slide)
    {
        $path = $slide->slide;

        DB::transaction(function () use ($slide) {
            $slide->delete();
        });


        deleteImg($path);
        // 4. إعادة التوجيه مع رسالة نجاح
        return redirect()->route('admin.slide', ['locale' => app()->getLocale()])
            ->with('success', 'Slide and related files deleted successfully.');
    }
}
