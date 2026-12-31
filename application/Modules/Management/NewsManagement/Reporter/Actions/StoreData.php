<?php

namespace Modules\Management\NewsManagement\Reporter\Actions;

class StoreData
{
    static $model = \Modules\Management\NewsManagement\Reporter\Database\Models\Model::class;

    public static function execute($request)
    {
        try {
            $requestData = array_filter($request->validated(), fn ($value) => $value !== null);   // an empty box takes the table's default

            unset($requestData['photo']);
            if ($request->hasFile('photo')) {
                $requestData['photo'] = uploader($request->file('photo'), 'uploads/NewsManagement/Reporter');
            }

            $data = self::$model::query()->create($requestData);

            return messageResponse('Item added successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
