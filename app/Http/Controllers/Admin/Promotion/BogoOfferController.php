<?php

namespace App\Http\Controllers\Admin\Promotion;

use App\Http\Controllers\Controller;
use App\Models\BogoOffer;
use App\Models\BogoOfferCategory;
use App\Models\BogoOfferProduct;
use App\Models\BogoOfferTag;
use App\Models\Category;
use App\Models\Product;
use App\Models\Tag;
use App\Traits\FileManagerTrait;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BogoOfferController extends Controller
{
    use FileManagerTrait;

    public function __construct(
        private BogoOffer $bogoOffer,
        private Category  $category,
        private Product   $product,
        private Tag       $tag
    )
    {
    }

    /**
     * Display list of BOGO offers
     */
    public function index(Request $request)
    {
        $queryParam = [];
        $search = $request['search'];
        $status = $request['status'];

        $offers = $this->bogoOffer
            ->with(['products', 'categories', 'tags'])
            ->when($search, function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('title_ar', 'like', "%{$search}%");
            })
            ->when($status !== null && $status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(20)
            ->appends($queryParam);

        return view('admin-views.bogo-offer.index', compact('offers', 'search', 'status'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $categories = $this->category->where('parent_id', 0)->get();
        $tags = $this->tag->all();

        return view('admin-views.bogo-offer.create', compact('categories', 'tags'));
    }

    /**
     * Store new BOGO offer
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'buy_quantity' => 'required|integer|min:1',
            'get_quantity' => 'required|integer|min:1',
            'discount_type' => 'required|in:percentage,fixed,free',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'apply_type' => 'required|in:all,category,sub_category,sub_sub_category,product,tag',
        ]);

        DB::beginTransaction();
        try {
            $offer = new BogoOffer();
            $offer->title = $request->title;
            $offer->title_ar = $request->title_ar;
            $offer->description = $request->description;
            $offer->description_ar = $request->description_ar;
            $offer->buy_quantity = $request->buy_quantity;
            $offer->get_quantity = $request->get_quantity;
            $offer->discount_type = $request->discount_type;
            $offer->discount_value = $request->discount_type == 'free' ? 100 : $request->discount_value;
            $offer->start_date = $request->start_date;
            $offer->end_date = $request->end_date;
            $offer->status = $request->status ?? 0;
            $offer->apply_type = $request->apply_type;
            $offer->min_purchase_amount = $request->min_purchase_amount;
            $offer->max_discount_amount = $request->max_discount_amount;
            $offer->usage_limit = $request->usage_limit;
            $offer->customer_limit_per_offer = $request->customer_limit_per_offer ?? 0;
            $offer->customer_usage_limit = $request->customer_usage_limit;

            if ($request->hasFile('banner_image')) {
                $offer->banner_image = $this->upload('bogo-offer/', 'webp', $request->file('banner_image'));
                $offer->banner_image_storage_type = 'public';
            }

            $offer->save();

            // Save categories if apply_type is category related
            if (in_array($request->apply_type, ['category', 'sub_category', 'sub_sub_category'])) {
                $this->saveCategories($offer, $request);
            }

            // Save products if apply_type is product
            if ($request->apply_type == 'product' && $request->product_ids) {
                foreach ($request->product_ids as $productId) {
                    BogoOfferProduct::create([
                        'bogo_offer_id' => $offer->id,
                        'product_id' => $productId
                    ]);
                }
            }

            // Save tags if apply_type is tag
            if ($request->apply_type == 'tag' && $request->tag_ids) {
                foreach ($request->tag_ids as $tagId) {
                    BogoOfferTag::create([
                        'bogo_offer_id' => $offer->id,
                        'tag_id' => $tagId
                    ]);
                }
            }

            DB::commit();
            Toastr::success(translate('bogo_offer_created_successfully'));
            return redirect()->route('admin.bogo-offer.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Toastr::error(translate('something_went_wrong') . ': ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Save categories for offer
     */
    private function saveCategories($offer, $request)
    {
        $categoryType = match ($request->apply_type) {
            'category' => 'main',
            'sub_category' => 'sub',
            'sub_sub_category' => 'sub_sub',
            default => 'main'
        };

        $categoryIds = $request->category_ids ?? [];

        foreach ($categoryIds as $categoryId) {
            BogoOfferCategory::create([
                'bogo_offer_id' => $offer->id,
                'category_id' => $categoryId,
                'category_type' => $categoryType
            ]);
        }
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $offer = $this->bogoOffer->with(['products', 'categories', 'tags'])->findOrFail($id);
        $categories = $this->category->where('parent_id', 0)->get();
        $subCategories = $this->category->where('parent_id', '!=', 0)->whereHas('parent', function ($q) {
            $q->where('parent_id', 0);
        })->get();
        $subSubCategories = $this->category->whereHas('parent', function ($q) {
            $q->where('parent_id', '!=', 0);
        })->get();
        $tags = $this->tag->all();

        return view('admin-views.bogo-offer.edit', compact('offer', 'categories', 'subCategories', 'subSubCategories', 'tags'));
    }

    /**
     * Update BOGO offer
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'buy_quantity' => 'required|integer|min:1',
            'get_quantity' => 'required|integer|min:1',
            'discount_type' => 'required|in:percentage,fixed,free',
            'discount_value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'apply_type' => 'required|in:all,category,sub_category,sub_sub_category,product,tag',
        ]);

        DB::beginTransaction();
        try {
            $offer = $this->bogoOffer->findOrFail($id);
            $offer->title = $request->title;
            $offer->title_ar = $request->title_ar;
            $offer->description = $request->description;
            $offer->description_ar = $request->description_ar;
            $offer->buy_quantity = $request->buy_quantity;
            $offer->get_quantity = $request->get_quantity;
            $offer->discount_type = $request->discount_type;
            $offer->discount_value = $request->discount_type == 'free' ? 100 : $request->discount_value;
            $offer->start_date = $request->start_date;
            $offer->end_date = $request->end_date;
            $offer->status = $request->status ?? 0;
            $offer->apply_type = $request->apply_type;
            $offer->min_purchase_amount = $request->min_purchase_amount;
            $offer->max_discount_amount = $request->max_discount_amount;
            $offer->usage_limit = $request->usage_limit;
            $offer->customer_limit_per_offer = $request->customer_limit_per_offer ?? 0;
            $offer->customer_usage_limit = $request->customer_usage_limit;

            if ($request->hasFile('banner_image')) {
                if ($offer->banner_image) {
                    $this->delete('bogo-offer/' . $offer->banner_image);
                }
                $offer->banner_image = $this->upload('bogo-offer/', 'webp', $request->file('banner_image'));
                $offer->banner_image_storage_type = 'public';
            }

            $offer->save();

            // Clear old relationships
            BogoOfferCategory::where('bogo_offer_id', $offer->id)->delete();
            BogoOfferProduct::where('bogo_offer_id', $offer->id)->delete();
            BogoOfferTag::where('bogo_offer_id', $offer->id)->delete();

            // Save categories if apply_type is category related
            if (in_array($request->apply_type, ['category', 'sub_category', 'sub_sub_category'])) {
                $this->saveCategories($offer, $request);
            }

            // Save products if apply_type is product
            if ($request->apply_type == 'product' && $request->product_ids) {
                foreach ($request->product_ids as $productId) {
                    BogoOfferProduct::create([
                        'bogo_offer_id' => $offer->id,
                        'product_id' => $productId
                    ]);
                }
            }

            // Save tags if apply_type is tag
            if ($request->apply_type == 'tag' && $request->tag_ids) {
                foreach ($request->tag_ids as $tagId) {
                    BogoOfferTag::create([
                        'bogo_offer_id' => $offer->id,
                        'tag_id' => $tagId
                    ]);
                }
            }

            DB::commit();
            Toastr::success(translate('bogo_offer_updated_successfully'));
            return redirect()->route('admin.bogo-offer.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Toastr::error(translate('something_went_wrong') . ': ' . $e->getMessage());
            return back();
        }
    }

    /**
     * Update offer status
     */
    public function updateStatus(Request $request)
    {
        $offer = $this->bogoOffer->findOrFail($request->id);
        $offer->status = $request->status;
        $offer->save();

        return response()->json([
            'success' => true,
            'message' => translate('status_updated_successfully')
        ]);
    }

    /**
     * Delete offer
     */
    public function destroy($id)
    {
        $offer = $this->bogoOffer->findOrFail($id);

        if ($offer->banner_image) {
            $this->delete('bogo-offer/' . $offer->banner_image);
        }

        $offer->delete();

        Toastr::success(translate('bogo_offer_deleted_successfully'));
        return redirect()->route('admin.bogo-offer.index');
    }

    /**
     * Search products for BOGO offer
     */
    public function searchProducts(Request $request)
    {
        $search = $request->search;
        $products = $this->product
            ->where('status', 1)
            ->where('request_status', 1)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }

    /**
     * Get sub-categories by parent
     */
    public function getSubCategories(Request $request)
    {
        $subCategories = $this->category
            ->where('parent_id', $request->parent_id)
            ->get();

        return response()->json([
            'success' => true,
            'sub_categories' => $subCategories
        ]);
    }

    /**
     * Get products by category
     */
    public function getProductsByCategory(Request $request)
    {
        $products = $this->product
            ->where('status', 1)
            ->where('request_status', 1)
            ->where(function ($q) use ($request) {
                if ($request->category_type == 'main') {
                    $q->where('category_id', $request->category_id);
                } elseif ($request->category_type == 'sub') {
                    $q->where('sub_category_id', $request->category_id);
                } elseif ($request->category_type == 'sub_sub') {
                    $q->where('sub_sub_category_id', $request->category_id);
                }
            })
            ->get();

        return response()->json([
            'success' => true,
            'products' => $products
        ]);
    }
}
