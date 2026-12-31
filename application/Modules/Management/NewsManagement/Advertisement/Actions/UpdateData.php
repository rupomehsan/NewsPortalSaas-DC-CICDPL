<?php

namespace Modules\Management\NewsManagement\Advertisement\Actions;

class UpdateData
{
    static $model = \Modules\Management\NewsManagement\Advertisement\Database\Models\Model::class;

    public static function execute($request, $slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }
            $requestData = $request->validated();

            unset($requestData['image']);
            if ($request->hasFile('image')) {
                $requestData['image'] = uploader($request->file('image'), 'uploads/NewsManagement/Advertisement');
            } elseif ($request->boolean('image_clear')) {
                $requestData['image'] = null;        // "Remove" in the form
            }

            $data->update($requestData);

            return messageResponse('Item updated successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
