<?php
namespace App\Services;

use App\Services\SharePointService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;



class StorageService
{
    public $ArrayFile;
    public $Destination;
    public $Storage;
    public $url;
    public $RootPath = "ClIENTES";
    public $ExistsFile = [];
    public $expired = 43800; //1 mes

    public function __construct($arrayfile = [], string $destination = "", string $storage = "default")
    {
        if ($storage == "default")
        {
            $storage = env('STORAGE');
        }
        $this->ArrayFile    = is_array($arrayfile) ? $arrayfile : [$arrayfile];
        $this->Destination  = $destination;
        $this->Storage      = $storage;
    }

    public function __call($name, $arguments)
    {
        if (method_exists(self::class, $name)) {
            return self::$name(...$arguments);
        }
    }

    public static function set(array $items)
    {
        $instance = new self();

        foreach ($items as $key => $value) {
            if (property_exists($instance, $key)) {
                $instance->$key = $value;
            }
        }

        if ($instance->Storage == "default" || $instance->Storage == null) {
            $instance->Storage = env('STORAGE', 'local');
        }

        return $instance;
    }

    public function upload()
    {
        switch ($this->Storage) {
            case 'SharePoint':
                $this->uploadToSharePoint();
                break;

            case 's3':
                $this->uploadToS3();
                break;

            case 'SharePoint_PA':
                $this->uploadToSharePointPowerAutomate();
                break;

            default:
                $this->uploadToDefaultStorage();
                break;
        }

        return $this;
    }

    private function uploadToSharePoint(): void
    {
        $servicio = new SharePointService();
        foreach ($this->ArrayFile as $file) {
            $servicio->uploadFile2(
                config('services.sharepoint.site_id'),
                config('services.sharepoint.drive_id'),
                $file,
                $this->Destination
            );
        }
        $this->url = ["url" => $servicio->createFolderLink($this->Destination)];
    }

    private function uploadToS3(): void
    {
        $array = [];
        foreach ($this->ArrayFile as $key => $file) {
            $name = basename($file);
            $destinationfinal = $this->Destination . "/" . $name;
            Storage::disk('s3')->put($destinationfinal, Storage::get($file));
            $array[$key] = $destinationfinal;
            Storage::delete($file);
        }
        $this->url = $array;
    }

    private function uploadToSharePointPowerAutomate(): void
    {
        $formatsArray = [];
        foreach ($this->ArrayFile as $key => $format) {
            $documentName = str_replace('ope-service-request/', '', $format);
            $documentBase64 = base64_encode(Storage::get($format));

            $templateAttachments = [
                'name' => $documentName,
                'content' => $documentBase64
            ];

            $formatsArray[] = $templateAttachments;
        }

        Http::retry(3, 10000000)->post(
            env('SHAREPOINT_POWER_AUTOMATE'),
            [
                "path" => $this->Destination,
                "attachments" => $formatsArray
            ]
        );

        $this->url = $this->Destination;
    }

    private function uploadToDefaultStorage(): void
    {
        $array = [];
        foreach ($this->ArrayFile as $key => $file) {
            $name = explode("/", $file)[1];
            $destination = "public/" . $this->Destination . "/" . $name;
            Storage::move($file, $destination);
            Storage::setVisibility($destination, 'public');
            $array[$key] = $this->Destination . "/" . $name;
        }
        $this->url = $array;
    }

    public function generatePath(Array $Arrayitems)
    {
        $this->Destination = $this->RootPath."/".$Arrayitems['client']."/".date('Y')."/".date('m')."/".$Arrayitems['evaluated'].$Arrayitems['path'];
        return $this;
    }


    public function exists()
    {
        switch ($this->Storage) {
            case 'value':
                case 'SharePoint':
                    return $this->existsToSharePoint();
                    break;

                case 's3':
                    return $this->existsToS3();
                    break;

                case 'SharePoint_PA':
                    return $this->existsToSharePointPowerAutomate();
                    break;

                default:
                    return $this->existsToDefaultStorage();
                    break;
        }
    }


    private function existsToS3()
    {

        foreach ($this->ArrayFile as $file) {
            if(Storage::disk('s3')->exists($file))
            {
                return true;
            }else
            {
                return false;
            }
        }
    }

    private function existsToDefaultStorage()
    {
        foreach ($this->ArrayFile as $file) {
            if(Storage::exists($file))
            {
                return true;
            }else
            {
                return false;
            }
        }
    }

    private function existsToSharePointPowerAutomate()
    {

    }

    private function existsToSharePoint()
    {

    }

    // public function getUrl($file = [])
    // {
    //     if($file)
    //     {
    //         $this->ArrayFile = $file;
    //     }
    //     switch ($this->Storage) {
    //         case 'value':
    //             case 'SharePoint':
    //                 return $this->existsToSharePoint();
    //                 break;

    //             case 's3':
    //                 return $this->getFileToS3();
    //                 break;

    //             case 'SharePoint_PA':
    //                 return $this->existsToSharePointPowerAutomate();
    //                 break;

    //             default:
    //                 return $this->getFileToDefaultStorage();
    //                 break;
    //     }
    // }

    public static function getUrl($file = [], $storage = "default")
    {
        // Crear una instancia de la clase
        $instance = new self($file, "", $storage);

        // Asignar el archivo si se pasa como argumento
        // if (!empty($file)) {
        //     $instance->ArrayFile = is_array($file) ? $file : [$file];
        // }

        // Lógica de obtención de URL según el tipo de almacenamiento
        switch ($instance->Storage) {
            case 'SharePoint':
                return $instance->existsToSharePoint();
            case 's3':
                return $instance->getFileToS3();
            case 'SharePoint_PA':
                return $instance->existsToSharePointPowerAutomate();
            default:
                return $instance->getFileToDefaultStorage();
        }
    }

    private function getFileToDefaultStorage()
    {

    }

    private function getFileToS3()
    {
        foreach ($this->ArrayFile as $key => $files) {
            $file = array_values( $files)[0];

            return Storage::disk('s3')->temporaryUrl(
                $file,
                Carbon::now()->addMinutes($this->expired)
            );

        }
    }

    public static function download($file, $storage = "default")
    {
        $instance = new self($file, "", $storage);
        switch ($instance->Storage) {
            case 'SharePoint':
                return $instance->downloadToSharePoint();
            case 's3':
                return $instance->downloadToS3();
            case 'SharePoint_PA':
                return $instance->downloadToSharePointPowerAutomate();
            default:
                return $instance->downloadToDefaultStorage();
        }
    }

    public function downloadToS3()
    {
        foreach ($this->ArrayFile as $file) {
            return Storage::disk('s3')->download($file);
        }
    }

    public function downloadToDefaultStorage()
    {
        foreach ($this->ArrayFile as $file) {
            return Storage::download($file);

        }
    }

    public function get()
    {
        Log::info("get:");
        Log::info($this->url);
        return $this->url;
    }
}
