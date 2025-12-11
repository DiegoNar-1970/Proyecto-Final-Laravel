<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';

// Recibimos los datos de la URL (Médico, Fecha, Hora)
const props = defineProps({
    doctor: Object,
    date: String,
    time: String,
});

// Configuración del formulario (Inertia)
const form = useForm({
    doctor_id: props.doctor.id,
    scheduled_at: `${props.date} ${props.time}`, // Combinamos fecha y hora para la BD
    patient_name: '',
    patient_email: '',
    patient_phone: '',
});

const submit = () => {
    // Enviamos los datos al backend para guardar
    form.post(route('appointments.store'));
};
</script>

<template>
    <Head title="Confirmar Reserva" />

    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 py-12 flex flex-col justify-center sm:py-12">
        <div class="relative py-3 sm:max-w-xl sm:mx-auto w-full px-4">
            
            <div class="relative px-4 py-10 bg-white dark:bg-gray-800 shadow-lg sm:rounded-3xl sm:p-20 border border-gray-200 dark:border-gray-700">
                
                <div class="max-w-md mx-auto">
                    <div class="flex items-center space-x-5">
                        <div class="h-14 w-14 bg-blue-100 dark:bg-blue-900 rounded-full flex justify-center items-center text-blue-600 dark:text-blue-300 font-bold text-xl">
                            {{ doctor.name.charAt(4) }}
                        </div>
                        <div class="block font-semibold text-xl self-start text-gray-700 dark:text-gray-200">
                            <h2 class="leading-relaxed">Confirmar Cita</h2>
                            <p class="text-sm text-gray-500 font-normal leading-relaxed">
                                {{ doctor.name }} - {{ doctor.specialty }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="divide-y divide-gray-200">
                        <div class="py-8 text-base leading-6 space-y-4 text-gray-700 sm:text-lg sm:leading-7">
                            
                            <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-100 dark:border-blue-800 mb-6">
                                <p class="text-sm font-bold text-blue-800 dark:text-blue-300">Detalles de la reserva:</p>
                                <div class="flex justify-between mt-2">
                                    <span class="text-gray-600 dark:text-gray-400 text-sm">Fecha:</span>
                                    <span class="text-gray-800 dark:text-white font-medium text-sm">{{ date }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-400 text-sm">Hora:</span>
                                    <span class="text-gray-800 dark:text-white font-medium text-sm">{{ time }}</span>
                                </div>
                            </div>

                            <form @submit.prevent="submit">
                                <div class="flex flex-col mb-4">
                                    <label class="leading-loose text-sm text-gray-600 dark:text-gray-400">Tu Nombre Completo</label>
                                    <input type="text" v-model="form.patient_name" required class="px-4 py-2 border focus:ring-gray-500 focus:border-gray-900 w-full sm:text-sm border-gray-300 rounded-md focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>
                                <div class="flex flex-col mb-4">
                                    <label class="leading-loose text-sm text-gray-600 dark:text-gray-400">Correo Electrónico</label>
                                    <input type="email" v-model="form.patient_email" required class="px-4 py-2 border focus:ring-gray-500 focus:border-gray-900 w-full sm:text-sm border-gray-300 rounded-md focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>
                                <div class="flex flex-col mb-6">
                                    <label class="leading-loose text-sm text-gray-600 dark:text-gray-400">Teléfono (Opcional)</label>
                                    <input type="text" v-model="form.patient_phone" class="px-4 py-2 border focus:ring-gray-500 focus:border-gray-900 w-full sm:text-sm border-gray-300 rounded-md focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                </div>

                                <div class="pt-4 flex items-center space-x-4">
                                    <Link :href="`/doctors/${doctor.slug}`" class="flex justify-center items-center w-full text-gray-900 px-4 py-3 rounded-md focus:outline-none bg-gray-200 hover:bg-gray-300 text-sm font-medium">
                                        Cancelar
                                    </Link>
                                    <button type="submit" :disabled="form.processing" class="bg-blue-600 flex justify-center items-center w-full text-white px-4 py-3 rounded-md focus:outline-none hover:bg-blue-700 text-sm font-medium disabled:opacity-50">
                                        {{ form.processing ? 'Agendando...' : 'Confirmar Cita' }}
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>