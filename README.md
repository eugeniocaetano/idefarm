# IdeFarm

Plataforma de saúde e logística farmacêutica para Moçambique. O sistema conecta pacientes e farmácias, permitindo busca de medicamentos, reservas, gestão de catálogo e um painel administrativo completo com indicadores, repasses e auditoria.

## Visão Geral

- **Público**: site com páginas institucionais, busca e resultados por localização.
- **Paciente**: painel para acompanhar reservas e perfil.
- **Farmácia**: painel de operação (catálogo, reservas, notificações, perfil, configurações).
- **Admin**: dashboards, gestão de farmácias, usuários, vendas, auditoria e inteligência.

## Principais Funcionalidades

### Paciente
- Pesquisa e reserva de medicamentos.
- Pagamento e acompanhamento de reservas.
- Perfil e configurações pessoais.

### Farmácia
- Catálogo de fármacos com estoque, preço e visibilidade.
- Gestão de reservas e confirmação de levantamento (QR/código).
- Notificações e comunicados.
- Perfil e configurações (incluindo modo escuro).

### Admin
- **Dashboard** com KPIs, reservas, top farmácias e notificações.
- **Farmácias**: aprovar, bloquear, rejeitar e ver detalhes.
- **Usuários**: lista, filtros e detalhe completo.
- **Vendas**: relatório por farmácia.
- **Auditoria**: histórico de estados de farmácias.
- **Comunicados**: segmentação por público, cidades e províncias.
- **Split de Pagamento**: comissão da plataforma e repasse às farmácias.
- **Repasses**: autorização e marcação de pagamento.
- **Geofencing**: validação de coordenadas das farmácias.
- **Mapa de calor**: demanda por itens em falta.
- **Ranking de performance**: tempo médio e taxa de conclusão.
- **Logs do sistema**: alterações de preço e status de reserva.

## Módulos e Dados

### Models adicionados/estruturados
- `SearchLog`: logs de busca (base para mapa de calor).
- `SystemLog`: logs de eventos críticos do sistema.
- `PharmacyPayout`: repasses para farmácias.
- `PharmacyLocationValidation`: validação geográfica de farmácias.

### Migrations relevantes
- `create_system_logs_table`
- `create_pharmacy_payouts_table`
- `create_search_logs_table`
- `create_pharmacy_location_validations_table`
- `add_segmentos_to_comunicados_sistema`

### Configuração
- `config/idefarm.php`: percentuais de comissão e limites geográficos de Moçambique.

## Rotas Principais

### Público
- `/` ou `/inicial`
- `/buscar-medicamentos`
- `/sobre`, `/privacidade`, `/termos`

### Paciente (`/paciente`)
- `/painel`, `/perfil`, `/configuracoes`, `/buscar`

### Farmácia (`/farmacia`)
- `/painel`, `/catalogo`, `/reservas`, `/notificacoes`, `/perfil`, `/configuracoes`

### Admin (`/admin`)
- `/painel`
- `/farmacias`, `/usuarios`, `/vendas`, `/auditoria`, `/notificacoes`
- `/financeiro/split`, `/financeiro/repasses`
- `/geofencing`, `/heatmap`, `/performance`, `/logs`
- `/controle-acesso`, `/comunicados`, `/saude-sistema`, `/configuracoes`, `/perfil`

## UI/UX

- **Fonte global**: Outfit (admin, farmácia e páginas públicas).
- **Dark mode**: disponível e aplicado no painel de farmácia e no layout público.
- **Filtros em tabelas**: admin e farmácia com pesquisa e filtros dinâmicos.

## Prints das Telas

> Observação: os arquivos abaixo são placeholders e podem ser substituídos pelos prints reais do sistema.

### Admin
![Admin Dashboard](docs/screenshots/admin-dashboard.svg)
![Admin Farmácias](docs/screenshots/admin-farmacias.svg)
![Admin Configurações](docs/screenshots/admin-settings.svg)

### Farmácia
![Painel da Farmácia](docs/screenshots/pharmacy-dashboard.svg)

### Paciente
![Painel do Paciente](docs/screenshots/patient-dashboard.svg)

### Público
![Busca Pública](docs/screenshots/public-search.svg)

## Como Rodar Localmente

### 1) Instalar dependências
```bash
composer install
npm install
```

### 2) Variáveis de ambiente
Crie `.env` baseado no `.env.example` e configure:
- `APP_KEY`
- `DB_*`
- `MAIL_*` (opcional para emails)

### 3) Gerar chave
```bash
php artisan key:generate
```

### 4) Rodar migrations
```bash
php artisan migrate
```

### 5) Build de assets
```bash
npm run build
```

### 6) Iniciar servidor
```bash
php artisan serve
```

## Observações Técnicas

- O painel admin usa layout dedicado em `resources/views/layouts/admin.blade.php`.
- O painel da farmácia usa layout “paper” com componentes próprios em `resources/views/pharmacy/partials`.
- Logs críticos são registrados em `SystemLog` em mudanças de preço e status.
- O mapa de calor usa dados de `SearchLog` sem resultados.

## Segurança e Auditoria

- Logs de alterações de preço e status de reserva são gravados para auditoria.
- Sistema de permissões por papel (admin, farmácia, paciente).

---

Se precisar detalhar mais um módulo específico (ex: pagamento, geofencing, relatórios), posso expandir esta documentação.
