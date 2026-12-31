<?php

namespace Modules\Management\NewsManagement\ReaderMessage\Actions;

class StoreData
{
    static $model = \Modules\Management\NewsManagement\ReaderMessage\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = array_filter($request->validated(), fn ($value) => $value !== null);   // an empty box takes the table's default

            $data = self::$model::query()->create($requestData);

            return messageResponse('Item added successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
