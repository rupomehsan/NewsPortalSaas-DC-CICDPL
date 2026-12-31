<?php

namespace Modules\Management\NewsManagement\Epaper\Actions;

class UpdateData
{
    static $model = \Modules\Management\NewsManagement\Epaper\Database\Models\Model::class;

    public static function execute($request, $slug)
    {
        try {
            if (!$data = self::$model::query()->where('slug', $slug)->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }
            $requestData = $request->validated();

            unset($requestData['cover_image']);
            if ($request->hasFile('cover_image')) {
                $requestData['cover_image'] = uploader($request->file('cover_image'), 'uploads/NewsManagement/Epaper');
            } elseif ($request->boolean('cover_image_clear')) {
                $requestData['cover_image'] = null;        // "Remove" in the form
            }
            unset($requestData['pdf_file']);
            if ($request->hasFile('pdf_file')) {
                $requestData['pdf_file'] = uploader($request->file('pdf_file'), 'uploads/NewsManagement/Epaper');
            } elseif ($request->boolean('pdf_file_clear')) {
                $requestData['pdf_file'] = null;        // "Remove" in the form
            }

            $data->update($requestData);

            return messageResponse('Item updated successfully', $data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(), [], 500, 'server_error');
        }
    }
}
