<?php 

namespace Tests\Feature;

use Tests\TestCase;
use App\Http\Controllers\TasksController;
use Illuminate\Http\Response;

use App\Models\User;
use App\Models\Task;

class TasksControllerTest extends TestCase{
    public function testCreateTask(){

        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/tasks');
        $response->assertStatus(Response::HTTP_OK);

        $token = session('_token');

        $this->post('/tasks', [
            '_token' => $token,
            'title' => 'Задача 123 Тест',
            'description' => 'Описание задачи 123 Тест',
            'status' => 'new'
        ])->assertRedirect('/tasks');

    }

    public function testViewTask(){
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/tasks');
        $response->assertStatus(Response::HTTP_OK);
        
        $response = $this->get('/tasks/1');

        $response->assertStatus(Response::HTTP_OK);
        $response->assertViewIs('task');                
    }

    public function testUpdateTask(){

        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/tasks');
        $response->assertStatus(Response::HTTP_OK);

        $token = session('_token');

        $task = Task::factory()->create([
            'title' => 'Задача 12345 Тест',
            'description' => 'Описание задачи 12345 Тест',
            'status' => 'new'
        ]);

        $response = $this->put('/tasks/' . $task->id, [
            '_token' => $token,
            'title' => 'Задача 54321 Тест',
            'description' => 'Описание задачи 54321 Тест',
            'status' => 'atwork'
        ])->assertRedirect('/tasks');   
        
        $this->assertEquals('Задача 54321 Тест', Task::find($task->id)->title);
        $this->assertEquals('Описание задачи 54321 Тест', Task::find($task->id)->description);
        $this->assertEquals('atwork', Task::find($task->id)->status);
    }

    public function testUpdateTaskNotFound(){
        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/tasks');
        $response->assertStatus(Response::HTTP_OK);     
        
        $token = session('_token');

        $response = $this->put('/tasks/999', [
            '_token' => $token,
            'title' => 'Test'
        ]);

        $response->assertStatus(Response::HTTP_NOT_FOUND);        
    }

    public function testDeleteTask(){

        $user = User::factory()->create();
        $response = $this->actingAs($user)->get('/tasks');
        $response->assertStatus(Response::HTTP_OK);

        $token = session('_token');

        $task = Task::factory()->create();

        $response = $this->delete('/tasks/' . $task->id, [
            '_token' => $token
        ])->assertRedirect('/tasks');   
        
    }
}