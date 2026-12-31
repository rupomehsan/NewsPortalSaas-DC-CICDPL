<?php

namespace Modules\Management\NewsManagement\News\Actions;

use App\Support\News;

class StoreData
{
    static $model = \Modules\Management\NewsManagement\News\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = array_filter($request->validated(), fn ($value) => $value !== null);   // an empty box takes the table's default

            unset($requestData['cover_image']);
            if ($request->hasFile('cover_image')) {
                $requestData['cover_image'] = uploader($request->file('cover_image'), 'uploads/NewsManagement/News');
            }
            unset($requestData['gallery']);
            $gallery = News::galleryFrom($request, 'uploads/NewsManagement/News', null);
            if ($gallery !== null) {
                $requestData['gallery'] = $gallery;
            }
            $requestData = News::prepare($requestData);

            $data = self::$model::query()->create($requestData);

            return messageResponse('Item added successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
