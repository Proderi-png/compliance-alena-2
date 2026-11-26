


public function getRequestsByYearAndMonth()
    {
        $data = ServiceRequest::select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('year', 'month')
        ->orderBy('year', 'asc')
        ->orderBy('month', 'asc')
        ->get();

        return $data;
    }

    public function getRequestsByTypeService()
    {
        $data = ServiceRequest::select('type_service', DB::raw('COUNT(*) as total'))
        ->groupBy('type_service')
        ->get();

        return $data;
    }

    public function getRequestsByStatus()
    {
        $data = ServiceRequest::select('status', DB::raw('COUNT(*) as total'))
        ->groupBy('status')
        ->get();

        return $data;
    }

    public function getRequestsByCity()
    {
        $data = ServiceRequest::select('city', DB::raw('COUNT(*) as total'))
        ->groupBy('city')
        ->get();

        return $data;
    }

    public function getRequestsByUser()
    {
        $data = ServiceRequest::select('user_id', DB::raw('COUNT(*) as total'))
        ->groupBy('user_id')
        ->get();

        // Puedes unir con la tabla de usuarios para obtener nombres en lugar de IDs si lo deseas

        return $data;
    }


    // ================================
    // getRequestsByYearAndMonthFiltered() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function getRequestsByYearAndMonthFiltered()
    {
        $data = ServiceRequest::where('type_service', 'Poligrafia')
        ->select(
            DB::raw('YEAR(created_at) as year'),
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
        ->groupBy('year', 'month')
        ->orderBy('year', 'asc')
        ->orderBy('month', 'asc')
        ->get();

        return $data;
    // ================================
    // FIN getRequestsByYearAndMonthFiltered() — LEGACY
    // ================================
    }

    // ================================
    // getRequestsByTypeServiceFiltered() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function getRequestsByTypeServiceFiltered()
    {
        // No es necesario filtrar aquí, ya que solo mostraremos "Poligrafia"

        $data = ServiceRequest::where('type_service', 'Poligrafia')
        ->select('type_service', DB::raw('COUNT(*) as total'))
        ->groupBy('type_service')
        ->get();

        return $data;
    // ================================
    // FIN getRequestsByTypeServiceFiltered() — LEGACY
    // ================================
    }

    // ================================
    // getRequestsByStatusFiltered() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function getRequestsByStatusFiltered()
    {
        $data = ServiceRequest::where('type_service', 'Poligrafia')
        ->select('status', DB::raw('COUNT(*) as total'))
        ->groupBy('status')
        ->get();

        return $data;
    // ================================
    // FIN getRequestsByStatusFiltered() — LEGACY
    // ================================
    }

    // ================================
    // getRequestsByCityFiltered() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function getRequestsByCityFiltered()
    {
        $data = ServiceRequest::where('type_service', 'Poligrafia')
        ->select('city', DB::raw('COUNT(*) as total'))
        ->groupBy('city')
        ->get();

        return $data;
    // ================================
    // FIN getRequestsByCityFiltered() — LEGACY
    // ================================
    }

    // ================================
    // getRequestsByUserFiltered() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function getRequestsByUserFiltered()
    {
        $data = ServiceRequest::where('type_service', 'Poligrafia')
        ->select('user_id', DB::raw('COUNT(*) as total'))
        ->groupBy('user_id')
        ->get();

        // Puedes unir con la tabla de usuarios para obtener nombres en lugar de IDs si lo deseas

        return $data;
    // ================================
    // FIN getRequestsByUserFiltered() — LEGACY
    // ================================
    }

    // ================================
    // getResultsByRequest() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function getResultsByRequest()
    {
        $data = ServiceRequest::where('type_service', 'Poligrafia')
        ->select('result', DB::raw('COUNT(*) as total'))
        ->groupBy('result')
        ->get();

        return $data;
    // ================================
    // FIN getResultsByRequest() — LEGACY
    // ================================
    }

    // ================================
    // getTop5UsersWithMostRequests() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function getTop5UsersWithMostRequests()
    {
        $data = ServiceRequest::where('type_service', 'Poligrafia')
        ->select('user_id', DB::raw('COUNT(*) as total'))
        ->groupBy('user_id')
        ->orderBy('total', 'desc')
        ->limit(5)
        ->get();

        // Puedes unir con la tabla de usuarios para obtener nombres en lugar de IDs si lo deseas

        return $data;
    // ================================
    // FIN getTop5UsersWithMostRequests() — LEGACY
    // ================================
    }

    // ================================
    // getRequestsByProvider() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function getRequestsByProvider()
    {
        $data = ServiceRequest::where('type_service', 'Poligrafia')
        ->select('provider_id', DB::raw('COUNT(*) as total'))
        ->groupBy('provider_id')
        ->get();

        // Puedes unir con la tabla de proveedores para obtener nombres en lugar de IDs si lo deseas

        return $data;
    // ================================
    // FIN getRequestsByProvider() — LEGACY
    // ================================
    }

    // ================================
    // getRequestsByClient() — LEGACY tipos de servicio: Poligrafia
    // ================================
    public function getRequestsByClient()
    {
        $data = ServiceRequest::where('type_service', 'Poligrafia')
            ->join('profiles', 'service_requests.user_id', '=', 'profiles.user_id')
            ->join('companies', 'profiles.company_id', '=', 'companies.id')
            ->select('companies.id as company_id', 'companies.name as company_name', DB::raw('COUNT(*) as total'))
            ->groupBy('companies.id', 'companies.name')
            ->get();

        return $data;
    // ================================
    // FIN getRequestsByClient() — LEGACY
    // ================================
    }
