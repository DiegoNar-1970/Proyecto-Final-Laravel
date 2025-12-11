<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    doctors: Array,
});

const scrollToDoctors = () => {
    const element = document.getElementById('especialistas');
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
    }
};

// --- CAMBIO DE IMÁGENES ---
// Lista de fotos reales de doctores (sacadas de Unsplash)
const realDoctorPhotos = [
    'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&q=80&w=400&h=400', // Hombre joven
    'https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&q=80&w=400&h=400', // Mujer
    'https://images.unsplash.com/photo-1537368910025-700350fe46c7?auto=format&fit=crop&q=80&w=400&h=400', // Hombre mayor
    'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&q=80&w=400&h=400', // Mujer 2
    'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&q=80&w=400&h=400'  // Hombre 2
];

const getDoctorImage = (doctor) => {
    // Usamos el ID del médico para asignarle siempre la misma foto de la lista
    // Si el ID es 1, usa la foto 0. Si es 2, la foto 1, etc.
    const index = (doctor.id - 1) % realDoctorPhotos.length;
    return realDoctorPhotos[index];
};
</script>

<template>
    <Head title="Clínica de Traumatología y Ortopedia" />

    <div class="min-h-screen bg-white selection:bg-blue-900 selection:text-white">

        <nav class="flex items-center justify-end p-6 bg-transparent z-10 relative max-w-7xl mx-auto">
            <div v-if="canLogin" class="text-right">
                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="font-semibold text-blue-900 hover:text-blue-700 transition-colors font-medium text-sm bg-blue-50 px-4 py-2 rounded-full hover:bg-blue-100">
                    Panel Administrativo
                </Link>

                <template v-else>
                    <Link :href="route('login')" class="font-semibold text-blue-900 hover:text-blue-700 transition-colors font-medium text-sm bg-blue-50 px-4 py-2 rounded-full hover:bg-blue-100">
                        Ingresar (Personal)
                    </Link>
                </template>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto px-6 pt-10 pb-24 lg:pt-20 lg:pb-32 text-center relative">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[800px] bg-blue-50 rounded-full filter blur-3xl opacity-50 -z-10"></div>

            <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-blue-950 mb-8 leading-tight tracking-tight">
                Tu salud es nuestra <span class="text-blue-600">prioridad</span>
            </h1>
            <p class="text-xl text-gray-600 mb-12 max-w-3xl mx-auto leading-relaxed">
                Recupera tu movilidad y calidad de vida. Agenda tu cita con los mejores especialistas en traumatología y ortopedia de forma rápida y segura.
            </p>
            <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6">
                <button @click="scrollToDoctors" class="group bg-blue-900 text-white font-bold py-4 px-10 rounded-full hover:bg-blue-800 transition-all duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-1 w-full sm:w-auto">
                    Agendar Cita Ahora
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-3 group-hover:translate-x-1 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
                <button @click="scrollToDoctors" class="bg-white text-blue-900 font-bold py-4 px-10 rounded-full border-2 border-blue-100 hover:border-blue-900 hover:bg-blue-50 transition-all duration-300 w-full sm:w-auto">
                    Conocer Especialistas
                </button>
            </div>
        </div>

        <div id="especialistas" class="bg-gray-50 py-24 scroll-mt-8">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-blue-950 mb-4">
                        Nuestros Especialistas
                    </h2>
                    <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                        Un equipo de profesionales altamente capacitados, listos para brindarte la mejor atención.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                    
                    <div v-for="doctor in doctors" :key="doctor.id"
                         class="bg-white rounded-3xl overflow-hidden shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] transition-all duration-300 group border border-gray-100 flex flex-col">
                        
                        <div class="h-72 w-full bg-blue-100 relative overflow-hidden">
                            <img :src="getDoctorImage(doctor)" :alt="doctor.name" 
                                 class="w-full h-full object-cover object-top transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-blue-950/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>

                        <div class="p-8 flex-grow flex flex-col">
                            <div class="mb-4">
                                <p class="text-blue-600 font-bold text-sm tracking-wider uppercase mb-2">{{ doctor.specialty }}</p>
                                <h3 class="text-2xl font-bold text-blue-950 leading-tight">{{ doctor.name }}</h3>
                            </div>
                            
                            <p class="text-gray-600 mb-8 leading-relaxed flex-grow line-clamp-3">
                                {{ doctor.bio || 'Especialista comprometido con la salud y el bienestar de sus pacientes.' }}
                            </p>

                            <div class="space-y-3 mb-8 pt-6 border-t border-gray-100">
                                <div class="flex items-center text-sm text-gray-600 font-medium">
                                    <div class="bg-blue-50 p-2 rounded-full mr-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <span>Lunes a Viernes, 8:00 - 17:00</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-600 font-medium">
                                    <div class="bg-blue-50 p-2 rounded-full mr-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <span>+10 años de experiencia</span>
                                </div>
                            </div>

                            <Link :href="route('doctors.show', doctor.slug)"
                                  class="block w-full text-center bg-blue-900 hover:bg-blue-800 text-white font-bold py-4 px-6 rounded-2xl transition-all duration-200 hover:shadow-lg active:scale-95 mt-auto">
                                Ver Disponibilidad y Agendar
                            </Link>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        
        <footer class="bg-blue-950 text-white py-8 text-center">
            <p class="text-blue-200">© {{ new Date().getFullYear() }} Clínica de Traumatología y Ortopedia. Todos los derechos reservados.</p>
        </footer>
    </div>
</template>