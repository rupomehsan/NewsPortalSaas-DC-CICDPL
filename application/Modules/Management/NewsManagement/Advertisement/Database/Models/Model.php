<?php

namespace Modules\Management\NewsManagement\Advertisement\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one website
    use \App\Support\BumpsShopCache;           // the website and the lists are cached
    use HasFactory, SoftDeletes;

    protected $table = "advertisements";
    protected $guarded = [];

    protected static function booted()
    {
        static::created(function ($data) {
            // the words of the title, short, and a number that no other row has
            $words = rtrim(substr(Str::slug($data->title ?? $data->name ?? 'item'), 0, 60), '-');
            $data->slug = ltrim($words . '-' . random_int(100, 999) . $data->id . random_int(100, 999), '-');
            if (auth()->check()) {
                $data->creator = auth()->user()->id ?? null;
            }
            $data->save();
        });
    }

    public function scopeActive($q)
    {
        return $q->where('status', 'active');
    }

    public function scopeInactive($q)
    {
        return $q->where('status', 'inactive');
    }

    /** Shown on the website today */
    public function scopeRunning($q)
    {
        $today = substr(\App\Support\News::now(), 0, 10);

        return $q->where('status', 'active')->whereNotNull('image')
            ->where(fn ($w) => $w->whereNull('start_date')->orWhere('start_date', '<=', $today))
            ->where(fn ($w) => $w->whereNull('end_date')->orWhere('end_date', '>=', $today));
    }
}
