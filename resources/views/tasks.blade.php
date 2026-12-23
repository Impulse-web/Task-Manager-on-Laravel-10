<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=1.0, minimum-scale=1.0, maximum-scale=5">
        <title>Список задач</title>
        <meta name="description" content="">
		
		@include('parts.head')
	</head>
    <body>
		<div class="wrapper">
			<div class="container">
				@include('parts.logout')
				<div class="panel tasks-panel">
					<div class="panel-title flex-title">
						<h1>Список задач</h1>
						
						<div class="panel-nav">
							<div class="button button-blue new-task">+Новая задача</div>
						</div>
					</div>
					<div class="panel-body">
					
						@if ($message = Session::get('success'))
							<div class="alert alert-success text-center">
								{{ $message }}
							</div>     
						@endif						
					
						<div class="task-form task-create @error('title') view @enderror">
							<form action="{{ route('tasks') }}" method="POST">
								@csrf
																
								<div class="form-group">
									<label for="title">Название задачи: <span class="required">*</span></label>
									<input type="text" class="@error('title') is-invalid @enderror" name="title" id="title" value="{{ old('title') }}">
									@if ($errors->has('title'))
										<span class="text-danger">{{ $errors->first('title') }}</span>
									@endif
								</div>
								
								<div class="form-group">
									<label for="description">Описание задачи:</label>
									<textarea name="description" id="description"></textarea>
								</div>

								<div class="form-group">
									<label for="title">Статус задачи:</label>
									
									<div class="radio-group">
										<label for="status_1">
											<input type="radio" name="status" id="status_1" checked="" value="new">
											<span>Новая</span>
										</label>
										<label for="status_2">
											<input type="radio" name="status" id="status_2" value="atwork">
											<span>В работе</span>
										</label>
										<label for="status_3">
											<input type="radio" name="status" id="status_3" value="completed">
											<span>Завершена</span>
										</label>
									</div>
								</div>								
								<div class="form-group button-group">
									<button class="button button-blue" type="submit">Создать</button>
								</div>
							</form>
						</div>
						
						<div class="tasks-list">
							<table class="tasks-table">
								<tr>
									<th class="title">Заголовок</th>
									<th class="description">Описание</th>
									<th class="status">Статус</th>
									<th class="action">Действия</th>
								</tr>
								
								@if(!$tasks->isEmpty())
									@foreach($tasks as $task)
										<tr id="{{ $task->id }}">
											<td class="title">{{ $task->title }}</td>
											<td class="description">{{ Str::limit($task->description, 100) }}</td>
											<td class="status">
												@if($task->status == 'new')
													<span class="new">Новая</span>
												@endif
												@if($task->status == 'atwork')
													<span class="atwork">В работе</span>
												@endif
												@if($task->status == 'completed')
													<span class="completed">Завершена</span>
												@endif																						
											</td>
											<td class="action">
												<div class="task-actions">
													<a href="{{ route('tasks') }}/{{ $task->id }}" class="button button-blue edit-task">Изменить</a>
													
													<form action="{{ route('tasks') }}/{{ $task->id }}" method="post" class="form-delete">
														@method('DELETE') 
														@csrf
														<button type="submit" class="button button-red edit-task">Удалить</button>
													</form>
												</div>
											</td>
										</tr>
									@endforeach
								@else
									<tr>
										<td colspan="4">
											<div class="empty">Задачи еще не созданы...</div>
										</td>
									</tr>
								@endif
							</table>
							
							{{ $tasks->links('pagination') }}
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<script>
			document.querySelector('.new-task').onclick = function() {
				document.querySelector('.task-create').classList.toggle('view');
			}		
		</script>
	</body>
</html>