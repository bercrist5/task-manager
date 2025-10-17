<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    public function __construct()
    {
        // Protege todas las rutas de este controlador
        $this->middleware('auth:sanctum');
    }

    public function index(): JsonResponse
    {
        // Obtiene solo las tareas del usuario autenticado
        $tasks = auth()->user()->tasks;

        return response()->json([
            'tasks' => $tasks
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        // Crea la tarea para el usuario autenticado
        $task = auth()->user()->tasks()->create([
            'title' => $validatedData['title'],
        ]);

        return response()->json([
            'task' => $task
        ], 201);
    }

    public function update(Request $request, Task $task): JsonResponse
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'completed' => 'required|boolean',
        ]);

        $task->update($validatedData);

        return response()->json([
            'task' => $task
        ]);
    }

    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json([
            'message' => 'Tarea eliminada exitosamente.'
        ]);
    }
}
