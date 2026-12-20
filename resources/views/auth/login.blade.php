<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login — Qodora Dairy Farm</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>body{font-family:'Inter',sans-serif}</style></head>
<body class="min-h-screen flex items-center justify-center p-4" style="background:linear-gradient(135deg,#0f2440,#14532d)">
<div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8">
  <div class="text-center mb-6">
    <div class="inline-flex w-16 h-16 rounded-2xl items-center justify-center text-white text-3xl mb-3" style="background:#2563eb"><i class="fa-solid fa-cow"></i></div>
    <h1 class="text-2xl font-extrabold text-slate-800">{{ \App\Support\Dairy::setting('farm_name') }}</h1>
    <p class="text-sm text-slate-500">Dairy Farm Management Software</p>
  </div>
  @if($errors->any())<div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm mb-4">{{ $errors->first() }}</div>@endif
  @if(session('success'))<div class="bg-green-50 border border-green-200 text-green-700 rounded-lg px-4 py-3 text-sm mb-4">{{ session('success') }}</div>@endif
  <form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
    <div><label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
      <input type="email" name="email" value="{{ old('email') }}" required autofocus
        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-2 focus:outline-blue-400" placeholder="admin@qodora.local"></div>
    <div><label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
      <input type="password" name="password" required
        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-2 focus:outline-blue-400" placeholder="••••••••"></div>
    <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1"> Remember me</label>
    <button class="w-full text-white font-bold py-3 rounded-lg" style="background:#2563eb"><i class="fa-solid fa-right-to-bracket mr-2"></i>Login</button>
  </form>
  <p class="text-center text-xs text-slate-400 mt-6">Developed by Shiboshree Roy · Qodora Software Solution Service Ltd.</p>
</div>
</body></html>
