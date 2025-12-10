@extends('layouts.app')

@section('content')
<main class="min-h-screen bg-gray-50 flex items-center justify-center p-6">
    <div class="w-full max-w-6xl bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[600px]">
            <!-- Formulario de Login -->
            <div class="flex items-center justify-center p-8 lg:p-12">
                <div class="w-full max-w-md">
                    <!-- Mensajes de error/success -->
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-center max-w-md mx-auto">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-center max-w-md mx-auto">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Logo y Título -->
                    <div class="text-center mb-8">
                        <div class="flex items-center justify-center mb-4">
                            <div class="p-3 bg-indigo-100 rounded-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17v-1a4 4 0 014-4h0a4 4 0 014 4v1m-8 0h8m-8 0v1a4 4 0 004 4h0a4 4 0 004-4v-1m-8 0V7a4 4 0 014-4h0a4 4v10"/>
                                </svg>
                            </div>
                            <span class="ml-3 text-2xl font-bold text-gray-900">Hotel SORA</span>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">Iniciar Sesión</h1>
                        <p class="text-gray-600">Ingresa tus credenciales para acceder al sistema</p>
                    </div>

                    <!-- Formulario -->
                    <form action="{{ route('login') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Correo Electrónico</label>
                            <input type="email" name="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}"
                                class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" 
                                required />
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Contraseña</label>
                            <input type="password" name="password" placeholder="Ingresa tu contraseña"
                                class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" 
                                required />
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="remember-me" name="remember" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label for="remember-me" class="ml-2 block text-sm text-gray-700">
                                    Recordarme
                                </label>
                            </div>
                        </div>
                        
                        <div class="pt-2">
                            <button type="submit"
                                class="w-full py-3 px-4 bg-indigo-700 hover:bg-indigo-800 text-white font-semibold rounded-lg shadow-md transition duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H3m12 0l-4-4m4 4l-4 4"/>
                                </svg>
                                Iniciar Sesión
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            ¿No tienes cuenta? 
                            <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-500 transition duration-200">
                                Regístrate aquí
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Ilustración -->
            <div class="hidden lg:flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600 p-8">
                <div class="text-center text-white space-y-6">
                    <div class="w-32 h-32 bg-white bg-opacity-20 rounded-full mx-auto flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17v-1a4 4 0 014-4h0a4 4 0 014 4v1m-8 0h8m-8 0v1a4 4 0 004 4h0a4 4 0 004-4v-1m-8 0V7a4 4 0 014-4h0a4 4v10"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold">Bienvenido de vuelta</h2>
                    <p class="text-indigo-100 text-lg max-w-sm mx-auto">
                        Accede a tu panel de control y gestiona todas las operaciones de tu hotel de manera eficiente y segura.
                    </p>
                    
                    <!-- Características destacadas -->
                    <div class="space-y-3 mt-8">
                        <div class="flex items-center space-x-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-indigo-100">Gestión de reservas en tiempo real</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-indigo-100">Control de pagos y facturación</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-indigo-100">Reportes y estadísticas detalladas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

