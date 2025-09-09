public function handle(Request $request, Closure $next)
{
if (!auth()->check() || auth()->user()->role !== 'Admin') {
abort(403, 'Unauthorized action.');
}

return $next($request);
}