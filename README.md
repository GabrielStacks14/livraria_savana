# Livraria Savana — Gerenciador de Acervo

## Funcionalidades
- Dashboard com total de títulos, exemplares e valor estimado do acervo.
- Cadastro, edição e exclusão de livros.
- Listagem paginada.
- Pesquisa dinâmica por título sem recarregar a página.
- PDO com prepared statements, escape de saída e token CSRF nos formulários de alteração.

## Requisitos
- XAMPP (Apache, PHP e MySQL) ou ambiente equivalente.
- PHP 8.0+ recomendado.
- MySQL 5.7+ / MariaDB compatível.
- Navegador atualizado.

## Observações
- O projeto é um painel local de demonstração e não inclui autenticação de administrador. Antes de publicar na internet, implemente login, autorização, HTTPS, política de backup e revisão de segurança.
- A busca dinâmica exibe até 50 resultados; a listagem normal usa paginação de 8 registros.
