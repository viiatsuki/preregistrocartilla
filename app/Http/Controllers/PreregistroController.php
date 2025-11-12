<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Preregistro;
use App\Models\Documento;
use App\Models\EstadoPreregistro;
use App\Models\Cita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PreregistroController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $preregistros = Preregistro::where('user_id', Auth::id())
            ->with('documentos')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('preregistro.index', compact('preregistros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Verificar si ya tiene un pre-registro
        $existePreregistro = Preregistro::where('user_id', Auth::id())->exists();
        
        if ($existePreregistro) {
            return redirect()->route('preregistro.index')
                ->with('warning', 'Ya tienes un pre-registro activo.');
        }
        
        return view('preregistro.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Verificar que el usuario esté autenticado
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Debes iniciar sesión para crear un pre-registro.');
        }

        // Validación de datos
        $validated = $request->validate([
            'curp' => ['required', 'string', 'size:18', 'unique:preregistros', 'regex:/^[A-Z]{4}[0-9]{6}[HM][A-Z]{5}[A-Z0-9]{2}$/'],
            'nombre' => 'required|string|max:255',
            'apellido_paterno' => 'required|string|max:255',
            'apellido_materno' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date|before:today',
            'lugar_nacimiento' => 'required|string|max:255',
            'sexo' => 'required|in:M,F',
            'estado_civil' => 'required|string|max:255',
            'ocupacion' => 'required|string|max:255',
            'sabe_leer_escribir' => 'required|in:Si,No',
            'grado_estudios' => 'required|string|max:255',
            'telefono' => 'required|string|min:10|max:15',
            'email' => 'required|email|max:255',
            'direccion' => 'required|string',
            'colonia' => 'required|string|max:255',
            'municipio' => 'required|string|max:255',
            'estado' => 'required|string|max:255',
            'codigo_postal' => 'required|string|size:5',
            'estado_nacimiento' => 'required|string|max:255',
            'municipio_nacimiento' => 'nullable|string|max:255',
            'nombre_padre' => 'required|string|max:255',
            'apellido_paterno_padre' => 'required|string|max:255',
            'apellido_materno_padre' => 'required|string|max:255',
            'nombre_madre' => 'required|string|max:255',
            'apellido_paterno_madre' => 'required|string|max:255',
            'apellido_materno_madre' => 'required|string|max:255',
        ], [
            'curp.required' => 'La CURP es obligatoria.',
            'curp.size' => 'La CURP debe tener exactamente 18 caracteres.',
            'curp.unique' => 'Esta CURP ya está registrada en un pre-registro.',
            'curp.regex' => 'El formato de la CURP no es válido.',
            'fecha_nacimiento.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
            'telefono.min' => 'El teléfono debe tener al menos 10 dígitos.',
            'codigo_postal.size' => 'El código postal debe tener 5 dígitos.',
            'email.email' => 'Proporciona un correo electrónico válido.',
        ]);

        DB::beginTransaction();
        
        try {
            // Crear el pre-registro
            $preregistro = Preregistro::create([
                'user_id' => Auth::id(),
                'curp' => strtoupper($validated['curp']),
                'nombre' => $validated['nombre'],
                'apellido_paterno' => $validated['apellido_paterno'],
                'apellido_materno' => $validated['apellido_materno'],
                'fecha_nacimiento' => $validated['fecha_nacimiento'],
                'lugar_nacimiento' => $validated['lugar_nacimiento'],
                'sexo' => $validated['sexo'],
                'estado_civil' => $validated['estado_civil'],
                'ocupacion' => $validated['ocupacion'],
                'sabe_leer_escribir' => $validated['sabe_leer_escribir'],
                'grado_estudios' => $validated['grado_estudios'],
                'telefono' => $validated['telefono'],
                'email' => $validated['email'],
                'direccion' => $validated['direccion'],
                'colonia' => $validated['colonia'],
                'municipio' => $validated['municipio'],
                'estado' => $validated['estado'],
                'codigo_postal' => $validated['codigo_postal'],
                'nacionalidad' => 'Mexicana',
                'estado_nacimiento' => $validated['estado_nacimiento'],
                'municipio_nacimiento' => $validated['municipio_nacimiento'],
                'nombre_padre' => $validated['nombre_padre'],
                'apellido_paterno_padre' => $validated['apellido_paterno_padre'],
                'apellido_materno_padre' => $validated['apellido_materno_padre'],
                'nombre_madre' => $validated['nombre_madre'],
                'apellido_paterno_madre' => $validated['apellido_paterno_madre'],
                'apellido_materno_madre' => $validated['apellido_materno_madre'],
                'estatus' => 'pendiente',
            ]);

            // Registrar el estado inicial
            EstadoPreregistro::create([
                'preregistro_id' => $preregistro->id,
                'estado' => 'registrado',
                'observaciones' => 'Pre-registro creado exitosamente',
            ]);

            // Crear cita automáticamente (15 días hábiles después)
            $fechaCita = $this->calcularFechaCita(Carbon::now(), 15);
            
            Cita::create([
                'preregistro_id' => $preregistro->id,
                'fecha_cita' => $fechaCita,
                'hora_cita' => '09:00:00',
                'lugar_cita' => 'Junta Municipal de Reclutamiento',
                'municipio_cita' => $validated['municipio'],
                'estado_cita' => $validated['estado'],
                'estatus' => 'programada',
                'instrucciones' => 'Favor de presentarse con 15 minutos de anticipación. Traer identificación oficial vigente.',
                'documentos_requeridos' => 'Acta de nacimiento original, CURP, Comprobante de domicilio no mayor a 3 meses, Certificado de estudios, 6 fotografías tamaño infantil blanco y negro.',
            ]);

            DB::commit();

            // Redirigir a la página de confirmación con el preregistro y la cita
            return redirect()->route('preregistro.confirmacion', $preregistro->id);
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e; // Re-lanzar para que Laravel maneje la validación
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log del error para debugging
            \Log::error('Error al crear pre-registro: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Hubo un error al procesar tu pre-registro. Por favor, intenta nuevamente. Error: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar página de confirmación después de crear el preregistro
     */
    public function confirmacion(Preregistro $preregistro)
    {
        // Verificar que el pre-registro pertenece al usuario autenticado
        if ($preregistro->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver este pre-registro.');
        }
        
        // Cargar la cita activa (la más reciente)
        $cita = $preregistro->citas()->latest()->first();
        
        if (!$cita) {
            return redirect()->route('dashboard')
                ->with('warning', 'No se encontró la cita programada.');
        }
        
        return view('preregistro.confirmacion', compact('preregistro', 'cita'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Preregistro $preregistro)
    {
        // Verificar que el pre-registro pertenece al usuario autenticado
        if ($preregistro->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver este pre-registro.');
        }
        
        $preregistro->load('documentos');
        
        return view('preregistro.show', compact('preregistro'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Preregistro $preregistro)
    {
        // Verificar que el pre-registro pertenece al usuario autenticado
        if ($preregistro->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para editar este pre-registro.');
        }
        
        // Solo permitir edición si está en estado pendiente
        if ($preregistro->estatus !== 'pendiente') {
            return redirect()->route('preregistro.show', $preregistro)
                ->with('warning', 'No puedes editar un pre-registro que ya está en revisión o aprobado.');
        }
        
        return view('preregistro.edit', compact('preregistro'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Preregistro $preregistro)
    {
        // Verificar que el pre-registro pertenece al usuario autenticado
        if ($preregistro->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para actualizar este pre-registro.');
        }
        
        // Solo permitir edición si está en estado pendiente
        if ($preregistro->estatus !== 'pendiente') {
            return redirect()->route('preregistro.show', $preregistro)
                ->with('warning', 'No puedes editar un pre-registro que ya está en revisión o aprobado.');
        }
        
        // Validación similar al store...
        // (Implementar según necesidades)
        
        return redirect()->route('preregistro.show', $preregistro)
            ->with('success', 'Pre-registro actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Preregistro $preregistro)
    {
        // Verificar que el pre-registro pertenece al usuario autenticado
        if ($preregistro->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para eliminar este pre-registro.');
        }
        
        // Solo permitir eliminación si está en estado pendiente
        if ($preregistro->estatus !== 'pendiente') {
            return back()
                ->with('warning', 'No puedes eliminar un pre-registro que ya está en revisión o aprobado.');
        }
        
        DB::beginTransaction();
        
        try {
            // Eliminar documentos del storage
            foreach ($preregistro->documentos as $documento) {
                Storage::disk('public')->delete($documento->ruta_archivo);
            }
            
            // Eliminar el pre-registro (los documentos se eliminan en cascada)
            $preregistro->delete();
            
            DB::commit();
            
            return redirect()->route('home')
                ->with('success', 'Pre-registro eliminado exitosamente.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return back()
                ->with('error', 'Hubo un error al eliminar el pre-registro.');
        }
    }

    /**
     * Calcular fecha de cita (días hábiles)
     */
    private function calcularFechaCita(Carbon $fechaInicio, $diasHabiles)
    {
        $fecha = $fechaInicio->copy();
        $diasAgregados = 0;

        while ($diasAgregados < $diasHabiles) {
            $fecha->addDay();
            
            // Si no es sábado ni domingo
            if ($fecha->dayOfWeek != Carbon::SATURDAY && $fecha->dayOfWeek != Carbon::SUNDAY) {
                $diasAgregados++;
            }
        }

        return $fecha;
    }
}
