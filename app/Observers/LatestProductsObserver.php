<?php

namespace App\Observers;

use App\Models\Product;

class LatestProductsObserver
{
    /**
     * Handle the Product "created" event.
     */
    public function created(Product $product): void
    {
        cache()->forget('latestProductsWithReviews');
        cache()->forget('featuredProducts');
    }

    /**
     * Handle the Product "updated" event.
     */
    public function updated(Product $product): void
    {
        cache()->forget('latestProductsWithReviews');
        cache()->forget('featuredProducts');
    }

    /**
     * Handle the Product "deleted" event.
     */
    public function deleted(Product $product): void
    {
        cache()->forget('latestProductsWithReviews');
        cache()->forget('featuredProducts');
    }

    /**
     * Handle the Product "restored" event.
     */
    public function restored(Product $product): void
    {
        cache()->forget('latestProductsWithReviews');
        cache()->forget('featuredProducts');
    }

    /**
     * Handle the Product "force deleted" event.
     */
    public function forceDeleted(Product $product): void
    {
        cache()->forget('latestProductsWithReviews');
        cache()->forget('featuredProducts');
    }
}