<?php

namespace App\Support;

use Illuminate\Http\Request;
use Modules\Management\NewsManagement\News\Database\Models\Model as Article;
use Modules\Management\NewsManagement\NewsComment\Database\Models\Model as Comment;
use Modules\Management\NewsManagement\ReaderMessage\Database\Models\Model as ReaderMessage;

/** Small rules shared by the news modules (Modules/Management/NewsManagement) and the website. */
final class News
{
    /** Times in the panel are typed and stored in Bangladesh time */
    public const TIMEZONE = 'Asia/Dhaka';

    public static function now(): string
    {
        return now(self::TIMEZONE)->toDateTimeString();
    }

    /** A stored time as the browser needs it: 2026-12-31T10:30:00+06:00 */
    public static function iso(mixed $time): ?string
    {
        return $time ? \Illuminate\Support\Carbon::parse((string) $time, self::TIMEZONE)->toIso8601String() : null;
    }

    /* ───────────────────────────── who may publish ───────────────────────────── */

    /** The owner, or a role with "Publish News". Everybody else writes drafts and sends them for review. */
    public static function mayPublish(): bool
    {
        $role = auth('api')->user()?->role()->with('permissions')->first();

        return $role && ($role->serial_no == 1 || $role->hasPermission('news-publish'));
    }

    /** News that is already published is only changed by somebody who may publish. */
    public static function mayChange(Article $article): bool
    {
        return $article->news_status !== 'published' || self::mayPublish();
    }

    public static function refuse()
    {
        return messageResponse('This news is published. Only someone who may publish can change it.', [], 403, 'error');
    }

    /** What the form sent, made ready to save. */
    public static function prepare(array $data, ?Article $old = null): array
    {
        if (($data['news_status'] ?? null) === 'published' && !self::mayPublish()) {
            $data['news_status'] = 'review';
        }
        if (!empty($data['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s', strtotime($data['published_at']));
        }
        // published without a time: now
        $status = $data['news_status'] ?? $old?->news_status;
        $time   = array_key_exists('published_at', $data) ? $data['published_at'] : $old?->published_at;
        if ($status === 'published' && !$time) {
            $data['published_at'] = self::now();
        }

        return $data;
    }

    /* ───────────────────────────── pictures and words ───────────────────────────── */

    /** A stored gallery (JSON text) as a list of paths. */
    public static function pictures(mixed $gallery): array
    {
        $list = is_array($gallery) ? $gallery : json_decode((string) $gallery, true);

        return array_values(array_filter((array) $list, fn ($path) => is_string($path) && $path !== ''));
    }

    /**
     * What a form says about its gallery: the saved pictures it kept (only ones that were really there) and the new files.
     * Null when the form has no gallery box, so nothing changes.
     */
    public static function galleryFrom(Request $request, string $folder, mixed $old = null): ?string
    {
        if (!$request->hasFile('gallery') && !$request->has('gallery_present')) {
            return null;
        }
        $kept = array_values(array_intersect(self::pictures($old), (array) $request->input('gallery_kept', [])));
        foreach (array_slice((array) $request->file('gallery', []), 0, 30) as $file) {
            $kept[] = uploader($file, $folder);
        }

        return json_encode($kept);
    }

    /** "Dhaka, Budget" -> ['Dhaka', 'Budget']. @return string[] */
    public static function tags(?string $text): array
    {
        return array_values(array_unique(array_filter(array_map('trim', explode(',', (string) $text)), fn ($tag) => $tag !== '')));
    }

    /* ───────────────────────────── from the website ───────────────────────────── */

    /** The panel shows long texts in an HTML editor, so what a visitor typed is stored escaped. */
    public static function newMessage(array $data): ReaderMessage
    {
        $row = ReaderMessage::create(['message' => e($data['message'])] + $data + ['message_status' => 'new', 'status' => 'active']);
        AdminBell::ring(tenancy()->id(), AdminBell::READER_MESSAGE, $row->slug, $row->name . ' · ' . mb_substr($data['message'], 0, 120));

        return $row;
    }

    /** Waits until somebody approves it. */
    public static function newComment(Article $article, array $data): Comment
    {
        $row = Comment::create(['comment' => e($data['comment']), 'news_id' => $article->id] + $data + ['comment_status' => 'pending', 'status' => 'active']);
        AdminBell::ring(tenancy()->id(), AdminBell::COMMENT, $row->slug, $row->name . ' · ' . mb_substr($data['comment'], 0, 120));

        return $row;
    }
}
