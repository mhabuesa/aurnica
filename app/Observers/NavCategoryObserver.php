<?php

namespace App\Observers;

use App\Models\NavCategory;

class NavCategoryObserver
{
    /**
     * Handle the NavCategory "saved" event.
     */
    public function saved(NavCategory $navCategory): void
    {
        cache()->forget('navCategoriesWithProductPreviews');
    }

    /**
     * Handle the NavCategory "deleted" event.
     */
    public function deleted(NavCategory $navCategory): void
    {
        cache()->forget('navCategoriesWithProductPreviews');
    }

    /**
     * Handle the NavCategory "restored" event.
     */
    public function restored(NavCategory $navCategory): void
    {
        cache()->forget('navCategoriesWithProductPreviews');
    }

    /**
     * Handle the NavCategory "force deleted" event.
     */
    public function forceDeleted(NavCategory $navCategory): void
    {
        cache()->forget('navCategoriesWithProductPreviews');
    }
}