<?php

namespace Modules\Management\NewsManagement\Reporter\Actions;

class UpdateData
{
    static $model = \Modules\Management\NewsManagement\Reporter\Database\Models\Model::class;

    public static function execute($request, $slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }
            $requestData = $request->validated();

            unset($requestData['photo']);
            if ($request->hasFile('photo')) {
                $requestData['photo'] = uploader($request->file('photo'), 'uploads/NewsManagement/Reporter');
            } elseif ($request->boolean('photo_clear')) {
                $requestData['photo'] = null;        // "Remove" in the form
            }

            $data->update($requestData);

            return messageResponse('Item updated successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
