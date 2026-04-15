<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
	<meta name="description" content="Employee Information System (EIS), a web-based Human Resource Management Solution">
	<meta name="author" content="Vivek Jaiswal" />
	<meta name="keywords" content="employee information system, EIS, human resource management solution, BCA major project, 2026, Vivek Jaiswal">
	<title>@yield('title') | {{ config('app.name') }}</title>

	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="shortcut icon" href="{{asset('img/icons/icon-48x48.png')}}" />

	<link rel="canonical" href="{{ config('app.url') }}" />


	<link href="{{asset('css/app.css')}}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
	<main class="d-flex w-100">
		<div class="container d-flex flex-column">
			<div class="row vh-100">
				<div class="col-sm-10 col-md-8 col-lg-6 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">

						@yield('header')

						@yield('content')

					</div>
				</div>
			</div>
		</div>
	</main>

	<script src="{{asset('js/app.js')}}"></script>

</body>

</html>
