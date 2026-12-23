<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Task;

class TasksController extends Controller{
	public function List(){
		$tasks = Task::select('*')->orderby('created_at', 'DESC')->paginate(5);
		return view('tasks', compact('tasks'));
	}
	
	public function Create(Request $request){
		
		$request->validate([
			'title' => 'required|max:255'
		]);
		
		$task = Task::create([
			'title' => $request->title,
			'description' => $request->description,
			'status' => $request->status,
		]);		
		
		if(isset($task->id)){
			return redirect('/tasks')->withSuccess('Задача успешно создана');		
		}
		
        return back()->withErrors([
            'title' => 'Поле должно быть заполнено!'
        ])->onlyInput('title');		
		
	}
	
	public function View(Request $request, $id){
		$task = Task::select('*')->where('id', $id)->first();	
		
		if(!empty($task)){
			return view('task', compact('task', 'id'));		
		}else{
			abort(404);
		}
	}
	
	public function Update(Request $request, $id){			
		
		$request->validate([
			'title' => 'required|max:255'
		]);

		$task = Task::select('*')->where('id', $id)->first();	
		if(!empty($task)){
			Task::where('id', $id)->update([
				'title' => $request->title,
				'description' => $request->description,
				'status' => $request->status,
			]);
			
			return redirect('/tasks')->withSuccess('Задача успешно обновлена');
		}else{
			abort(404);
		}
	}
	
	public function Delete(Request $request, $id){					
		Task::where('id', $id)->delete();
		return redirect('/tasks')->withSuccess('Задача успешно удалена');
	}	
}