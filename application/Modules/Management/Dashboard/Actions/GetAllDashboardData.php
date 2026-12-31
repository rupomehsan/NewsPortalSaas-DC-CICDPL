<?php

namespace Modules\Management\Dashboard\Actions;

use App\Support\CurrentPackage;
use App\Support\News;
use Illuminate\Http\Request;
use Modules\Management\NewsManagement\News\Database\Models\Model as Article;
use Modules\Management\NewsManagement\NewsComment\Database\Models\Model as Comment;
use Modules\Management\NewsManagement\ReaderMessage\Database\Models\Model as ReaderMessage;
use Modules\Management\NewsManagement\Reporter\Database\Models\Model as Reporter;

/**
 * The first page of a portal's panel (resources/js/backend/Views/Management/Dashboard).
 * A part that is closed in the package or for this user is not in the answer at all.
 */
class GetAllDashboardData
{
    public static function execute(Request $request)
    {
        $role = auth('api')->user()?->role()->with('permissions')->first();
        // The package is asked first, then the role; serial_no 1 is the owner (the same rule as CheckPermission)
        $sees = fn (string $module) => CurrentPackage::allows("$module-view") && $role && ($role->serial_no == 1 || $role->hasPermission("$module-view"));
        $data = [];

        if ($sees('news')) {
            $now   = News::now();
            $today = substr($now, 0, 10);
            $row   = fn ($n) => ['slug' => $n->slug, 'title' => $n->title, 'state' => $n->news_status ?: 'draft', 'category' => $n->newsCategoryId?->name, 'views' => (int) $n->views, 'at' => News::iso($n->published_at) ?? $n->created_at?->toIso8601String()];
            $list  = fn () => Article::active()->select(['id', 'slug', 'title', 'news_status', 'news_category_id', 'views', 'published_at', 'created_at'])->with('newsCategoryId');

            $data['news'] = [
                'today'     => Article::published()->where('published_at', '>=', "$today 00:00:00")->count(),
                'published' => Article::published()->count(),
                'review'    => Article::active()->where('news_status', 'review')->count(),
                'drafts'    => Article::active()->where('news_status', 'draft')->count(),
                'scheduled' => Article::active()->where('news_status', 'published')->where('published_at', '>', $now)->count(),
                'views'     => (int) Article::active()->sum('views'),
                'latest'    => $list()->latest('id')->limit(8)->get()->map($row),
                'waiting'   => $list()->where('news_status', 'review')->latest('id')->limit(5)->get()->map($row),
                'popular'   => $list()->where('news_status', 'published')->where('views', '>', 0)->orderByDesc('views')->limit(5)->get()->map($row),
            ];
        }
        if ($sees('reporter')) {
            $data['reporters'] = Reporter::active()->count();
        }
        if ($sees('news-comment')) {
            $data['comments'] = ['waiting' => Comment::active()->where('comment_status', 'pending')->count()];
        }
        if ($sees('reader-message')) {
            $data['messages'] = [
                'new'    => ReaderMessage::active()->where('message_status', 'new')->count(),
                'latest' => ReaderMessage::active()->latest('id')->limit(5)->get()
                    ->map(fn ($m) => ['slug' => $m->slug, 'name' => $m->name, 'type' => $m->message_type ?: 'general', 'status' => $m->message_status ?: 'new', 'at' => $m->created_at?->toIso8601String()]),
            ];
        }

        return entityResponse($data);
    }
}
