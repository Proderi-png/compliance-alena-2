<?php

namespace App\Services;

use App\Models\ServiceRequestModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\SharePointService;
use Illuminate\Support\Facades\Storage;
use App\Services\StorageService;
use Illuminate\Support\Facades\Log;



class ServiceRequests
{
    public static $db;

    public static function isPending($id)
    {
        $status = ServiceRequestModel::find($id)?->status;
        return in_array($status, ['Pendiente', 'Rechazada']);
    }

    public static function getServiceRequest($id)
    {
        return ServiceRequestModel::find($id);
    }

    public static function findByCode($code)
    {
        return ServiceRequestModel::where('code', $code)->first();
    }

    public static function urlResultBycode($code)
    {
        return ServiceRequestModel::select('id', 'result_document')->where('code', $code)->first();
    }

    public static function urlconceptBycode($code)
    {
        return ServiceRequestModel::select('id', 'concept_document')->where('code', $code)->first();
    }

    public static function countStatus($status, $key = null, $value = null)
    {
        $query = ServiceRequestModel::where('status', $status);
        if ($key && $value) {
            $query->where($key, $value);
        } else {
            $query->where('user_id', Auth::user()->id);
        }
        return $query->count();
    }

    public static function countStatusIn($array, $key = null, $value = null)
    {
        if ($key && $value) {
            return ServiceRequestModel::whereIn('status', $array)->where($key, $value)->count();
        }
        return ServiceRequestModel::whereIn('status', $array)->where('user_id', Auth::user()->id)->count();
    }

    public static function count($key = null, $value = null)
    {
        if ($key && $value) {
            return ServiceRequestModel::where($key, $value)->count();
        }
        return ServiceRequestModel::where('user_id', Auth::user()->id)->count();
    }

    public static function countwhereNotIn($array, $key = null, $value = null)
    {
        $query = ServiceRequestModel::whereNotIn('status', $array);
        if ($key && $value) {
            $query->where($key, $value);
        } else {
            $query->where('user_id', Auth::user()->id);
        }
        return $query->count();
    }

    /**
     * Métodos para contar TODAS las solicitudes sin filtro de usuario (para dashboard)
     */
    public static function countStatusAll($status)
    {
        return ServiceRequestModel::where('status', $status)->count();
    }

    public static function countStatusInAll($array)
    {
        return ServiceRequestModel::whereIn('status', $array)->count();
    }

    public static function countwhereNotInAll($array)
    {
        return ServiceRequestModel::whereNotIn('status', $array)->count();
    }

    public static function countAll()
    {
        return ServiceRequestModel::count();
    }

    public static function countType_service($type_service)
    {
        return ServiceRequestModel::where('type_service', $type_service)
            ->where('user_id', Auth::user()->id)
            ->count();
    }

    public static function countType_serviceAll($type_service)
    {
        return ServiceRequestModel::where('type_service', $type_service)->count();
    }

    // -------------------------------------------------------------------------
    // Métodos filtrados por compañías asignadas al operador
    // Usan la relación service_requests.user_id → users.company_id
    // -------------------------------------------------------------------------

    public static function countStatusByCompanies($status, $companyIds)
    {
        return ServiceRequestModel::where('status', $status)
            ->whereHas('user', fn($q) => $q->whereIn('company_id', $companyIds))
            ->count();
    }

    public static function countStatusInByCompanies(array $statuses, $companyIds)
    {
        return ServiceRequestModel::whereIn('status', $statuses)
            ->whereHas('user', fn($q) => $q->whereIn('company_id', $companyIds))
            ->count();
    }

    public static function countWhereNotInByCompanies(array $excludedStatuses, $companyIds)
    {
        return ServiceRequestModel::whereNotIn('status', $excludedStatuses)
            ->whereHas('user', fn($q) => $q->whereIn('company_id', $companyIds))
            ->count();
    }

    public static function countType_serviceByCompanies($type_service, $companyIds)
    {
        return ServiceRequestModel::where('type_service', $type_service)
            ->whereHas('user', fn($q) => $q->whereIn('company_id', $companyIds))
            ->count();
    }

    public static function countByCompanies($companyIds)
    {
        return ServiceRequestModel::whereHas('user', fn($q) => $q->whereIn('company_id', $companyIds))
            ->count();
    }


    public static function uploadFile($arrayfile, $folderPath, $serviceStorage = "default")
    {
        $storage = new StorageService(
            $arrayfile,
            $folderPath,
            $serviceStorage
        );
        return $storage->upload()->get();
    }

    public static function existsFile($file, $serviceStorage = "default")
    {
        $storage = new StorageService($file, '', $serviceStorage);
        return $storage->exists();
    }

    public static function storage($araryfile, $folderPath, $serviceStorage = "local")
    {
        switch ($serviceStorage) {
            case 'SharePoint':
                $servicio = new SharePointService();
                foreach ($araryfile as $file) {
                    $servicio->uploadFile2(
                        'teslaconsultingg.sharepoint.com,85776336-43be-4a6c-aa8d-c4d18017de99,cba81919-ea1c-4900-9815-f993f283e67a',
                        '01HSS3THN6Y2GOVW7725BZO354PWSELRRZ',
                        $file,       //public_path('robots.txt'),
                        $folderPath //'/CLIENTES/DEMO/24/08/24/steven'
                    );
                }
                return ["url" => $servicio->createFolderLink($folderPath)];
                break;

            case 's3':
                $array = [];
                foreach ($araryfile as $key => $file) {
                    $name = explode("/", $file)[1];
                    $destination = $folderPath . "/" . $name;
                    Storage::disk('s3')->move($file, $destination);
                    $array[$key] = $destination;
                }
                return $array;
                break;

            default:
                $array = [];
                foreach ($araryfile as $key => $file) {
                    $name = explode("/", $file)[1];
                    $destination = "public/" . $folderPath . "/" . $name;
                    Storage::move($file, $destination);
                    Storage::setVisibility($destination, 'public');
                    $array[$key] = $folderPath . "/" . $name;
                }
                return $array;
                break;
        }
    }

    public static function storageResult($araryfile, $folderPath, $serviceStorage = "local")
    {
        switch ($serviceStorage) {
            case 'SharePoint':
                $servicio = new SharePointService();
                foreach ($araryfile as $file) {
                    $servicio->uploadFile2(
                        'teslaconsultingg.sharepoint.com,85776336-43be-4a6c-aa8d-c4d18017de99,cba81919-ea1c-4900-9815-f993f283e67a',
                        '01HSS3THN6Y2GOVW7725BZO354PWSELRRZ',
                        $file,       //public_path('robots.txt'),
                        $folderPath //'/CLIENTES/DEMO/24/08/24/steven'
                    );
                }
                return ["url" => $servicio->createFolderLink($folderPath)];
                break;

            case 's3':
                $array = [];
                foreach ($araryfile as $key => $file) {
                    $name = explode("/", $file)[1];
                    $destination = $folderPath . "/" . $name;
                    Storage::disk('s3')->move($file, $destination);
                    $array[$key] = $destination;
                }
                return $array;
                break;

            default:
                $array = [];
                foreach ($araryfile as $key => $file) {
                    $name = explode("/", $file)[1];
                    $destination = "public/" . $folderPath . "/" . $name;
                    Storage::move($file, $destination);
                    Storage::setVisibility($destination, 'public');
                    $array[$key] = $folderPath . "/" . $name;
                }
                return $array;
                break;
        }
    }


    public static function generalreports($filters)
    {
        return DB::table('service_requests')
            ->select(
                'service_requests.*',

                'cliente.email as client_email',
                'cliente.name as client_name',
                'cliente.lastname as client_lastname',

                'operador.name as operador_name',
                'operador.lastname as operador_lastname',

                'companies.name as companies',
                'companies.email as company_email',
                'companies.type as company_type',
                'companies.nit as company_nit',
                'companies.services as company_services',
                'companies.billing_time as company_billing_time',
                'companies.payment_days as company_payment_days'
            )
            ->leftJoin('users as cliente', 'cliente.id', '=', 'service_requests.user_id')
            ->leftJoin('users as operador', 'operador.id', '=', 'service_requests.user_operador_id')
            ->leftJoin('companies', 'companies.id', '=', 'cliente.company_id')
            ->when($filters['status'] ?? null, function ($query, $status) {
                $query->where('service_requests.status', $status);
            })
            ->when($filters['result'] ?? null, function ($query, $result) {
                $query->where('service_requests.result', $result);
            })
            ->when($filters['company'] ?? null, function ($query, $companies) {
                if (is_array($companies)) {
                    $query->whereIn('companies.id', $companies);
                } else {
                    $query->where('companies.id', $companies);
                }
            })
            ->when($filters['desde'] ?? null, function ($query, $inial) {
                $query->where('service_requests.created_at', '>=', $inial);
            })
            ->when($filters['hasta'] ?? null, function ($query, $final) {
                $query->where('service_requests.created_at', '<=', $final);
            })
            ->when($filters['type_service'] ?? null, function ($query, $type_service) {
                $query->where('service_requests.type_service', $type_service);
            })
            ->when($filters['array_type_service'] ?? null, function ($query, $array_type_service) {
                $query->whereIn('service_requests.type_service', $array_type_service);
            })
            ->when($filters['operador'] ?? null, function ($query, $operador) {
                $query->where('service_requests.user_operador_id', $operador);
            })
            ->when($filters['array_status_accounting'] ?? null, function ($query, $array_status_accounting) {
                $query->whereIn('service_requests.status_accounting', $array_status_accounting);
            })
            ->when($filters['status_accounting'] ?? null, function ($query, $status_accounting) {
                $query->where('service_requests.status_accounting', $status_accounting);
            })
            ->when($filters['user_id'] ?? null, function ($query, $user) {
                $query->where('service_requests.user_id', $user);
            })
            ->when($filters['array_payment_supplier'] ?? null, function ($query, $array_payment_supplie) {
                $query->whereIn('service_requests.status_payment_supplier', $array_payment_supplie);
            })
            ->when($filters['payment_supplier'] ?? null, function ($query, $payment_supplier) {
                $query->where('service_requests.status_payment_supplier', $payment_supplier);
            })
            ->tap(fn ($query) => self::applyPepAndDdiFilters($query, $filters))
            ->get();
    }

    public static function paginatereports($filters, $paginate = 20)
    {
        return DB::table('service_requests')
            ->select(
                'service_requests.*',
                'cliente.name as client_name',
                'cliente.lastname as client_lastname',
                'operador.name as operador_name',
                'operador.lastname as operador_lastname',
                'companies.name as companies'
            )
            ->leftJoin('users as cliente', 'cliente.id', '=', 'service_requests.user_id')
            ->leftJoin('users as operador', 'operador.id', '=', 'service_requests.user_operador_id')
            ->leftJoin('companies', 'companies.id', '=', 'cliente.company_id')
            ->when($filters['status'] ?? null, function ($query, $status) {
                $query->where('service_requests.status', $status);
            })
            ->when($filters['result'] ?? null, function ($query, $result) {
                $query->where('service_requests.result', $result);
            })

            ->when($filters['desde'] ?? null, function ($query, $inial) {
                $query->where('service_requests.created_at', '>=', $inial);
            })
            ->when($filters['hasta'] ?? null, function ($query, $final) {
                $query->where('service_requests.created_at', '<=', $final);
            })
            ->when($filters['array_type_service'] ?? null, function ($query, $array_type_service) {
                $query->whereIn('service_requests.type_service', $array_type_service);
            })
            ->when($filters['type_service'] ?? null, function ($query, $type_service) {
                $query->where('service_requests.type_service', $type_service);
            })
            ->when($filters['operador'] ?? null, function ($query, $operador) {
                $query->where('service_requests.user_operador_id', $operador);
            })
            ->when($filters['array_status_accounting'] ?? null, function ($query, $array_status_accounting) {
                $query->whereIn('service_requests.status_accounting', $array_status_accounting);
            })
            ->when($filters['status_accounting'] ?? null, function ($query, $status_accounting) {
                $query->where('service_requests.status_accounting', $status_accounting);
            })
            ->when($filters['user_id'] ?? null, function ($query, $user) {
                $query->where('service_requests.user_id', $user);
            })
            ->when($filters['array_payment_supplie'] ?? null, function ($query, $array_payment_supplie) {
                $query->whereIn('service_requests.status_payment_supplier', $array_payment_supplie);
            })
            ->when($filters['payment_supplier'] ?? null, function ($query, $payment_supplier) {
                $query->where('service_requests.status_payment_supplier', $payment_supplier);
            })
            ->when($filters['company'] ?? null, function ($query, $companies) {
                if (is_array($companies)) {
                    $query->whereIn('companies.id', $companies);
                } else {
                    $query->where('companies.id', $companies);
                }
            })
            ->tap(fn ($query) => self::applyPepAndDdiFilters($query, $filters))
            ->paginate($paginate);
    }

    private static function applyPepAndDdiFilters($query, $filters): void
    {
        $isPep = $filters['is_pep'] ?? null;
        if ($isPep === 'Sí') {
            $query->where('service_requests.is_pep', 'Sí');
        } elseif ($isPep === 'No') {
            $query->where(fn ($q) => $q->where('service_requests.is_pep', 'No')->orWhereNull('service_requests.is_pep'));
        }

        $ddi = $filters['ddi'] ?? null;
        if ($ddi === 'Sí') {
            $query->whereNotNull('service_requests.intensified_at');
        } elseif ($ddi === 'No') {
            $query->whereNull('service_requests.intensified_at');
        }
    }
}
