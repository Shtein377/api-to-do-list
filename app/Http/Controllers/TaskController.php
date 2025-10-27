<?php

namespace App\Http\Controllers;


use App\Http\Requests\TaskRequest;
use Illuminate\Http\JsonResponse;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(): JsonResponse
    {
        $tasks = Task::query()->get();

        if ($tasks->isEmpty()) {
            return response()->json([
                'message' => 'Задачи не найдены'
            ], 200);
        }

        return response()->json($tasks);
    }

    public function show($id): JsonResponse
    {
        $task = Task::query()->find($id);
        if (!$task) {
            return response()->json(['error' => 'Задача не найденна'], 404);
        }
        return response()->json($task);
    }

    public function store(TaskRequest $request): JsonResponse
    {

        $task = Task::query()
            ->create($request->validated());

        return response()->json([
            'message' => 'Задача успешно создана',
            'task' => $task
        ], 201);
    }

    public function update(TaskRequest $request, $id): JsonResponse
    {

        $task = Task::query()
            ->find($id);

        if (!$task) {
            return response()->json(['error' => 'Задача не найдена'], 404);
        }

        $task->update($request->validated());

        return response()->json([
            'message' => 'Задача успешно обновлена',
            'task' => $task
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $task = Task::query()->find($id);

        if (!$task) {
            return response()->json(['error' => 'Задача не найденна'], 404);
        }
        $task->delete();
        return response()->json(['message' => 'Задача успешно удаленна'], 200);
    }
}
