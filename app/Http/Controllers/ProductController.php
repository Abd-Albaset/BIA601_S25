<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Behavior;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Helper Method: Run Genetic Algorithm to get best weights
     */
    private function getBestWeights($user_id, $userPreferredCategory)
    {
        // 1. Initialize population (random weights summing to 1)
        $populationSize = 10;
        $generations = 5;
        $population = [];

        for ($i = 0; $i < $populationSize; $i++) {
    // Give category a lower starting potential compared to actions
    $w1 = mt_rand(1, 3);  // Category (Keep it subtle)
    $w2 = mt_rand(5, 10); // Clicks
    $w3 = mt_rand(8, 15); // Purchases (Should be heavy)
    $w4 = mt_rand(5, 10); // Ratings
    
    $total = $w1 + $w2 + $w3 + $w4;

    $population[] = [
        'category_weight' => $w1 / $total,
        'behavior_weight' => $w2 / $total,
        'purchase_weight' => $w3 / $total,
        'rating_weight'   => $w4 / $total,
        'fitness' => 0
    ];
}

        // Fetch user's behavior to calculate fitness
        $behaviors = Behavior::where('user_id', $user_id)->with('product')->get();
        // Fetch user ratings keyed by product_id for performance
        $userRatings = \DB::table('ratings')->where('user_id', $user_id)->get()->keyBy('product_id');

        // ... inside getBestWeights ...
$evaluateFitness = function ($chromosome) use ($behaviors, $userPreferredCategory, $userRatings) {
    $count = count($behaviors);
    if ($count === 0) return 0;

    $totalError = 0;
    foreach ($behaviors as $behavior) {
        $categoryMatch = ($behavior->product && $behavior->product->category_id == $userPreferredCategory) ? 1 : 0;

        $clicked = min($behavior->clicked, 10) / 10;
        $purchased = min($behavior->purchased, 5) / 5;
        $rating = (isset($userRatings[$behavior->product_id]) ? $userRatings[$behavior->product_id]->rating : 0) / 5;

        // Change: Use a softer Target Impact
        $targetImpact = ($clicked * 0.3) + ($purchased * 0.5) + ($rating * 0.2);
        
        // Change: Multiply category_weight by a dampening factor (e.g., 0.4) 
        // to prevent it from being the primary error reducer.
        $predictedImpact = (($categoryMatch * 0.4) * $chromosome['category_weight'])
                         + ($clicked * $chromosome['behavior_weight'])
                         + ($purchased * $chromosome['purchase_weight'])
                         + ($rating * $chromosome['rating_weight']);

        $totalError += abs($predictedImpact - $targetImpact);
    }

    $mae = $totalError / $count;
    return 1 / (1 + $mae);
};

        for ($gen = 0; $gen < $generations; $gen++) {
            // Calculate fitness
            foreach ($population as &$chromosome) {
                $chromosome['fitness'] = $evaluateFitness($chromosome);
            }

            // Sort population by fitness DESC
            usort($population, fn($a, $b) => $b['fitness'] <=> $a['fitness']);

            // Selection (top 2 parents)
            $parent1 = $population[0];
            $parent2 = $population[1];

            // Crossover & Mutation for 1 child
            $mutationRate = 10;

        $child = [
            'category_weight' => (mt_rand(0, 1) ? $parent1['category_weight'] : $parent2['category_weight']),
            'behavior_weight' => (mt_rand(0, 1) ? $parent1['behavior_weight'] : $parent2['behavior_weight']),
            'purchase_weight' => (mt_rand(0, 1) ? $parent1['purchase_weight'] : $parent2['purchase_weight']),
            'rating_weight'   => (mt_rand(0, 1) ? $parent1['rating_weight'] : $parent2['rating_weight']),
        ];

        // Mutation
        foreach ($child as $key => $value) {
            if (mt_rand(1, 100) <= $mutationRate) {
                $child[$key] += (mt_rand(-1, 1) * 0.1);
            }
        }

            // Ensure > 0 bounds and normalize to 1
            $child['category_weight'] = max(0.01, $child['category_weight']);
            $child['behavior_weight'] = max(0.01, $child['behavior_weight']);
            $child['purchase_weight'] = max(0.01, $child['purchase_weight']);
            $child['rating_weight']   = max(0.01, $child['rating_weight']);

            $totalWeight = $child['category_weight'] + $child['behavior_weight'] + $child['purchase_weight'] + $child['rating_weight'];

            $child['category_weight'] /= $totalWeight;
            $child['behavior_weight'] /= $totalWeight;
            $child['purchase_weight'] /= $totalWeight;
            $child['rating_weight']   /= $totalWeight;

            // Evaluate child + Add child to population
            $child['fitness'] = $evaluateFitness($child);
            array_pop($population); // Remove worst
            $population[] = $child;

            // Re-sort population
            usort($population, fn($a, $b) => $b['fitness'] <=> $a['fitness']);
        }

        // Take best solution
        return $population[0];
    }

    /**
     * Helper Method: Determine User's Preferred Category dynamically
     */
    private function getUserPreferredCategory($user_id)
    {
        $categoryScores = Behavior::where('user_id', $user_id)
            ->join('products', 'behaviors.product_id', '=', 'products.id')
            ->select('products.category_id', DB::raw('SUM(behaviors.clicked + behaviors.purchased + behaviors.viewed) as total_interactions'))
            ->groupBy('products.category_id')
            ->orderByDesc('total_interactions')
            ->first();

        return $categoryScores ? $categoryScores->category_id : null;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::all();

        $productsQuery = Product::query();

        $currentLocale = app()->getLocale();
        $searchColumn = ($currentLocale === 'ar') ? 'name_ar' : 'name';
        // 1. تطبيق منطق البحث (search) والفئة (category)
        if ($request->has('search') && $request->get('search')) {
            // البحث عن طريق name (اسم المنتج)
            $productsQuery->where($searchColumn, 'LIKE', '%' . $request->get('search') . '%');
        }

        if ($request->has('category') && $request->get('category')) {
            $productsQuery->where('category_id', $request->get('category'));
        }

        // --- Recommendation System (GA + Behaviors) ---
        $bestWeights = null;
        $userPreferredCategory = null;
        $userBehaviors = collect();
        $userRatingsInfo = collect();

        if (Auth::check()) {
            $userId = Auth::id();
            $userPreferredCategory = $this->getUserPreferredCategory($userId);
            if ($userPreferredCategory) {
                $bestWeights = $this->getBestWeights($userId, $userPreferredCategory);
                $userBehaviors = Behavior::where('user_id', $userId)->get()->keyBy('product_id');
                $userRatingsInfo = \DB::table('ratings')->where('user_id', $userId)->get()->keyBy('product_id');
            }
        }

        // Get products collection
        $products = clone $productsQuery;

        if ($bestWeights && $userPreferredCategory) {
            $allProducts = $products->get();

            // ... inside index() method, inside the allProducts->each loop ...
$allProducts->each(function ($product) use ($bestWeights, $userPreferredCategory, $userBehaviors, $userRatingsInfo, $request, $searchColumn) {
    $categoryMatch = ($product->category_id == $userPreferredCategory) ? 1 : 0;

    // --- Search Priority ---
    $searchTerm = $request->get('search');
    $searchBoost = 0;
    if ($searchTerm && strtolower($product->{$searchColumn}) === strtolower($searchTerm)) {
        $searchBoost = 1000;
    }

    $behavior = $userBehaviors->get($product->id);
    $clickedImpact = ($behavior && $behavior->clicked > 0) ? 1 : 0; 
    $purchasedImpact = ($behavior && $behavior->purchased > 0) ? 1 : 0;
    $rating = isset($userRatingsInfo[$product->id]) ? $userRatingsInfo[$product->id]->rating : 0;

    // NEW: Add a "Diversity Jitter" (Small random value) 
    // and dampen the Category Weight.
    $diversityJitter = (mt_rand(0, 100) / 1000); 

    $product->recommendation_score =
        $searchBoost + 
        ($categoryMatch * ($bestWeights['category_weight'] * 0.6)) + // Dampen category influence
        ($clickedImpact * $bestWeights['behavior_weight']) +
        ($purchasedImpact * $bestWeights['purchase_weight']) +
        ($rating * $bestWeights['rating_weight']) +
        $diversityJitter; // Breaks ties and mixes results slightly
});

            $sortedIds = $allProducts->sortByDesc('recommendation_score')->pluck('id')->implode(',');

            if (!empty($sortedIds)) {
                $productsQuery->orderByRaw("FIELD(id, $sortedIds)");
            }
        } else {
            // default ordering if no behavior data
            $productsQuery->latest();
        }

        // الترقيم مع حفظ Query Strings (لضمان عمل Pagination)
        $products = $productsQuery->paginate(15)->withQueryString();

        // --- VIEW TRACKING FOR INDEX/SEARCH RESULTS ---
        if (Auth::check() && $products->isNotEmpty()) {
            $userId = Auth::id();
            foreach ($products as $product) {
                Behavior::updateOrCreate(
                    [
                        'user_id' => $userId,
                        'product_id' => $product->id
                    ],
                    [
                        'viewed' => DB::raw('viewed + 1'),
                        'last_interaction' => now()
                    ]
                );
            }
        }

        // 2. التحقق من نوع الطلب
        if ($request->ajax()) {
            // إذا كان طلب AJAX (للبحث، الفلترة، أو الترقيم)، نُرجع الجزء الجزئي فقط
            return view('public.products.partials.products_grid', compact('products'))->render();
        }

        // إذا كان طلب GET عادي (التحميل الأولي للصفحة)، نُرجع الصفحة الكاملة
        return view('public.products', [ // تأكد من اسم الـ View الصحيح
            'products' => $products,
            'categories' => $categories,
            'currentCategory' => $request->get('category'),
            'currentSearch' => $request->get('search'), // يمكن استخدامه لضبط قيمة x-model
        ]);
    }



    public function adminIndex(Request $request)
    {
        $productsQuery = Product::query();

        $currentLocale = app()->getLocale();
        $searchColumn = ($currentLocale === 'ar') ? 'name_ar' : 'name';

        // 1. تطبيق منطق البحث (search)
        if ($request->has('search') && $request->get('search')) {
            // البحث عن طريق اسم المنتج
            $productsQuery->where($searchColumn, 'LIKE', '%' . $request->get('search') . '%');
        }

        // 2. الترقيم (Pagination)
        $products = $productsQuery->paginate(15)->withQueryString();

        // 3. التحقق من نوع الطلب
        if ($request->ajax()) {
            return view('admin.Products.partials.products_table', compact('products'))->render();
        }

        // إذا كان طلب GET عادي، نُرجع الصفحة الكاملة
        return view('admin.products', [
            'products' => $products,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.Products.create', [
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $thumbnailFile = $request->file('thumbnail');
        $galleryFiles = $request->file('gallery') ?? [];

        $savedPaths = [];

        try {
            DB::transaction(function () use ($data, $thumbnailFile, $galleryFiles, &$savedPaths) {

                $product = Product::create([
                    'name' => $data['name'],
                    'name_ar' => $data['name_ar'],
                    'description' => $data['description'],
                    'description_ar' => $data['description_ar'],
                    'category_id' => $data['category_id'],

                    'brand_en' => $data['brand_en'],
                    'brand_ar' => $data['brand_ar'],
                    'model_en' => $data['model_en'],
                    'model_ar' => $data['model_ar'],
                    'location_en' => $data['location_en'],
                    'location_ar' => $data['location_ar'],
                    'mfd' => $data['mfd'],
                    'status_en' => $data['status_en'],
                    'status_ar' => $data['status_ar'],
                    'engine_type' => $data['engine_type'],
                    'engine_power' => $data['engine_power'],
                    'odometer_reading' => $data['odometer_reading'],
                    'price' => $data['price'],
                    'marketing_phrase_en' => $data['marketing_phrase_en'],
                    'marketing_phrase_ar' => $data['marketing_phrase_ar'],
                    'tag' => $data['tag'],

                ]);

                $thumbnailPath = saveImg($thumbnailFile, "products/$product->id/thumbnail");
                $savedPaths[] = $thumbnailPath;

                $product->update([
                    'thumbnail' => $thumbnailPath
                ]);

                if (!empty($galleryFiles)) {
                    foreach ($galleryFiles as $file) {
                        $galleryPath = saveImg($file, "products/$product->id/gallery");
                        $savedPaths[] = $galleryPath;

                        $product->images()->create([
                            'path' => $galleryPath,
                        ]);
                    }
                }
            });
        } catch (\Throwable $e) {

            foreach ($savedPaths as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }

        return redirect()->route('admin.products', ['locale' => app()->getLocale()])
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($locale, Product $product)
    {
        // --- 1. CLICK TRACKING ---
        if (Auth::check()) {
            Behavior::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'product_id' => $product->id
                ],
                [
                    'clicked' => DB::raw('clicked + 1'),
                    'last_interaction' => now()
                ]
            );
        }

        $whatsappNumber = '966530955057';
        $productName = app()->getLocale() === 'ar' ? $product->name_ar : $product->name;
        $rawMessage = app()->getLocale() ===
            'ar' ? "أهلاً، أنا مهتم بالمنتج " . $productName . "، يرجى تزويدي بالتفاصيل."
            : "Hello, I am interested in the product " . $productName . ". Please provide me with the details.";
        $encodedMessage = urlencode($rawMessage);
        $whatsappLink = "https://wa.me/{$whatsappNumber}?text={$encodedMessage}";
        $local = app()->getLocale();
        $field = 'marketing_phrase_' . $local;
        $marketing_phrase = $product->$field;
        $product->marketing_phrase = $marketing_phrase;
        $fields = [
            __('app.brand_table')        => $local === 'ar' ? $product->brand_ar : $product->brand_en,
            __('app.model_table')        => $local === 'ar' ? $product->model_ar : $product->model_en,
            __('app.location_table')     => $local === 'ar' ? $product->location_ar : $product->location_en,
            __('app.mfd_tabel')          => $product->mfd,
            __('app.status_table')       => $local === 'ar' ? $product->status_ar : $product->status_en,
            __('app.engine_type_table')  => $product->engine_type,
            __('app.engine_power_table') => $product->engine_power,
            __('app.odometer_reading_table')     => $product->odometer_reading,
        ];
        return view('public.products.show', [
            'product' => $product,
            'whatsappLink' => $whatsappLink,
            'fields' => $fields
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($locale, Product $product)
    {
        return view('admin.Products.edit', [
            'categories' => Category::all(),
            'product' => $product
        ]);
    }

    /**
     * Simulate product purchase and track it
     */
    public function purchase($locale, Product $product)
    {
        if (!Auth::check()) {
            return response()->json([
                'message' => 'Unauthorized',
                // Pass the $locale variable to the route helper
                'redirect_url' => route('userLogin', ['locale' => $locale])
            ], 401);
        }

        Behavior::updateOrCreate(
            ['user_id' => Auth::id(), 'product_id' => $product->id],
            [
                'purchased' => DB::raw('purchased + 1'),
                'last_interaction' => now()
            ]
        );

        return response()->json(['message' => 'Purchase tracked successfully']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, $locale, Product $product)
    {
        //        dd($request->input('deleted_gallery_ids'));
        // dd($data = $request->validated());

        $data = $request->validated();


        $thumbnailFile = $request->hasFile('thumbnail') ? $request->file('thumbnail') : false;
        $galleryFiles = $request->file('gallery') ?? [];
        $savedPaths = [];

        try {

            DB::transaction(function () use ($product, $data, $thumbnailFile, $galleryFiles, &$savedPaths) {

                $product->update([
                    'name' => $data['name'],
                    'name_ar' => $data['name_ar'],
                    'description' => $data['description'],
                    'description_ar' => $data['description_ar'],
                    'category_id' => $data['category_id'],

                    'brand_en' => $data['brand_en'],
                    'brand_ar' => $data['brand_ar'],
                    'model_en' => $data['model_en'],
                    'model_ar' => $data['model_ar'],
                    'location_en' => $data['location_en'],
                    'location_ar' => $data['location_ar'],
                    'mfd' => $data['mfd'],
                    'status_en' => $data['status_en'],
                    'status_ar' => $data['status_ar'],
                    'engine_type' => $data['engine_type'],
                    'engine_power' => $data['engine_power'],
                    'odometer_reading' => $data['odometer_reading'],
                    'price' => $data['price'],
                    'marketing_phrase_en' => $data['marketing_phrase_en'],
                    'marketing_phrase_ar' => $data['marketing_phrase_ar'],
                    'tag' => $data['tag'],
                ]);

                if ($thumbnailFile) {
                    $oldThumpnail =  $product->thumbnail;

                    $thumbnailPath = saveImg($thumbnailFile, "products/$product->id/thumbnail");
                    $savedPaths[] = $thumbnailPath;

                    $product->update([
                        'thumbnail' => $thumbnailPath,
                    ]);

                    deleteImg($oldThumpnail);
                }

                if (!empty($galleryFiles)) {
                    foreach ($galleryFiles as $file) {
                        $galleryPath = saveImg($file, "products/$product->id/gallery");
                        $savedPaths[] = $galleryPath;

                        $product->images()->create([
                            'path' => $galleryPath,
                        ]);
                    }
                }

                if (!empty($data['deleted_gallery_ids'])) {
                    $imagesToDelete = $product->images()
                        ->whereIn('id', $data['deleted_gallery_ids'])
                        ->get();

                    foreach ($imagesToDelete as $image) {
                        deleteImg($image->path);
                    }

                    $product->images()
                        ->whereIn('id', $data['deleted_gallery_ids'])
                        ->delete();
                }
            });

            return redirect()->route('admin.products', ['locale' => app()->getLocale()])
                ->with('success', 'Product edited successfully.');
        } catch (\Throwable $e) {

            foreach ($savedPaths as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($locale, Product $product) // $locale Param used to solve an error
    {
        $product->load('images');
        $images = $product->images;
        $thumbnail = $product->thumbnail;

        DB::transaction(function () use ($product) {
            $product->images()->delete();
            $product->delete();
        });

        foreach ($images as $image) {

            Storage::disk('public')->delete(str_replace('storage/', '', $image->path));
        }
        deleteImg($thumbnail);
        deleteImg($thumbnail);

        Storage::disk('public')->deleteDirectory('products/' . $product->id);


        // 4. إعادة التوجيه مع رسالة نجاح
        return redirect()->route('admin.products', ['locale' => app()->getLocale()])
            ->with('success', 'Product and related files deleted successfully.');
    }
}
