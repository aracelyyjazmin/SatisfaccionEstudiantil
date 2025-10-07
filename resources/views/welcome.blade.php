@extends('layouts.app')

@section('content')
<style>
    .gradient-bg {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
    }
    
    .gradient-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.05)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
        opacity: 0.3;
    }
    
    .floating-shapes {
        position: absolute;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 1;
    }
    
    .shape {
        position: absolute;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 15s infinite ease-in-out;
    }
    
    .shape:nth-child(1) {
        width: 80px;
        height: 80px;
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }
    
    .shape:nth-child(2) {
        width: 120px;
        height: 120px;
        top: 60%;
        left: 80%;
        animation-delay: 5s;
    }
    
    .shape:nth-child(3) {
        width: 60px;
        height: 60px;
        top: 80%;
        left: 20%;
        animation-delay: 10s;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
    
    .card-hover {
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }
    
    .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(102, 126, 234, 0.2);
    }
    
    .icon-bounce {
        transition: transform 0.3s ease;
    }
    
    .card-hover:hover .icon-bounce {
        transform: scale(1.1);
    }
    
    .slide-up {
        animation: slideUp 0.8s ease-out forwards;
        opacity: 0;
        transform: translateY(30px);
    }
    
    @keyframes slideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .stagger-1 { animation-delay: 0.1s; }
    .stagger-2 { animation-delay: 0.2s; }
    .stagger-3 { animation-delay: 0.3s; }
    .stagger-4 { animation-delay: 0.4s; }
    .stagger-5 { animation-delay: 0.5s; }
    .stagger-6 { animation-delay: 0.6s; }
    
    .testimonial-card {
        background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid rgba(226, 232, 240, 0.8);
        backdrop-filter: blur(10px);
    }
    
    .process-step {
        position: relative;
    }
    
    .process-step::after {
        content: '';
        position: absolute;
        top: 50%;
        right: -2rem;
        width: 4rem;
        height: 2px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transform: translateY(-50%);
    }
    
    .process-step:last-child::after {
        display: none;
    }
    
    @media (max-width: 768px) {
        .process-step::after {
            top: auto;
            bottom: -2rem;
            right: 50%;
            width: 2px;
            height: 4rem;
            transform: translateX(50%);
        }
    }
    
    .btn-primary {
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    
    .btn-primary:hover::before {
        left: 100%;
    }
    
    .stats-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>

<!-- Hero Section -->
<section class="gradient-bg min-h-screen flex items-center relative pt-24 md:pt-28 lg:pt-32">
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-8 md:gap-12">
            <div class="w-full lg:w-1/2 text-center lg:text-left">
                <div class="slide-up">
                    <span class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-medium mb-6">
                        🚀 Sistema Avanzado de Análisis Educativo
                    </span>
                </div>
                
                <h1 class="slide-up stagger-1 text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">
                    <span class="block">Sistema Institucional de</span>
                    <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent block">
                        Análisis de Satisfacción
                    </span> 
                    <span class="block">Estudiantil</span>
                </h1>
                
                <p class="slide-up stagger-2 text-lg sm:text-xl text-blue-100 mb-8 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Herramienta de última generación que utiliza inteligencia artificial para evaluar, analizar y mejorar la calidad educativa de tu institución.
                </p>
                
                <div class="slide-up stagger-3 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#" class="btn-primary bg-transparent border-2 border-white text-white hover:bg-white hover:text-blue-700 px-8 py-4 rounded-full font-semibold text-lg transition-all duration-300">
                        Ver Documentación
                    </a>
                </div>
            </div>
            
            <div class="lg:w-1/2 relative">
                <div class="slide-up stagger-2 relative">
                    <!-- Main dashboard mockup -->
                    <div class="bg-white/10 backdrop-blur-lg border border-white/20 rounded-2xl p-6 shadow-2xl">
                        <div class="bg-white rounded-xl overflow-hidden shadow-xl">
                            <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-4">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-yellow-400 rounded-full"></div>
                                    <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                                </div>
                            </div>
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Dashboard Analytics" class="w-full h-64 object-cover">
                        </div>
                    </div>
                    
                    <!-- Floating cards -->
                    <div class="absolute -top-4 -right-4 bg-white rounded-lg p-4 shadow-lg slide-up stagger-3">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-chart-line text-green-600"></i>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-800">+15%</div>
                                <div class="text-xs text-gray-500">Satisfacción</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="absolute -bottom-4 -left-4 bg-white rounded-lg p-4 shadow-lg slide-up stagger-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-brain text-blue-600"></i>
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-gray-800">IA Activa</div>
                                <div class="text-xs text-gray-500">Analizando</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gradient-to-b from-gray-50 to-white relative overflow-hidden">
    <div class="absolute inset-0 bg-grid-pattern opacity-5"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                Funcionalidades Avanzadas
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Todo lo que necesitas en una 
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">plataforma</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Herramientas de última generación diseñadas específicamente para instituciones educativas que buscan la excelencia.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="card-hover bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="icon-bounce w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-clipboard-list text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Cuestionarios Inteligentes</h3>
                <p class="text-gray-600 leading-relaxed mb-4">Crea cuestionarios adaptativos con preguntas tipo Likert (1-6) que se ajustan automáticamente según el grado estudiantil.</p>
            </div>
            
            <!-- Feature 2 -->
            <div class="card-hover bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="icon-bounce w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-brain text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Análisis con IA Avanzada</h3>
                <p class="text-gray-600 leading-relaxed mb-4">Motor de inteligencia artificial que identifica patrones complejos y genera insights accionables automáticamente.</p>
            </div>
            
            <!-- Feature 3 -->
            <div class="card-hover bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="icon-bounce w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-chart-pie text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Reportes Dinámicos</h3>
                <p class="text-gray-600 leading-relaxed mb-4">Dashboards interactivos con visualizaciones en tiempo real y exportación a excel.</p>
            </div>
            
            <!-- Feature 4 -->
            <div class="card-hover bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="icon-bounce w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-users text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Segmentación Avanzada</h3>
                <p class="text-gray-600 leading-relaxed mb-4">Análisis multidimensional por grados, carreras, demografía y comportamiento estudiantil.</p>
            </div>
            
            <!-- Feature 5 -->
            <div class="card-hover bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="icon-bounce w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-mobile-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Experiencia Móvil</h3>
                <p class="text-gray-600 leading-relaxed mb-4">Diseño responsivo optimizado para todos los dispositivos con PWA.</p>
            </div>
            
            <!-- Feature 6 -->
            <div class="card-hover bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300">
                <div class="icon-bounce w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-shield-alt text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Seguridad Enterprise</h3>
                <p class="text-gray-600 leading-relaxed mb-4">Protección de datos nivel empresarial con encriptación y anonimato asegurado.</p>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 via-purple-600 to-blue-800 relative overflow-hidden">
    <div class="absolute inset-0 bg-black/10"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-white text-sm font-medium mb-4">
                Proceso Simplificado
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Implementación en 3 pasos
            </h2>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto leading-relaxed">
                Metodología probada que garantiza resultados desde el primer día
            </p>
        </div>
        
        <div class="flex flex-col lg:flex-row justify-center items-center lg:space-x-12 space-y-12 lg:space-y-0">
            <!-- Step 1 -->
            <div class="process-step flex flex-col items-center text-center max-w-sm">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 text-white flex items-center justify-center text-2xl font-bold mb-6 shadow-2xl">
                    1
                </div>
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <h3 class="text-xl font-bold text-white mb-3">Diseño Personalizado</h3>
                    <p class="text-blue-100 leading-relaxed">Configura cuestionarios adaptativos con nuestra interfaz intuitiva de arrastrar y soltar.</p>
                </div>
            </div>
            
            <!-- Step 2 -->
            <div class="process-step flex flex-col items-center text-center max-w-sm">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-green-400 to-emerald-500 text-white flex items-center justify-center text-2xl font-bold mb-6 shadow-2xl">
                    2
                </div>
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <h3 class="text-xl font-bold text-white mb-3">Recopilación Automática</h3>
                    <p class="text-blue-100 leading-relaxed">Sistema inteligente de distribución y seguimiento de respuestas en tiempo real.</p>
                </div>
            </div>
            
            <!-- Step 3 -->
            <div class="process-step flex flex-col items-center text-center max-w-sm">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-purple-400 to-pink-500 text-white flex items-center justify-center text-2xl font-bold mb-6 shadow-2xl">
                    3
                </div>
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                    <h3 class="text-xl font-bold text-white mb-3">Insights Inteligentes</h3>
                    <p class="text-blue-100 leading-relaxed">IA analiza los datos y genera recomendaciones estratégicas automaticamente.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                Casos de Éxito
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Lo que dicen nuestros 
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">clientes</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Instituciones educativas que han transformado su calidad educativa con nuestra plataforma
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="testimonial-card rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="flex items-center mb-6">
                    <div class="text-yellow-400 flex text-lg">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="ml-2 text-gray-600 text-sm font-medium">5.0</span>
                </div>
                
                <p class="text-gray-700 mb-6 leading-relaxed italic">
                    "La implementación de esta plataforma revolucionó completamente nuestro proceso de evaluación. Los insights de IA son increíblemente precisos y nos han permitido mejorar la satisfacción estudiantil en un 40%."
                </p>
                
                <div class="flex items-center">
                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center mr-4">
                        <span class="text-white font-bold text-lg">MJ</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">María Jiménez</h4>
                        <p class="text-gray-600 text-sm">Directora Académica</p>
                        <p class="text-blue-600 text-xs font-medium">Universidad Nacional</p>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="testimonial-card rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="flex items-center mb-6">
                    <div class="text-yellow-400 flex text-lg">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="ml-2 text-gray-600 text-sm font-medium">5.0</span>
                </div>
                
                <p class="text-gray-700 mb-6 leading-relaxed italic">
                    "Los reportes detallados y la capacidad de segmentación nos dieron una visibilidad sin precedentes. Pudimos identificar y resolver problemas específicos en tiempo record."
                </p>
                
                <div class="flex items-center">
                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center mr-4">
                        <span class="text-white font-bold text-lg">CR</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Carlos Rodríguez</h4>
                        <p class="text-gray-600 text-sm">Coordinador Educativo</p>
                        <p class="text-green-600 text-xs font-medium">Instituto Tecnológico</p>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="testimonial-card rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300">
                <div class="flex items-center mb-6">
                    <div class="text-yellow-400 flex text-lg">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="ml-2 text-gray-600 text-sm font-medium">5.0</span>
                </div>
                
                <p class="text-gray-700 mb-6 leading-relaxed italic">
                    "La facilidad de uso es excepcional. Nuestros profesores adoptaron la plataforma inmediatamente y los estudiantes aman la experiencia móvil. Altamente recomendado."
                </p>
                
                <div class="flex items-center">
                    <div class="w-14 h-14 rounded-full bg-gradient-to-br from-purple-400 to-purple-600 flex items-center justify-center mr-4">
                        <span class="text-white font-bold text-lg">AL</span>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900">Ana López</h4>
                        <p class="text-gray-600 text-sm">Directora de Innovación</p>
                        <p class="text-purple-600 text-xs font-medium">Colegio San Marcos</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-gray-900 via-blue-900 to-gray-900 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-purple-600/20"></div>
    </div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <div class="max-w-4xl mx-auto">
            <span class="inline-block px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white text-sm font-medium mb-6">
                🎯 Comienza tu transformación educativa hoy
            </span>
            
            <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-8 leading-tight">
                Transforma la calidad educativa de tu 
                <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">
                    institución
                </span>
            </h2>
            
            <p class="text-xl text-gray-300 mb-10 max-w-3xl mx-auto leading-relaxed">
                Únete a más de 500 instituciones educativas que ya están utilizando nuestra plataforma para tomar decisiones estratégicas basadas en datos reales y análisis inteligente.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-6 mb-12">
                <a href="#" class="btn-primary bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white px-10 py-4 rounded-full font-bold text-lg shadow-2xl hover:shadow-blue-500/25 transform hover:scale-105 transition-all duration-300">
                    <i class="fas fa-rocket mr-2"></i>
                    Solicitar Demo Gratuita
                </a>
                <a href="#" class="btn-primary bg-white/10 backdrop-blur-sm border-2 border-white/30 text-white hover:bg-white hover:text-gray-900 px-10 py-4 rounded-full font-bold text-lg transition-all duration-300">
                    <i class="fas fa-phone mr-2"></i>
                    Contactar Especialista
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-medium mb-4">
                Preguntas Frecuentes
            </span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Resolvemos tus 
                <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">dudas</span>
            </h2>
        </div>
        
        <div class="max-w-4xl mx-auto">
            <div class="space-y-6">
                <!-- FAQ Item 1 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:bg-gray-100 transition-colors duration-300">
                    <div class="flex items-center justify-between cursor-pointer">
                        <h3 class="text-lg font-semibold text-gray-900">¿Cómo garantizan la seguridad de nuestros datos?</h3>
                    </div>
                    <p class="text-gray-600 mt-4 leading-relaxed">
                        Utilizamos encriptación de grado militar (AES-256), cumplimos con GDPR y SOC 2, y todos los datos se almacenan en servidores certificados con respaldo automático y recuperación ante desastres.
                    </p>
                </div>
                
                <!-- FAQ Item 2 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:bg-gray-100 transition-colors duration-300">
                    <div class="flex items-center justify-between cursor-pointer">
                        <h3 class="text-lg font-semibold text-gray-900">¿Qué tipo de soporte técnico ofrecen?</h3>
                    </div>
                    <p class="text-gray-600 mt-4 leading-relaxed">
                        Soporte 24/7 multicanal (chat, email, teléfono), onboarding personalizado, capacitación del equipo, y un Customer Success Manager dedicado para instituciones enterprise.
                    </p>
                </div>
                
                <!-- FAQ Item 3 -->
                <div class="bg-gray-50 rounded-2xl p-6 hover:bg-gray-100 transition-colors duration-300">
                    <div class="flex items-center justify-between cursor-pointer">
                        <h3 class="text-lg font-semibold text-gray-900">¿Cuánto tiempo toma la implementación?</h3>
                    </div>
                    <p class="text-gray-600 mt-4 leading-relaxed">
                        La implementación básica toma 1-2 semanas. Para configuraciones enterprise con integraciones personalizadas, el tiempo puede extenderse a 4-6 semanas con acompañamiento completo.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Add smooth scrolling and animations on scroll
    document.addEventListener('DOMContentLoaded', function() {
        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('slide-up');
                }
            });
        }, observerOptions);
        
        // Observe elements for animation
        document.querySelectorAll('.card-hover, .testimonial-card').forEach(el => {
            observer.observe(el);
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    });
</script>
@endsection