<?php

namespace Modules\Management\NewsManagement\Reporter\Controller;
use Modules\Management\NewsManagement\Reporter\Actions\GetAllData;
use Modules\Management\NewsManagement\Reporter\Actions\DestroyData;
use Modules\Management\NewsManagement\Reporter\Actions\GetSingleData;
use Modules\Management\NewsManagement\Reporter\Actions\StoreData;
use Modules\Management\NewsManagement\Reporter\Actions\UpdateData;
use Modules\Management\NewsManagement\Reporter\Actions\UpdateStatus;
use Modules\Management\NewsManagement\Reporter\Actions\SoftDelete;
use Modules\Management\NewsManagement\Reporter\Actions\RestoreData;
use Modules\Management\NewsManagement\Reporter\Actions\ImportData;
use Modules\Management\NewsManagement\Reporter\Validations\BulkActionsValidation;
use Modules\Management\NewsManagement\Reporter\Validations\DataStoreValidation;
use Modules\Management\NewsManagement\Reporter\Actions\BulkActions;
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
