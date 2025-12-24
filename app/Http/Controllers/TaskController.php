<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRequest;
use App\Http\Requests\UpdateRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Emun\TaskStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    /**
     * Просмотр списка задач
     * GET /tasks
     */
    public function index()
    {
        $task = Task::all();
        if (!$task) {
            return response()->json([
                'error' => true,
                'message' => 'Task not found'
            ], 404);
        }
        return response()->json([
            'data' =>  TaskResource::collection($task)->resolve()
        ], 200);
    }

    /**
     * Создание задачи
     * POST /tasks
     */
    public function store(StoreRequest $request)
    {
        $validated = $request->validated();
        $task = Task::query()->create($validated);
        return response()->json([
            'data' => new TaskResource($task),
            'message' => 'Task created successfully'
        ], Response::HTTP_CREATED); // 201
    }

    /**
     * Просмотр одной задачи
     * GET /tasks/{id}
     */
    public function show(string $id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response()->json([
                'error' => true,
                'message' => 'Task not found'
            ], 404);
        }

        return response()->json([
            'data' => new TaskResource($task)
        ], 200);
    }

    /**
     * Обновление задачи
     * Можно вынести в сервис но тут будет это избыточно
     * PUT /tasks/{id}
     */
    public function update(UpdateRequest $request, string $id)
    {

        $task = Task::findOrFail($id);

        if (!$task) {
            return response()->json([
                'error' => true,
                'message' => 'Task not found'
            ], 404);
        }
        $validated = $request->validated();

        $task->update($validated);

        return response()->json([
            'data' => new TaskResource($task),
            'message' => 'Task updated successfully'
        ], 200);
    }

    /**
     * Удаление задачи
     * Можно вынести в сервис но тут будет это избыточно
     * DELETE /tasks/{id}
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);

        if (!$task) {
            return response()->json([
                'error' => true,
                'message' => 'Task not found'
            ], 404);
        }

        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully'
        ], 200);
    }
}
