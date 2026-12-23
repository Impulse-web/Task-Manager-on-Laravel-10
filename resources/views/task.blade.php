<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=1.0, minimum-scale=1.0, maximum-scale=5">
        <title>Просмотр задачи</title>
        <meta name="description" content="">
		
		@include('parts.head')
	</head>
    <body>
		<div class="wrapper">
			<div class="container">
				@include('parts.logout')
				<div class="panel tasks-panel">
					<div class="panel-return-link">
						<a href="{{ route('tasks') }}">< К списку задач</a>
					</div>
					<div class="panel-title">
						<h1>Изменить задачу: {{ $task->title }}</h1>
					</div>
					<div class="panel-body">
					
						@if ($message = Session::get('success'))
							<div class="alert alert-success text-center">
								{{ $message }}
							</div>     
						@endif					
					
						<div class="task-form task-update">
							<form action="{{ route('tasks') }}/{{ $id }}" method="POST">
								@method('PUT')
								@csrf
																
								<div class="form-group">
									<label for="title">Название задачи: <span class="required">*</span></label>
									<input type="text" class="@error('title') is-invalid @enderror" name="title" id="title" value="{{ $task->title }}">
									@if ($errors->has('title'))
										<span class="text-danger">{{ $errors->first('title') }}</span>
									@endif
								</div>
								
								<div class="form-group">
									<label for="description">Описание задачи:</label>
									<textarea name="description" id="description">{{ $task->description }}</textarea>
								</div>

								<div class="form-group">
									<label for="title">Статус задачи:</label>
									
									<div class="radio-group">
										<label for="status_1">
											<input type="radio" name="status" id="status_1" @if($task->status == 'new') checked @endif value="new">
											<span>Новая</span>
										</label>
										<label for="status_2">
											<input type="radio" name="status" id="status_2" @if($task->status == 'atwork') checked @endif value="atwork">
											<span>В работе</span>
										</label>
										<label for="status_3">
											<input type="radio" name="status" id="status_3" @if($task->status == 'completed') checked @endif value="completed">
											<span>Завершена</span>
										</label>
									</div>
								</div>								
								<div class="form-group button-group">
									<button class="button button-blue" type="submit">Сохранить</button>
								</div>
							</form>						
						</div>
					</div>
				</div>
			</div>
		</div>
	</body>
</html>