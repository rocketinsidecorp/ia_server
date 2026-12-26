<?php

declare(strict_types=1);

return [
    'nav' => [
        'sobre'       => 'Sobre',
        'servicos'    => 'Serviços',
        'tecnologias' => 'Tecnologias',
        'processo'    => 'Processo',
        'portfolio'   => 'Portfólio',
        'faq'         => 'FAQ',
    ],

    'services' => [
        'software' => [
            'icon'  => 'code',
            'title' => 'Software sob medida',
            'text'  => 'Sistemas web desenhados em torno das regras do seu negócio, e não o contrário.',
            'items' => ['Plataformas internas e portais', 'Modernização de sistemas legados', 'Integração com o que você já usa'],
        ],
        'ia' => [
            'icon'  => 'brain',
            'title' => 'Inteligência Artificial',
            'text'  => 'IA aplicada a problemas concretos, com supervisão humana e limites bem definidos.',
            'items' => ['Assistentes sobre seus documentos', 'Classificação e extração de dados', 'Agentes para tarefas repetitivas'],
        ],
        'automacao' => [
            'icon'  => 'flow',
            'title' => 'Automação de processos',
            'text'  => 'Menos digitação e retrabalho: fluxos que conectam áreas, sistemas e aprovações.',
            'items' => ['Mapeamento do fluxo atual', 'Rotinas e notificações automáticas', 'Trilhas de auditoria'],
        ],
        'saas' => [
            'icon'  => 'layers',
            'title' => 'Desenvolvimento SaaS',
            'text'  => 'Da primeira versão ao produto multiempresa, com base pronta para evoluir.',
            'items' => ['MVP com escopo enxuto', 'Multi-tenant, perfis e permissões', 'Assinaturas e painel administrativo'],
        ],
        'api' => [
            'icon'  => 'api',
            'title' => 'Desenvolvimento de APIs',
            'text'  => 'Interfaces claras e documentadas para que sistemas e parceiros conversem com segurança.',
            'items' => ['APIs REST e webhooks', 'Autenticação e limites de uso', 'Documentação e versionamento'],
        ],
        'cloud' => [
            'icon'  => 'cloud',
            'title' => 'Infraestrutura em nuvem',
            'text'  => 'Ambientes reproduzíveis, observáveis e dimensionados para o que você realmente precisa.',
            'items' => ['Contêineres e orquestração', 'Pipelines de entrega', 'Backup, monitoramento e custos'],
        ],
        'mobile' => [
            'icon'  => 'mobile',
            'title' => 'Aplicativos móveis',
            'text'  => 'Experiências no celular para clientes e equipes em campo, integradas ao seu sistema.',
            'items' => ['Android e iOS', 'Uso com conexão instável', 'Publicação nas lojas'],
        ],
        'consultoria' => [
            'icon'  => 'compass',
            'title' => 'Consultoria em tecnologia',
            'text'  => 'Uma segunda opinião técnica antes de investir: diagnóstico, riscos e prioridades.',
            'items' => ['Revisão de arquitetura', 'Plano de transformação digital', 'Apoio na escolha de ferramentas'],
        ],
    ],

    'stack_groups' => [
        'backend'  => 'Back-end',
        'frontend' => 'Front-end',
        'dados'    => 'Dados e IA',
        'infra'    => 'Infraestrutura',
    ],

    'stack' => [
        ['Go', 'Go', 'backend', 'Serviços concorrentes e APIs enxutas'],
        ['Rs', 'Rust', 'backend', 'Desempenho com segurança de memória'],
        ['PHP', 'PHP', 'backend', 'Aplicações web maduras e produtivas'],
        ['Re', 'React', 'frontend', 'Interfaces ricas e componentizadas'],
        ['TS', 'TypeScript', 'frontend', 'JavaScript com tipos e manutenção previsível'],
        ['Pg', 'PostgreSQL', 'dados', 'Dados relacionais com integridade'],
        ['IA', 'Inteligência Artificial', 'dados', 'Modelos de linguagem, busca semântica e agentes'],
        ['Dk', 'Docker', 'infra', 'O mesmo ambiente do início à produção'],
        ['K8s', 'Kubernetes', 'infra', 'Orquestração quando a escala pede'],
    ],

    'process' => [
        ['Descoberta', 'Entendemos o problema, as pessoas envolvidas e o resultado que importa para o negócio.', 'Mapa de necessidades e restrições'],
        ['Planejamento', 'Definimos escopo, prioridades e marcos, separando o essencial do que pode vir depois.', 'Backlog priorizado e cronograma'],
        ['Arquitetura', 'Desenhamos a solução, as integrações, o modelo de dados e os requisitos de segurança.', 'Desenho técnico e decisões registradas'],
        ['Desenvolvimento', 'Construímos em ciclos curtos, com demonstrações frequentes para ajustar o rumo cedo.', 'Versões incrementais utilizáveis'],
        ['Qualidade', 'Testamos funcionalidades, fluxos críticos, acessibilidade e cenários de erro.', 'Critérios de aceite verificados'],
        ['Implantação', 'Publicamos com um plano de retorno, monitoramento e orientação para quem vai usar.', 'Ambiente em operação e documentação'],
        ['Melhoria contínua', 'Acompanhamos o uso real e transformamos aprendizado em próximas entregas.', 'Ciclo de evolução e suporte'],
    ],

    'portfolio' => [
        [
            'art'   => 'tax',
            'name'  => 'AureaTax',
            'field' => 'Tecnologia tributária',
            'text'  => 'Conceito de plataforma para organizar documentos fiscais, obrigações e conferências em um só lugar, com alertas de prazo.',
            'tags'  => ['Documentos fiscais', 'Calendário de obrigações', 'Conferência assistida'],
        ],
        [
            'art'   => 'health',
            'name'  => 'Sentrius Health',
            'field' => 'Gestão de risco em saúde',
            'text'  => 'Conceito de sistema para registrar ocorrências, classificar riscos e acompanhar planos de ação em instituições de saúde.',
            'tags'  => ['Registro de ocorrências', 'Matriz de risco', 'Planos de ação'],
        ],
        [
            'art'   => 'crm',
            'name'  => 'Kairos CRM',
            'field' => 'Gestão de crédito',
            'text'  => 'Conceito de CRM para conduzir propostas de crédito, da captação à análise, com etapas visíveis e histórico de cada cliente.',
            'tags'  => ['Funil de propostas', 'Análise documental', 'Histórico do cliente'],
        ],
    ],

    'faq' => [
        ['Que tipo de empresa a Rocket Inside atende?', 'Empresas que precisam criar um produto digital, integrar sistemas ou automatizar processos, de qualquer porte. O primeiro passo é entender se a tecnologia é mesmo a resposta para o problema.'],
        ['Quanto tempo leva para desenvolver um projeto?', 'Depende do escopo, das integrações e das decisões envolvidas. Depois da descoberta apresentamos um cronograma por marcos, para que o valor apareça em entregas parciais.'],
        ['Como é definido o investimento?', 'A proposta parte do escopo acordado. Quando ainda há muitas incertezas, sugerimos começar por uma etapa curta de diagnóstico antes de orçar o todo.'],
        ['Vocês trabalham com sistemas que já existem?', 'Sim. Podemos evoluir, integrar ou modernizar gradualmente uma base existente, avaliando os riscos antes de propor qualquer reescrita.'],
        ['Como a Inteligência Artificial é usada com responsabilidade?', 'Definimos quais dados podem ser usados, onde a revisão humana é obrigatória e como medir a qualidade das respostas antes de colocar o recurso em produção.'],
        ['Como ficam o código-fonte e a confidencialidade?', 'Propriedade do código, sigilo e tratamento de dados são definidos em contrato, antes do início do desenvolvimento.'],
        ['Há suporte depois da entrega?', 'Podemos combinar um acompanhamento contínuo para correções, monitoramento e novas funcionalidades, com o formato definido na proposta.'],
    ],
];
