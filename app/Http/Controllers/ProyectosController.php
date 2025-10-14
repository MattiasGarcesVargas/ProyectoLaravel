<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Proyectos;
use Illuminate\Http\Request;

class ProyectosController extends Controller
{
    /**
     * Mostrar listado de proyectos.
     */
    public function index()
    {
        $proyectos = DB::table('proyectos')->get();
        return view('projects.index', ['proyectos' => $proyectos]);
    }

    /**
     * Mostrar formulario de creación.
     */
    public function create()
    {
        return view('projects.new');
    }

    /**
     * Guardar un nuevo proyecto.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'descripcion' => 'required'
        ]);

        Proyectos::create($request->all());

        return redirect()->route('projects.index')
            ->with('success', 'Proyecto creado correctamente.');
    }

    /**
     * Mostrar un proyecto específico.
     */
    public function show(Proyectos $proyectos)
    {
        //
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit($id)
    {
        $proyecto = Proyectos::find($id);
        return view('projects/update', compact('proyecto'));
    }

    /**
     * Actualizar un proyecto.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'descripcion' => 'required'
        ]);

        $proyecto = Proyectos::findOrFail($id);
        $proyecto->update($request->all());

        return redirect('projects/')
            ->with('success', 'Proyecto actualizado satisfactoriamente.');
    }

    public function destroy($id)
    {
        $proyecto = Proyectos::findOrFail($id);
        $proyecto->delete();
        return redirect()->route('projects.index')
            ->with('success', 'Proyecto eliminado exitosamente.');
    }

    public function showDelete($id)
    {
        $proyecto = Proyectos::findOrFail($id);
        return view('projects.delete', compact('proyecto'));
    }
}
