# Revisao de seguranca — Medic-System

## Correcoes aplicadas nesta revisao

- A autenticacao foi centralizada em `auth.php`, usando sessao PHP no servidor.
- Cookies de sessao usam `HttpOnly`, `SameSite=Lax` e `Secure` quando a requisicao chega por HTTPS.
- A sessao expira apos 30 minutos sem atividade e o identificador e regenerado periodicamente.
- `logar.php` valida o metodo HTTP, usa consulta preparada e `password_verify()`, regenera o ID da sessao e nao revela se o usuario existe.
- `permissoes.php` deixou de confiar nos cookies manipulaveis `login` e `tp`.
- `conexao.php` nao contem mais credenciais locais fixas; exige configuracao por ambiente e nao exibe detalhes internos do banco ao usuario.
- `logout.php` encerra a sessao no servidor.
- `redefinir-senha.php` agora rejeita tokens expirados e elimina o token apos uma troca de senha bem-sucedida.
- Foi adicionado `.env.example`; valores reais devem ficar somente no ambiente do servidor.

## Configuracao obrigatoria no servidor

Defina `DB_HOST`, `DB_USER`, `DB_PASS` e `DB_NAME` no ambiente PHP. Crie um usuario MySQL exclusivo para a aplicacao, com apenas as permissoes necessarias; nao use `root`.

Configure HTTPS em todo o site. O cookie `Secure` e ativado automaticamente quando PHP detecta HTTPS ou `X-Forwarded-Proto: https`. Em proxies reversos, configure esse cabecalho apenas no proxy confiavel.

Configure `APP_BASE_URL` com a URL publica correta para os links de recuperacao de senha. O fluxo de envio de e-mail deve ser conferido com o dominio real antes de ser usado.

## Acao urgente: credencial do ChatPro

A revisao encontrou um token de acesso do ChatPro gravado diretamente em arquivos PHP versionados, incluindo arquivos na raiz e em `api/`. Como o repositorio e publico, trate esse token como comprometido:

1. Revogue/rotacione o token no painel do ChatPro imediatamente.
2. Configure o token novo como variavel de ambiente `CHATPRO_API_TOKEN` no servidor.
3. Remova o token antigo de todos os arquivos e historico Git; apagar apenas a linha atual nao apaga o segredo dos commits anteriores.
4. Verifique os logs do provedor para uso nao reconhecido.

A integracao ChatPro ainda precisa ser migrada integralmente para ler `CHATPRO_API_TOKEN` do ambiente e seus endpoints precisam exigir sessao autenticada. Nao considere a integracao protegida ate concluir esses passos.

## Itens que ainda exigem validacao

- Confirmar que todos os endpoints em `api/` exigem autenticacao e autorizacao apropriada.
- Validar a tabela `recuvery`, indices, unicidade dos tokens e politica de limpeza de tokens expirados.
- Adicionar protecao CSRF nas operacoes autenticadas que alteram dados.
- Revisar controle de acesso por perfil (`GER`, `ATD`, `MED`) em cada operacao, nao apenas na exibicao dos menus.
- Revisar dados pessoais/de saude, auditoria, backups, retencao e requisitos LGPD.
- Executar testes de integracao em ambiente de homologacao com uma copia do banco.

## Testes

As alteracoes foram revisadas estaticamente no repositorio. Nao foi possivel executar PHP, conectar ao banco de dados, testar o envio de e-mail ou validar o ChatPro neste ambiente. Portanto, nao considere a aplicacao pronta para producao sem homologacao.
