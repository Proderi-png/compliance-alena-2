<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use Exception;
use Illuminate\Support\Facades\Cache;

class SharePointService
{
    protected   $accessToken;
    public      $url_base = "https://graph.microsoft.com/v1.0";
    public      $siteId;
    public      $driveId;


    public function __construct()
    {
        $this->accessToken = $this->getAccessToken();
    }

    private function getAccessToken()
    {

        if (Cache::has('sharepoint_access_token')) {
            return Cache::get('sharepoint_access_token');
        }

        $response = Http::withoutVerifying()->asForm()->post('https://login.microsoftonline.com/' . config('services.sharepoint.tenant_id') . '/oauth2/v2.0/token', [
            'grant_type'    => 'client_credentials',
            'client_id'     => config('services.sharepoint.client_id'),
            'client_secret' => config('services.sharepoint.client_secret'),
            'scope'         => 'https://graph.microsoft.com/.default',
        ]);

        if ($response->successful()) {
            $tokenData          = $response->json();
            $expiresInSeconds   = $tokenData['expires_in'];

            Cache::put('sharepoint_access_token', $tokenData['access_token'], $expiresInSeconds);

            return $tokenData['access_token'];
        }

        throw new Exception('Error fetching access token.');
    }

    private function request($method, $path, $options = [])
    {
        $headers = [
            'Authorization' => "Bearer {$this->accessToken}",
            'Accept' => 'application/json',
        ];

        try {
            $response = Http::withoutVerifying()->withHeaders($headers)->$method($this->url_base . $path, $options);
            $response->throw();
            return $response->json();
        } catch (RequestException $e) {
            throw $e;
        }
    }

    // 1. Listar todos los sitios de SharePoint
    public function listSites()
    {
        return $this->request('get', '/sites');
    }

    // 2. Listar todos los drives de un sitio
    public function listDrives($siteId)
    {
        return $this->request('get', "/sites/{$siteId}/drives");
    }

    // 3. Listar todas las carpetas y archivos de un drive de un sitio
    public function listDriveItems($siteId, $driveId)
    {
        return $this->request('get', "/sites/{$siteId}/drives/{$driveId}/root/children");
    }

    // 4. Subir un archivo a una carpeta de un sitio y obtener el enlace compartido
    public function uploadFile($siteId, $driveId, $folderId, $filePath)
    {

        $fileName       = basename($filePath);
        $fileContent    = file_get_contents($filePath);
        $url            = "/sites/{$siteId}/drives/{$driveId}/items/{$folderId}:/$fileName:/content";

        $response = $this->request('put', $url, [
            'body'      => $fileContent,
            'headers'   => [
                'Content-Type' => 'application/octet-stream',
            ],
        ]);

        // Obtener el enlace compartido
        $itemId = $response['id'];
        return $this->request('post', "/sites/{$siteId}/drives/{$driveId}/items/{$itemId}/createLink", [
            'json' => [
                'type'  => 'view', // O 'edit' dependiendo del tipo de enlace que quieras
                'scope' => 'anonymous',
            ],
        ]);
    }

    public function uploadFile2($siteId,$driveId, $filePath, $folderPath)
    {
        $this->siteId = $siteId;
        $this->driveId = $driveId;
         // Encuentra la carpeta padre o créala si no existe
        $parentFolder = $this->findOrCreateFolder($folderPath);
        // Lee el contenido del archivo
        $fileContents = file_get_contents($filePath);

        $encodedFilePath = rawurlencode(basename($filePath));
        $putUrl = "https://graph.microsoft.com/v1.0/sites/{$this->siteId}/drive/items/{$parentFolder['id']}:/{$encodedFilePath}:/content";

        // Prepara la petición para crear el archivo (similar al ejemplo anterior en cURL)
        $data = [
            'name' => basename($filePath),
            'file' => new \stdClass(), // Objeto vacío para indicar que es un archivo
            '@microsoft.graph.conflictBehavior' => 'rename',
            '@microsoft.graph.createUploadSession' => [
                'item' => [
                    '@microsoft.graph.conflictBehavior' => 'rename',
                    'folder' => new \stdClass(),
                    'name' => basename($folderPath),
                    'parentReference' => [
                        'path' => "/drives/{$driveId}/root:" . dirname($folderPath)
                    ]
                ]
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
            'Content-Type' => 'application/json'
        ])->post("https://graph.microsoft.com/v1.0/sites/{$this->siteId}/drive/items/{$parentFolder['id']}/children", $data);
        // ->post("https://graph.microsoft.com/v1.0/sites/{$siteId}/drive/items/root/children", $data);

        // Si la petición es exitosa, obtén la URL de carga y sube el archivo
        if ($response->successful()) {
            $uploadUrl = $response->json();
            $uploadUrl = $uploadUrl['webUrl'];

            // $uploadResponse = Http::put($uploadUrl, $fileContents);
            $uploadResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
                // 'Content-Type' => 'application/json'
            ])->put($putUrl, $fileContents);

            // Si la carga es exitosa, obtén el enlace de descarga del archivo
            if ($uploadResponse->successful()) {
                $fileItem = $uploadResponse->json();
                return $fileItem['@microsoft.graph.downloadUrl'];
            } else {
                // Maneja el error de carga
                throw new \Exception('Error al subir el archivo: ' . $uploadResponse->body());
            }
        } else {
            // Maneja el error de creación del archivo
            throw new \Exception('Error al crear el archivo: ' . $response->body());
        }
    }

    private function findOrCreateFolder($folderPath)
    {
        // Si la ruta es la raíz, devuelve el elemento raíz del drive
        if ($folderPath === '\\') {
            return [
                'id' => 'root',
                'name' => ''
            ];
        }

        $parentFolderPath = dirname($folderPath);
        $folderName = basename($folderPath);

        // Encuentra la carpeta padre
        $parentFolder = $this->findOrCreateFolder($parentFolderPath);

        // Busca una carpeta existente con el mismo nombre base
        $existingFolder = $this->findFolderByName($folderName, $parentFolder['id']);

        if ($existingFolder) {
            // Si existe una carpeta con el mismo nombre base, devuélvela
            return $existingFolder;
        } else {
            // Si no existe, crea la nueva carpeta
            $data = [
                'name' => $folderName,
                'folder' => new \stdClass(),
                '@microsoft.graph.conflictBehavior' => 'rename'
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json'
            ])->post("https://graph.microsoft.com/v1.0/sites/{$this->siteId}/drive/items/{$parentFolder['id']}/children", $data);

            if ($response->successful()) {
                return $response->json();
            } else {
                throw new \Exception('Error al crear la carpeta: ' . $response->body());
            }
        }
    }

    public function createFolderLink($folderPath)
    {
        // Encuentra la carpeta
        $folder = $this->findFolder($folderPath);

        if (!$folder) {
            throw new \Exception('Carpeta no encontrada');
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
            'Content-Type' => 'application/json'
        ])->post("https://graph.microsoft.com/v1.0/sites/{$this->siteId}/drive/items/{$folder['id']}/createLink", [
            'type' => 'view',
            'scope' => 'anonymous'
        ]);

        if ($response->successful()) {
            return $response->json()['link']['webUrl'];
        } else {
            throw new \Exception('Error al crear el enlace de la carpeta: ' . $response->body());
        }
    }

    private function findFolderByName($folderName, $parentItemId)
    {
        $children = $this->listFolders($parentItemId);

        foreach ($children as $child) {
            $folder = $child['folder'] ?? null;
            if($folder)
            {
                if ($child['folder'] && preg_match("/^{$folderName}( \(\d+\))?$/", $child['name'])) {
                    return $child;
                }
            }
        }

        return null;
    }

    public function findFolder($folderPath, $parentItemId = 'root')
    {
        // Obtén los nombres de las carpetas en la ruta
        $folderNames = explode('/', $folderPath);

        // Inicializa el ID del elemento actual con el ID del padre
        $currentItemId = $parentItemId;

        // Itera sobre los nombres de las carpetas
        foreach ($folderNames as $folderName) {
            // Busca la carpeta con el nombre dado dentro de los hijos del elemento actual
            $children = $this->listFolders($currentItemId);
            $foundFolder = null;
            foreach ($children as $child) {
                if ($child['name'] === $folderName && $child['folder']) {
                    $foundFolder = $child;
                    break;
                }
            }

            // Si no se encuentra la carpeta, devuelve null
            if (!$foundFolder) {
                return null;
            }

            // Actualiza el ID del elemento actual para la siguiente iteración
            $currentItemId = $foundFolder['id'];
        }

        // Devuelve la carpeta encontrada
        return $foundFolder;
    }

    public function listFolders($parentItemId = 'root')
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
        ])->get("https://graph.microsoft.com/v1.0/sites/{$this->siteId}/drive/items/{$parentItemId}/children");

        // Procesa la respuesta y devuelve una lista de carpetas
        return $response->json()['value'];
    }

    // 5. Leer un archivo y descargarlo
    public function downloadFile($siteId, $driveId, $itemId)
    {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->accessToken}",
            'Accept'        => 'application/json',
        ])->get("/sites/{$siteId}/drives/{$driveId}/items/{$itemId}/content");

        // Verifica si la respuesta tiene éxito antes de guardar el archivo
        if ($response->successful()) {
            $localFilePath = storage_path("app/downloads/{$itemId}");
            file_put_contents($localFilePath, $response->body());
            return $localFilePath;
        }

        // Si no tiene éxito, lanza una excepción o maneja el error según sea necesario
        $response->throw();
    }

    // 6. Crear una carpeta en un sitio y drive específicos
    public function createFolder($siteId, $driveId, $parentFolderId, $folderName)
    {
        ///sites/{site-id}/drive/items/{parent-item-id}/children
        $url = "/sites/{$siteId}/drive/{$driveId}/items/{$parentFolderId}/children";

        $response = $this->request('post', $url, [
            'json' => [
                'name' => $folderName,
                'folder' => new \stdClass(),  // Se usa un objeto vacío para indicar que es una carpeta
                '@microsoft.graph.conflictBehavior' => 'rename',  // Cambia a 'fail' o 'replace' según lo necesites
            ],
        ]);

        return $response;
    }

    // 7. Leer el contenido de una carpeta específica
    public function getFolderContents($siteId, $driveId, $folderId)
    {
        $url = "/sites/{$siteId}/drives/{$driveId}/items/{$folderId}/children";

        return $this->request('get', $url);
    }

    // Obtener el ID de una carpeta por su nombre
    private function getFolderId($siteId, $driveId, $parentFolderId, $folderName)
    {
        $children = $this->getFolderContents($siteId, $driveId, $parentFolderId);

        foreach ($children['value'] as $child) {
            if ($child['name'] === $folderName && isset($child['folder'])) {
                return $child['id'];
            }
        }

        // Si la carpeta no existe, crearla
        $newFolder = $this->createFolder($siteId, $driveId, $parentFolderId, $folderName);
        return $newFolder['id'];
    }

    // Subir un archivo a una ruta específica en SharePoint, creando carpetas si es necesario
    public function uploadFileToPath($siteId, $driveId, $path, $filePath, $parentFolderId = 'root')
    {
        $folders = explode('/', $path);
        // $parentFolderId = 'root';  // Comenzamos desde la raíz del drive

        // Crear las carpetas necesarias
        foreach ($folders as $folder) {
            $parentFolderId = $this->getFolderId($siteId, $driveId, $parentFolderId, $folder);
        }

        // Subir el archivo a la última carpeta creada o encontrada
        return $this->uploadFile($siteId, $driveId, $parentFolderId, $filePath);
    }
}
