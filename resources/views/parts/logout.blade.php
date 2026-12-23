@if (Auth::check())
	<div class="logout-link">
		<a class="button button-red" href="{{ route('logout') }}">Выход</a>
	</div>
@endif