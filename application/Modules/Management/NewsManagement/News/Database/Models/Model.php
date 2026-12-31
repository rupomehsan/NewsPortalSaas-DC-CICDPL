<?php

namespace Modules\Management\NewsManagement\News\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Model extends EloquentModel
{
    use \App\Tenancy\Concerns\BelongsToTenant;   // SaaS: rows belong to one website
    use \App\Support\BumpsShopCache;           // the website and the lists are cached
    use HasFactory, SoftDeletes;

    protected $table = "news";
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

    /** On the website now: published, and its time has come (times are typed in Bangladesh time) */
    public function scopePublished($q)
    {
        return $q->where('status', 'active')->where('news_status', 'published')
            ->where(fn ($w) => $w->whereNull('published_at')->orWhere('published_at', '<=', \App\Support\News::now()));
    }

    public function newsCategoryId()
    {
        return $this->belongsTo(\Modules\Management\NewsManagement\NewsCategory\Database\Models\Model::class, 'news_category_id');
    }

    public function reporterId()
    {
        return $this->belongsTo(\Modules\Management\NewsManagement\Reporter\Database\Models\Model::class, 'reporter_id');
    }
}
