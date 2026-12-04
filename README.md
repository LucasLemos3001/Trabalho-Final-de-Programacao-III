# ⚡ Escola de Magia de Hogwarts - Portal Interativo (Harry Potter)

## Tema do Projeto
Site interativo inspirado na **Escola de Magia e Bruxaria de Hogwarts** (Harry Potter), permitindo aos visitantes explorar as quatro casas (**Grifinória, Sonserina, Corvinal e Lufa-Lufa**), conhecer professores e disciplinas, acompanhar eventos (**Torneio Tribruxo** e **Quadribol**), inscrever-se como alunos, realizar o teste das casas/quiz e navegar pela loja de itens mágicos do **Beco Diagonal**.

## Integrantes
- Lucas Lemos
- Filipe Miranda

## Descrição
O sistema foi desenvolvido em PHP Orientado a Objetos (arquitetura MVC) integrado ao banco de dados MySQL via PDO, dividido em:
- **Site Público:** Página inicial interativa com as Casas de Hogwarts, professores e disciplinas, eventos, inscrição de alunos, teste do Chapéu Seletor/quiz, catálogo de itens mágicos com filtro por categoria e página de detalhes.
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
