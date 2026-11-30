# AgendaPro

AgendaPro é uma aplicação web para organizar contatos pessoais e profissionais. Cada usuário mantém sua própria agenda, com busca, fotos e exportação em PDF.

## Recursos

- Cadastro e autenticação de usuários
- Gerenciamento de contatos com nome, telefone, e-mail, categoria, observações e foto
- Busca por nome ou e-mail
- Dashboard com estatísticas da agenda
- Exportação dos contatos em PDF
- Controle de acesso para administradores e ativação de contas
- Perfil com atualização de dados e senha

## Tecnologias

- PHP 8.2 ou superior
- Laravel 12
- MySQL
- Node.js e npm
- Vite, Tailwind CSS e Alpine.js

## Instalação local

Clone o repositório e entre na pasta do projeto:

```bash
git clone https://github.com/ink-creator/agenda-PRO.git
cd agenda-PRO
```

Instale as dependências e crie o arquivo de ambiente:

```bash
composer install
npm install
```

No PowerShell, crie `.env` com:

```powershell
Copy-Item .env.example .env
```

Configure no `.env` a conexão do banco de dados. Para MySQL, use os valores do seu ambiente:

```dotenv
APP_NAME=AgendaPro
APP_URL=http://127.0.0.1:8000
APP_LOCALE=pt_BR

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agendapro
DB_USERNAME=root
DB_PASSWORD=

ADMIN_EMAIL=admin@agendapro.local
ADMIN_PASSWORD=escolha-uma-senha-segura
```

Crie previamente o banco `agendapro` no MySQL. O `ADMIN_PASSWORD` deve ter pelo menos oito caracteres. Depois gere a chave da aplicação e rode as migrações com o seeder:

```bash
php artisan key:generate
php artisan migrate --seed
```

O seeder usa esses valores para criar a conta de administrador ativa. Novas contas registradas começam inativas e precisam ser ativadas por um administrador.

Crie o link público para as fotos dos contatos:

```bash
php artisan storage:link
```

## Executar em desenvolvimento

Abra dois terminais na pasta do projeto. No primeiro, inicie o Laravel:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

No segundo, inicie o Vite:

```bash
npm run dev
```

Acesse [http://127.0.0.1:8000](http://127.0.0.1:8000). O Vite processa os estilos e scripts durante o desenvolvimento, então mantenha `npm run dev` ativo enquanto trabalha na interface.

Para gerar os assets sem o servidor de desenvolvimento, execute:

```bash
npm run build
```

## Comandos úteis

```bash
php artisan migrate       # aplica as migrações pendentes
php artisan db:seed       # cria ou atualiza o administrador inicial
php artisan storage:link  # publica os arquivos enviados
npm run dev               # inicia o servidor de assets do Vite
npm run build             # compila os assets para uso sem o Vite ativo
```
