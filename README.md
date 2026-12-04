# ⚡ Escola de Magia de Hogwarts & Empório do Beco Diagonal

## Tema do Projeto
Portal interativo inspirado no universo de **Harry Potter**, permitindo explorar as quatro casas de Hogwarts (**Grifinória, Sonserina, Corvinal e Lufa-Lufa**), conhecer professores e disciplinas, acompanhar eventos (**Quadribol** e **Torneio Tribruxo**), realizar o quiz mágico, passar pela seleção do **Chapéu Seletor** (que adapta dinamicamente as cores do site à casa sorteada via sessão PHP) e navegar pelo catálogo de artefatos do **Beco Diagonal**.

## Integrantes
- Lucas Lemos
- Filipe Miranda

## Descrição
O sistema foi desenvolvido em PHP Orientado a Objetos (arquitetura MVC) integrado ao banco de dados MySQL via PDO, dividido em:
- **Site Público:** Página inicial interativa com tema neutro de Hogwarts que muda automaticamente para as cores da casa escolhida pelo Chapéu Seletor (`$_SESSION`), quiz de feitiços, informações das casas, professores, eventos, catálogo completo com filtro por categoria e página de detalhes.
- **Área Administrativa:** Protegida por sessão e autenticação segura (`password_hash` e `password_verify`), contando com CRUD completo de Produtos (Itens Mágicos), Categorias e Usuários.

## Instruções de Instalação
1. Copie a pasta `lp3_trabalhofinal` para o diretório `htdocs` do XAMPP (ou `www` do Laragon/WAMP).
2. Inicie os serviços **Apache** e **MySQL**.
3. Acesse o **phpMyAdmin** (`http://localhost/phpmyadmin`) e importe o arquivo `schema.sql` para criar o banco `harry_potter_db` e as tabelas.
4. Confira as credenciais do banco em `config/Database.php` (padrão: usuário `root` e senha vazia).
5. Acesse no navegador: `http://localhost/lp3_trabalhofinal/`.

## Credenciais de Teste (Área Administrativa)
- **URL de Login:** `http://localhost/lp3_trabalhofinal/login`
- **E-mail:** `admin@hogwarts.com`
- **Senha:** `123`
