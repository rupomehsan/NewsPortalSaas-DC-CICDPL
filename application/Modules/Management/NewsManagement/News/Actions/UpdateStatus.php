<?php

namespace Modules\Management\NewsManagement\News\Actions;

use App\Support\News;

class UpdateStatus
{
    static $model = \Modules\Management\NewsManagement\News\Database\Models\Model::class;

    public static function execute()
    {
        try {
            if (!$data = self::$model::query()->where('slug', request('slug'))->first()) {
                return messageResponse('Data not found...', $data, 404, 'error');
            }
            if (!News::mayChange($data)) {
                return News::refuse();
            }
            if ($data->status == 'active') {
                $data->status = 'inactive';
            } else {
                $data->status = 'active';
            }
            $data->update();
            return messageResponse('Item updated successfully',$data, 201);
        } catch (\Exception $e) {
            return messageResponse($e->getMessage(),[], 500, 'server_error');
        }
    }
}
