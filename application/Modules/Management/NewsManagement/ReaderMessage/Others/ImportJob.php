<?php

namespace Modules\Management\NewsManagement\ReaderMessage\Others;

use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public $data;
    public $header;

    public function __construct($data, $header)
    {
        $this->data = $data;
        $this->header = $header;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $model   = \Modules\Management\NewsManagement\ReaderMessage\Database\Models\Model::class;
        $columns = array_flip(['name', 'phone', 'email', 'message_type', 'message_status', 'message', 'note', 'status']);     // nothing else in the file is used (never tenant_id)
        foreach ($this->data as $item) {
            if (count($this->header) !== count($item)) {
                continue;
            }
            $row = array_filter(array_intersect_key(array_combine($this->header, $item), $columns), fn ($value) => $value !== null && $value !== '');
            if (!empty($row['name'])) {
                $model::create($row);
            }
        }
    }
}
