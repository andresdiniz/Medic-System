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
- Os endpoints PHP da integracao ChatPro e `autoloader.php` agora exigem sessao autenticada e leem `CHATPRO_API_TOKEN` do ambiente.
- A opcao antiga de lembrar dados armazenava a senha em `localStorage`; foi removida e o script agora limpa os valores legados do navegador.
- A chave de validacao de e-mail que estava no JavaScript tambem foi removida do codigo ativo.
- A chave do Portal da Transparencia foi movida para `PORTAL_TRANSPARENCIA_API_KEY`; a consulta legada passou a validar CPF e nao usa mais um CPF embutido.
- A consulta de margem no JavaScript agora passa por um endpoint PHP autenticado, sem expor a chave no navegador.
- O fluxo de recuperacao usa `APP_BASE_URL`, evita revelar se um e-mail esta cadastrado e rejeita tokens expirados ou ja utilizados.

## Configuracao obrigatoria no servidor

Defina `DB_HOST`, `DB_USER`, `DB_PASS` e `DB_NAME` no ambiente PHP. Crie um usuario MySQL exclusivo para a aplicacao, com apenas as permissoes necessarias; nao use `root`.

Configure HTTPS em todo o site. O cookie `Secure` e ativado automaticamente quando PHP detecta HTTPS ou `X-Forwarded-Proto: https`. Em proxies reversos, configure esse cabecalho apenas no proxy confiavel.

Configure `APP_BASE_URL` com a URL publica correta para os links de recuperacao de senha. O fluxo de envio de e-mail deve ser conferido com o dominio real antes de ser usado.

## Acao urgente: credencial do ChatPro

A revisao encontrou um token de acesso do ChatPro gravado diretamente em arquivos PHP versionados, incluindo arquivos na raiz e em `api/`. Os arquivos ativos foram alterados para ler `CHATPRO_API_TOKEN` do ambiente, mas o valor antigo continua no historico Git. Como o repositorio e publico, trate esse token como comprometido:

1. Revogue/rotacione o token no painel do ChatPro imediatamente.
2. Configure o token novo como variavel de ambiente `CHATPRO_API_TOKEN` no servidor.
3. O token foi removido dos arquivos ativos, mas remova-o tambem do historico Git se a politica de seguranca exigir limpeza; apagar apenas a linha atual nao apaga o segredo dos commits anteriores.
4. Verifique os logs do provedor para uso nao reconhecido.
5. A chave antiga do servico de validacao de e-mail tambem esteve versionada no JavaScript; revogue/rotacione-a no provedor correspondente.
6. A chave antiga do Portal da Transparencia tambem esteve versionada em PHP/JavaScript; rotacione-a e configure a nova em `PORTAL_TRANSPARENCIA_API_KEY`.

A integracao ChatPro agora le o token do ambiente e os endpoints PHP existentes exigem sessao autenticada. Ainda e obrigatoria a rotacao do token exposto anteriormente e a revisao de permissoes por perfil.

## Itens que ainda exigem validacao

- Revisar autorizacao por perfil (`GER`, `ATD`, `MED`) em cada endpoint; os endpoints exigem sessao autenticada, mas ainda nao aplicam uma matriz de permissao por acao.
- Validar a tabela `recuvery`, indices, unicidade dos tokens e politica de limpeza de tokens expirados.
- Adicionar protecao CSRF nas operacoes autenticadas que alteram dados.
- Implementar limitacao de tentativas de login e protecao contra brute force.
- Revisar controle de acesso por perfil (`GER`, `ATD`, `MED`) em cada operacao, nao apenas na exibicao dos menus.
- Revisar dados pessoais/de saude, auditoria, backups, retencao e requisitos LGPD.
- Executar testes de integracao em ambiente de homologacao com uma copia do banco.

## Testes

As alteracoes foram revisadas estaticamente no repositorio. Nao foi possivel executar PHP, conectar ao banco de dados, testar o envio de e-mail ou validar o ChatPro neste ambiente. Portanto, nao considere a aplicacao pronta para producao sem homologacao.
