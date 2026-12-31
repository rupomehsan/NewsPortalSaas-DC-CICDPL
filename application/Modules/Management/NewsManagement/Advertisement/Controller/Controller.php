<?php

namespace Modules\Management\NewsManagement\Advertisement\Controller;
use Modules\Management\NewsManagement\Advertisement\Actions\GetAllData;
use Modules\Management\NewsManagement\Advertisement\Actions\DestroyData;
use Modules\Management\NewsManagement\Advertisement\Actions\GetSingleData;
use Modules\Management\NewsManagement\Advertisement\Actions\StoreData;
use Modules\Management\NewsManagement\Advertisement\Actions\UpdateData;
use Modules\Management\NewsManagement\Advertisement\Actions\UpdateStatus;
use Modules\Management\NewsManagement\Advertisement\Actions\SoftDelete;
use Modules\Management\NewsManagement\Advertisement\Actions\RestoreData;
use Modules\Management\NewsManagement\Advertisement\Actions\ImportData;
use Modules\Management\NewsManagement\Advertisement\Validations\BulkActionsValidation;
use Modules\Management\NewsManagement\Advertisement\Validations\DataStoreValidation;
use Modules\Management\NewsManagement\Advertisement\Actions\BulkActions;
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
