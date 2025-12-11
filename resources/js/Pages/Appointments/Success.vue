<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Cita Solicitada" />

    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 flex flex-col justify-center items-center p-4">
        <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-lg text-center max-w-md w-full border border-gray-200 dark:border-gray-700">
            
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 dark:bg-green-900 mb-6">
                <svg class="h-8 w-8 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">¡Solicitud Recibida!</h2>
            
            <p class="text-gray-600 dark:text-gray-300 mb-6">
                Tu cita ha quedado registrada como <strong>Pendiente</strong>. 
                El médico revisará tu solicitud y recibirás un correo cuando sea aprobada.
            </p>

            <Link :href="route('welcome')" class="inline-flex items-center justify-center w-full px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Volver al Inicio
            </Link>
        </div>
    </div>
</template>