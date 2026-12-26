<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CEDEPRO — Faculdade e Formação Acadêmica</title>

    <!-- Fontes leves do Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: {
                            light: '#DFC58A',
                            DEFAULT: '#B89548',
                            dark: '#8F7130',
                        },
                        slate: {
                            850: '#1E2530',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#FAFAFA] text-slate-700 font-sans antialiased">

    <!-- CABEÇALHO / TOPO -->
    <header class="bg-white/95 backdrop-blur-sm border-b border-stone-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <!-- Logo CEDEPRO -->
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <!-- Salve a logo em public/images/cedepro-logo.jpg -->
                    <img src="{{ config('legacy.config.ieducar_image') ?? url('intranet/imagens/logo.png') }}"
                         alt="Logo CEDEPRO"
                         class="h-11 sm:h-12 w-auto object-contain mix-blend-multiply">
                    <span class="hidden sm:inline-block pl-3 border-l border-stone-300 text-[11px] font-semibold uppercase tracking-widest text-slate-500">
                        Faculdade
                    </span>
                </a>

                <!-- Menu de Navegação (Desktop) -->
                <nav class="hidden lg:flex space-x-8 text-sm font-medium text-slate-600">
                    <a href="#sobre" class="hover:text-gold-dark transition-colors">A Faculdade</a>
                    <a href="#cursos" class="hover:text-gold-dark transition-colors">Cursos</a>
                    <a href="#pilares" class="hover:text-gold-dark transition-colors">Nossos Pilares</a>
                    <a href="#contato" class="hover:text-gold-dark transition-colors">Contato</a>
                </nav>

                <!-- Dois Links do Topo -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <a href="{{ url('/home') }}"
                       class="px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium text-slate-700 border border-stone-300 rounded-md hover:border-gold hover:text-gold-dark transition-all">
                        Área do aluno
                    </a>
                    <a href="{{ url('/home') }}"
                       class="px-3 sm:px-4 py-2 text-xs sm:text-sm font-medium text-white bg-gold hover:bg-gold-dark rounded-md shadow-sm transition-all">
                        Área do professor
                    </a>
                </div>

            </div>
        </div>
    </header>

    <!-- HERO SECTION COM FOTOGRAFIA ACADÊMICA -->
    <section class="relative bg-slate-850 text-white border-b border-stone-200 overflow-hidden">
        <!-- Imagem de fundo (carregamento prioritário, mas otimizada) -->
        <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1400&q=75"
             alt="Estudantes celebrando formatura no campus universitário"
             decoding="async"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-850/95 via-slate-850/80 to-slate-850/60"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 text-center lg:text-left">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 mb-6 text-xs font-semibold tracking-widest uppercase text-gold-light bg-white/10 border border-gold/30 rounded-full">
                        <svg class="w-4 h-4 text-gold-light" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0112 20.055a12.083 12.083 0 01-6.16-9.477L12 14z"/>
                        </svg>
                        Ensino Superior • Graduação e Pós
                    </span>

                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold leading-tight mb-6">
                        Formação acadêmica para quem constrói o <span class="text-gold-light">futuro com responsabilidade</span>.
                    </h1>

                    <p class="text-base sm:text-lg text-stone-200 max-w-2xl mx-auto lg:mx-0 mb-9 font-light leading-relaxed">
                        A Faculdade CEDEPRO une rigor científico, ética profissional e acompanhamento próximo para transformar estudo em carreira sólida.
                    </p>

                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start items-center gap-4">
                        <a href="#cursos"
                           class="w-full sm:w-auto px-8 py-3.5 text-sm font-semibold text-slate-850 bg-gold-light hover:bg-gold rounded-md transition-colors">
                            Explorar cursos
                        </a>
                        <a href="#sobre"
                           class="w-full sm:w-auto px-8 py-3.5 text-sm font-semibold text-white border border-white/30 hover:bg-white/10 rounded-md transition-colors">
                            Conheça a faculdade
                        </a>
                    </div>
                </div>

                <!-- Cartão visual secundário: biblioteca / estudo -->
                <div class="lg:col-span-5 hidden sm:block">
                    <div class="bg-white/95 text-slate-700 rounded-xl overflow-hidden shadow-xl border border-gold/30">
                        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=900&q=75"
                             alt="Estante de livros e ambiente de pesquisa acadêmica"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-52 object-cover">
                        <div class="p-6">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gold-dark mb-1">Vida Acadêmica</p>
                            <p class="font-serif text-lg font-semibold text-slate-850">Matriz curricular atualizada e corpo docente qualificado</p>
                            <div class="mt-4 pt-4 border-t border-stone-200 flex items-center justify-between text-xs text-slate-500">
                                <span>Bacharelado • Licenciatura</span>
                                <span class="font-medium text-slate-700">Pós-graduação</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SOBRE / AMBIENTE DE ENSINO -->
    <section id="sobre" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6">
                    <div class="relative rounded-xl overflow-hidden border border-stone-200 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=75"
                             alt="Estudantes universitários em discussão de projeto em grupo"
                             loading="lazy"
                             decoding="async"
                             class="w-full h-80 sm:h-96 object-cover">
                        <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-sm px-4 py-3 rounded-lg border border-stone-200 flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-850">Mentoria e pesquisa aplicada</span>
                            <span class="text-xs text-gold-dark font-medium">CEDEPRO</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <span class="text-xs font-semibold uppercase tracking-widest text-gold-dark">Identidade Universitária</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-slate-850 mt-2 mb-5">
                        Compromisso real com a formação científica e humana
                    </h2>
                    <p class="text-slate-600 leading-relaxed mb-4">
                        Na Faculdade CEDEPRO, cada etapa da jornada acadêmica é pensada para desenvolver autonomia intelectual, leitura crítica e prática ética. Nosso ambiente integra salas de aula, orientação de TCC e projetos de extensão.
                    </p>
                    <p class="text-slate-600 leading-relaxed mb-8">
                        Seja no início da graduação ou na especialização profissional, o aluno conta com processos transparentes, secretaria digital e comunicação direta com os docentes.
                    </p>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="p-4 bg-[#FAFAFA] border border-stone-200 rounded-lg text-center">
                            <span class="block font-serif text-2xl font-bold text-gold-dark">+15</span>
                            <span class="text-[11px] text-slate-600 font-medium">Anos de ensino</span>
                        </div>
                        <div class="p-4 bg-[#FAFAFA] border border-stone-200 rounded-lg text-center">
                            <span class="block font-serif text-2xl font-bold text-gold-dark">+5 mil</span>
                            <span class="text-[11px] text-slate-600 font-medium">Egressos</span>
                        </div>
                        <div class="p-4 bg-[#FAFAFA] border border-stone-200 rounded-lg text-center">
                            <span class="block font-serif text-2xl font-bold text-gold-dark">100%</span>
                            <span class="text-[11px] text-slate-600 font-medium">Ética e rigor</span>
                        </div>
                        <div class="p-4 bg-[#FAFAFA] border border-stone-200 rounded-lg text-center">
                            <span class="block font-serif text-2xl font-bold text-gold-dark">MEC</span>
                            <span class="text-[11px] text-slate-600 font-medium">Padrão acadêmico</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CURSOS COM IMAGENS TEMÁTICAS -->
    <section id="cursos" class="py-20 bg-[#F7F5F0] border-y border-stone-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-semibold uppercase tracking-widest text-gold-dark">Programas Acadêmicos</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-slate-850 mt-2">
                    Formação estruturada para cada fase da carreira
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Graduação -->
                <article class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden flex flex-col hover:border-gold/60 transition-all">
                    <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=800&q=75"
                         alt="Caderno de anotações e caneta durante aula de graduação"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-44 object-cover">
                    <div class="p-7 flex-1 flex flex-col">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-gold-dark mb-1">Graduação</span>
                        <h3 class="font-serif text-xl font-semibold text-slate-850 mb-3">Bacharelado, Licenciatura e Tecnólogo</h3>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1">
                            Base teórica consistente, estágios supervisionados e trabalho de conclusão orientados para ingresso qualificado nas profissões.
                        </p>
                    </div>
                </article>

                <!-- Pós-Graduação -->
                <article class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden flex flex-col hover:border-gold/60 transition-all">
                    <img src="https://images.unsplash.com/photo-1513258496099-48168024aec0?auto=format&fit=crop&w=800&q=75"
                         alt="Estudante de pós-graduação utilizando notebook para pesquisa"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-44 object-cover">
                    <div class="p-7 flex-1 flex flex-col">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-gold-dark mb-1">Pós-Graduação</span>
                        <h3 class="font-serif text-xl font-semibold text-slate-850 mb-3">Especializações e MBAs</h3>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1">
                            Aprofundamento metodológico e estudos de caso para docentes, gestores e especialistas que buscam liderança técnica.
                        </p>
                    </div>
                </article>

                <!-- Extensão -->
                <article class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden flex flex-col hover:border-gold/60 transition-all">
                    <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=75"
                         alt="Palestra e seminário acadêmico em auditório universitário"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-44 object-cover">
                    <div class="p-7 flex-1 flex flex-col">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-gold-dark mb-1">Extensão</span>
                        <h3 class="font-serif text-xl font-semibold text-slate-850 mb-3">Cursos Livres e Capacitação</h3>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1">
                            Seminários, oficinas e atualização contínua conectando a universidade às demandas reais da comunidade.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- NOSSOS PILARES -->
    <section id="pilares" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-slate-850">
                    Princípios que orientam nossa comunidade acadêmica
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">
                <div class="p-6 rounded-lg bg-[#FAFAFA] border border-stone-200">
                    <h3 class="font-serif text-xl font-semibold text-slate-850 mb-2">Confiança</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Critérios claros de avaliação, registro acadêmico confiável e diálogo aberto entre coordenação, docentes e alunos.
                    </p>
                </div>
                <div class="p-6 rounded-lg bg-[#FAFAFA] border border-stone-200">
                    <h3 class="font-serif text-xl font-semibold text-slate-850 mb-2">Responsabilidade</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Compromisso com a seriedade científica, a acessibilidade do conhecimento e o impacto social de cada diplomado.
                    </p>
                </div>
                <div class="p-6 rounded-lg bg-[#FAFAFA] border border-stone-200">
                    <h3 class="font-serif text-xl font-semibold text-slate-850 mb-2">Inspiração</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Incentivo à curiosidade, à escrita acadêmica e à construção de trajetórias profissionais duradouras.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- BREVE ANÚNCIO CEDEX.COM.BR -->
    <section class="py-12 bg-[#FAF8F3] border-t border-stone-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-gold/40 rounded-lg p-6 sm:p-8 flex flex-col sm:flex-row items-center justify-between gap-6 shadow-sm">
                <div class="text-center sm:text-left">
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-gold-dark">Conheça também</span>
                    <h3 class="font-serif text-xl sm:text-2xl font-semibold text-slate-850 mt-1">
                        CEDEX — Soluções Educacionais e Extensão
                    </h3>
                    <p class="text-sm text-slate-600 mt-1">
                        Explore cursos complementares, treinamentos e oportunidades exclusivas para impulsionar ainda mais a sua carreira.
                    </p>
                </div>
                <a href="https://cedex.com.br" target="_blank" rel="noopener noreferrer"
                   class="shrink-0 px-6 py-3 text-sm font-semibold text-white bg-gold hover:bg-gold-dark rounded-md transition-colors">
                    Acessar cedex.com.br &rarr;
                </a>
            </div>
        </div>
    </section>

    <!-- RODAPÉ (Dados fictícios por enquanto) -->
    <footer id="contato" class="bg-slate-850 text-stone-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <!-- Coluna 1: Instituição -->
                <div>
                    <h4 class="font-serif text-xl font-semibold text-gold-light mb-3">CEDEPRO</h4>
                    <p class="text-sm text-stone-400 leading-relaxed">
                        Faculdade comprometida com a formação superior de excelência, ética e responsabilidade social.
                    </p>
                </div>

                <!-- Coluna 2: Acesso Rápido -->
                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Acesso Rápido</h4>
                    <ul class="space-y-2.5 text-sm text-stone-400">
                        <li><a href="{{ url('/area-do-aluno') }}" class="hover:text-gold-light transition-colors">Área do aluno</a></li>
                        <li><a href="{{ url('/area-do-professor') }}" class="hover:text-gold-light transition-colors">Área do professor</a></li>
                        <li><a href="#cursos" class="hover:text-gold-light transition-colors">Cursos oferecidos</a></li>
                        <li><a href="https://cedex.net.br" target="_blank" rel="noopener noreferrer" class="hover:text-gold-light transition-colors">CEDEX</a></li>
                    </ul>
                </div>

                <!-- Coluna 3: Contato (Fictício) -->
                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-white mb-4">Contato</h4>
                    <ul class="space-y-2 text-sm text-stone-400">
                        <li>Av. Exemplo Acadêmico, 1000 — Centro</li>
                        <li>Cidade - UF | CEP: 00000-000</li>
                        <li>Telefone: (00) 0000-0000</li>
                        <li>E-mail: contato@cedepro.com.br</li>
                    </ul>
                </div>

            </div>

            <div class="border-t border-slate-700/70 mt-10 pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-stone-500">
                <p>&copy; {{ date('Y') }} CEDEPRO. Todos os direitos reservados.</p>
                <p class="mt-2 sm:mt-0">CNPJ: 00.000.000/0001-00</p>
            </div>
        </div>
    </footer>

</body>
</html>