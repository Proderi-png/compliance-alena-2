<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\ServiceRequests;

class UploadStorage implements ShouldQueue
{
    use Queueable;
    public $id;
    public $file;
    public $folderPath;
    public $serviceStorage;

    /**
     * Create a new job instance.
     */
    public function __construct($id,$file, $folderPath, $serviceStorage = "default")
    {
        $this->id = $id;
        $this->file = $file;
        $this->folderPath = $folderPath;
        $this->serviceStorage = $serviceStorage;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $link = ServiceRequests::uploadFile($this->file, $this->folderPath, $this->serviceStorage);
        $service = ServiceRequests::getServiceRequest($this->id)->update(['formats' => $link]);
    }
}
