<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>LMS</title>
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
	</head>
	<body>
		<nav class="container">
			<ul>
				<li><strong>LMS</strong></li>
			</ul>
			<ul>
				<li><a href="/">Home</a></li>
				<li><a href="/books">Books</a></li>
				<li><a href="/members">Members</a></li>
				<li><a href="/loans">Loans</a></li>
			</ul>
		</nav>
		<main class="container">
			@if (session('status'))
				<article role="status">{{ session('status') }}</article>
			@endif
			@yield('content')
		</main>
	</body>
</html>
