# Trabalho-Final-de-Programacao-III
# ⚡ Empório do Beco Diagonal - Sistema Web PHP OO (Harry Potter)

## Tema do Projeto
Catálogo mágico e painel administrativo inspirados no universo de **Harry Potter** (Empório do Beco Diagonal), permitindo o gerenciamento de **Categorias** e **Produtos (Artefatos Mágicos)** com upload de imagens e exibição pública para visitantes.

## Integrantes
- Lucas Lemos
- Filipe Miranda 

## Descrição
O sistema foi desenvolvido em PHP Orientado a Objetos (arquitetura MVC) integrado ao banco de dados MySQL via PDO, dividido em:
- **Site Público**: Página inicial com destaques, catálogo completo, filtro por categoria e página de detalhes de cada artefato.
- **Área Administrativa:** Protegida por sessão e autenticação segura (`password_hash` e `password_verify`), contando com CRUD completo de Produtos, Categorias e Usuários.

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
