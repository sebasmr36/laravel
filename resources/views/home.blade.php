@extends('layouts.app')

@section('content')
<main class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50">
    <!-- Hero Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Contenido Principal -->
            <div class="space-y-8">
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="p-3 bg-indigo-100 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17v-1a4 4 0 014-4h0a4 4 0 014 4v1m-8 0h8m-8 0v1a4 4 0 004 4h0a4 4 0 004-4v-1m-8 0V7a4 4 0 014-4h0a4 4v10"/>
                            </svg>
                        </div>
                        <span class="text-indigo-700 font-semibold text-lg">Hotel SORA</span>
                    </div>
                    
                    <h1 class="text-5xl font-bold text-gray-900 leading-tight">
                        Sistema de Gestión 
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">
                            Hotelero
                        </span>
                    </h1>
                    
                    <p class="text-xl text-gray-600 leading-relaxed">
                        Transforma la gestión de tu hotel con nuestra plataforma integral de reservas, 
                        administración de habitaciones y control de pagos.
                    </p>
                </div>

                <!-- Características -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-center space-x-3 p-4 bg-white rounded-lg shadow-sm border border-gray-100">
                        <div class="p-2 bg-green-100 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-medium">Reservas en Tiempo Real</span>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-4 bg-white rounded-lg shadow-sm border border-gray-100">
                        <div class="p-2 bg-blue-100 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-medium">Gestión de Pagos</span>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-4 bg-white rounded-lg shadow-sm border border-gray-100">
                        <div class="p-2 bg-purple-100 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-medium">Reportes Detallados</span>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-4 bg-white rounded-lg shadow-sm border border-gray-100">
                        <div class="p-2 bg-orange-100 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-medium">Acceso Seguro</span>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    @auth
                        <!-- Botones para usuarios logueados -->
                        <a href="#" class="inline-flex items-center justify-center px-8 py-4 bg-indigo-700 text-white rounded-xl font-semibold shadow-lg hover:bg-indigo-800 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10m0 0h18m-18 0V7m18 10V7m0 0H3m18 0V7"/>
                            </svg>
                            Dashboard
                        </a>
                        <a href="#" class="inline-flex items-center justify-center px-8 py-4 bg-white text-indigo-700 rounded-xl font-semibold shadow-lg border-2 border-indigo-700 hover:bg-indigo-50 transition-all duration-300 transform hover:scale-105">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Nueva Reserva
                        </a>
                    @else
                        <!-- Botones para usuarios no logueados -->
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 bg-indigo-700 text-white rounded-xl font-semibold shadow-lg hover:bg-indigo-800 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H3m12 0l-4-4m4 4l-4 4"/>
                            </svg>
                            Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white text-indigo-700 rounded-xl font-semibold shadow-lg border-2 border-indigo-700 hover:bg-indigo-50 transition-all duration-300 transform hover:scale-105">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Crear Cuenta
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Imagen/Ilustración -->
            <div class="relative">
                <div class="relative z-10">
                    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-3xl p-8 shadow-2xl">
                        <div class="text-white text-center space-y-6">
                            <div class="w-20 h-20 bg-white bg-opacity-20 rounded-2xl mx-auto flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17v-1a4 4 0 014-4h0a4 4 0 014 4v1m-8 0h8m-8 0v1a4 4 0 004 4h0a4 4 0 004-4v-1m-8 0V7a4 4 0 014-4h0a4 4v10"/>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold">Gestión Completa</h3>
                            <p class="text-indigo-100">
                                Administra habitaciones, reservas, pagos y reportes desde una sola plataforma intuitiva y segura.
                            </p>
                        </div>
                    </div>
                    
                    <!-- Elementos decorativos -->
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-yellow-400 rounded-full opacity-20 animate-pulse"></div>
                    <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-pink-400 rounded-full opacity-20 animate-pulse" style="animation-delay: 1s;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sección de Beneficios -->
    <div class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">¿Por qué elegir nuestro sistema?</h2>
                <p class="text-xl text-gray-600">Herramientas profesionales para la gestión hotelera moderna</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Rápido y Eficiente</h3>
                    <p class="text-gray-600">Procesa reservas y gestiona habitaciones en tiempo real con máxima eficiencia.</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-green-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Fácil de Usar</h3>
                    <p class="text-gray-600">Interfaz intuitiva diseñada para que cualquier usuario pueda manejarla sin dificultad.</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-purple-100 rounded-full mx-auto mb-4 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Seguro y Confiable</h3>
                    <p class="text-gray-600">Protección avanzada de datos y respaldo automático para tu tranquilidad.</p>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

