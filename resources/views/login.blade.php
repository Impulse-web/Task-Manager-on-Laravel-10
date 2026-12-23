<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=1.0, minimum-scale=1.0, maximum-scale=5">
        <title>Login</title>
        <meta name="description" content="">
		
		@include('parts.head')
	</head>
    <body>
		<div class="wrapper">
			<div class="container">
				@include('parts.logout')
				<div class="panel auth-panel">
					<div class="panel-title">
						<h1>Личный кабинет</h1>
					</div>
					<div class="panel-body">
						<form action="{{ route('login') }}" method="post">
							@csrf
							
							@if ($message = Session::get('success'))
								<div class="alert alert-success text-center">
									{{ $message }}
								</div>     
							@endif					
							
							<div class="form-group">
								<label for="email">E-mail:</label>
								<input type="text" class="@error('email') is-invalid @enderror" name="email" id="email" value="{{ old('email') }}">
								@if ($errors->has('email'))
									<span class="text-danger">{{ $errors->first('email') }}</span>
								@endif						
							</div>
							<div class="form-group">
								<label for="password">Пароль:</label>
								<input type="password" name="password" class="@error('password') is-invalid @enderror" id="password">
								@if ($errors->has('password'))
									<span class="text-danger">{{ $errors->first('password') }}</span>
								@endif
							</div>
							<button class="button button-blue" type="submit">Войти</button>
						</form>	
					</div>
				</div>
			</div>
		</div>
    </body>
</html>
