@extends('layouts.app')

@section('content')
<main class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 flex items-center justify-center p-6">
    <div class="w-full max-w-3xl bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2">
            <!-- Formulario de Registro -->
            <div class="flex items-center justify-center p-6 lg:p-8">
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
                    <div class="text-center mb-6">
                        <div class="flex items-center justify-center mb-3">
                            <div class="p-2 bg-indigo-100 rounded-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17v-1a4 4 0 014-4h0a4 4 0 014 4v1m-8 0h8m-8 0v1a4 4 0 004 4h0a4 4 0 004-4v-1m-8 0V7a4 4 0 014-4h0a4 4v10" />
                                </svg>
                            </div>
                            <span class="ml-2 text-xl font-bold text-gray-900">Hotel SORA</span>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-1">Crear Cuenta</h1>
                        <p class="text-gray-600 text-sm">Completa el formulario para registrarte</p>
                    </div>

                    <!-- Formulario -->
                    <form action="{{ route('register') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-medium mb-2">Nombre</label>
                                <input type="text" name="nombre" placeholder="Tu nombre" value="{{ old('nombre') }}"
                                    class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required />
                            </div>

                            <div>
                                <label class="block text-gray-700 text-sm font-medium mb-2">Apellido</label>
                                <input type="text" name="apellido" placeholder="Tu apellido" value="{{ old('apellido') }}"
                                    class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required />
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Tipo de documento</label>
                            <select name="id_type_document" class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required>
                                <option value="">Seleccione un tipo</option>
                                <option value="1" {{ old('id_type_document') == '1' ? 'selected' : '' }}>Cédula de Ciudadanía</option>
                                <option value="2" {{ old('id_type_document') == '2' ? 'selected' : '' }}>Tarjeta de Identidad</option>
                                <option value="3" {{ old('id_type_document') == '3' ? 'selected' : '' }}>Cédula de Extranjería</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Número de Documento</label>
                            <input type="text" name="num_document" placeholder="12345678" value="{{ old('num_document') }}"
                                class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required />
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Teléfono</label>
                            <input type="tel" name="telefono" placeholder="+57 3xx xxx xxxx" value="{{ old('telefono') }}"
                                class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required />
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Correo Electrónico</label>
                            <input type="email" name="email" placeholder="correo@ejemplo.com" value="{{ old('email') }}"
                                class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required />
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Contraseña</label>
                            <input type="password" name="password" placeholder="Crea una contraseña segura"
                                class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required />
                        </div>

                        <div>
                            <label class="block text-gray-700 text-sm font-medium mb-2">Confirmar Contraseña</label>
                            <input type="password" name="password_confirmation" placeholder="Confirma tu contraseña"
                                class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200" required />
                        </div>

                        <div class="flex items-center">
                            <input id="terms" name="terms" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" required {{ old('terms') ? 'checked' : '' }}>
                            <label for="terms" class="ml-2 block text-sm text-gray-700">
                                Acepto los <a href="#" class="text-indigo-600 hover:text-indigo-500">términos y condiciones</a> y la <a href="#" class="text-indigo-600 hover:text-indigo-500">política de privacidad</a>
                            </label>
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                class="w-full py-3 px-4 bg-indigo-700 hover:bg-indigo-800 text-white font-semibold rounded-lg shadow-md transition duration-200 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Crear Cuenta
                            </button>
                        </div>
                    </form>

                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600">
                            ¿Ya tienes cuenta?
                            <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500 transition duration-200">
                                Inicia sesión aquí
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Ilustración -->
            <div class="hidden lg:flex items-center justify-center bg-gradient-to-br from-indigo-500 to-purple-600 p-6">
                <div class="text-center text-white space-y-4">
                    <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full mx-auto flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold">Únete a nosotros</h2>
                    <p class="text-indigo-100 text-sm max-w-xs mx-auto">
                        Crea tu cuenta y comienza a gestionar tu hotel con las mejores herramientas del mercado.
                    </p>

                    <!-- Beneficios del registro -->
                    <div class="space-y-1 mt-4">
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-indigo-100 text-xs">Acceso completo al sistema</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-indigo-100 text-xs">Soporte técnico 24/7</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="text-indigo-100 text-xs">Actualizaciones gratuitas</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

