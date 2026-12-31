<?php

namespace Modules\Management\NewsManagement\News\Actions;

use App\Support\News;

class UpdateData
{
    static $model = \Modules\Management\NewsManagement\News\Database\Models\Model::class;

    public static function execute($request, $slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }
            if (!News::mayChange($data)) {
                return News::refuse();
            }
            $requestData = $request->validated();

            unset($requestData['cover_image']);
            if ($request->hasFile('cover_image')) {
                $requestData['cover_image'] = uploader($request->file('cover_image'), 'uploads/NewsManagement/News');
            } elseif ($request->boolean('cover_image_clear')) {
                $requestData['cover_image'] = null;        // "Remove" in the form
            }
            unset($requestData['gallery']);
            $gallery = News::galleryFrom($request, 'uploads/NewsManagement/News', $data->gallery);
            if ($gallery !== null) {
                $requestData['gallery'] = $gallery;
            }
            $requestData = News::prepare($requestData, $data);

            $data->update($requestData);

            return messageResponse('Item updated successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
