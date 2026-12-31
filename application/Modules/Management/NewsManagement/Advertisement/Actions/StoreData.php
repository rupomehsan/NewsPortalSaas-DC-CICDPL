<?php

namespace Modules\Management\NewsManagement\Advertisement\Actions;

class StoreData
{
    static $model = \Modules\Management\NewsManagement\Advertisement\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = array_filter($request->validated(), fn ($value) => $value !== null);   // an empty box takes the table's default

            unset($requestData['image']);
            if ($request->hasFile('image')) {
                $requestData['image'] = uploader($request->file('image'), 'uploads/NewsManagement/Advertisement');
            }

            $data = self::$model::query()->create($requestData);

            return messageResponse('Item added successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
