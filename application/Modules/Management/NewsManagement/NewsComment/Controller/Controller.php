<?php

namespace Modules\Management\NewsManagement\NewsComment\Controller;
use Modules\Management\NewsManagement\NewsComment\Actions\GetAllData;
use Modules\Management\NewsManagement\NewsComment\Actions\DestroyData;
use Modules\Management\NewsManagement\NewsComment\Actions\GetSingleData;
use Modules\Management\NewsManagement\NewsComment\Actions\StoreData;
use Modules\Management\NewsManagement\NewsComment\Actions\UpdateData;
use Modules\Management\NewsManagement\NewsComment\Actions\UpdateStatus;
use Modules\Management\NewsManagement\NewsComment\Actions\SoftDelete;
use Modules\Management\NewsManagement\NewsComment\Actions\RestoreData;
use Modules\Management\NewsManagement\NewsComment\Actions\ImportData;
use Modules\Management\NewsManagement\NewsComment\Validations\BulkActionsValidation;
use Modules\Management\NewsManagement\NewsComment\Validations\DataStoreValidation;
use Modules\Management\NewsManagement\NewsComment\Actions\BulkActions;
use App\Http\Controllers\Controller as ControllersController;


class Controller extends ControllersController
{

    public function index( ){

        $data = GetAllData::execute();
        return $data;
    }

    public function store(DataStoreValidation $request)
    {
        $data = StoreData::execute($request);
        return $data;
    }

    public function show($slug)
    {
        $data = GetSingleData::execute($slug);
        return $data;
    }

    public function update(DataStoreValidation $request, $slug)
    {
        $data = UpdateData::execute($request, $slug);
        return $data;
    }
         public function updateStatus()
    {
        $data = UpdateStatus::execute();
        return $data;
    }

    public function softDelete()
    {
        $data = SoftDelete::execute();
        return $data;
    }
    public function destroy($slug)
    {
        $data = DestroyData::execute($slug);
        return $data;
    }
    public function restore()
    {
        $data = RestoreData::execute();
        return $data;
    }
    public function import()
    {
        $data = ImportData::execute();
        return $data;
    }
    public function bulkAction(BulkActionsValidation $request)
    {
        $data = BulkActions::execute($request);
        return $data;
    }

}
