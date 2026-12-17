 <!DOCTYPE html>
 <html lang="id">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Login - CateringKu</title>
     @vite(['resources/css/app.css', 'resources/js/app.js'])
 </head>

 <body class="min-h-screen bg-[#e4edf4] flex items-center justify-center p-4">

     <div class="w-full max-w-sm bg-white rounded-xl shadow-md p-7">

         <div class="text-center mb-6">
             <h1 class="text-2xl font-bold text-[#243647]">
                 CateringZ
             </h1>
             <p class="text-sm text-slate-500 mt-1">
                 Sistem Manajemen Catering
             </p>
         </div>

         <h2 class="text-lg font-semibold text-slate-800 mb-1">
             Login Admin
         </h2>

         <p class="text-sm text-slate-500 mb-5">
             Silakan masukkan email dan password.
         </p>

         @if (session('success'))
         <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 text-sm">
             {{ session('success') }}
         </div>
         @endif

         @if ($errors->any())
         <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 text-sm">
             {{ $errors->first() }}
         </div>
         @endif

         <form action="{{ route('login.process') }}" method="POST">
             @csrf

             <div class="mb-4">
                 <label class="block text-sm font-medium text-slate-700 mb-2">
                     Email
                 </label>

                 <input
                     type="email"
                     name="email"
                     value="{{ old('email') }}"
                     placeholder="Masukkan email"
                     required
                     autofocus
                     class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#243647]">
             </div>

             <div class="mb-5">
                 <label class="block text-sm font-medium text-slate-700 mb-2">
                     Password
                 </label>

                 <input
                     type="password"
                     name="password"
                     placeholder="Masukkan password"
                     required
                     class="w-full px-3 py-2.5 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#243647]">
             </div>

             <button
                 type="submit"
                 class="w-full bg-[#243647] hover:bg-[#344d63] text-white font-medium py-2.5 rounded-lg transition">
                 Login
             </button>
         </form>

     </div>

 </body>

 </html>