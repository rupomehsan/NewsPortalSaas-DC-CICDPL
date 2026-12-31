<?php

namespace Modules\Management\NewsManagement\Epaper\Actions;

class StoreData
{
    static $model = \Modules\Management\NewsManagement\Epaper\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = array_filter($request->validated(), fn ($value) => $value !== null);   // an empty box takes the table's default

            unset($requestData['cover_image']);
            if ($request->hasFile('cover_image')) {
                $requestData['cover_image'] = uploader($request->file('cover_image'), 'uploads/NewsManagement/Epaper');
            }
            unset($requestData['pdf_file']);
            if ($request->hasFile('pdf_file')) {
                $requestData['pdf_file'] = uploader($request->file('pdf_file'), 'uploads/NewsManagement/Epaper');
            }

            $data = self::$model::query()->create($requestData);

            return messageResponse('Item added successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
