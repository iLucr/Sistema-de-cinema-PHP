# Cinema S.F — sistema de venda de ingressos

Site de cinema feito em **PHP com MVC**, **MySQL** e **Bootstrap**, desenvolvido em equipe no curso técnico em Informática da EEEP José Vidal Alves (2019). Tem página inicial com filmes em cartaz, cadastro de clientes com foto de perfil, login e uma área logada com a tela de cadastro de filmes.

![Página inicial](docs/screenshots/home.jpg)

## Funcionalidades

- Página inicial com carrossel de filmes, seção sobre o cinema e filmes em cartaz
- Cadastro de cliente com endereço e upload de foto de perfil (validação de tipo e tamanho)
- Login e logout com sessão, mostrando a foto do usuário no menu
- Área logada com tabela de lançamentos e formulário de cadastro de filmes
- Layout responsivo (Bootstrap 4, SCSS, jQuery, Owl Carousel, AOS)

| Cadastro | Celular |
|---|---|
| ![Cadastro de cliente](docs/screenshots/cadastro.jpg) | ![Versão para celular](docs/screenshots/mobile.jpg) |

![Filmes em cartaz](docs/screenshots/cartaz.jpg)

![Área logada: cadastro de filmes](docs/screenshots/admin-filmes.jpg)

## Tecnologias

- **Back-end:** PHP 8 (mysqli), arquitetura MVC (`Model/`, `View/`, `Controller/`)
- **Banco de dados:** MySQL / MariaDB
- **Front-end:** HTML5, CSS3, SCSS, Bootstrap 4, JavaScript e jQuery

## Segurança

- Todas as consultas usam **prepared statements**, o que impede SQL injection
- Senhas salvas com **`password_hash`** e conferidas com `password_verify` (nunca em texto puro)
- Novo id de sessão a cada login (`session_regenerate_id`)
- Dados do usuário escapados com `htmlspecialchars` antes de aparecer na página
- Upload de foto confere se o arquivo é mesmo uma imagem e gera um nome aleatório
- Credenciais do banco lidas de variáveis de ambiente

## Como rodar

### Com Docker (mais fácil)

```bash
git clone https://github.com/iLucr/Sistema-de-cinema-PHP.git
cd Sistema-de-cinema-PHP
docker compose up --build
```

Abra <http://localhost:8080>. O banco é criado automaticamente a partir de `bd_cinema.sql`.

### Com XAMPP / WAMP

1. Copie a pasta do projeto para `htdocs` (XAMPP) ou `www` (WAMP).
2. No phpMyAdmin, crie o banco `bd_cinema` e importe o arquivo `bd_cinema.sql`.
3. Abra <http://localhost/Sistema-de-cinema-PHP>.

Por padrão a conexão usa `localhost`, usuário `root` e senha vazia. Para mudar, defina as variáveis `DB_HOST`, `DB_USER`, `DB_PASS` e `DB_NAME`.

### Usuário de teste

| E-mail | Senha |
|---|---|
| `demo@cinema.com` | `demo1234` |

## Estrutura

```
Controller/      lógica de login e cadastro
Model/           conexão com o banco e classe do cliente
View/            páginas, CSS, SCSS e JavaScript
perfisUsuarios/  fotos de perfil enviadas no cadastro
bd_cinema.sql    estrutura e dados iniciais do banco
```
