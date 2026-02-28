# FocusOS MVP (PHP Vanilla)

FocusOS e um sistema anti-procrastinacao gamificado para reduzir indecisao, forcar inicio rapido e manter consistencia diaria.

E um projeto sem framework (PHP puro + Bootstrap + JS vanilla), com regras claras de foco, recompensa e penalidade.

## O que o sistema faz

O app opera em um loop diario simples:

1. Voce cria tarefas com prioridade, estimativa e energia.
2. Cada tarefa pode ter micro-passos (task steps).
3. O sistema escolhe automaticamente a proxima tarefa relevante (MIT) e o proximo passo.
4. Na tela de foco, uma contagem regressiva inicia a sessao automaticamente.
5. A sessao pode ser concluida, abandonada, pausada e retomada.
6. O sistema registra tempo real, aplica XP, atualiza streak e pode aplicar cooldown por falhas.
7. Dashboard e tela de progresso mostram impacto diario e historico.

## Regras de negocio implementadas

### 1) Escolha automatica da tarefa (MIT)

- Considera tarefas com status `active` ou `backlog`.
- Ordenacao: prioridade (asc) -> estimativa (asc) -> criacao (asc).
- Sempre trabalha com 1 tarefa por vez no fluxo de foco.

### 2) Micro-passos obrigatorios

- Sessao de foco sempre aponta para um `task_step`.
- Se uma tarefa nao tiver passo pendente, o sistema cria um passo padrao automatico para destravar inicio.

### 3) Regra dos 2 minutos

- Se `est_minutes <= 2`, a tarefa e auto executada sem abrir sessao completa.
- O passo atual e concluido e XP de sessao concluida e aplicado.

### 4) Sessao de foco

- Pomodoro fixo por configuracao (`focus_minutes`, padrao 25).
- Estados de uso: pronta, ativa, pausada, cooldown.
- Em sessao ativa:
  - contador visual em tempo real,
  - progresso percentual,
  - alerta de visibilidade ao sair da aba,
  - acoes de pausar/retomar/concluir/abandonar.

### 5) Pausa e retomada

- Ao pausar, o timer congela.
- O sistema acumula `paused_total_seconds` e ignora esse periodo no tempo efetivo.
- Ao retomar, o tempo pausado entra na metrica de pausas da tarefa.

### 6) Gamificacao

- Sessao concluida:
  - XP base: `+10`
  - bonus por streak: `+2 por dia de streak`, limitado a `+10`
  - total por sessao concluida: `+12` ate `+20`
- Sessao abandonada:
  - `-8 XP` se abandonou antes de 10 min
  - `-4 XP` se abandonou apos 10 min
- Abandono reseta streak atual.
- Com `3` falhas no mesmo dia, aplica cooldown (`cooldown_minutes`, padrao 15).

### 7) Niveis

- Nivel 1: 0 XP
- Nivel 2: 100 XP
- Nivel 3: 250 XP
- Nivel 4: 500 XP
- Nivel 5: 800 XP
- Nivel 6: 1200 XP

## Modulos da aplicacao

- `Dashboard`: resumo de hoje (XP, sessoes, minutos focados, taxa de abandono) e historico dos ultimos 7 dias.
- `Tarefas`: CRUD de tarefas, gestao de status e micro-passos.
- `Foco`: sessao pomodoro, auto start, controle de sessao e metricas da atividade (sessoes sugeridas, tempo real, tempo pausado).
- `Progresso`: nivel, XP total, streak atual/melhor streak e historico recente de eventos XP.

## Stack e arquitetura

- PHP 8+ (sem framework)
- SQLite via PDO
- Bootstrap 5.3.8 (CDN)
- JavaScript vanilla

Arquitetura do projeto:

- `public/index.php`: front controller (roteamento e acoes POST)
- `app/lib/*.php`: regras de dominio (tasks, focus, gamification, dashboard, seguranca)
- `app/pages/*.php`: views
- `database/migrations/*.sql`: schema e evolucoes
- `storage/app.sqlite`: banco de dados local

## Estrutura de dados (resumo)

- `users`: usuario e cooldown ativo
- `tasks`: tarefa principal
- `task_steps`: micro-passos da tarefa
- `focus_sessions`: sessoes de foco e resultado
- `xp_log`: historico de ganhos/perdas de XP
- `streaks`: streak atual, melhor streak e ultima data valida

Migracoes atuais:

- `001_init.sql`: schema inicial
- `002_focus_pause.sql`: suporte a pausa (`paused_at`, `paused_total_seconds`)

## Configuracao

Arquivo: `app/config.php`

| Chave | Padrao | Funcao |
| --- | --- | --- |
| `app_name` | `FocusOS` | Nome do app |
| `timezone` | `America/Sao_Paulo` | Timezone global |
| `db_path` | `storage/app.sqlite` | Caminho do SQLite |
| `focus_minutes` | `25` | Duracao da sessao de foco |
| `auto_start_seconds` | `5` | Contagem para inicio automatico |
| `cooldown_minutes` | `15` | Cooldown apos excesso de falhas |

## Como rodar

### Requisitos

- PHP 8+
- Extensao `pdo_sqlite` habilitada

### Passo a passo

1. (Opcional) Rode migracoes manualmente:

```bash
php scripts/migrate.php
```

2. Inicie servidor local:

```bash
php -S localhost:8000 -t public
```

3. Acesse:

- `http://localhost:8000`
- ou `http://localhost:8000/index.php?r=/dashboard`

Observacao: o bootstrap tambem tenta rodar migracoes automaticamente ao iniciar a aplicacao.

## Rotas

### Paginas (GET)

- `/?r=/dashboard`
- `/?r=/tasks`
- `/?r=/focus`
- `/?r=/progress`

### Acoes (POST)

- `/?r=/tasks/create`
- `/?r=/tasks/step/add`
- `/?r=/tasks/status`
- `/?r=/focus/start`
- `/?r=/focus/pause`
- `/?r=/focus/resume`
- `/?r=/focus/complete`
- `/?r=/focus/fail`

## Seguranca e validacoes

- Protecao CSRF em todos os formularios POST.
- Queries com prepared statements (PDO).
- Escape de output HTML com helper `e()`.

## Limitacoes atuais (MVP)

- Usuario unico fixo (`user_id = 1`), sem autenticacao multiusuario.
- Nao bloqueia apps/sites do sistema operacional (friccao ocorre dentro do app).
- Sem API publica, foco em fluxo web server-rendered.

## Status do projeto

MVP funcional com loop central completo (tarefas -> foco -> resultado -> progresso), pronto para evoluir para quests, skill tree e integracoes externas.
