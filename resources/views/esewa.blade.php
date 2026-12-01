<!doctype html><html><body onload="document.f.submit()"><p>Redirecting to eSewa…</p>
<form name="f" method="POST" action="{{ $url }}">@foreach($f as $k=>$v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach</form></body></html>
