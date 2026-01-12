# 👮 Estudo de Autorização com Policies

O foco aqui foi a migração da lógica de autorização solta (Gates) para uma estrutura orientada a objetos e vinculada aos modelos, utilizando as **Laravel Policies**.

## 🚀 O que foi abordado

- **Policies vs Gates:** Entendimento de quando usar cada abordagem. Policies são classes dedicadas à lógica de autorização de um Model específico.
- **Estrutura de Policies:** Criação e registro de Policies (`PostPolicy`).
- **Métodos Padrão:** Implementação de regras para `view`, `create`, `update` e `delete`.
- **Interação com Blade:** Uso simplificado das diretivas `@can` que agora inferem automaticamente qual Policy usar baseada no modelo passado.
- **Permissões Granulares:**
  - Evolução de uma verificação simples ("é admin?") para um sistema de permissões mais flexível ("tem permissão de editar?").
  - Refatoração da lógica para checar permissões específicas no objeto User.
- **Métodos Avançados:**
  - `before`: Como criar um "Super Admin" que ignora todas as outras regras.
  - **Respostas Customizadas:** Retornar mensagens de erro específicas do backend (ex: "Você não pode deletar este post porque ainda tem saldo") usando `Response::allow` e `Response::deny`.

## 🛠️ Tecnologias Utilizadas

- **PHP 8.x**
- **Laravel 11**
- **Laravel Policies** (Camada de autorização orientada a Models)
- **Blade Directives** (`@can`, `@cannot`)
- **SQLite/MySQL**


# Comandos Usados(terminal)

- **Criar uma Policy:** `php artisan make:policy PostPolicy`.
- **Criar uma Policy, ligada a um Model:** `php artisan make:policy PostPolicy --model=Post`.
