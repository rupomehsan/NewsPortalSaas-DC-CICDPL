<?php

namespace Modules\Management\SaaSManagement\PlatformGuide\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

/** Central model (not tenant-scoped): one instruction or video for the shops of some packages. */
class Model extends EloquentModel
{
    /** In the order the shops see them */
    public const SECTIONS = ['start', 'product', 'order', 'website', 'stock', 'accounts', 'customer', 'settings', 'billing', 'other'];

    protected $table = 'platform_guides';
    protected $guarded = [];
    protected $casts = ['title' => 'array', 'body' => 'array', 'packages' => 'array', 'is_published' => 'boolean'];

    public function scopeForPackage($q, string $package)
    {
        return $q->where('is_published', true)->whereJsonContains('packages', $package)->orderBy('sort_order')->orderBy('id');
    }
}
