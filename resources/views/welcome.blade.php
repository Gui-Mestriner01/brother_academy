<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academia | Alcance Seus Limites</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            color: #1e293b;
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-blue': '#007BFF',   // Azul Royal
                        'primary-black': '#0D0D0D',  // Preto
                        'primary-gray': '#B0B0B0',   // Cinza Metálico
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">

<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <a href="{{ route('homepage') }}" class="text-3xl font-extrabold text-primary-blue tracking-wider">
                Academia
            </a>
            
            <nav class="hidden md:flex space-x-6">
                <a href="#modalidades" class="text-gray-600 hover:text-primary-blue font-medium transition duration-150">Modalidades</a>
                <a href="#planos" class="text-gray-600 hover:text-primary-blue font-medium transition duration-150">Planos</a>
                <a href="{{ route('aluno.register.form') }}" class="text-gray-600 hover:text-primary-blue font-medium transition duration-150">Matricule-se</a>
            </nav>
            
            <div class="flex items-center space-x-4">
                <a href="{{ route('aluno.login.form') }}" class="py-2 px-4 border border-primary-blue text-sm font-medium text-primary-blue rounded-lg hover:bg-blue-50 transition duration-150">
                    Login Aluno
                </a>
            </div>
        </div>
    </div>
</header>

<main>
    <section class="relative bg-primary-blue h-[60vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-primary-black bg-opacity-70 backdrop-blur-sm"></div>
        
        <div class="relative z-10 text-center max-w-4xl px-4">
            <h1 class="text-5xl md:text-6xl font-extrabold text-white leading-tight mb-4">
                Alcance Seus Limites. Transforme Seu Corpo.
            </h1>
            <p class="text-xl text-blue-100 mb-8">
                Equipamentos de ponta e infraestrutura de qualidade com mensalidades acessíveis.
            </p>
            <a href="#planos" class="py-3 px-8 text-lg font-bold text-primary-blue bg-white rounded-full shadow-xl hover:bg-gray-100 transition duration-300 transform hover:scale-105 inline-flex items-center">
                Ver Planos e Preços
            </a>
        </div>
    </section>
    
    <section id="planos" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-extrabold text-gray-900 mb-2">
                Venha treinar na <span class="text-primary-blue">melhor</span> academia da sua região
            </h2>
            <p class="text-lg text-gray-600 mb-12 max-w-3xl mx-auto">
                Escolha o plano ideal para você e comece a sua transformação hoje.
            </p>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                
                @php
                    $planosMock = [
                        (object)['nomePlano' => 'Plano Basic', 'valor' => 119.90, 'duracaoMeses' => 1, 'is_vantajoso' => false, 'beneficios' => ['Acesso à unidade principal', 'Área de musculação', 'Acompanhamento do instrutor']],
                        (object)['nomePlano' => 'Plano Black', 'valor' => 149.90, 'duracaoMeses' => 12, 'is_vantajoso' => true, 'beneficios' => ['Todas as academias da rede', 'Leve 5 amigos para treinar', 'Cadeira de massagem', 'Área de musculação e aeróbicos']],
                        (object)['nomePlano' => 'Plano Fit', 'valor' => 99.90, 'duracaoMeses' => 1, 'is_vantajoso' => false, 'beneficios' => ['Acesso à unidade principal', 'Área de musculação']],
                    ];
                @endphp

                @foreach ($planosMock as $plano)
                    <div class="relative flex flex-col h-full rounded-xl shadow-2xl transition duration-300 transform hover:scale-[1.02]
                        @if($plano->is_vantajoso)
                            bg-primary-black text-white border border-primary-black 
                        @else
                            bg-white text-gray-900 border border-gray-200
                        @endif
                    ">
                        
                        @if($plano->is_vantajoso)
                            <div class="absolute top-0 -translate-y-1/2 left-1/2 -translate-x-1/2 bg-primary-blue text-white font-extrabold text-sm px-4 py-1 rounded-full shadow-lg">
                                O mais vantajoso
                            </div>
                        @endif

                        <div class="p-8 pb-4 flex-grow">
                            <h3 class="text-3xl font-extrabold mb-2 
                                @if($plano->is_vantajoso) text-white @else text-gray-900 @endif">
                                {{ $plano->nomePlano }}
                            </h3>
                            <p class="text-sm 
                                @if($plano->is_vantajoso) text-gray-300 @else text-gray-500 @endif
                            ">
                                @if($plano->duracaoMeses > 1) 
                                    {{ $plano->duracaoMeses }} meses de fidelidade
                                @else 
                                    Sem fidelidade
                                @endif
                            </p>

                            <div class="mt-4 mb-6">
                                <p class="text-sm line-through 
                                    @if($plano->is_vantajoso) text-gray-400 @else text-gray-500 @endif
                                ">
                                    DE R$ {{ number_format($plano->valor, 2, ',', '.') }}/mês
                                </p>
                                <p class="text-lg font-bold text-primary-blue">
                                    A PARTIR DE
                                </p>
                                <p class="text-5xl font-extrabold mt-1">
                                    <span class="text-2xl">R$</span> 9,90*
                                </p>
                                <p class="text-sm mt-1 
                                    @if($plano->is_vantajoso) text-gray-300 @else text-gray-600 @endif
                                ">
                                    no 1º mês, depois R$ {{ number_format($plano->valor, 2, ',', '.') }}/mês
                                </p>
                            </div>
                        </div>

                        <div class="px-8 mb-8">
                             <a href="{{ route('aluno.register.form') }}?plano={{ $plano->nomePlano }}"
                                class="w-full inline-flex justify-center py-3 px-6 rounded-lg shadow-md text-base font-bold transition duration-150 ease-in-out 
                                @if($plano->is_vantajoso)
                                    bg-primary-blue hover:bg-blue-600 text-white
                                @else
                                    bg-primary-blue hover:bg-blue-600 text-white
                                @endif
                                "
                            >
                                Contratar Agora
                            </a>
                        </div>
                        
                        <div class="p-8 border-t 
                            @if($plano->is_vantajoso) border-gray-700 @else border-gray-200 @endif
                        ">
                            <ul class="text-left space-y-3">
                                @foreach($plano->beneficios as $beneficio)
                                    <li class="flex items-start">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0 mr-2 h-6 w-6 
                                            @if($plano->is_vantajoso) text-green-400 @else text-green-500 @endif" 
                                            viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="text-sm 
                                            @if($plano->is_vantajoso) text-gray-200 @else text-gray-700 @endif
                                        ">
                                            {{ $beneficio }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach

            </div>
            
            <p class="text-sm text-gray-500 mt-8">* Condição de preço promocional válida apenas para o primeiro mês de adesão.</p>
        </div>
    </section>

    <!-- Seção de Modalidades ATUALIZADA com as novas cores -->
    <section id="modalidades" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Aulas e Treinos Exclusivos!</h2>
            <p class="text-lg text-gray-600 mb-12 max-w-3xl mx-auto">
                Treinos de alta intensidade, funcionais e aulas coletivas para manter a motivação.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse ($modalidades as $modalidade)
                    <div class="bg-white rounded-xl shadow-2xl overflow-hidden border border-gray-100 transition duration-300 transform hover:shadow-blue-300/50">
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-600 font-bold">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-primary-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 14v6m-3-3h6M6 14v6H3V8a2 2 0 012-2h3m0 0h3m-3 0V4a2 2 0 012-2h3l2 2v4m-9 9h3l2 2h3m-6-6h6" />
                            </svg>
                        </div>
                        
                        <div class="bg-primary-blue text-white font-extrabold text-xl py-3 px-4">
                            {{ strtoupper($modalidade->nome) }}
                        </div>

                        <div class="p-6">
                            <div class="flex justify-around items-center mb-6 border-b pb-4 border-gray-100">
                                <div class="flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-primary-blue mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span class="text-xs font-medium text-gray-500">Duração</span>
                                    <span class="text-sm font-bold text-gray-800">45 / 60 min</span>
                                </div>
                                <div class="flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-primary-blue mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <span class="text-xs font-medium text-gray-500">Intensidade</span>
                                    <span class="text-sm font-bold text-gray-800">Alta</span>
                                </div>
                            </div>

                            <p class="text-gray-600 text-sm mb-4 line-clamp-4">{{ $modalidade->descricao }}</p>
                            
                            <a href="#" class="inline-block text-sm font-bold text-primary-blue hover:text-blue-700 transition duration-150">
                                Saiba Mais
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="md:col-span-3 text-center py-10">
                        <p class="text-gray-500">Nenhuma modalidade cadastrada ainda. Em breve teremos novidades!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</main>

<!-- Rodapé ATUALIZADO com 'primary-black' -->
<footer class="bg-primary-black text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-lg font-bold mb-4 text-primary-blue">Academia</p>
        <div class="text-sm text-gray-400 space-x-4">
            <a href="#" class="hover:text-primary-blue">Termos de Uso</a>
            <span>|</span>
            <a href="#" class="hover:text-primary-blue">Política de Privacidade</a>
        </div>
        <p class="mt-6 text-xs text-gray-500">
            &copy; {{ date('Y') }} Academia. Todos os direitos reservados.
        </p>
    </div>
</footer>

</body>
</html>