# Medic-System

Sistema web administrativo para clinica, desenvolvido em PHP e MySQL, com interface baseada no SB Admin 2.

## Requisitos

- PHP com extensoes `mysqli` e `curl`.
- MySQL/MariaDB.
- Servidor web configurado para executar PHP.
- HTTPS em qualquer ambiente acessivel pela internet.
- Credenciais e tokens fornecidos por variaveis de ambiente.

## Configuracao

1. Configure um banco de dados MySQL e importe o esquema/tabelas usados pela aplicacao. O esquema nao esta versionado neste repositorio; obtenha-o da instalacao atual antes de implantar.
2. Crie um usuario MySQL exclusivo para a aplicacao. Nao use `root`.
3. Configure no ambiente do PHP as variaveis documentadas em [`.env.example`](.env.example): `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `APP_BASE_URL` e `CHATPRO_API_TOKEN` e `PORTAL_TRANSPARENCIA_API_KEY`.
4. Configure o token ChatPro novo no ambiente do servidor. O valor antigo foi encontrado em arquivos historicos do repositorio e deve ser revogado/rotacionado.
5. Aponte o document root para a pasta da aplicacao e habilite HTTPS.
6. Acesse `login.html`.

> O arquivo `.env.example` e apenas um modelo. O PHP nao carrega automaticamente arquivos `.env`; configure as variaveis no painel/servico do servidor ou use um carregador de ambiente seguro fora do document root. Nunca versione credenciais reais.

## Autenticacao

- `logar.php` valida as credenciais usando `password_verify()` e cria uma sessao PHP no servidor.
- `auth.php` centraliza os parametros de sessao, expiracao por inatividade e encerramento.
- `permissoes.php` protege as paginas administrativas.
- `logout.php` encerra a sessao no servidor.
- Os endpoints de integracao em `api/` exigem uma sessao autenticada e leem o token ChatPro de `CHATPRO_API_TOKEN`.
- A recuperacao de senha usa token com validade limitada e o token e descartado apos o uso.

## Seguranca e homologacao

Leia [SECURITY.md](SECURITY.md) antes de publicar. A revisao atual corrige problemas importantes, mas ainda exige homologacao com o banco real, revisao de permissoes por perfil, protecao CSRF nas operacoes mutaveis e verificacao das rotinas de dados pessoais/de saude.

Nao foi possivel executar a aplicacao, validar o esquema do banco ou testar integracoes externas durante a revisao. Portanto, nao considere este repositorio homologado para producao ate concluir os testes em ambiente separado.
