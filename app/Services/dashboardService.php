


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
