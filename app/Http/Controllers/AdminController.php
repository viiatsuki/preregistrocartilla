<?php

namespace App\Http\Controllers;

use App\Models\Preregistro;
use App\Models\Cita;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Dashboard administrativo principal
     */
    public function index()
    {
        // Estadísticas generales
        $totalPreregistros = Preregistro::count();
        $preregistrosPendientes = Preregistro::where('estatus', 'pendiente')->count();
        $preregistrosAprobados = Preregistro::where('estatus', 'aprobado')->count();
        $preregistrosRechazados = Preregistro::where('estatus', 'rechazado')->count();
        $preregistrosEnRevision = Preregistro::where('estatus', 'en_revision')->count();
        
        // Citas
        $totalCitas = Cita::count();
        $citasProgramadas = Cita::where('estatus', 'programada')->count();
        $citasConfirmadas = Cita::where('estatus', 'confirmada')->count();
        $citasRealizadas = Cita::where('estatus', 'realizada')->count();
        
        // Usuarios
        $totalUsuarios = User::count();
        $usuariosAdmin = User::where('is_admin', true)->count();
        
        // Preregistros recientes (últimos 10)
        $preregistrosRecientes = Preregistro::with(['user', 'citaActiva'])
            ->latest()
            ->limit(10)
            ->get();
        
        // Preregistros por estado (últimos 30 días)
        $preregistrosPorEstado = Preregistro::select('estatus', DB::raw('count(*) as total'))
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('estatus')
            ->get();
        
        // Citas próximas (próximos 7 días)
        $citasProximas = Cita::with('preregistro')
            ->where('fecha_cita', '>=', Carbon::now())
            ->where('fecha_cita', '<=', Carbon::now()->addDays(7))
            ->orderBy('fecha_cita', 'asc')
            ->get();

        return view('admin.dashboard', compact(
            'totalPreregistros',
            'preregistrosPendientes',
            'preregistrosAprobados',
            'preregistrosRechazados',
            'preregistrosEnRevision',
            'totalCitas',
            'citasProgramadas',
            'citasConfirmadas',
            'citasRealizadas',
            'totalUsuarios',
            'usuariosAdmin',
            'preregistrosRecientes',
            'preregistrosPorEstado',
            'citasProximas'
        ));
    }

    /**
     * Listar todos los preregistros
     */
    public function preregistros(Request $request)
    {
        $query = Preregistro::with(['user', 'citaActiva', 'documentos']);

        // Filtros
        if ($request->filled('estatus')) {
            $query->where('estatus', $request->estatus);
        }

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('curp', 'like', "%{$buscar}%")
                  ->orWhere('nombre', 'like', "%{$buscar}%")
                  ->orWhere('apellido_paterno', 'like', "%{$buscar}%")
                  ->orWhere('apellido_materno', 'like', "%{$buscar}%")
                  ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        $preregistros = $query->latest()->paginate(15);

        return view('admin.preregistros.index', compact('preregistros'));
    }

    /**
     * Mostrar detalles de un preregistro
     */
    public function show(Preregistro $preregistro)
    {
        $preregistro->load(['user', 'citaActiva', 'documentos', 'citas']);
        
        // Obtener historial de estados
        $historialEstados = \App\Models\EstadoPreregistro::where('preregistro_id', $preregistro->id)
            ->with('usuarioRevisor')
            ->latest()
            ->get();

        return view('admin.preregistros.show', compact('preregistro', 'historialEstados'));
    }

    /**
     * Aprobar un preregistro
     */
    public function aprobar(Request $request, Preregistro $preregistro)
    {
        $request->validate([
            'observaciones' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();
        
        try {
            $preregistro->update([
                'estatus' => 'aprobado',
                'observaciones' => $request->observaciones ?? 'Pre-registro aprobado por el administrador.',
            ]);

            // Registrar cambio de estado
            \App\Models\EstadoPreregistro::create([
                'preregistro_id' => $preregistro->id,
                'estado' => 'aprobado',
                'observaciones' => $request->observaciones ?? 'Pre-registro aprobado.',
                'usuario_revisor_id' => auth()->id(),
            ]);

            DB::commit();

            return redirect()->route('admin.preregistros.show', $preregistro)
                ->with('success', 'Pre-registro aprobado exitosamente.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->with('error', 'Error al aprobar el pre-registro: ' . $e->getMessage());
        }
    }

    /**
     * Rechazar un preregistro
     */
    public function rechazar(Request $request, Preregistro $preregistro)
    {
        $request->validate([
            'observaciones' => 'required|string|max:1000',
        ]);

        DB::beginTransaction();
        
        try {
            $preregistro->update([
                'estatus' => 'rechazado',
                'observaciones' => $request->observaciones,
            ]);

            // Registrar cambio de estado
            \App\Models\EstadoPreregistro::create([
                'preregistro_id' => $preregistro->id,
                'estado' => 'rechazado',
                'observaciones' => $request->observaciones,
                'usuario_revisor_id' => auth()->id(),
            ]);

            DB::commit();

            return redirect()->route('admin.preregistros.show', $preregistro)
                ->with('success', 'Pre-registro rechazado.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->with('error', 'Error al rechazar el pre-registro: ' . $e->getMessage());
        }
    }
}
