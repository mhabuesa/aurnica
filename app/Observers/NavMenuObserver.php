<?php

namespace App\Observers;

use App\Models\NavMenu;

class NavMenuObserver
{
    /**
     * Handle the NavMenu "created" event.
     */
    public function created(NavMenu $navMenu): void
    {
        cache()->forget('navMenus');
    }

    /**
     * Handle the NavMenu "updated" event.
     */
    public function updated(NavMenu $navMenu): void
    {
        cache()->forget('navMenus');
    }

    /**
     * Handle the NavMenu "deleted" event.
     */
    public function deleted(NavMenu $navMenu): void
    {
        cache()->forget('navMenus');
    }

    /**
     * Handle the NavMenu "restored" event.
     */
    public function restored(NavMenu $navMenu): void
    {
        cache()->forget('navMenus');
    }

    /**
     * Handle the NavMenu "force deleted" event.
     */
    public function forceDeleted(NavMenu $navMenu): void
    {
        cache()->forget('navMenus');
    }
}